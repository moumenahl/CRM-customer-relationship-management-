<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LeadSource;

class LeadSourceSeeder extends Seeder
{
    /**
     * Initial Lead Sources for CRM
     * These represent how the person discovered the business
     */
    public function run(): void
    {
        $sources = [
            [
                'name' => 'Digital Ads',
                'code' => 'digital_ads',
                'description' => 'Lead generated through paid digital campaigns such as Facebook Ads or Google Ads.',
            ],
            [
                'name' => 'Organic / SEO',
                'code' => 'organic_seo',
                'description' => 'Person found the website organically through search engines.',
            ],
            [
                'name' => 'Social Media (Organic)',
                'code' => 'social_media_organic',
                'description' => 'Person interacted with non-paid content on social media platforms.',
            ],
            [
                'name' => 'Referral',
                'code' => 'referral',
                'description' => 'Lead referred by another existing person or customer.',
            ],
            [
                'name' => 'Direct Contact',
                'code' => 'direct_contact',
                'description' => 'Person contacted the business directly via phone, WhatsApp, or email.',
            ],
            [
                'name' => 'Events / Seminars',
                'code' => 'events_seminars',
                'description' => 'Lead generated through events, seminars, or conferences.',
            ],
            [
                'name' => 'Outbound Prospecting',
                'code' => 'outbound_prospecting',
                'description' => 'Sales team proactively contacted the person to create the lead.',
            ],
        ];

        foreach ($sources as $source) {
            LeadSource::firstOrCreate(
                ['code' => $source['code']],
                $source
            );
        }
    }
}
