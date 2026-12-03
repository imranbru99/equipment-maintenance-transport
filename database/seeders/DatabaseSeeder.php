<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\EquipmentMaintenanceTransportRecord;
use App\Models\EquipmentMaintenanceTransportParty;
use App\Models\EquipmentMaintenanceTransportCash;
use App\Models\EquipmentMaintenanceTransportCrew;
use App\Models\EquipmentMaintenanceTransportSupply;
use App\Models\EquipmentMaintenanceTransportDiary;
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
                'name' => 'Quarryline Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+2700000493',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@equipment-maintenance-transport.test'],
            [
                'name' => 'Amara Diallo Quarryline',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+27000004931',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@equipment-maintenance-transport.test'],
            [
                'name' => 'Chika Bello Quarryline',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+27000004932',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Quarryline',
            'legal_name' => 'Quarryline Equipment Maintenance Transport',
            'tagline' => 'Equipment Maintenance Transport in Johannesburg',
            'brand_color' => '#1e3a8a',
            'logo_path' => 'brand/logo.svg',
            'country' => 'South Africa',
            'city' => 'Johannesburg',
            'currency' => 'ZAR',
            'address' => '593 Rivonia Road, Johannesburg, South Africa',
            'timezone' => 'Africa/Johannesburg',
            'locale' => 'en_ZA',
            'company_phone' => '+2700000493',
            'company_email' => 'hello@equipment-maintenance-transport.test',
            'whatsapp' => '2700000493',
            'service_area' => 'Johannesburg, South Africa',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'QUAR-0493',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                EquipmentMaintenanceTransportRecord::query()->updateOrCreate(
            ['asset_code' => 'Equipment Maintenance Transport record 1 · Amara Diallo Quarryline · Quarryline'],
            [
                'asset_code' => 'Equipment Maintenance Transport record 1 · Amara Diallo Quarryline · Quarryline',
                'fault_title' => 'Johannesburg Fault 1',
                'downtime_hr' => 45,
                'odometer_km' => 45,
                'tax_amount' => 4607.00,
                'balance_due' => 4607.00
            ]
        );
        EquipmentMaintenanceTransportRecord::query()->updateOrCreate(
            ['asset_code' => 'Equipment Maintenance Transport record 2 · Chika Bello Quarryline · Quarryline'],
            [
                'asset_code' => 'Equipment Maintenance Transport record 2 · Chika Bello Quarryline · Quarryline',
                'fault_title' => 'Johannesburg Fault 2',
                'downtime_hr' => 50,
                'odometer_km' => 50,
                'tax_amount' => 4631.00,
                'balance_due' => 4631.00
            ]
        );
        EquipmentMaintenanceTransportRecord::query()->updateOrCreate(
            ['asset_code' => 'Equipment Maintenance Transport record 3 · Kwame Diallo Quarryline · Quarryline'],
            [
                'asset_code' => 'Equipment Maintenance Transport record 3 · Kwame Diallo Quarryline · Quarryline',
                'fault_title' => 'Johannesburg Fault 3',
                'downtime_hr' => 55,
                'odometer_km' => 55,
                'tax_amount' => 4655.00,
                'balance_due' => 4655.00
            ]
        );
        EquipmentMaintenanceTransportRecord::query()->updateOrCreate(
            ['asset_code' => 'Equipment Maintenance Transport record 4 · Amina Bello Quarryline · Quarryline'],
            [
                'asset_code' => 'Equipment Maintenance Transport record 4 · Amina Bello Quarryline · Quarryline',
                'fault_title' => 'Johannesburg Fault 4',
                'downtime_hr' => 60,
                'odometer_km' => 60,
                'tax_amount' => 4679.00,
                'balance_due' => 4679.00
            ]
        );
        EquipmentMaintenanceTransportParty::query()->updateOrCreate(
            ['account_name' => 'Equipment Maintenance Transport party 1 · Jelani Diallo Quarryline · Quarryline'],
            [
                'account_name' => 'Equipment Maintenance Transport party 1 · Jelani Diallo Quarryline · Quarryline',
                'contact_name' => 'Jelani Diallo Quarryline',
                'credit_ok' => true,
                'priority_band' => 'low',
                'approved_flag' => true,
                'external_ref' => 'Johannesburg External reference 1'
            ]
        );
        EquipmentMaintenanceTransportParty::query()->updateOrCreate(
            ['account_name' => 'Equipment Maintenance Transport party 2 · Zuri Bello Quarryline · Quarryline'],
            [
                'account_name' => 'Equipment Maintenance Transport party 2 · Zuri Bello Quarryline · Quarryline',
                'contact_name' => 'Zuri Bello Quarryline',
                'credit_ok' => false,
                'priority_band' => 'normal',
                'approved_flag' => false,
                'external_ref' => 'Johannesburg External reference 2'
            ]
        );
        EquipmentMaintenanceTransportParty::query()->updateOrCreate(
            ['account_name' => 'Equipment Maintenance Transport party 3 · Kofi Diallo Quarryline · Quarryline'],
            [
                'account_name' => 'Equipment Maintenance Transport party 3 · Kofi Diallo Quarryline · Quarryline',
                'contact_name' => 'Kofi Diallo Quarryline',
                'credit_ok' => true,
                'priority_band' => 'high',
                'approved_flag' => true,
                'external_ref' => 'Johannesburg External reference 3'
            ]
        );
        EquipmentMaintenanceTransportParty::query()->updateOrCreate(
            ['account_name' => 'Equipment Maintenance Transport party 4 · Ayo Bello Quarryline · Quarryline'],
            [
                'account_name' => 'Equipment Maintenance Transport party 4 · Ayo Bello Quarryline · Quarryline',
                'contact_name' => 'Ayo Bello Quarryline',
                'credit_ok' => false,
                'priority_band' => 'urgent',
                'approved_flag' => false,
                'external_ref' => 'Johannesburg External reference 4'
            ]
        );
        EquipmentMaintenanceTransportCash::query()->updateOrCreate(
            ['money_title' => 'Equipment Maintenance Transport cash 1 · Imani Diallo Quarryline · Quarryline'],
            [
                'money_title' => 'Equipment Maintenance Transport cash 1 · Imani Diallo Quarryline · Quarryline',
                'payer_name' => 'Imani Diallo Quarryline',
                'net_amount' => 4629.00,
                'money_state' => 'draft',
                'reference_code' => 'Johannesburg Reference 1',
                'late_fee' => 4629.00
            ]
        );
        EquipmentMaintenanceTransportCash::query()->updateOrCreate(
            ['money_title' => 'Equipment Maintenance Transport cash 2 · Thabo Bello Quarryline · Quarryline'],
            [
                'money_title' => 'Equipment Maintenance Transport cash 2 · Thabo Bello Quarryline · Quarryline',
                'payer_name' => 'Thabo Bello Quarryline',
                'net_amount' => 4653.00,
                'money_state' => 'sent',
                'reference_code' => 'Johannesburg Reference 2',
                'late_fee' => 4653.00
            ]
        );
        EquipmentMaintenanceTransportCash::query()->updateOrCreate(
            ['money_title' => 'Equipment Maintenance Transport cash 3 · Nia Diallo Quarryline · Quarryline'],
            [
                'money_title' => 'Equipment Maintenance Transport cash 3 · Nia Diallo Quarryline · Quarryline',
                'payer_name' => 'Nia Diallo Quarryline',
                'net_amount' => 4677.00,
                'money_state' => 'partial',
                'reference_code' => 'Johannesburg Reference 3',
                'late_fee' => 4677.00
            ]
        );
        EquipmentMaintenanceTransportCash::query()->updateOrCreate(
            ['money_title' => 'Equipment Maintenance Transport cash 4 · Sefu Bello Quarryline · Quarryline'],
            [
                'money_title' => 'Equipment Maintenance Transport cash 4 · Sefu Bello Quarryline · Quarryline',
                'payer_name' => 'Sefu Bello Quarryline',
                'net_amount' => 4701.00,
                'money_state' => 'paid',
                'reference_code' => 'Johannesburg Reference 4',
                'late_fee' => 4701.00
            ]
        );
        EquipmentMaintenanceTransportCrew::query()->updateOrCreate(
            ['crew_name' => 'Equipment Maintenance Transport crew 1 · Amara Diallo Quarryline · Quarryline'],
            [
                'crew_name' => 'Equipment Maintenance Transport crew 1 · Amara Diallo Quarryline · Quarryline',
                'role_title' => 'Johannesburg Role title 1',
                'hired_on' => '2026-12-08',
                'station_name' => 'Amara Diallo Quarryline',
                'overtime_ok' => true,
                'language_name' => 'Amara Diallo Quarryline'
            ]
        );
        EquipmentMaintenanceTransportCrew::query()->updateOrCreate(
            ['crew_name' => 'Equipment Maintenance Transport crew 2 · Chika Bello Quarryline · Quarryline'],
            [
                'crew_name' => 'Equipment Maintenance Transport crew 2 · Chika Bello Quarryline · Quarryline',
                'role_title' => 'Johannesburg Role title 2',
                'hired_on' => '2026-12-09',
                'station_name' => 'Chika Bello Quarryline',
                'overtime_ok' => false,
                'language_name' => 'Chika Bello Quarryline'
            ]
        );
        EquipmentMaintenanceTransportCrew::query()->updateOrCreate(
            ['crew_name' => 'Equipment Maintenance Transport crew 3 · Kwame Diallo Quarryline · Quarryline'],
            [
                'crew_name' => 'Equipment Maintenance Transport crew 3 · Kwame Diallo Quarryline · Quarryline',
                'role_title' => 'Johannesburg Role title 3',
                'hired_on' => '2026-12-10',
                'station_name' => 'Kwame Diallo Quarryline',
                'overtime_ok' => true,
                'language_name' => 'Kwame Diallo Quarryline'
            ]
        );
        EquipmentMaintenanceTransportCrew::query()->updateOrCreate(
            ['crew_name' => 'Equipment Maintenance Transport crew 4 · Amina Bello Quarryline · Quarryline'],
            [
                'crew_name' => 'Equipment Maintenance Transport crew 4 · Amina Bello Quarryline · Quarryline',
                'role_title' => 'Johannesburg Role title 4',
                'hired_on' => '2026-12-11',
                'station_name' => 'Amina Bello Quarryline',
                'overtime_ok' => false,
                'language_name' => 'Amina Bello Quarryline'
            ]
        );
        EquipmentMaintenanceTransportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Equipment Maintenance Transport supply 1 · Jelani Diallo Quarryline · Quarryline'],
            [
                'supplier_name' => 'Equipment Maintenance Transport supply 1 · Jelani Diallo Quarryline · Quarryline',
                'item_name' => 'Jelani Diallo Quarryline',
                'preferred' => true,
                'contact_name' => 'Jelani Diallo Quarryline',
                'min_order' => 45,
                'currency_code' => 'Johannesburg Currency 1'
            ]
        );
        EquipmentMaintenanceTransportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Equipment Maintenance Transport supply 2 · Zuri Bello Quarryline · Quarryline'],
            [
                'supplier_name' => 'Equipment Maintenance Transport supply 2 · Zuri Bello Quarryline · Quarryline',
                'item_name' => 'Zuri Bello Quarryline',
                'preferred' => false,
                'contact_name' => 'Zuri Bello Quarryline',
                'min_order' => 50,
                'currency_code' => 'Johannesburg Currency 2'
            ]
        );
        EquipmentMaintenanceTransportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Equipment Maintenance Transport supply 3 · Kofi Diallo Quarryline · Quarryline'],
            [
                'supplier_name' => 'Equipment Maintenance Transport supply 3 · Kofi Diallo Quarryline · Quarryline',
                'item_name' => 'Kofi Diallo Quarryline',
                'preferred' => true,
                'contact_name' => 'Kofi Diallo Quarryline',
                'min_order' => 55,
                'currency_code' => 'Johannesburg Currency 3'
            ]
        );
        EquipmentMaintenanceTransportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Equipment Maintenance Transport supply 4 · Ayo Bello Quarryline · Quarryline'],
            [
                'supplier_name' => 'Equipment Maintenance Transport supply 4 · Ayo Bello Quarryline · Quarryline',
                'item_name' => 'Ayo Bello Quarryline',
                'preferred' => false,
                'contact_name' => 'Ayo Bello Quarryline',
                'min_order' => 60,
                'currency_code' => 'Johannesburg Currency 4'
            ]
        );
        EquipmentMaintenanceTransportDiary::query()->updateOrCreate(
            ['entry_title' => 'Equipment Maintenance Transport diary 1 · Imani Diallo Quarryline · Quarryline'],
            [
                'entry_title' => 'Equipment Maintenance Transport diary 1 · Imani Diallo Quarryline · Quarryline',
                'happened_at' => '2026-12-08 08:15:00',
                'owner_name' => 'Imani Diallo Quarryline',
                'location_name' => 'Imani Diallo Quarryline',
                'closed_flag' => true,
                'entry_body' => 'Equipment Maintenance Transport diary 1 · Imani Diallo Quarryline · Quarryline is a transport row for Quarryline in Johannesburg, South Africa. The amount on this row is 4662.00 ZAR. It belongs on the Diary · Quarryline book and is not reused by another application.'
            ]
        );
        EquipmentMaintenanceTransportDiary::query()->updateOrCreate(
            ['entry_title' => 'Equipment Maintenance Transport diary 2 · Thabo Bello Quarryline · Quarryline'],
            [
                'entry_title' => 'Equipment Maintenance Transport diary 2 · Thabo Bello Quarryline · Quarryline',
                'happened_at' => '2026-12-09 09:15:00',
                'owner_name' => 'Thabo Bello Quarryline',
                'location_name' => 'Thabo Bello Quarryline',
                'closed_flag' => false,
                'entry_body' => 'Equipment Maintenance Transport diary 2 · Thabo Bello Quarryline · Quarryline is a transport row for Quarryline in Johannesburg, South Africa. The amount on this row is 4686.00 ZAR. It belongs on the Diary · Quarryline book and is not reused by another application.'
            ]
        );
        EquipmentMaintenanceTransportDiary::query()->updateOrCreate(
            ['entry_title' => 'Equipment Maintenance Transport diary 3 · Nia Diallo Quarryline · Quarryline'],
            [
                'entry_title' => 'Equipment Maintenance Transport diary 3 · Nia Diallo Quarryline · Quarryline',
                'happened_at' => '2026-12-10 10:15:00',
                'owner_name' => 'Nia Diallo Quarryline',
                'location_name' => 'Nia Diallo Quarryline',
                'closed_flag' => true,
                'entry_body' => 'Equipment Maintenance Transport diary 3 · Nia Diallo Quarryline · Quarryline is a transport row for Quarryline in Johannesburg, South Africa. The amount on this row is 4710.00 ZAR. It belongs on the Diary · Quarryline book and is not reused by another application.'
            ]
        );
        EquipmentMaintenanceTransportDiary::query()->updateOrCreate(
            ['entry_title' => 'Equipment Maintenance Transport diary 4 · Sefu Bello Quarryline · Quarryline'],
            [
                'entry_title' => 'Equipment Maintenance Transport diary 4 · Sefu Bello Quarryline · Quarryline',
                'happened_at' => '2026-12-11 11:15:00',
                'owner_name' => 'Sefu Bello Quarryline',
                'location_name' => 'Sefu Bello Quarryline',
                'closed_flag' => false,
                'entry_body' => 'Equipment Maintenance Transport diary 4 · Sefu Bello Quarryline · Quarryline is a transport row for Quarryline in Johannesburg, South Africa. The amount on this row is 4734.00 ZAR. It belongs on the Diary · Quarryline book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'equipment-maintenance-transport-open'],
            [
                'title' => 'How Quarryline opens Equipment Maintenance Transport',
                'excerpt' => 'Open Quarryline when the fleet in Johannesburg needs Equipment Maintenance Transport handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Quarryline in Johannesburg runs Equipment Maintenance Transport from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'equipment-maintenance-transport-monday'],
            [
                'title' => 'Equipment Maintenance Transport Monday checklist',
                'category' => 'transport',
                'body' => 'Open Equipment Maintenance Transport, then Money · Quarryline, then Diary · Quarryline. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
