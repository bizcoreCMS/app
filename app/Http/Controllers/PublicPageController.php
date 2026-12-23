<?php

namespace App\Http\Controllers;

use App\Models\PublicPage;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PublicPageController extends Controller
{
    public function home(): View
    {
        $page = PublicPage::query()
            ->where('slug', 'home')
            ->whereNotNull('published_at')
            ->firstOrFail();

        $legalPages = PublicPage::query()
            ->whereIn('slug', ['terms', 'privacy-policy'])
            ->whereNotNull('published_at')
            ->whereNotNull('legal_reviewed_at')
            ->count();

        return $this->renderPage('public.home', $page)->with('registrationEnabled', $legalPages === 2);
    }

    public function show(string $slug): View
    {
        $page = PublicPage::query()
            ->where('slug', $slug)
            ->whereNotNull('published_at')
            ->whereNotIn('slug', ['home', 'plans'])
            ->firstOrFail();

        return $this->renderPage('public.page', $page);
    }

    public function sitemap(): Response
    {
        $pages = PublicPage::query()
            ->whereNotNull('published_at')
            ->orderBy('slug')
            ->get();

        return response()
            ->view('public.sitemap', ['pages' => $pages])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $contents = implode("\n", [
            'User-agent: *',
            'Disallow: /admin/',
            'Disallow: /login',
            'Disallow: /register',
            'Sitemap: '.route('public.sitemap'),
            '',
        ]);

        return response($contents)->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    private function renderPage(string $view, PublicPage $page): View
    {
        return view($view, [
            'page' => $page,
            'metaTitle' => $page->published_meta_title,
            'metaDescription' => $page->published_meta_description,
            'canonicalUrl' => $page->publicUrl(),
            'openGraphType' => 'website',
        ]);
    }
}
