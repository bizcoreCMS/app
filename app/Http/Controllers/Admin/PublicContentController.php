<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PublicPage;
use App\Models\User;
use App\Services\AdminAuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PublicContentController extends Controller
{
    public function index(): View
    {
        return view('admin.content.index', [
            'pages' => PublicPage::query()->orderBy('navigation_order')->orderBy('slug')->get(),
        ]);
    }

    public function edit(PublicPage $page): View
    {
        return view('admin.content.edit', ['page' => $page]);
    }

    public function preview(PublicPage $page): View
    {
        return view('admin.content.preview', [
            'page' => $page,
            'metaTitle' => $page->draft_meta_title,
            'metaDescription' => $page->draft_meta_description,
            'robotsDirective' => 'noindex, nofollow',
        ]);
    }

    public function update(
        Request $request,
        PublicPage $page,
        AdminAuditLogger $auditLogger,
    ): RedirectResponse {
        $validated = $request->validate([
            'navigation_label' => ['nullable', 'string', 'max:60'],
            'navigation_order' => ['required', 'integer', 'between:0,65535'],
            'show_in_navigation' => ['sometimes', 'boolean'],
            'draft_title' => ['required', 'string', 'max:160'],
            'draft_meta_title' => ['required', 'string', 'max:160'],
            'draft_meta_description' => ['nullable', 'string', 'max:320'],
            'draft_content' => ['required', 'string', 'max:100000'],
        ]);

        $page->fill([
            ...$validated,
            'show_in_navigation' => (bool) ($validated['show_in_navigation'] ?? false),
            'has_unpublished_changes' => true,
            'legal_reviewed_at' => $page->is_legal ? null : $page->legal_reviewed_at,
            'legal_reviewed_by' => $page->is_legal ? null : $page->legal_reviewed_by,
        ])->save();

        $auditLogger->record($this->actor($request), 'admin.content.draft_updated', $page, [
            'slug' => $page->slug,
        ]);

        return redirect()
            ->route('admin.content.edit', $page)
            ->with('status', 'Draft saved. Published content remains unchanged until you publish it.');
    }

    public function publish(
        Request $request,
        PublicPage $page,
        AdminAuditLogger $auditLogger,
    ): RedirectResponse {
        if ($page->is_legal && $page->legal_reviewed_at === null) {
            throw ValidationException::withMessages([
                'publish' => 'Legal pages cannot be published until the owner reviews the draft.',
            ]);
        }

        $page->forceFill([
            'published_navigation_label' => $page->navigation_label,
            'published_navigation_order' => $page->navigation_order,
            'published_show_in_navigation' => $page->show_in_navigation,
            'published_title' => $page->draft_title,
            'published_meta_title' => $page->draft_meta_title,
            'published_meta_description' => $page->draft_meta_description,
            'published_content' => $page->draft_content,
            'published_at' => now(),
            'published_by' => $this->actor($request)->getKey(),
            'has_unpublished_changes' => false,
        ])->save();

        $auditLogger->record($this->actor($request), 'admin.content.published', $page, [
            'slug' => $page->slug,
        ]);

        return redirect()
            ->route('admin.content.edit', $page)
            ->with('status', 'The public page is published.');
    }

    public function unpublish(
        Request $request,
        PublicPage $page,
        AdminAuditLogger $auditLogger,
    ): RedirectResponse {
        $page->forceFill([
            'published_at' => null,
            'published_by' => null,
            'has_unpublished_changes' => true,
        ])->save();

        $auditLogger->record($this->actor($request), 'admin.content.unpublished', $page, [
            'slug' => $page->slug,
        ]);

        return redirect()
            ->route('admin.content.edit', $page)
            ->with('status', 'The page is no longer publicly available.');
    }

    public function reviewLegal(
        Request $request,
        PublicPage $page,
        AdminAuditLogger $auditLogger,
    ): RedirectResponse {
        $actor = $this->actor($request);
        abort_unless($actor->hasAdminRole('super_admin') && $page->is_legal, 403);

        $request->validate([
            'owner_reviewed' => ['required', 'accepted'],
        ]);

        if (Str::startsWith(Str::upper(trim($page->draft_content)), 'DRAFT')) {
            throw ValidationException::withMessages([
                'owner_reviewed' => 'Replace the legal review placeholder with owner-approved content before marking it reviewed.',
            ]);
        }

        $page->forceFill([
            'legal_reviewed_at' => now(),
            'legal_reviewed_by' => $actor->getKey(),
        ])->save();

        $auditLogger->record($actor, 'admin.content.legal_reviewed', $page, [
            'slug' => $page->slug,
        ]);

        return redirect()
            ->route('admin.content.edit', $page)
            ->with('status', 'The legal draft is marked as reviewed. It is still unpublished until you publish it.');
    }

    private function actor(Request $request): User
    {
        $actor = $request->user('admin');
        abort_unless($actor instanceof User, 403);

        return $actor;
    }
}
