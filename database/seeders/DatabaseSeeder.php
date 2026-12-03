<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\MultiCurrencyPropertyRecord;
use App\Models\MultiCurrencyPropertyParty;
use App\Models\MultiCurrencyPropertyCash;
use App\Models\MultiCurrencyPropertyCrew;
use App\Models\MultiCurrencyPropertySupply;
use App\Models\MultiCurrencyPropertyDiary;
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
                'name' => 'Timbertable Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+23300000446',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@multi-currency-property.test'],
            [
                'name' => 'Amara Mwangi Timbertable',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+233000004461',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@multi-currency-property.test'],
            [
                'name' => 'Chika Okeke Timbertable',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+233000004462',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Timbertable',
            'legal_name' => 'Timbertable Multi Currency Property',
            'tagline' => 'Multi Currency Property in Accra',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Ghana',
            'city' => 'Accra',
            'currency' => 'GHS',
            'address' => '546 Oxford Street, Accra, Ghana',
            'timezone' => 'Africa/Accra',
            'locale' => 'en_GH',
            'company_phone' => '+23300000446',
            'company_email' => 'hello@multi-currency-property.test',
            'whatsapp' => '23300000446',
            'service_area' => 'Accra, Ghana',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'TIMB-0446',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                MultiCurrencyPropertyRecord::query()->updateOrCreate(
            ['property_code' => 'Multi Currency Property record 1 · Amara Mwangi Timbertable · Timbertable'],
            [
                'property_code' => 'Multi Currency Property record 1 · Amara Mwangi Timbertable · Timbertable',
                'address_line' => 'Accra Address 1',
                'available_on' => '2026-12-15',
                'property_note' => 'Multi Currency Property record 1 · Amara Mwangi Timbertable · Timbertable is a real estate row for Timbertable in Accra, Ghana. The amount on this row is 3714.00 GHS. It belongs on the Multi Currency Property book and is not reused by another application.',
                'asking_price' => 3714.00,
                'quantity_count' => 88
            ]
        );
        MultiCurrencyPropertyRecord::query()->updateOrCreate(
            ['property_code' => 'Multi Currency Property record 2 · Chika Okeke Timbertable · Timbertable'],
            [
                'property_code' => 'Multi Currency Property record 2 · Chika Okeke Timbertable · Timbertable',
                'address_line' => 'Accra Address 2',
                'available_on' => '2026-12-16',
                'property_note' => 'Multi Currency Property record 2 · Chika Okeke Timbertable · Timbertable is a real estate row for Timbertable in Accra, Ghana. The amount on this row is 3738.00 GHS. It belongs on the Multi Currency Property book and is not reused by another application.',
                'asking_price' => 3738.00,
                'quantity_count' => 3
            ]
        );
        MultiCurrencyPropertyRecord::query()->updateOrCreate(
            ['property_code' => 'Multi Currency Property record 3 · Kwame Mwangi Timbertable · Timbertable'],
            [
                'property_code' => 'Multi Currency Property record 3 · Kwame Mwangi Timbertable · Timbertable',
                'address_line' => 'Accra Address 3',
                'available_on' => '2026-12-17',
                'property_note' => 'Multi Currency Property record 3 · Kwame Mwangi Timbertable · Timbertable is a real estate row for Timbertable in Accra, Ghana. The amount on this row is 3762.00 GHS. It belongs on the Multi Currency Property book and is not reused by another application.',
                'asking_price' => 3762.00,
                'quantity_count' => 8
            ]
        );
        MultiCurrencyPropertyRecord::query()->updateOrCreate(
            ['property_code' => 'Multi Currency Property record 4 · Amina Okeke Timbertable · Timbertable'],
            [
                'property_code' => 'Multi Currency Property record 4 · Amina Okeke Timbertable · Timbertable',
                'address_line' => 'Accra Address 4',
                'available_on' => '2026-12-18',
                'property_note' => 'Multi Currency Property record 4 · Amina Okeke Timbertable · Timbertable is a real estate row for Timbertable in Accra, Ghana. The amount on this row is 3786.00 GHS. It belongs on the Multi Currency Property book and is not reused by another application.',
                'asking_price' => 3786.00,
                'quantity_count' => 13
            ]
        );
        MultiCurrencyPropertyParty::query()->updateOrCreate(
            ['account_name' => 'Multi Currency Property party 1 · Jelani Mwangi Timbertable · Timbertable'],
            [
                'account_name' => 'Multi Currency Property party 1 · Jelani Mwangi Timbertable · Timbertable',
                'contact_name' => 'Jelani Mwangi Timbertable',
                'credit_ok' => true,
                'account_note' => 'Multi Currency Property party 1 · Jelani Mwangi Timbertable · Timbertable is a real estate row for Timbertable in Accra, Ghana. The amount on this row is 3725.00 GHS. It belongs on the Accounts · Multi Currency Property book and is not reused by another application.',
                'due_on' => '2026-12-15',
                'window_end' => '2026-12-15 08:15:00'
            ]
        );
        MultiCurrencyPropertyParty::query()->updateOrCreate(
            ['account_name' => 'Multi Currency Property party 2 · Zuri Okeke Timbertable · Timbertable'],
            [
                'account_name' => 'Multi Currency Property party 2 · Zuri Okeke Timbertable · Timbertable',
                'contact_name' => 'Zuri Okeke Timbertable',
                'credit_ok' => false,
                'account_note' => 'Multi Currency Property party 2 · Zuri Okeke Timbertable · Timbertable is a real estate row for Timbertable in Accra, Ghana. The amount on this row is 3749.00 GHS. It belongs on the Accounts · Multi Currency Property book and is not reused by another application.',
                'due_on' => '2026-12-16',
                'window_end' => '2026-12-16 09:15:00'
            ]
        );
        MultiCurrencyPropertyParty::query()->updateOrCreate(
            ['account_name' => 'Multi Currency Property party 3 · Kofi Mwangi Timbertable · Timbertable'],
            [
                'account_name' => 'Multi Currency Property party 3 · Kofi Mwangi Timbertable · Timbertable',
                'contact_name' => 'Kofi Mwangi Timbertable',
                'credit_ok' => true,
                'account_note' => 'Multi Currency Property party 3 · Kofi Mwangi Timbertable · Timbertable is a real estate row for Timbertable in Accra, Ghana. The amount on this row is 3773.00 GHS. It belongs on the Accounts · Multi Currency Property book and is not reused by another application.',
                'due_on' => '2026-12-17',
                'window_end' => '2026-12-17 10:15:00'
            ]
        );
        MultiCurrencyPropertyParty::query()->updateOrCreate(
            ['account_name' => 'Multi Currency Property party 4 · Ayo Okeke Timbertable · Timbertable'],
            [
                'account_name' => 'Multi Currency Property party 4 · Ayo Okeke Timbertable · Timbertable',
                'contact_name' => 'Ayo Okeke Timbertable',
                'credit_ok' => false,
                'account_note' => 'Multi Currency Property party 4 · Ayo Okeke Timbertable · Timbertable is a real estate row for Timbertable in Accra, Ghana. The amount on this row is 3797.00 GHS. It belongs on the Accounts · Multi Currency Property book and is not reused by another application.',
                'due_on' => '2026-12-18',
                'window_end' => '2026-12-18 11:15:00'
            ]
        );
        MultiCurrencyPropertyCash::query()->updateOrCreate(
            ['reference_code' => 'Multi Currency Property cash 1 · Imani Mwangi Timbertable · Timbertable'],
            [
                'reference_code' => 'Multi Currency Property cash 1 · Imani Mwangi Timbertable · Timbertable',
                'chase_on' => '2026-12-15',
                'receipt_sent' => true,
                'late_fee' => 3736.00,
                'paid_amount' => 3736.00,
                'method_name' => 'cash'
            ]
        );
        MultiCurrencyPropertyCash::query()->updateOrCreate(
            ['reference_code' => 'Multi Currency Property cash 2 · Thabo Okeke Timbertable · Timbertable'],
            [
                'reference_code' => 'Multi Currency Property cash 2 · Thabo Okeke Timbertable · Timbertable',
                'chase_on' => '2026-12-16',
                'receipt_sent' => false,
                'late_fee' => 3760.00,
                'paid_amount' => 3760.00,
                'method_name' => 'card'
            ]
        );
        MultiCurrencyPropertyCash::query()->updateOrCreate(
            ['reference_code' => 'Multi Currency Property cash 3 · Nia Mwangi Timbertable · Timbertable'],
            [
                'reference_code' => 'Multi Currency Property cash 3 · Nia Mwangi Timbertable · Timbertable',
                'chase_on' => '2026-12-17',
                'receipt_sent' => true,
                'late_fee' => 3784.00,
                'paid_amount' => 3784.00,
                'method_name' => 'transfer'
            ]
        );
        MultiCurrencyPropertyCash::query()->updateOrCreate(
            ['reference_code' => 'Multi Currency Property cash 4 · Sefu Okeke Timbertable · Timbertable'],
            [
                'reference_code' => 'Multi Currency Property cash 4 · Sefu Okeke Timbertable · Timbertable',
                'chase_on' => '2026-12-18',
                'receipt_sent' => false,
                'late_fee' => 3808.00,
                'paid_amount' => 3808.00,
                'method_name' => 'credit'
            ]
        );
        MultiCurrencyPropertyCrew::query()->updateOrCreate(
            ['station_name' => 'Multi Currency Property crew 1 · Amara Mwangi Timbertable · Timbertable'],
            [
                'station_name' => 'Multi Currency Property crew 1 · Amara Mwangi Timbertable · Timbertable',
                'badge_code' => 'Accra Badge 1',
                'crew_note' => 'Multi Currency Property crew 1 · Amara Mwangi Timbertable · Timbertable is a real estate row for Timbertable in Accra, Ghana. The amount on this row is 3747.00 GHS. It belongs on the Crew · Accra book and is not reused by another application.',
                'emergency_name' => 'Amara Mwangi Timbertable',
                'language_name' => 'Amara Mwangi Timbertable',
                'active_crew' => true
            ]
        );
        MultiCurrencyPropertyCrew::query()->updateOrCreate(
            ['station_name' => 'Multi Currency Property crew 2 · Chika Okeke Timbertable · Timbertable'],
            [
                'station_name' => 'Multi Currency Property crew 2 · Chika Okeke Timbertable · Timbertable',
                'badge_code' => 'Accra Badge 2',
                'crew_note' => 'Multi Currency Property crew 2 · Chika Okeke Timbertable · Timbertable is a real estate row for Timbertable in Accra, Ghana. The amount on this row is 3771.00 GHS. It belongs on the Crew · Accra book and is not reused by another application.',
                'emergency_name' => 'Chika Okeke Timbertable',
                'language_name' => 'Chika Okeke Timbertable',
                'active_crew' => false
            ]
        );
        MultiCurrencyPropertyCrew::query()->updateOrCreate(
            ['station_name' => 'Multi Currency Property crew 3 · Kwame Mwangi Timbertable · Timbertable'],
            [
                'station_name' => 'Multi Currency Property crew 3 · Kwame Mwangi Timbertable · Timbertable',
                'badge_code' => 'Accra Badge 3',
                'crew_note' => 'Multi Currency Property crew 3 · Kwame Mwangi Timbertable · Timbertable is a real estate row for Timbertable in Accra, Ghana. The amount on this row is 3795.00 GHS. It belongs on the Crew · Accra book and is not reused by another application.',
                'emergency_name' => 'Kwame Mwangi Timbertable',
                'language_name' => 'Kwame Mwangi Timbertable',
                'active_crew' => true
            ]
        );
        MultiCurrencyPropertyCrew::query()->updateOrCreate(
            ['station_name' => 'Multi Currency Property crew 4 · Amina Okeke Timbertable · Timbertable'],
            [
                'station_name' => 'Multi Currency Property crew 4 · Amina Okeke Timbertable · Timbertable',
                'badge_code' => 'Accra Badge 4',
                'crew_note' => 'Multi Currency Property crew 4 · Amina Okeke Timbertable · Timbertable is a real estate row for Timbertable in Accra, Ghana. The amount on this row is 3819.00 GHS. It belongs on the Crew · Accra book and is not reused by another application.',
                'emergency_name' => 'Amina Okeke Timbertable',
                'language_name' => 'Amina Okeke Timbertable',
                'active_crew' => false
            ]
        );
        MultiCurrencyPropertySupply::query()->updateOrCreate(
            ['supplier_name' => 'Multi Currency Property supply 1 · Jelani Mwangi Timbertable · Timbertable'],
            [
                'supplier_name' => 'Multi Currency Property supply 1 · Jelani Mwangi Timbertable · Timbertable',
                'item_name' => 'Jelani Mwangi Timbertable',
                'sku_code' => 'Accra Supplier SKU 1',
                'last_cost' => 3758.00,
                'next_delivery' => '2026-12-15',
                'warehouse_name' => 'Jelani Mwangi Timbertable'
            ]
        );
        MultiCurrencyPropertySupply::query()->updateOrCreate(
            ['supplier_name' => 'Multi Currency Property supply 2 · Zuri Okeke Timbertable · Timbertable'],
            [
                'supplier_name' => 'Multi Currency Property supply 2 · Zuri Okeke Timbertable · Timbertable',
                'item_name' => 'Zuri Okeke Timbertable',
                'sku_code' => 'Accra Supplier SKU 2',
                'last_cost' => 3782.00,
                'next_delivery' => '2026-12-16',
                'warehouse_name' => 'Zuri Okeke Timbertable'
            ]
        );
        MultiCurrencyPropertySupply::query()->updateOrCreate(
            ['supplier_name' => 'Multi Currency Property supply 3 · Kofi Mwangi Timbertable · Timbertable'],
            [
                'supplier_name' => 'Multi Currency Property supply 3 · Kofi Mwangi Timbertable · Timbertable',
                'item_name' => 'Kofi Mwangi Timbertable',
                'sku_code' => 'Accra Supplier SKU 3',
                'last_cost' => 3806.00,
                'next_delivery' => '2026-12-17',
                'warehouse_name' => 'Kofi Mwangi Timbertable'
            ]
        );
        MultiCurrencyPropertySupply::query()->updateOrCreate(
            ['supplier_name' => 'Multi Currency Property supply 4 · Ayo Okeke Timbertable · Timbertable'],
            [
                'supplier_name' => 'Multi Currency Property supply 4 · Ayo Okeke Timbertable · Timbertable',
                'item_name' => 'Ayo Okeke Timbertable',
                'sku_code' => 'Accra Supplier SKU 4',
                'last_cost' => 3830.00,
                'next_delivery' => '2026-12-18',
                'warehouse_name' => 'Ayo Okeke Timbertable'
            ]
        );
        MultiCurrencyPropertyDiary::query()->updateOrCreate(
            ['entry_title' => 'Multi Currency Property diary 1 · Imani Mwangi Timbertable · Timbertable'],
            [
                'entry_title' => 'Multi Currency Property diary 1 · Imani Mwangi Timbertable · Timbertable',
                'happened_on' => '2026-12-15',
                'happened_at' => '2026-12-15 08:15:00',
                'entry_body' => 'Multi Currency Property diary 1 · Imani Mwangi Timbertable · Timbertable is a real estate row for Timbertable in Accra, Ghana. The amount on this row is 3769.00 GHS. It belongs on the Diary · Timbertable book and is not reused by another application.',
                'witness_name' => 'Imani Mwangi Timbertable',
                'public_flag' => true
            ]
        );
        MultiCurrencyPropertyDiary::query()->updateOrCreate(
            ['entry_title' => 'Multi Currency Property diary 2 · Thabo Okeke Timbertable · Timbertable'],
            [
                'entry_title' => 'Multi Currency Property diary 2 · Thabo Okeke Timbertable · Timbertable',
                'happened_on' => '2026-12-16',
                'happened_at' => '2026-12-16 09:15:00',
                'entry_body' => 'Multi Currency Property diary 2 · Thabo Okeke Timbertable · Timbertable is a real estate row for Timbertable in Accra, Ghana. The amount on this row is 3793.00 GHS. It belongs on the Diary · Timbertable book and is not reused by another application.',
                'witness_name' => 'Thabo Okeke Timbertable',
                'public_flag' => false
            ]
        );
        MultiCurrencyPropertyDiary::query()->updateOrCreate(
            ['entry_title' => 'Multi Currency Property diary 3 · Nia Mwangi Timbertable · Timbertable'],
            [
                'entry_title' => 'Multi Currency Property diary 3 · Nia Mwangi Timbertable · Timbertable',
                'happened_on' => '2026-12-17',
                'happened_at' => '2026-12-17 10:15:00',
                'entry_body' => 'Multi Currency Property diary 3 · Nia Mwangi Timbertable · Timbertable is a real estate row for Timbertable in Accra, Ghana. The amount on this row is 3817.00 GHS. It belongs on the Diary · Timbertable book and is not reused by another application.',
                'witness_name' => 'Nia Mwangi Timbertable',
                'public_flag' => true
            ]
        );
        MultiCurrencyPropertyDiary::query()->updateOrCreate(
            ['entry_title' => 'Multi Currency Property diary 4 · Sefu Okeke Timbertable · Timbertable'],
            [
                'entry_title' => 'Multi Currency Property diary 4 · Sefu Okeke Timbertable · Timbertable',
                'happened_on' => '2026-12-18',
                'happened_at' => '2026-12-18 11:15:00',
                'entry_body' => 'Multi Currency Property diary 4 · Sefu Okeke Timbertable · Timbertable is a real estate row for Timbertable in Accra, Ghana. The amount on this row is 3841.00 GHS. It belongs on the Diary · Timbertable book and is not reused by another application.',
                'witness_name' => 'Sefu Okeke Timbertable',
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'multi-currency-property-open'],
            [
                'title' => 'How Timbertable opens Multi Currency Property',
                'excerpt' => 'Accra is where Timbertable put Multi Currency Property. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Timbertable in Accra runs Multi Currency Property from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'multi-currency-property-monday'],
            [
                'title' => 'Multi Currency Property Monday checklist',
                'category' => 'real estate',
                'body' => 'Open Multi Currency Property, then Money · Timbertable, then Diary · Timbertable. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
