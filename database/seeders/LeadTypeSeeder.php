<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LeadType;

class LeadTypeSeeder extends Seeder
{
    /**
     * Initial Lead Types for CRM
     * These represent the nature of the sales opportunity
     */
    public function run(): void
    {
        $types = [
            [
                'name' => 'New Business',
                'code' => 'new_business',
                'description' => 'First lead created for this person. Represents the first business opportunity.',
            ],
            [
                'name' => 'Existing Customer (Upsell)',
                'code' => 'upsell',
                'description' => 'Lead created to sell a higher-tier product or upgrade to an existing customer.',
            ],
            [
                'name' => 'Cross-sell',
                'code' => 'cross_sell',
                'description' => 'Lead created to sell a different product or service to an existing customer.',
            ],
            [
                'name' => 'Renewal',
                'code' => 'renewal',
                'description' => 'Lead automatically created when a subscription or contract is nearing expiration.',
            ],
            [
                'name' => 'Re-engagement',
                'code' => 're_engagement',
                'description' => 'Lead created when a previously lost or inactive person shows interest again.',
            ],
            [
                'name' => 'Qualified Lead (SQL)',
                'code' => 'sales_qualified_lead',
                'description' => 'Lead marked by sales as ready to buy after qualification.',
            ],
        ];

        foreach ($types as $type) {
            LeadType::firstOrCreate(
                ['code' => $type['code']],
                $type
            );
        }
    }
}
