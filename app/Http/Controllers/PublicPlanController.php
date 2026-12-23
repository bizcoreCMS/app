<?php

namespace App\Http\Controllers;

use App\Models\MembershipAddOn;
use App\Models\MembershipPlan;
use App\Models\PublicPage;
use Illuminate\View\View;

class PublicPlanController extends Controller
{
    public function index(): View
    {
        $page = PublicPage::query()
            ->where('slug', 'plans')
            ->whereNotNull('published_at')
            ->firstOrFail();

        $plans = MembershipPlan::query()
            ->where('is_available', true)
            ->orderBy('sort_order')
            ->get();

        $addOns = MembershipAddOn::query()
            ->orderBy('sort_order')
            ->get()
            ->groupBy('category');

        $legalPages = PublicPage::query()
            ->whereIn('slug', ['terms', 'privacy-policy'])
            ->whereNotNull('published_at')
            ->whereNotNull('legal_reviewed_at')
            ->pluck('slug');

        return view('public.plans', [
            'page' => $page,
            'plans' => $plans,
            'addOns' => $addOns,
            'registrationEnabled' => $legalPages->count() === 2,
            'metaTitle' => $page->published_meta_title,
            'metaDescription' => $page->published_meta_description,
            'canonicalUrl' => $page->publicUrl(),
            'openGraphType' => 'website',
        ]);
    }
}
