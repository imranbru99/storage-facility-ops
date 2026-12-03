<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\StorageFacilityOpsRecord;
use App\Models\StorageFacilityOpsParty;
use App\Models\StorageFacilityOpsCash;
use App\Models\StorageFacilityOpsCrew;
use App\Models\StorageFacilityOpsSupply;
use App\Models\StorageFacilityOpsDiary;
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
                'name' => 'Swifthall Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+88000000875',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@storage-facility-ops.test'],
            [
                'name' => 'Amina Akter Swifthall',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+880000008751',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@storage-facility-ops.test'],
            [
                'name' => 'Yusuf Ali Swifthall',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+880000008752',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Swifthall',
            'legal_name' => 'Swifthall Storage Facility',
            'tagline' => 'Storage Facility in Dhaka',
            'brand_color' => '#be123c',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Bangladesh',
            'city' => 'Dhaka',
            'currency' => 'BDT',
            'address' => '975 Gulshan Avenue, Dhaka, Bangladesh',
            'timezone' => 'Asia/Dhaka',
            'locale' => 'bn_BD',
            'company_phone' => '+88000000875',
            'company_email' => 'hello@storage-facility-ops.test',
            'whatsapp' => '88000000875',
            'service_area' => 'Dhaka, Bangladesh',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'SWIF-0875',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                StorageFacilityOpsRecord::query()->updateOrCreate(
            ['job_title' => 'Storage Facility record 1 · Amina Akter Swifthall · Swifthall'],
            [
                'job_title' => 'Storage Facility record 1 · Amina Akter Swifthall · Swifthall',
                'booked_for' => '2026-12-12 08:15:00',
                'charge_amt' => 2265.00,
                'desk_note' => 'Storage Facility record 1 · Amina Akter Swifthall · Swifthall is a local business row for Swifthall in Dhaka, Bangladesh. The amount on this row is 2265.00 BDT. It belongs on the Storage Facility book and is not reused by another application.',
                'opened_on' => '2026-12-12',
                'location_name' => 'Amina Akter Swifthall'
            ]
        );
        StorageFacilityOpsRecord::query()->updateOrCreate(
            ['job_title' => 'Storage Facility record 2 · Yusuf Ali Swifthall · Swifthall'],
            [
                'job_title' => 'Storage Facility record 2 · Yusuf Ali Swifthall · Swifthall',
                'booked_for' => '2026-12-13 09:15:00',
                'charge_amt' => 2289.00,
                'desk_note' => 'Storage Facility record 2 · Yusuf Ali Swifthall · Swifthall is a local business row for Swifthall in Dhaka, Bangladesh. The amount on this row is 2289.00 BDT. It belongs on the Storage Facility book and is not reused by another application.',
                'opened_on' => '2026-12-13',
                'location_name' => 'Yusuf Ali Swifthall'
            ]
        );
        StorageFacilityOpsRecord::query()->updateOrCreate(
            ['job_title' => 'Storage Facility record 3 · Noor Akter Swifthall · Swifthall'],
            [
                'job_title' => 'Storage Facility record 3 · Noor Akter Swifthall · Swifthall',
                'booked_for' => '2026-12-14 10:15:00',
                'charge_amt' => 2313.00,
                'desk_note' => 'Storage Facility record 3 · Noor Akter Swifthall · Swifthall is a local business row for Swifthall in Dhaka, Bangladesh. The amount on this row is 2313.00 BDT. It belongs on the Storage Facility book and is not reused by another application.',
                'opened_on' => '2026-12-14',
                'location_name' => 'Noor Akter Swifthall'
            ]
        );
        StorageFacilityOpsRecord::query()->updateOrCreate(
            ['job_title' => 'Storage Facility record 4 · Farid Ali Swifthall · Swifthall'],
            [
                'job_title' => 'Storage Facility record 4 · Farid Ali Swifthall · Swifthall',
                'booked_for' => '2026-12-15 11:15:00',
                'charge_amt' => 2337.00,
                'desk_note' => 'Storage Facility record 4 · Farid Ali Swifthall · Swifthall is a local business row for Swifthall in Dhaka, Bangladesh. The amount on this row is 2337.00 BDT. It belongs on the Storage Facility book and is not reused by another application.',
                'opened_on' => '2026-12-15',
                'location_name' => 'Farid Ali Swifthall'
            ]
        );
        StorageFacilityOpsParty::query()->updateOrCreate(
            ['account_name' => 'Storage Facility party 1 · Hana Akter Swifthall · Swifthall'],
            [
                'account_name' => 'Storage Facility party 1 · Hana Akter Swifthall · Swifthall',
                'phone_no' => 'Dhaka Phone 1',
                'city_name' => 'Hana Akter Swifthall',
                'open_balance' => 2276.00,
                'credit_ok' => true,
                'condition_note' => 'Storage Facility party 1 · Hana Akter Swifthall · Swifthall is a local business row for Swifthall in Dhaka, Bangladesh. The amount on this row is 2276.00 BDT. It belongs on the Accounts · Storage Facility book and is not reused by another application.'
            ]
        );
        StorageFacilityOpsParty::query()->updateOrCreate(
            ['account_name' => 'Storage Facility party 2 · Imran Ali Swifthall · Swifthall'],
            [
                'account_name' => 'Storage Facility party 2 · Imran Ali Swifthall · Swifthall',
                'phone_no' => 'Dhaka Phone 2',
                'city_name' => 'Imran Ali Swifthall',
                'open_balance' => 2300.00,
                'credit_ok' => false,
                'condition_note' => 'Storage Facility party 2 · Imran Ali Swifthall · Swifthall is a local business row for Swifthall in Dhaka, Bangladesh. The amount on this row is 2300.00 BDT. It belongs on the Accounts · Storage Facility book and is not reused by another application.'
            ]
        );
        StorageFacilityOpsParty::query()->updateOrCreate(
            ['account_name' => 'Storage Facility party 3 · Sadia Akter Swifthall · Swifthall'],
            [
                'account_name' => 'Storage Facility party 3 · Sadia Akter Swifthall · Swifthall',
                'phone_no' => 'Dhaka Phone 3',
                'city_name' => 'Sadia Akter Swifthall',
                'open_balance' => 2324.00,
                'credit_ok' => true,
                'condition_note' => 'Storage Facility party 3 · Sadia Akter Swifthall · Swifthall is a local business row for Swifthall in Dhaka, Bangladesh. The amount on this row is 2324.00 BDT. It belongs on the Accounts · Storage Facility book and is not reused by another application.'
            ]
        );
        StorageFacilityOpsParty::query()->updateOrCreate(
            ['account_name' => 'Storage Facility party 4 · Rahim Ali Swifthall · Swifthall'],
            [
                'account_name' => 'Storage Facility party 4 · Rahim Ali Swifthall · Swifthall',
                'phone_no' => 'Dhaka Phone 4',
                'city_name' => 'Rahim Ali Swifthall',
                'open_balance' => 2348.00,
                'credit_ok' => false,
                'condition_note' => 'Storage Facility party 4 · Rahim Ali Swifthall · Swifthall is a local business row for Swifthall in Dhaka, Bangladesh. The amount on this row is 2348.00 BDT. It belongs on the Accounts · Storage Facility book and is not reused by another application.'
            ]
        );
        StorageFacilityOpsCash::query()->updateOrCreate(
            ['reference_code' => 'Storage Facility cash 1 · Lamia Akter Swifthall · Swifthall'],
            [
                'reference_code' => 'Storage Facility cash 1 · Lamia Akter Swifthall · Swifthall',
                'chase_on' => '2026-12-12',
                'net_amount' => 2287.00,
                'tax_amount' => 2287.00,
                'paid_amount' => 2287.00,
                'money_state' => 'draft'
            ]
        );
        StorageFacilityOpsCash::query()->updateOrCreate(
            ['reference_code' => 'Storage Facility cash 2 · Kabir Ali Swifthall · Swifthall'],
            [
                'reference_code' => 'Storage Facility cash 2 · Kabir Ali Swifthall · Swifthall',
                'chase_on' => '2026-12-13',
                'net_amount' => 2311.00,
                'tax_amount' => 2311.00,
                'paid_amount' => 2311.00,
                'money_state' => 'sent'
            ]
        );
        StorageFacilityOpsCash::query()->updateOrCreate(
            ['reference_code' => 'Storage Facility cash 3 · Nusrat Akter Swifthall · Swifthall'],
            [
                'reference_code' => 'Storage Facility cash 3 · Nusrat Akter Swifthall · Swifthall',
                'chase_on' => '2026-12-14',
                'net_amount' => 2335.00,
                'tax_amount' => 2335.00,
                'paid_amount' => 2335.00,
                'money_state' => 'partial'
            ]
        );
        StorageFacilityOpsCash::query()->updateOrCreate(
            ['reference_code' => 'Storage Facility cash 4 · Tariq Ali Swifthall · Swifthall'],
            [
                'reference_code' => 'Storage Facility cash 4 · Tariq Ali Swifthall · Swifthall',
                'chase_on' => '2026-12-15',
                'net_amount' => 2359.00,
                'tax_amount' => 2359.00,
                'paid_amount' => 2359.00,
                'money_state' => 'paid'
            ]
        );
        StorageFacilityOpsCrew::query()->updateOrCreate(
            ['phone_no' => 'Storage Facility crew 1 · Amina Akter Swifthall · Swifthall'],
            [
                'phone_no' => 'Storage Facility crew 1 · Amina Akter Swifthall · Swifthall',
                'hired_on' => '2026-12-12',
                'station_name' => 'Amina Akter Swifthall',
                'review_on' => '2026-12-12',
                'badge_code' => 'Dhaka Badge 1',
                'crew_note' => 'Storage Facility crew 1 · Amina Akter Swifthall · Swifthall is a local business row for Swifthall in Dhaka, Bangladesh. The amount on this row is 2298.00 BDT. It belongs on the Crew · Dhaka book and is not reused by another application.'
            ]
        );
        StorageFacilityOpsCrew::query()->updateOrCreate(
            ['phone_no' => 'Storage Facility crew 2 · Yusuf Ali Swifthall · Swifthall'],
            [
                'phone_no' => 'Storage Facility crew 2 · Yusuf Ali Swifthall · Swifthall',
                'hired_on' => '2026-12-13',
                'station_name' => 'Yusuf Ali Swifthall',
                'review_on' => '2026-12-13',
                'badge_code' => 'Dhaka Badge 2',
                'crew_note' => 'Storage Facility crew 2 · Yusuf Ali Swifthall · Swifthall is a local business row for Swifthall in Dhaka, Bangladesh. The amount on this row is 2322.00 BDT. It belongs on the Crew · Dhaka book and is not reused by another application.'
            ]
        );
        StorageFacilityOpsCrew::query()->updateOrCreate(
            ['phone_no' => 'Storage Facility crew 3 · Noor Akter Swifthall · Swifthall'],
            [
                'phone_no' => 'Storage Facility crew 3 · Noor Akter Swifthall · Swifthall',
                'hired_on' => '2026-12-14',
                'station_name' => 'Noor Akter Swifthall',
                'review_on' => '2026-12-14',
                'badge_code' => 'Dhaka Badge 3',
                'crew_note' => 'Storage Facility crew 3 · Noor Akter Swifthall · Swifthall is a local business row for Swifthall in Dhaka, Bangladesh. The amount on this row is 2346.00 BDT. It belongs on the Crew · Dhaka book and is not reused by another application.'
            ]
        );
        StorageFacilityOpsCrew::query()->updateOrCreate(
            ['phone_no' => 'Storage Facility crew 4 · Farid Ali Swifthall · Swifthall'],
            [
                'phone_no' => 'Storage Facility crew 4 · Farid Ali Swifthall · Swifthall',
                'hired_on' => '2026-12-15',
                'station_name' => 'Farid Ali Swifthall',
                'review_on' => '2026-12-15',
                'badge_code' => 'Dhaka Badge 4',
                'crew_note' => 'Storage Facility crew 4 · Farid Ali Swifthall · Swifthall is a local business row for Swifthall in Dhaka, Bangladesh. The amount on this row is 2370.00 BDT. It belongs on the Crew · Dhaka book and is not reused by another application.'
            ]
        );
        StorageFacilityOpsSupply::query()->updateOrCreate(
            ['contact_name' => 'Storage Facility supply 1 · Hana Akter Swifthall · Swifthall'],
            [
                'contact_name' => 'Storage Facility supply 1 · Hana Akter Swifthall · Swifthall',
                'contract_until' => '2026-12-12',
                'tax_number' => 'Dhaka Tax number 1',
                'currency_code' => 'Dhaka Currency 1',
                'last_cost' => 2309.00,
                'next_delivery' => '2026-12-12'
            ]
        );
        StorageFacilityOpsSupply::query()->updateOrCreate(
            ['contact_name' => 'Storage Facility supply 2 · Imran Ali Swifthall · Swifthall'],
            [
                'contact_name' => 'Storage Facility supply 2 · Imran Ali Swifthall · Swifthall',
                'contract_until' => '2026-12-13',
                'tax_number' => 'Dhaka Tax number 2',
                'currency_code' => 'Dhaka Currency 2',
                'last_cost' => 2333.00,
                'next_delivery' => '2026-12-13'
            ]
        );
        StorageFacilityOpsSupply::query()->updateOrCreate(
            ['contact_name' => 'Storage Facility supply 3 · Sadia Akter Swifthall · Swifthall'],
            [
                'contact_name' => 'Storage Facility supply 3 · Sadia Akter Swifthall · Swifthall',
                'contract_until' => '2026-12-14',
                'tax_number' => 'Dhaka Tax number 3',
                'currency_code' => 'Dhaka Currency 3',
                'last_cost' => 2357.00,
                'next_delivery' => '2026-12-14'
            ]
        );
        StorageFacilityOpsSupply::query()->updateOrCreate(
            ['contact_name' => 'Storage Facility supply 4 · Rahim Ali Swifthall · Swifthall'],
            [
                'contact_name' => 'Storage Facility supply 4 · Rahim Ali Swifthall · Swifthall',
                'contract_until' => '2026-12-15',
                'tax_number' => 'Dhaka Tax number 4',
                'currency_code' => 'Dhaka Currency 4',
                'last_cost' => 2381.00,
                'next_delivery' => '2026-12-15'
            ]
        );
        StorageFacilityOpsDiary::query()->updateOrCreate(
            ['location_name' => 'Storage Facility diary 1 · Lamia Akter Swifthall · Swifthall'],
            [
                'location_name' => 'Storage Facility diary 1 · Lamia Akter Swifthall · Swifthall',
                'severity' => 'info',
                'witness_name' => 'Lamia Akter Swifthall',
                'minutes_spent' => 67,
                'next_step' => 'Dhaka Next step 1',
                'diary_note' => 'Storage Facility diary 1 · Lamia Akter Swifthall · Swifthall is a local business row for Swifthall in Dhaka, Bangladesh. The amount on this row is 2320.00 BDT. It belongs on the Diary · Swifthall book and is not reused by another application.'
            ]
        );
        StorageFacilityOpsDiary::query()->updateOrCreate(
            ['location_name' => 'Storage Facility diary 2 · Kabir Ali Swifthall · Swifthall'],
            [
                'location_name' => 'Storage Facility diary 2 · Kabir Ali Swifthall · Swifthall',
                'severity' => 'watch',
                'witness_name' => 'Kabir Ali Swifthall',
                'minutes_spent' => 72,
                'next_step' => 'Dhaka Next step 2',
                'diary_note' => 'Storage Facility diary 2 · Kabir Ali Swifthall · Swifthall is a local business row for Swifthall in Dhaka, Bangladesh. The amount on this row is 2344.00 BDT. It belongs on the Diary · Swifthall book and is not reused by another application.'
            ]
        );
        StorageFacilityOpsDiary::query()->updateOrCreate(
            ['location_name' => 'Storage Facility diary 3 · Nusrat Akter Swifthall · Swifthall'],
            [
                'location_name' => 'Storage Facility diary 3 · Nusrat Akter Swifthall · Swifthall',
                'severity' => 'act',
                'witness_name' => 'Nusrat Akter Swifthall',
                'minutes_spent' => 77,
                'next_step' => 'Dhaka Next step 3',
                'diary_note' => 'Storage Facility diary 3 · Nusrat Akter Swifthall · Swifthall is a local business row for Swifthall in Dhaka, Bangladesh. The amount on this row is 2368.00 BDT. It belongs on the Diary · Swifthall book and is not reused by another application.'
            ]
        );
        StorageFacilityOpsDiary::query()->updateOrCreate(
            ['location_name' => 'Storage Facility diary 4 · Tariq Ali Swifthall · Swifthall'],
            [
                'location_name' => 'Storage Facility diary 4 · Tariq Ali Swifthall · Swifthall',
                'severity' => 'stop',
                'witness_name' => 'Tariq Ali Swifthall',
                'minutes_spent' => 82,
                'next_step' => 'Dhaka Next step 4',
                'diary_note' => 'Storage Facility diary 4 · Tariq Ali Swifthall · Swifthall is a local business row for Swifthall in Dhaka, Bangladesh. The amount on this row is 2392.00 BDT. It belongs on the Diary · Swifthall book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'storage-facility-ops-open'],
            [
                'title' => 'How Swifthall opens Storage Facility',
                'excerpt' => 'Swifthall keeps Storage Facility on one screen so a local business team in Dhaka can see jobs, stock, and cash together.',
                'body' => 'Swifthall in Dhaka runs Storage Facility from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'storage-facility-ops-monday'],
            [
                'title' => 'Storage Facility Monday checklist',
                'category' => 'local business',
                'body' => 'Open Storage Facility, then Money · Swifthall, then Diary · Swifthall. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
