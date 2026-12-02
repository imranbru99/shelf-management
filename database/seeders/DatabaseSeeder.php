<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ShelfManagementRecord;
use App\Models\ShelfManagementParty;
use App\Models\ShelfManagementCash;
use App\Models\ShelfManagementCrew;
use App\Models\ShelfManagementSupply;
use App\Models\ShelfManagementDiary;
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
                'name' => 'Kindredlane Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+96600000026',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@shelf-management.test'],
            [
                'name' => 'Omar Qureshi Kindredlane',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+966000000261',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@shelf-management.test'],
            [
                'name' => 'Layla Haddad Kindredlane',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+966000000262',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Kindredlane',
            'legal_name' => 'Kindredlane Shelf Management',
            'tagline' => 'Shelf Management in Riyadh',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Saudi Arabia',
            'city' => 'Riyadh',
            'currency' => 'SAR',
            'address' => '126 King Fahd Road, Riyadh, Saudi Arabia',
            'timezone' => 'Asia/Riyadh',
            'locale' => 'ar_SA',
            'company_phone' => '+96600000026',
            'company_email' => 'hello@shelf-management.test',
            'whatsapp' => '96600000026',
            'service_area' => 'Riyadh, Saudi Arabia',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'KIND-0026',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ShelfManagementRecord::query()->updateOrCreate(
            ['counter_name' => 'Shelf Management record 1 · Omar Qureshi · Kindredlane'],
            [
                'counter_name' => 'Shelf Management record 1 · Omar Qureshi · Kindredlane',
                'sku_code' => 'Riyadh SKU 1',
                'aisle_code' => 'Riyadh Aisle 1',
                'shelf_price' => 534.00,
                'channel_name' => 'Omar Qureshi',
                'quantity_count' => 28
            ]
        );
        ShelfManagementRecord::query()->updateOrCreate(
            ['counter_name' => 'Shelf Management record 2 · Layla Haddad · Kindredlane'],
            [
                'counter_name' => 'Shelf Management record 2 · Layla Haddad · Kindredlane',
                'sku_code' => 'Riyadh SKU 2',
                'aisle_code' => 'Riyadh Aisle 2',
                'shelf_price' => 558.00,
                'channel_name' => 'Layla Haddad',
                'quantity_count' => 33
            ]
        );
        ShelfManagementRecord::query()->updateOrCreate(
            ['counter_name' => 'Shelf Management record 3 · Hassan Qureshi · Kindredlane'],
            [
                'counter_name' => 'Shelf Management record 3 · Hassan Qureshi · Kindredlane',
                'sku_code' => 'Riyadh SKU 3',
                'aisle_code' => 'Riyadh Aisle 3',
                'shelf_price' => 582.00,
                'channel_name' => 'Hassan Qureshi',
                'quantity_count' => 38
            ]
        );
        ShelfManagementRecord::query()->updateOrCreate(
            ['counter_name' => 'Shelf Management record 4 · Yara Haddad · Kindredlane'],
            [
                'counter_name' => 'Shelf Management record 4 · Yara Haddad · Kindredlane',
                'sku_code' => 'Riyadh SKU 4',
                'aisle_code' => 'Riyadh Aisle 4',
                'shelf_price' => 606.00,
                'channel_name' => 'Yara Haddad',
                'quantity_count' => 43
            ]
        );
        ShelfManagementParty::query()->updateOrCreate(
            ['shopper_name' => 'Shelf Management party 1 · Karim Qureshi · Kindredlane'],
            [
                'shopper_name' => 'Shelf Management party 1 · Karim Qureshi · Kindredlane',
                'loyalty_code' => 'Riyadh Loyalty code 1',
                'visit_count' => 28,
                'preferred_aisle' => 'Riyadh Preferred aisle 1',
                'shopper_note' => 'Shelf Management party 1 · Karim Qureshi · Kindredlane is a retail row for Kindredlane in Riyadh, Saudi Arabia. The amount on this row is 545.00 SAR. It belongs on the Accounts · Shelf Management book and is not reused by another application.',
                'contact_name' => 'Karim Qureshi'
            ]
        );
        ShelfManagementParty::query()->updateOrCreate(
            ['shopper_name' => 'Shelf Management party 2 · Hiba Haddad · Kindredlane'],
            [
                'shopper_name' => 'Shelf Management party 2 · Hiba Haddad · Kindredlane',
                'loyalty_code' => 'Riyadh Loyalty code 2',
                'visit_count' => 33,
                'preferred_aisle' => 'Riyadh Preferred aisle 2',
                'shopper_note' => 'Shelf Management party 2 · Hiba Haddad · Kindredlane is a retail row for Kindredlane in Riyadh, Saudi Arabia. The amount on this row is 569.00 SAR. It belongs on the Accounts · Shelf Management book and is not reused by another application.',
                'contact_name' => 'Hiba Haddad'
            ]
        );
        ShelfManagementParty::query()->updateOrCreate(
            ['shopper_name' => 'Shelf Management party 3 · Samir Qureshi · Kindredlane'],
            [
                'shopper_name' => 'Shelf Management party 3 · Samir Qureshi · Kindredlane',
                'loyalty_code' => 'Riyadh Loyalty code 3',
                'visit_count' => 38,
                'preferred_aisle' => 'Riyadh Preferred aisle 3',
                'shopper_note' => 'Shelf Management party 3 · Samir Qureshi · Kindredlane is a retail row for Kindredlane in Riyadh, Saudi Arabia. The amount on this row is 593.00 SAR. It belongs on the Accounts · Shelf Management book and is not reused by another application.',
                'contact_name' => 'Samir Qureshi'
            ]
        );
        ShelfManagementParty::query()->updateOrCreate(
            ['shopper_name' => 'Shelf Management party 4 · Dina Haddad · Kindredlane'],
            [
                'shopper_name' => 'Shelf Management party 4 · Dina Haddad · Kindredlane',
                'loyalty_code' => 'Riyadh Loyalty code 4',
                'visit_count' => 43,
                'preferred_aisle' => 'Riyadh Preferred aisle 4',
                'shopper_note' => 'Shelf Management party 4 · Dina Haddad · Kindredlane is a retail row for Kindredlane in Riyadh, Saudi Arabia. The amount on this row is 617.00 SAR. It belongs on the Accounts · Shelf Management book and is not reused by another application.',
                'contact_name' => 'Dina Haddad'
            ]
        );
        ShelfManagementCash::query()->updateOrCreate(
            ['money_title' => 'Shelf Management cash 1 · Rashid Qureshi · Kindredlane'],
            [
                'money_title' => 'Shelf Management cash 1 · Rashid Qureshi · Kindredlane',
                'payer_name' => 'Rashid Qureshi',
                'tax_amount' => 556.00,
                'paid_amount' => 556.00,
                'reference_code' => 'Riyadh Reference 1',
                'receipt_sent' => true
            ]
        );
        ShelfManagementCash::query()->updateOrCreate(
            ['money_title' => 'Shelf Management cash 2 · Salma Haddad · Kindredlane'],
            [
                'money_title' => 'Shelf Management cash 2 · Salma Haddad · Kindredlane',
                'payer_name' => 'Salma Haddad',
                'tax_amount' => 580.00,
                'paid_amount' => 580.00,
                'reference_code' => 'Riyadh Reference 2',
                'receipt_sent' => false
            ]
        );
        ShelfManagementCash::query()->updateOrCreate(
            ['money_title' => 'Shelf Management cash 3 · Farid Qureshi · Kindredlane'],
            [
                'money_title' => 'Shelf Management cash 3 · Farid Qureshi · Kindredlane',
                'payer_name' => 'Farid Qureshi',
                'tax_amount' => 604.00,
                'paid_amount' => 604.00,
                'reference_code' => 'Riyadh Reference 3',
                'receipt_sent' => true
            ]
        );
        ShelfManagementCash::query()->updateOrCreate(
            ['money_title' => 'Shelf Management cash 4 · Amira Haddad · Kindredlane'],
            [
                'money_title' => 'Shelf Management cash 4 · Amira Haddad · Kindredlane',
                'payer_name' => 'Amira Haddad',
                'tax_amount' => 628.00,
                'paid_amount' => 628.00,
                'reference_code' => 'Riyadh Reference 4',
                'receipt_sent' => false
            ]
        );
        ShelfManagementCrew::query()->updateOrCreate(
            ['crew_name' => 'Shelf Management crew 1 · Omar Qureshi Kindredlane · Kindredlane'],
            [
                'crew_name' => 'Shelf Management crew 1 · Omar Qureshi Kindredlane · Kindredlane',
                'role_title' => 'Riyadh Role title 1',
                'hours_week' => 28,
                'active_crew' => true,
                'emergency_name' => 'Omar Qureshi Kindredlane',
                'language_name' => 'Omar Qureshi Kindredlane'
            ]
        );
        ShelfManagementCrew::query()->updateOrCreate(
            ['crew_name' => 'Shelf Management crew 2 · Layla Haddad Kindredlane · Kindredlane'],
            [
                'crew_name' => 'Shelf Management crew 2 · Layla Haddad Kindredlane · Kindredlane',
                'role_title' => 'Riyadh Role title 2',
                'hours_week' => 33,
                'active_crew' => false,
                'emergency_name' => 'Layla Haddad Kindredlane',
                'language_name' => 'Layla Haddad Kindredlane'
            ]
        );
        ShelfManagementCrew::query()->updateOrCreate(
            ['crew_name' => 'Shelf Management crew 3 · Hassan Qureshi Kindredlane · Kindredlane'],
            [
                'crew_name' => 'Shelf Management crew 3 · Hassan Qureshi Kindredlane · Kindredlane',
                'role_title' => 'Riyadh Role title 3',
                'hours_week' => 38,
                'active_crew' => true,
                'emergency_name' => 'Hassan Qureshi Kindredlane',
                'language_name' => 'Hassan Qureshi Kindredlane'
            ]
        );
        ShelfManagementCrew::query()->updateOrCreate(
            ['crew_name' => 'Shelf Management crew 4 · Yara Haddad Kindredlane · Kindredlane'],
            [
                'crew_name' => 'Shelf Management crew 4 · Yara Haddad Kindredlane · Kindredlane',
                'role_title' => 'Riyadh Role title 4',
                'hours_week' => 43,
                'active_crew' => false,
                'emergency_name' => 'Yara Haddad Kindredlane',
                'language_name' => 'Yara Haddad Kindredlane'
            ]
        );
        ShelfManagementSupply::query()->updateOrCreate(
            ['supplier_name' => 'Shelf Management supply 1 · Karim Qureshi Kindredlane · Kindredlane'],
            [
                'supplier_name' => 'Shelf Management supply 1 · Karim Qureshi Kindredlane · Kindredlane',
                'item_name' => 'Karim Qureshi Kindredlane',
                'contact_name' => 'Karim Qureshi Kindredlane',
                'contract_until' => '2026-12-27',
                'quality_ok' => true,
                'currency_code' => 'Riyadh Currency 1'
            ]
        );
        ShelfManagementSupply::query()->updateOrCreate(
            ['supplier_name' => 'Shelf Management supply 2 · Hiba Haddad Kindredlane · Kindredlane'],
            [
                'supplier_name' => 'Shelf Management supply 2 · Hiba Haddad Kindredlane · Kindredlane',
                'item_name' => 'Hiba Haddad Kindredlane',
                'contact_name' => 'Hiba Haddad Kindredlane',
                'contract_until' => '2026-12-01',
                'quality_ok' => false,
                'currency_code' => 'Riyadh Currency 2'
            ]
        );
        ShelfManagementSupply::query()->updateOrCreate(
            ['supplier_name' => 'Shelf Management supply 3 · Samir Qureshi Kindredlane · Kindredlane'],
            [
                'supplier_name' => 'Shelf Management supply 3 · Samir Qureshi Kindredlane · Kindredlane',
                'item_name' => 'Samir Qureshi Kindredlane',
                'contact_name' => 'Samir Qureshi Kindredlane',
                'contract_until' => '2026-12-02',
                'quality_ok' => true,
                'currency_code' => 'Riyadh Currency 3'
            ]
        );
        ShelfManagementSupply::query()->updateOrCreate(
            ['supplier_name' => 'Shelf Management supply 4 · Dina Haddad Kindredlane · Kindredlane'],
            [
                'supplier_name' => 'Shelf Management supply 4 · Dina Haddad Kindredlane · Kindredlane',
                'item_name' => 'Dina Haddad Kindredlane',
                'contact_name' => 'Dina Haddad Kindredlane',
                'contract_until' => '2026-12-03',
                'quality_ok' => false,
                'currency_code' => 'Riyadh Currency 4'
            ]
        );
        ShelfManagementDiary::query()->updateOrCreate(
            ['entry_title' => 'Shelf Management diary 1 · Rashid Qureshi Kindredlane · Kindredlane'],
            [
                'entry_title' => 'Shelf Management diary 1 · Rashid Qureshi Kindredlane · Kindredlane',
                'happened_at' => '2026-12-27 08:15:00',
                'owner_name' => 'Rashid Qureshi Kindredlane',
                'follow_up_on' => '2026-12-27',
                'witness_name' => 'Rashid Qureshi Kindredlane',
                'attachment_ref' => 'Riyadh File reference 1'
            ]
        );
        ShelfManagementDiary::query()->updateOrCreate(
            ['entry_title' => 'Shelf Management diary 2 · Salma Haddad Kindredlane · Kindredlane'],
            [
                'entry_title' => 'Shelf Management diary 2 · Salma Haddad Kindredlane · Kindredlane',
                'happened_at' => '2026-12-01 09:15:00',
                'owner_name' => 'Salma Haddad Kindredlane',
                'follow_up_on' => '2026-12-01',
                'witness_name' => 'Salma Haddad Kindredlane',
                'attachment_ref' => 'Riyadh File reference 2'
            ]
        );
        ShelfManagementDiary::query()->updateOrCreate(
            ['entry_title' => 'Shelf Management diary 3 · Farid Qureshi Kindredlane · Kindredlane'],
            [
                'entry_title' => 'Shelf Management diary 3 · Farid Qureshi Kindredlane · Kindredlane',
                'happened_at' => '2026-12-02 10:15:00',
                'owner_name' => 'Farid Qureshi Kindredlane',
                'follow_up_on' => '2026-12-02',
                'witness_name' => 'Farid Qureshi Kindredlane',
                'attachment_ref' => 'Riyadh File reference 3'
            ]
        );
        ShelfManagementDiary::query()->updateOrCreate(
            ['entry_title' => 'Shelf Management diary 4 · Amira Haddad Kindredlane · Kindredlane'],
            [
                'entry_title' => 'Shelf Management diary 4 · Amira Haddad Kindredlane · Kindredlane',
                'happened_at' => '2026-12-03 11:15:00',
                'owner_name' => 'Amira Haddad Kindredlane',
                'follow_up_on' => '2026-12-03',
                'witness_name' => 'Amira Haddad Kindredlane',
                'attachment_ref' => 'Riyadh File reference 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'shelf-management-open'],
            [
                'title' => 'How Kindredlane opens Shelf Management',
                'excerpt' => 'In Riyadh, Kindredlane runs Shelf Management as the daily book of the shop, from the first quote to the paid invoice.',
                'body' => 'Kindredlane in Riyadh runs Shelf Management from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'shelf-management-monday'],
            [
                'title' => 'Shelf Management Monday checklist',
                'category' => 'retail',
                'body' => 'Open Shelf Management, then Money · Kindredlane, then Diary · Kindredlane. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
