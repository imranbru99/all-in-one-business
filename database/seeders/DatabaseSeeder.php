<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AllInOneBusinessRecord;
use App\Models\AllInOneBusinessParty;
use App\Models\AllInOneBusinessCash;
use App\Models\AllInOneBusinessCrew;
use App\Models\AllInOneBusinessSupply;
use App\Models\AllInOneBusinessDiary;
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
                'name' => 'Silverpoint Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9100000922',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@all-in-one-business.test'],
            [
                'name' => 'Amina Hossain Silverpoint',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+91000009221',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@all-in-one-business.test'],
            [
                'name' => 'Yusuf Sultana Silverpoint',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+91000009222',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Silverpoint',
            'legal_name' => 'Silverpoint All in One Business',
            'tagline' => 'All in One Business in Mumbai',
            'brand_color' => '#0e7490',
            'logo_path' => 'brand/logo.svg',
            'country' => 'India',
            'city' => 'Mumbai',
            'currency' => 'INR',
            'address' => '1022 Linking Road, Mumbai, India',
            'timezone' => 'Asia/Kolkata',
            'locale' => 'en_IN',
            'company_phone' => '+9100000922',
            'company_email' => 'hello@all-in-one-business.test',
            'whatsapp' => '9100000922',
            'service_area' => 'Mumbai, India',
            'tax_name' => 'GST',
            'tax_rate' => '18',
            'invoice_prefix' => 'SILV-0922',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                AllInOneBusinessRecord::query()->updateOrCreate(
            ['job_title' => 'All in One Business record 1 · Amina Hossain Silverpoint · Silverpoint'],
            [
                'job_title' => 'All in One Business record 1 · Amina Hossain Silverpoint · Silverpoint',
                'booked_for' => '2026-12-05 08:15:00',
                'charge_amt' => 3158.00,
                'location_name' => 'Amina Hossain Silverpoint',
                'balance_due' => 3158.00,
                'renewal_on' => '2026-12-05'
            ]
        );
        AllInOneBusinessRecord::query()->updateOrCreate(
            ['job_title' => 'All in One Business record 2 · Yusuf Sultana Silverpoint · Silverpoint'],
            [
                'job_title' => 'All in One Business record 2 · Yusuf Sultana Silverpoint · Silverpoint',
                'booked_for' => '2026-12-06 09:15:00',
                'charge_amt' => 3182.00,
                'location_name' => 'Yusuf Sultana Silverpoint',
                'balance_due' => 3182.00,
                'renewal_on' => '2026-12-06'
            ]
        );
        AllInOneBusinessRecord::query()->updateOrCreate(
            ['job_title' => 'All in One Business record 3 · Noor Hossain Silverpoint · Silverpoint'],
            [
                'job_title' => 'All in One Business record 3 · Noor Hossain Silverpoint · Silverpoint',
                'booked_for' => '2026-12-07 10:15:00',
                'charge_amt' => 3206.00,
                'location_name' => 'Noor Hossain Silverpoint',
                'balance_due' => 3206.00,
                'renewal_on' => '2026-12-07'
            ]
        );
        AllInOneBusinessRecord::query()->updateOrCreate(
            ['job_title' => 'All in One Business record 4 · Farid Sultana Silverpoint · Silverpoint'],
            [
                'job_title' => 'All in One Business record 4 · Farid Sultana Silverpoint · Silverpoint',
                'booked_for' => '2026-12-08 11:15:00',
                'charge_amt' => 3230.00,
                'location_name' => 'Farid Sultana Silverpoint',
                'balance_due' => 3230.00,
                'renewal_on' => '2026-12-08'
            ]
        );
        AllInOneBusinessParty::query()->updateOrCreate(
            ['account_name' => 'All in One Business party 1 · Hana Hossain Silverpoint · Silverpoint'],
            [
                'account_name' => 'All in One Business party 1 · Hana Hossain Silverpoint · Silverpoint',
                'phone_no' => 'Mumbai Phone 1',
                'city_name' => 'Hana Hossain Silverpoint',
                'account_note' => 'All in One Business party 1 · Hana Hossain Silverpoint · Silverpoint is a local business row for Silverpoint in Mumbai, India. The amount on this row is 3169.00 INR. It belongs on the Accounts · All in One Business book and is not reused by another application.',
                'handler_name' => 'Hana Hossain Silverpoint',
                'sequence_no' => 24
            ]
        );
        AllInOneBusinessParty::query()->updateOrCreate(
            ['account_name' => 'All in One Business party 2 · Imran Sultana Silverpoint · Silverpoint'],
            [
                'account_name' => 'All in One Business party 2 · Imran Sultana Silverpoint · Silverpoint',
                'phone_no' => 'Mumbai Phone 2',
                'city_name' => 'Imran Sultana Silverpoint',
                'account_note' => 'All in One Business party 2 · Imran Sultana Silverpoint · Silverpoint is a local business row for Silverpoint in Mumbai, India. The amount on this row is 3193.00 INR. It belongs on the Accounts · All in One Business book and is not reused by another application.',
                'handler_name' => 'Imran Sultana Silverpoint',
                'sequence_no' => 29
            ]
        );
        AllInOneBusinessParty::query()->updateOrCreate(
            ['account_name' => 'All in One Business party 3 · Sadia Hossain Silverpoint · Silverpoint'],
            [
                'account_name' => 'All in One Business party 3 · Sadia Hossain Silverpoint · Silverpoint',
                'phone_no' => 'Mumbai Phone 3',
                'city_name' => 'Sadia Hossain Silverpoint',
                'account_note' => 'All in One Business party 3 · Sadia Hossain Silverpoint · Silverpoint is a local business row for Silverpoint in Mumbai, India. The amount on this row is 3217.00 INR. It belongs on the Accounts · All in One Business book and is not reused by another application.',
                'handler_name' => 'Sadia Hossain Silverpoint',
                'sequence_no' => 34
            ]
        );
        AllInOneBusinessParty::query()->updateOrCreate(
            ['account_name' => 'All in One Business party 4 · Rahim Sultana Silverpoint · Silverpoint'],
            [
                'account_name' => 'All in One Business party 4 · Rahim Sultana Silverpoint · Silverpoint',
                'phone_no' => 'Mumbai Phone 4',
                'city_name' => 'Rahim Sultana Silverpoint',
                'account_note' => 'All in One Business party 4 · Rahim Sultana Silverpoint · Silverpoint is a local business row for Silverpoint in Mumbai, India. The amount on this row is 3241.00 INR. It belongs on the Accounts · All in One Business book and is not reused by another application.',
                'handler_name' => 'Rahim Sultana Silverpoint',
                'sequence_no' => 39
            ]
        );
        AllInOneBusinessCash::query()->updateOrCreate(
            ['reference_code' => 'All in One Business cash 1 · Lamia Hossain Silverpoint · Silverpoint'],
            [
                'reference_code' => 'All in One Business cash 1 · Lamia Hossain Silverpoint · Silverpoint',
                'chase_on' => '2026-12-05',
                'currency_code' => 'Mumbai Currency 1',
                'approved_flag' => true,
                'money_note' => 'All in One Business cash 1 · Lamia Hossain Silverpoint · Silverpoint is a local business row for Silverpoint in Mumbai, India. The amount on this row is 3180.00 INR. It belongs on the Money · Silverpoint book and is not reused by another application.',
                'paid_amount' => 3180.00
            ]
        );
        AllInOneBusinessCash::query()->updateOrCreate(
            ['reference_code' => 'All in One Business cash 2 · Kabir Sultana Silverpoint · Silverpoint'],
            [
                'reference_code' => 'All in One Business cash 2 · Kabir Sultana Silverpoint · Silverpoint',
                'chase_on' => '2026-12-06',
                'currency_code' => 'Mumbai Currency 2',
                'approved_flag' => false,
                'money_note' => 'All in One Business cash 2 · Kabir Sultana Silverpoint · Silverpoint is a local business row for Silverpoint in Mumbai, India. The amount on this row is 3204.00 INR. It belongs on the Money · Silverpoint book and is not reused by another application.',
                'paid_amount' => 3204.00
            ]
        );
        AllInOneBusinessCash::query()->updateOrCreate(
            ['reference_code' => 'All in One Business cash 3 · Nusrat Hossain Silverpoint · Silverpoint'],
            [
                'reference_code' => 'All in One Business cash 3 · Nusrat Hossain Silverpoint · Silverpoint',
                'chase_on' => '2026-12-07',
                'currency_code' => 'Mumbai Currency 3',
                'approved_flag' => true,
                'money_note' => 'All in One Business cash 3 · Nusrat Hossain Silverpoint · Silverpoint is a local business row for Silverpoint in Mumbai, India. The amount on this row is 3228.00 INR. It belongs on the Money · Silverpoint book and is not reused by another application.',
                'paid_amount' => 3228.00
            ]
        );
        AllInOneBusinessCash::query()->updateOrCreate(
            ['reference_code' => 'All in One Business cash 4 · Tariq Sultana Silverpoint · Silverpoint'],
            [
                'reference_code' => 'All in One Business cash 4 · Tariq Sultana Silverpoint · Silverpoint',
                'chase_on' => '2026-12-08',
                'currency_code' => 'Mumbai Currency 4',
                'approved_flag' => false,
                'money_note' => 'All in One Business cash 4 · Tariq Sultana Silverpoint · Silverpoint is a local business row for Silverpoint in Mumbai, India. The amount on this row is 3252.00 INR. It belongs on the Money · Silverpoint book and is not reused by another application.',
                'paid_amount' => 3252.00
            ]
        );
        AllInOneBusinessCrew::query()->updateOrCreate(
            ['crew_name' => 'All in One Business crew 1 · Amina Hossain Silverpoint · Silverpoint'],
            [
                'crew_name' => 'All in One Business crew 1 · Amina Hossain Silverpoint · Silverpoint',
                'role_title' => 'Mumbai Role title 1',
                'shift_name' => 'open',
                'hourly_rate' => 3191.00,
                'active_crew' => true,
                'badge_code' => 'Mumbai Badge 1'
            ]
        );
        AllInOneBusinessCrew::query()->updateOrCreate(
            ['crew_name' => 'All in One Business crew 2 · Yusuf Sultana Silverpoint · Silverpoint'],
            [
                'crew_name' => 'All in One Business crew 2 · Yusuf Sultana Silverpoint · Silverpoint',
                'role_title' => 'Mumbai Role title 2',
                'shift_name' => 'mid',
                'hourly_rate' => 3215.00,
                'active_crew' => false,
                'badge_code' => 'Mumbai Badge 2'
            ]
        );
        AllInOneBusinessCrew::query()->updateOrCreate(
            ['crew_name' => 'All in One Business crew 3 · Noor Hossain Silverpoint · Silverpoint'],
            [
                'crew_name' => 'All in One Business crew 3 · Noor Hossain Silverpoint · Silverpoint',
                'role_title' => 'Mumbai Role title 3',
                'shift_name' => 'close',
                'hourly_rate' => 3239.00,
                'active_crew' => true,
                'badge_code' => 'Mumbai Badge 3'
            ]
        );
        AllInOneBusinessCrew::query()->updateOrCreate(
            ['crew_name' => 'All in One Business crew 4 · Farid Sultana Silverpoint · Silverpoint'],
            [
                'crew_name' => 'All in One Business crew 4 · Farid Sultana Silverpoint · Silverpoint',
                'role_title' => 'Mumbai Role title 4',
                'shift_name' => 'night',
                'hourly_rate' => 3263.00,
                'active_crew' => false,
                'badge_code' => 'Mumbai Badge 4'
            ]
        );
        AllInOneBusinessSupply::query()->updateOrCreate(
            ['supplier_name' => 'All in One Business supply 1 · Hana Hossain Silverpoint · Silverpoint'],
            [
                'supplier_name' => 'All in One Business supply 1 · Hana Hossain Silverpoint · Silverpoint',
                'item_name' => 'Hana Hossain Silverpoint',
                'sku_code' => 'Mumbai Supplier SKU 1',
                'lead_days' => 24,
                'tax_number' => 'Mumbai Tax number 1',
                'currency_code' => 'Mumbai Currency 1'
            ]
        );
        AllInOneBusinessSupply::query()->updateOrCreate(
            ['supplier_name' => 'All in One Business supply 2 · Imran Sultana Silverpoint · Silverpoint'],
            [
                'supplier_name' => 'All in One Business supply 2 · Imran Sultana Silverpoint · Silverpoint',
                'item_name' => 'Imran Sultana Silverpoint',
                'sku_code' => 'Mumbai Supplier SKU 2',
                'lead_days' => 29,
                'tax_number' => 'Mumbai Tax number 2',
                'currency_code' => 'Mumbai Currency 2'
            ]
        );
        AllInOneBusinessSupply::query()->updateOrCreate(
            ['supplier_name' => 'All in One Business supply 3 · Sadia Hossain Silverpoint · Silverpoint'],
            [
                'supplier_name' => 'All in One Business supply 3 · Sadia Hossain Silverpoint · Silverpoint',
                'item_name' => 'Sadia Hossain Silverpoint',
                'sku_code' => 'Mumbai Supplier SKU 3',
                'lead_days' => 34,
                'tax_number' => 'Mumbai Tax number 3',
                'currency_code' => 'Mumbai Currency 3'
            ]
        );
        AllInOneBusinessSupply::query()->updateOrCreate(
            ['supplier_name' => 'All in One Business supply 4 · Rahim Sultana Silverpoint · Silverpoint'],
            [
                'supplier_name' => 'All in One Business supply 4 · Rahim Sultana Silverpoint · Silverpoint',
                'item_name' => 'Rahim Sultana Silverpoint',
                'sku_code' => 'Mumbai Supplier SKU 4',
                'lead_days' => 39,
                'tax_number' => 'Mumbai Tax number 4',
                'currency_code' => 'Mumbai Currency 4'
            ]
        );
        AllInOneBusinessDiary::query()->updateOrCreate(
            ['entry_title' => 'All in One Business diary 1 · Lamia Hossain Silverpoint · Silverpoint'],
            [
                'entry_title' => 'All in One Business diary 1 · Lamia Hossain Silverpoint · Silverpoint',
                'happened_on' => '2026-12-05',
                'owner_name' => 'Lamia Hossain Silverpoint',
                'location_name' => 'Lamia Hossain Silverpoint',
                'closed_flag' => true,
                'entry_body' => 'All in One Business diary 1 · Lamia Hossain Silverpoint · Silverpoint is a local business row for Silverpoint in Mumbai, India. The amount on this row is 3213.00 INR. It belongs on the Diary · Silverpoint book and is not reused by another application.'
            ]
        );
        AllInOneBusinessDiary::query()->updateOrCreate(
            ['entry_title' => 'All in One Business diary 2 · Kabir Sultana Silverpoint · Silverpoint'],
            [
                'entry_title' => 'All in One Business diary 2 · Kabir Sultana Silverpoint · Silverpoint',
                'happened_on' => '2026-12-06',
                'owner_name' => 'Kabir Sultana Silverpoint',
                'location_name' => 'Kabir Sultana Silverpoint',
                'closed_flag' => false,
                'entry_body' => 'All in One Business diary 2 · Kabir Sultana Silverpoint · Silverpoint is a local business row for Silverpoint in Mumbai, India. The amount on this row is 3237.00 INR. It belongs on the Diary · Silverpoint book and is not reused by another application.'
            ]
        );
        AllInOneBusinessDiary::query()->updateOrCreate(
            ['entry_title' => 'All in One Business diary 3 · Nusrat Hossain Silverpoint · Silverpoint'],
            [
                'entry_title' => 'All in One Business diary 3 · Nusrat Hossain Silverpoint · Silverpoint',
                'happened_on' => '2026-12-07',
                'owner_name' => 'Nusrat Hossain Silverpoint',
                'location_name' => 'Nusrat Hossain Silverpoint',
                'closed_flag' => true,
                'entry_body' => 'All in One Business diary 3 · Nusrat Hossain Silverpoint · Silverpoint is a local business row for Silverpoint in Mumbai, India. The amount on this row is 3261.00 INR. It belongs on the Diary · Silverpoint book and is not reused by another application.'
            ]
        );
        AllInOneBusinessDiary::query()->updateOrCreate(
            ['entry_title' => 'All in One Business diary 4 · Tariq Sultana Silverpoint · Silverpoint'],
            [
                'entry_title' => 'All in One Business diary 4 · Tariq Sultana Silverpoint · Silverpoint',
                'happened_on' => '2026-12-08',
                'owner_name' => 'Tariq Sultana Silverpoint',
                'location_name' => 'Tariq Sultana Silverpoint',
                'closed_flag' => false,
                'entry_body' => 'All in One Business diary 4 · Tariq Sultana Silverpoint · Silverpoint is a local business row for Silverpoint in Mumbai, India. The amount on this row is 3285.00 INR. It belongs on the Diary · Silverpoint book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'all-in-one-business-open'],
            [
                'title' => 'How Silverpoint opens All in One Business',
                'excerpt' => 'In Mumbai, Silverpoint runs All in One Business as the daily book of the desk, from the first quote to the paid invoice.',
                'body' => 'Silverpoint in Mumbai runs All in One Business from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'all-in-one-business-monday'],
            [
                'title' => 'All in One Business Monday checklist',
                'category' => 'local business',
                'body' => 'Open All in One Business, then Money · Silverpoint, then Diary · Silverpoint. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
