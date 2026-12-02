<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\IngredientTrackerRecord;
use App\Models\IngredientTrackerParty;
use App\Models\IngredientTrackerCash;
use App\Models\IngredientTrackerCrew;
use App\Models\IngredientTrackerSupply;
use App\Models\IngredientTrackerDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Pebbleworks Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6400000092',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@ingredient-tracker.test'],
            [
                'name' => 'Elena Novak Pebbleworks',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+64000000921',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@ingredient-tracker.test'],
            [
                'name' => 'Jonas Vogel Pebbleworks',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+64000000922',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Pebbleworks',
            'legal_name' => 'Pebbleworks Ingredient Tracker',
            'tagline' => 'Ingredient Tracker in Auckland',
            'brand_color' => '#334155',
            'logo_path' => 'brand/logo.svg',
            'country' => 'New Zealand',
            'city' => 'Auckland',
            'currency' => 'NZD',
            'address' => '192 Queen Street, Auckland, New Zealand',
            'timezone' => 'Pacific/Auckland',
            'locale' => 'en_NZ',
            'company_phone' => '+6400000092',
            'company_email' => 'hello@ingredient-tracker.test',
            'whatsapp' => '6400000092',
            'service_area' => 'Auckland, New Zealand',
            'tax_name' => 'GST',
            'tax_rate' => '15',
            'invoice_prefix' => 'PEBB-0092',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                IngredientTrackerRecord::query()->updateOrCreate(
            ['ticket_no' => 'Ingredient Tracker record 1 · Elena Novak Pebbleworks · Pebbleworks'],
            [
                'ticket_no' => 'Ingredient Tracker record 1 · Elena Novak Pebbleworks · Pebbleworks',
                'table_code' => 'Auckland Table 1',
                'cover_count' => 4,
                'opened_on' => '2026-12-12',
                'quantity_count' => 4,
                'balance_due' => 1788.00
            ]
        );
        IngredientTrackerRecord::query()->updateOrCreate(
            ['ticket_no' => 'Ingredient Tracker record 2 · Jonas Vogel Pebbleworks · Pebbleworks'],
            [
                'ticket_no' => 'Ingredient Tracker record 2 · Jonas Vogel Pebbleworks · Pebbleworks',
                'table_code' => 'Auckland Table 2',
                'cover_count' => 9,
                'opened_on' => '2026-12-13',
                'quantity_count' => 9,
                'balance_due' => 1812.00
            ]
        );
        IngredientTrackerRecord::query()->updateOrCreate(
            ['ticket_no' => 'Ingredient Tracker record 3 · Ines Novak Pebbleworks · Pebbleworks'],
            [
                'ticket_no' => 'Ingredient Tracker record 3 · Ines Novak Pebbleworks · Pebbleworks',
                'table_code' => 'Auckland Table 3',
                'cover_count' => 14,
                'opened_on' => '2026-12-14',
                'quantity_count' => 14,
                'balance_due' => 1836.00
            ]
        );
        IngredientTrackerRecord::query()->updateOrCreate(
            ['ticket_no' => 'Ingredient Tracker record 4 · Hugo Vogel Pebbleworks · Pebbleworks'],
            [
                'ticket_no' => 'Ingredient Tracker record 4 · Hugo Vogel Pebbleworks · Pebbleworks',
                'table_code' => 'Auckland Table 4',
                'cover_count' => 19,
                'opened_on' => '2026-12-15',
                'quantity_count' => 19,
                'balance_due' => 1860.00
            ]
        );
        IngredientTrackerParty::query()->updateOrCreate(
            ['guest_name' => 'Ingredient Tracker party 1 · Greta Novak Pebbleworks · Pebbleworks'],
            [
                'guest_name' => 'Ingredient Tracker party 1 · Greta Novak Pebbleworks · Pebbleworks',
                'favourite_dish' => 'Auckland Favourite dish 1',
                'cover_count' => 4,
                'house_account' => true,
                'due_on' => '2026-12-12',
                'condition_note' => 'Ingredient Tracker party 1 · Greta Novak Pebbleworks · Pebbleworks is a restaurant row for Pebbleworks in Auckland, New Zealand. The amount on this row is 1799.00 NZD. It belongs on the Accounts · Ingredient Tracker book and is not reused by another application.'
            ]
        );
        IngredientTrackerParty::query()->updateOrCreate(
            ['guest_name' => 'Ingredient Tracker party 2 · Luca Vogel Pebbleworks · Pebbleworks'],
            [
                'guest_name' => 'Ingredient Tracker party 2 · Luca Vogel Pebbleworks · Pebbleworks',
                'favourite_dish' => 'Auckland Favourite dish 2',
                'cover_count' => 9,
                'house_account' => false,
                'due_on' => '2026-12-13',
                'condition_note' => 'Ingredient Tracker party 2 · Luca Vogel Pebbleworks · Pebbleworks is a restaurant row for Pebbleworks in Auckland, New Zealand. The amount on this row is 1823.00 NZD. It belongs on the Accounts · Ingredient Tracker book and is not reused by another application.'
            ]
        );
        IngredientTrackerParty::query()->updateOrCreate(
            ['guest_name' => 'Ingredient Tracker party 3 · Freya Novak Pebbleworks · Pebbleworks'],
            [
                'guest_name' => 'Ingredient Tracker party 3 · Freya Novak Pebbleworks · Pebbleworks',
                'favourite_dish' => 'Auckland Favourite dish 3',
                'cover_count' => 14,
                'house_account' => true,
                'due_on' => '2026-12-14',
                'condition_note' => 'Ingredient Tracker party 3 · Freya Novak Pebbleworks · Pebbleworks is a restaurant row for Pebbleworks in Auckland, New Zealand. The amount on this row is 1847.00 NZD. It belongs on the Accounts · Ingredient Tracker book and is not reused by another application.'
            ]
        );
        IngredientTrackerParty::query()->updateOrCreate(
            ['guest_name' => 'Ingredient Tracker party 4 · Mateo Vogel Pebbleworks · Pebbleworks'],
            [
                'guest_name' => 'Ingredient Tracker party 4 · Mateo Vogel Pebbleworks · Pebbleworks',
                'favourite_dish' => 'Auckland Favourite dish 4',
                'cover_count' => 19,
                'house_account' => false,
                'due_on' => '2026-12-15',
                'condition_note' => 'Ingredient Tracker party 4 · Mateo Vogel Pebbleworks · Pebbleworks is a restaurant row for Pebbleworks in Auckland, New Zealand. The amount on this row is 1871.00 NZD. It belongs on the Accounts · Ingredient Tracker book and is not reused by another application.'
            ]
        );
        IngredientTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Ingredient Tracker cash 1 · Clara Novak Pebbleworks · Pebbleworks'],
            [
                'money_title' => 'Ingredient Tracker cash 1 · Clara Novak Pebbleworks · Pebbleworks',
                'due_on' => '2026-12-12',
                'net_amount' => 1810.00,
                'method_name' => 'cash',
                'reference_code' => 'Auckland Reference 1',
                'money_note' => 'Ingredient Tracker cash 1 · Clara Novak Pebbleworks · Pebbleworks is a restaurant row for Pebbleworks in Auckland, New Zealand. The amount on this row is 1810.00 NZD. It belongs on the Money · Pebbleworks book and is not reused by another application.'
            ]
        );
        IngredientTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Ingredient Tracker cash 2 · Soren Vogel Pebbleworks · Pebbleworks'],
            [
                'money_title' => 'Ingredient Tracker cash 2 · Soren Vogel Pebbleworks · Pebbleworks',
                'due_on' => '2026-12-13',
                'net_amount' => 1834.00,
                'method_name' => 'card',
                'reference_code' => 'Auckland Reference 2',
                'money_note' => 'Ingredient Tracker cash 2 · Soren Vogel Pebbleworks · Pebbleworks is a restaurant row for Pebbleworks in Auckland, New Zealand. The amount on this row is 1834.00 NZD. It belongs on the Money · Pebbleworks book and is not reused by another application.'
            ]
        );
        IngredientTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Ingredient Tracker cash 3 · Petra Novak Pebbleworks · Pebbleworks'],
            [
                'money_title' => 'Ingredient Tracker cash 3 · Petra Novak Pebbleworks · Pebbleworks',
                'due_on' => '2026-12-14',
                'net_amount' => 1858.00,
                'method_name' => 'transfer',
                'reference_code' => 'Auckland Reference 3',
                'money_note' => 'Ingredient Tracker cash 3 · Petra Novak Pebbleworks · Pebbleworks is a restaurant row for Pebbleworks in Auckland, New Zealand. The amount on this row is 1858.00 NZD. It belongs on the Money · Pebbleworks book and is not reused by another application.'
            ]
        );
        IngredientTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Ingredient Tracker cash 4 · Nolan Vogel Pebbleworks · Pebbleworks'],
            [
                'money_title' => 'Ingredient Tracker cash 4 · Nolan Vogel Pebbleworks · Pebbleworks',
                'due_on' => '2026-12-15',
                'net_amount' => 1882.00,
                'method_name' => 'credit',
                'reference_code' => 'Auckland Reference 4',
                'money_note' => 'Ingredient Tracker cash 4 · Nolan Vogel Pebbleworks · Pebbleworks is a restaurant row for Pebbleworks in Auckland, New Zealand. The amount on this row is 1882.00 NZD. It belongs on the Money · Pebbleworks book and is not reused by another application.'
            ]
        );
        IngredientTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Ingredient Tracker crew 1 · Elena Novak Pebbleworks · Pebbleworks'],
            [
                'crew_name' => 'Ingredient Tracker crew 1 · Elena Novak Pebbleworks · Pebbleworks',
                'hourly_rate' => 1821.00,
                'hired_on' => '2026-12-12',
                'active_crew' => true,
                'badge_code' => 'Auckland Badge 1',
                'emergency_name' => 'Elena Novak Pebbleworks'
            ]
        );
        IngredientTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Ingredient Tracker crew 2 · Jonas Vogel Pebbleworks · Pebbleworks'],
            [
                'crew_name' => 'Ingredient Tracker crew 2 · Jonas Vogel Pebbleworks · Pebbleworks',
                'hourly_rate' => 1845.00,
                'hired_on' => '2026-12-13',
                'active_crew' => false,
                'badge_code' => 'Auckland Badge 2',
                'emergency_name' => 'Jonas Vogel Pebbleworks'
            ]
        );
        IngredientTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Ingredient Tracker crew 3 · Ines Novak Pebbleworks · Pebbleworks'],
            [
                'crew_name' => 'Ingredient Tracker crew 3 · Ines Novak Pebbleworks · Pebbleworks',
                'hourly_rate' => 1869.00,
                'hired_on' => '2026-12-14',
                'active_crew' => true,
                'badge_code' => 'Auckland Badge 3',
                'emergency_name' => 'Ines Novak Pebbleworks'
            ]
        );
        IngredientTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Ingredient Tracker crew 4 · Hugo Vogel Pebbleworks · Pebbleworks'],
            [
                'crew_name' => 'Ingredient Tracker crew 4 · Hugo Vogel Pebbleworks · Pebbleworks',
                'hourly_rate' => 1893.00,
                'hired_on' => '2026-12-15',
                'active_crew' => false,
                'badge_code' => 'Auckland Badge 4',
                'emergency_name' => 'Hugo Vogel Pebbleworks'
            ]
        );
        IngredientTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Ingredient Tracker supply 1 · Greta Novak Pebbleworks · Pebbleworks'],
            [
                'supplier_name' => 'Ingredient Tracker supply 1 · Greta Novak Pebbleworks · Pebbleworks',
                'pack_qty' => 4,
                'next_delivery' => '2026-12-12',
                'contract_until' => '2026-12-12',
                'warehouse_name' => 'Greta Novak Pebbleworks',
                'currency_code' => 'Auckland Currency 1'
            ]
        );
        IngredientTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Ingredient Tracker supply 2 · Luca Vogel Pebbleworks · Pebbleworks'],
            [
                'supplier_name' => 'Ingredient Tracker supply 2 · Luca Vogel Pebbleworks · Pebbleworks',
                'pack_qty' => 9,
                'next_delivery' => '2026-12-13',
                'contract_until' => '2026-12-13',
                'warehouse_name' => 'Luca Vogel Pebbleworks',
                'currency_code' => 'Auckland Currency 2'
            ]
        );
        IngredientTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Ingredient Tracker supply 3 · Freya Novak Pebbleworks · Pebbleworks'],
            [
                'supplier_name' => 'Ingredient Tracker supply 3 · Freya Novak Pebbleworks · Pebbleworks',
                'pack_qty' => 14,
                'next_delivery' => '2026-12-14',
                'contract_until' => '2026-12-14',
                'warehouse_name' => 'Freya Novak Pebbleworks',
                'currency_code' => 'Auckland Currency 3'
            ]
        );
        IngredientTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Ingredient Tracker supply 4 · Mateo Vogel Pebbleworks · Pebbleworks'],
            [
                'supplier_name' => 'Ingredient Tracker supply 4 · Mateo Vogel Pebbleworks · Pebbleworks',
                'pack_qty' => 19,
                'next_delivery' => '2026-12-15',
                'contract_until' => '2026-12-15',
                'warehouse_name' => 'Mateo Vogel Pebbleworks',
                'currency_code' => 'Auckland Currency 4'
            ]
        );
        IngredientTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Ingredient Tracker diary 1 · Clara Novak Pebbleworks · Pebbleworks'],
            [
                'entry_title' => 'Ingredient Tracker diary 1 · Clara Novak Pebbleworks · Pebbleworks',
                'owner_name' => 'Clara Novak Pebbleworks',
                'attachment_ref' => 'Auckland File reference 1',
                'cost_impact' => 1843.00,
                'public_flag' => true,
                'next_step' => 'Auckland Next step 1'
            ]
        );
        IngredientTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Ingredient Tracker diary 2 · Soren Vogel Pebbleworks · Pebbleworks'],
            [
                'entry_title' => 'Ingredient Tracker diary 2 · Soren Vogel Pebbleworks · Pebbleworks',
                'owner_name' => 'Soren Vogel Pebbleworks',
                'attachment_ref' => 'Auckland File reference 2',
                'cost_impact' => 1867.00,
                'public_flag' => false,
                'next_step' => 'Auckland Next step 2'
            ]
        );
        IngredientTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Ingredient Tracker diary 3 · Petra Novak Pebbleworks · Pebbleworks'],
            [
                'entry_title' => 'Ingredient Tracker diary 3 · Petra Novak Pebbleworks · Pebbleworks',
                'owner_name' => 'Petra Novak Pebbleworks',
                'attachment_ref' => 'Auckland File reference 3',
                'cost_impact' => 1891.00,
                'public_flag' => true,
                'next_step' => 'Auckland Next step 3'
            ]
        );
        IngredientTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Ingredient Tracker diary 4 · Nolan Vogel Pebbleworks · Pebbleworks'],
            [
                'entry_title' => 'Ingredient Tracker diary 4 · Nolan Vogel Pebbleworks · Pebbleworks',
                'owner_name' => 'Nolan Vogel Pebbleworks',
                'attachment_ref' => 'Auckland File reference 4',
                'cost_impact' => 1915.00,
                'public_flag' => false,
                'next_step' => 'Auckland Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'ingredient-tracker-open'],
            [
                'title' => 'How Pebbleworks opens Ingredient Tracker',
                'excerpt' => 'Ingredient Tracker at Pebbleworks is how a Auckland kitchen opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Pebbleworks in Auckland runs Ingredient Tracker from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'ingredient-tracker-monday'],
            [
                'title' => 'Ingredient Tracker Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Ingredient Tracker, then Money · Pebbleworks, then Diary · Pebbleworks. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
