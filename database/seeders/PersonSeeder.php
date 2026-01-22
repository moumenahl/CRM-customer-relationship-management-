<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Person;
use App\Models\PersonEmail;
use App\Models\PersonPhone;
use App\Models\User;

class PersonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * This will create Persons along with their emails and phones.
     */
    public function run(): void
    {
        // Get a sales owner user to assign to persons
        $salesOwner = User::role('Sales Owner')->inRandomOrder()->first();

        if (!$salesOwner) {
            $this->command->info('No Sales Owner found. Please create one first.');
            return;
        }

        // Example: Create 5 persons
        Person::factory(5)->create([
            'sales_owner_id' => $salesOwner->id,
        ])->each(function (Person $person) {
            // Add emails
            PersonEmail::create([
                'person_id' => $person->id,
                'email' => strtolower($person->name).'@example.com',
                'type' => 'Work',
            ]);

            PersonEmail::create([
                'person_id' => $person->id,
                'email' => strtolower($person->name).'@home.com',
                'type' => 'Home',
            ]);

            // Add phones
            PersonPhone::create([
                'person_id' => $person->id,
                'phone_number' => '555-01'.rand(10,99),
                'type' => 'Work',
            ]);

            PersonPhone::create([
                'person_id' => $person->id,
                'phone_number' => '555-02'.rand(10,99),
                'type' => 'Home',
            ]);
        });

        $this->command->info('Persons with emails and phones seeded successfully.');
    }
}
