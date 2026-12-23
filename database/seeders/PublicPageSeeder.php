<?php

namespace Database\Seeders;

use App\Models\PublicPage;
use Illuminate\Database\Seeder;

class PublicPageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'slug' => 'home',
                'navigation_label' => null,
                'navigation_order' => 0,
                'show_in_navigation' => false,
                'title' => 'Everything You Need. One Hub.',
                'meta_description' => 'BIZCORE is developing a connected workspace for assistance, messaging, scheduling, apps, documents, and storage.',
                'content' => 'A connected workspace for the tools you need to get work done. BIZCORE is being built in stages; features appear here as they become available.',
            ],
            [
                'slug' => 'about',
                'navigation_label' => 'About',
                'navigation_order' => 10,
                'show_in_navigation' => true,
                'title' => 'About BIZCORE',
                'meta_description' => 'Learn about the BIZCORE workspace and its product direction.',
                'content' => 'BIZCORE is an all-in-one SaaS workspace in development. Its product direction is to bring useful work tools together in one hub, with access controlled by account and team permissions.',
            ],
            [
                'slug' => 'features',
                'navigation_label' => 'Features',
                'navigation_order' => 20,
                'show_in_navigation' => true,
                'title' => 'Features',
                'meta_description' => 'Explore the planned BIZCORE workspace capabilities.',
                'content' => 'The planned workspace includes an Assistant, Messenger, Calendar, Contacts, WordHub, Notes, Spreadsheets, Storage, installed applications, and AppZone. Availability will be shown as each capability is implemented; this page does not claim that planned modules are already operational.',
            ],
            [
                'slug' => 'applications',
                'navigation_label' => 'Applications',
                'navigation_order' => 30,
                'show_in_navigation' => true,
                'title' => 'Applications',
                'meta_description' => 'See the applications planned for the BIZCORE workspace.',
                'content' => 'BIZCORE is planned to include communication, calendar, document, notes, spreadsheet, storage, and Assistant tools. Application availability and requirements will be published when each app is ready.',
            ],
            [
                'slug' => 'appzone',
                'navigation_label' => 'AppZone',
                'navigation_order' => 40,
                'show_in_navigation' => true,
                'title' => 'AppZone',
                'meta_description' => 'Learn about the planned BIZCORE AppZone application catalog.',
                'content' => 'AppZone is planned as a place to discover applications for BIZCORE. The app catalog is not open yet, and no application downloads are offered from this preview.',
            ],
            [
                'slug' => 'plans',
                'navigation_label' => 'Plans',
                'navigation_order' => 50,
                'show_in_navigation' => true,
                'title' => 'Membership Plans',
                'meta_description' => 'Compare BIZCORE membership plans, allowances, and support levels.',
                'content' => 'Plan prices and limits on this page come from the BIZCORE database. Paid checkout is not enabled yet. Add-on prices are proposals and are not available for purchase.',
            ],
            [
                'slug' => 'developers',
                'navigation_label' => 'Developers',
                'navigation_order' => 60,
                'show_in_navigation' => true,
                'title' => 'Developers',
                'meta_description' => 'Developer resources for BIZCORE.',
                'content' => 'Developer resources are being prepared. No public SDK or integration documentation is available yet.',
            ],
            [
                'slug' => 'blog',
                'navigation_label' => 'Blog',
                'navigation_order' => 70,
                'show_in_navigation' => true,
                'title' => 'BIZCORE Blog',
                'meta_description' => 'Updates from BIZCORE.',
                'content' => 'No blog posts have been published yet.',
            ],
            [
                'slug' => 'contact',
                'navigation_label' => 'Contact',
                'navigation_order' => 80,
                'show_in_navigation' => true,
                'title' => 'Contact',
                'meta_description' => 'Contact information for BIZCORE.',
                'content' => 'Contact options have not been configured for this preview. No email address, phone number, or response-time promise is published here.',
            ],
            [
                'slug' => 'support',
                'navigation_label' => 'Support',
                'navigation_order' => 90,
                'show_in_navigation' => true,
                'title' => 'Support',
                'meta_description' => 'Support information for BIZCORE.',
                'content' => 'Support ticketing is not available in this preview. Any plan support level shown on the Membership Plans page is a catalog value, not a guarantee that a support operation is currently active.',
            ],
            [
                'slug' => 'faq',
                'navigation_label' => 'FAQ',
                'navigation_order' => 100,
                'show_in_navigation' => true,
                'title' => 'Frequently Asked Questions',
                'meta_description' => 'Answers about BIZCORE availability, plans, and policies.',
                'content' => "Are the product modules all available? No. The workspace is being implemented in stages.\n\nCan I buy a paid plan here? No. Paid checkout is not enabled in this preview.\n\nAre the legal policies final? No. Privacy, terms, and cookie policy pages remain private drafts until the owner reviews them.",
            ],
            [
                'slug' => 'privacy-policy',
                'navigation_label' => 'Privacy Policy',
                'navigation_order' => 110,
                'show_in_navigation' => false,
                'is_legal' => true,
                'title' => 'Privacy Policy (Draft)',
                'meta_description' => 'Draft privacy policy awaiting owner and legal review.',
                'content' => "DRAFT - owner and legal review required before publication.\n\nThis placeholder is not a privacy policy and must not be relied on. Replace it with owner-reviewed policy text before publication.",
            ],
            [
                'slug' => 'terms',
                'navigation_label' => 'Terms',
                'navigation_order' => 120,
                'show_in_navigation' => false,
                'is_legal' => true,
                'title' => 'Terms of Service (Draft)',
                'meta_description' => 'Draft terms of service awaiting owner and legal review.',
                'content' => "DRAFT - owner and legal review required before publication.\n\nThis placeholder is not a contract or terms of service. Replace it with owner-reviewed policy text before publication.",
            ],
            [
                'slug' => 'cookie-policy',
                'navigation_label' => 'Cookie Policy',
                'navigation_order' => 130,
                'show_in_navigation' => false,
                'is_legal' => true,
                'title' => 'Cookie Policy (Draft)',
                'meta_description' => 'Draft cookie policy awaiting owner and legal review.',
                'content' => "DRAFT - owner and legal review required before publication.\n\nThis placeholder is not a cookie policy. Replace it with owner-reviewed policy text before publication.",
            ],
        ];

        foreach ($pages as $definition) {
            $isLegal = $definition['is_legal'] ?? false;
            $now = now();

            PublicPage::query()->firstOrCreate(
                ['slug' => $definition['slug']],
                [
                    'navigation_label' => $definition['navigation_label'],
                    'navigation_order' => $definition['navigation_order'],
                    'show_in_navigation' => $definition['show_in_navigation'],
                    'is_legal' => $isLegal,
                    'published_navigation_label' => $isLegal ? null : $definition['navigation_label'],
                    'published_navigation_order' => $isLegal ? null : $definition['navigation_order'],
                    'published_show_in_navigation' => $isLegal ? false : $definition['show_in_navigation'],
                    'draft_title' => $definition['title'],
                    'draft_meta_title' => $definition['title'].' | BIZCORE',
                    'draft_meta_description' => $definition['meta_description'],
                    'draft_content' => $definition['content'],
                    'published_title' => $isLegal ? null : $definition['title'],
                    'published_meta_title' => $isLegal ? null : $definition['title'].' | BIZCORE',
                    'published_meta_description' => $isLegal ? null : $definition['meta_description'],
                    'published_content' => $isLegal ? null : $definition['content'],
                    'published_at' => $isLegal ? null : $now,
                    'has_unpublished_changes' => $isLegal,
                ],
            );
        }
    }
}
