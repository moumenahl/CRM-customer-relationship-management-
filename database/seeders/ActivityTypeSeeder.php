<?php

namespace Database\Seeders;

use App\Models\ActivityType;
use Illuminate\Database\Seeder;

/**
 * Class ActivityTypeSeeder
 * Seeds the standard CRM activity types for 2026.
 */
class ActivityTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Caching will be handled automatically by ActivityTypeObserver.
     */
    public function run(): void
    {
        $types = [
            ['name' => 'Call'],           // Phone conversations
            ['name' => 'Email'],          // Official correspondences
            ['name' => 'Meeting'],        // Face-to-face or online meetings
            ['name' => 'Task'],           // Internal to-do lists
            ['name' => 'WhatsApp'],       // Direct chat interactions
            ['name' => 'Site Visit'],     // Field or location visits
            ['name' => 'Video Call'],     // Zoom/Teams sessions
            ['name' => 'Note'],           // Internal documentation
            ['name' => 'Presentation'],   // Product/Service demonstrations
            ['name' => 'Social Media'],   // LinkedIn or other platform interactions
        ];

        foreach ($types as $type) {
            ActivityType::updateOrCreate(['name' => $type['name']], $type);
        }

        $this->command->info('Activity types seeded successfully without icons.');
    }
}
