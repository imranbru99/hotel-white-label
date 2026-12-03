<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\HotelWhiteLabelRecord;
use App\Models\HotelWhiteLabelParty;
use App\Models\HotelWhiteLabelCash;
use App\Models\HotelWhiteLabelCrew;
use App\Models\HotelWhiteLabelSupply;
use App\Models\HotelWhiteLabelDiary;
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
                'name' => 'Lanternmill Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8200000588',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@hotel-white-label.test'],
            [
                'name' => 'Hana Kim Lanternmill',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+82000005881',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@hotel-white-label.test'],
            [
                'name' => 'Kenji Park Lanternmill',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+82000005882',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Lanternmill',
            'legal_name' => 'Lanternmill Hotel White Label',
            'tagline' => 'Hotel White Label in Busan',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'South Korea',
            'city' => 'Busan',
            'currency' => 'KRW',
            'address' => '688 Haeundae Beach Road, Busan, South Korea',
            'timezone' => 'Asia/Seoul',
            'locale' => 'ko_KR',
            'company_phone' => '+8200000588',
            'company_email' => 'hello@hotel-white-label.test',
            'whatsapp' => '8200000588',
            'service_area' => 'Busan, South Korea',
            'tax_name' => 'VAT',
            'tax_rate' => '10',
            'invoice_prefix' => 'LANT-0588',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                HotelWhiteLabelRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel White Label record 1 · Hana Kim Lanternmill · Lanternmill'],
            [
                'folio_no' => 'Hotel White Label record 1 · Hana Kim Lanternmill · Lanternmill',
                'room_code' => 'Busan Room 1',
                'checked_in' => true,
                'quantity_count' => 50,
                'window_end' => '2026-12-22 08:15:00',
                'tax_amount' => 1612.00
            ]
        );
        HotelWhiteLabelRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel White Label record 2 · Kenji Park Lanternmill · Lanternmill'],
            [
                'folio_no' => 'Hotel White Label record 2 · Kenji Park Lanternmill · Lanternmill',
                'room_code' => 'Busan Room 2',
                'checked_in' => false,
                'quantity_count' => 55,
                'window_end' => '2026-12-23 09:15:00',
                'tax_amount' => 1636.00
            ]
        );
        HotelWhiteLabelRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel White Label record 3 · Mei Kim Lanternmill · Lanternmill'],
            [
                'folio_no' => 'Hotel White Label record 3 · Mei Kim Lanternmill · Lanternmill',
                'room_code' => 'Busan Room 3',
                'checked_in' => true,
                'quantity_count' => 60,
                'window_end' => '2026-12-24 10:15:00',
                'tax_amount' => 1660.00
            ]
        );
        HotelWhiteLabelRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel White Label record 4 · Sora Park Lanternmill · Lanternmill'],
            [
                'folio_no' => 'Hotel White Label record 4 · Sora Park Lanternmill · Lanternmill',
                'room_code' => 'Busan Room 4',
                'checked_in' => false,
                'quantity_count' => 65,
                'window_end' => '2026-12-25 11:15:00',
                'tax_amount' => 1684.00
            ]
        );
        HotelWhiteLabelParty::query()->updateOrCreate(
            ['guest_name' => 'Hotel White Label party 1 · Minh Kim Lanternmill · Lanternmill'],
            [
                'guest_name' => 'Hotel White Label party 1 · Minh Kim Lanternmill · Lanternmill',
                'folio_no' => 'Busan Folio 1',
                'nights' => 50,
                'location_name' => 'Minh Kim Lanternmill',
                'balance_due' => 1623.00,
                'external_ref' => 'Busan External reference 1'
            ]
        );
        HotelWhiteLabelParty::query()->updateOrCreate(
            ['guest_name' => 'Hotel White Label party 2 · Aya Park Lanternmill · Lanternmill'],
            [
                'guest_name' => 'Hotel White Label party 2 · Aya Park Lanternmill · Lanternmill',
                'folio_no' => 'Busan Folio 2',
                'nights' => 55,
                'location_name' => 'Aya Park Lanternmill',
                'balance_due' => 1647.00,
                'external_ref' => 'Busan External reference 2'
            ]
        );
        HotelWhiteLabelParty::query()->updateOrCreate(
            ['guest_name' => 'Hotel White Label party 3 · Wei Kim Lanternmill · Lanternmill'],
            [
                'guest_name' => 'Hotel White Label party 3 · Wei Kim Lanternmill · Lanternmill',
                'folio_no' => 'Busan Folio 3',
                'nights' => 60,
                'location_name' => 'Wei Kim Lanternmill',
                'balance_due' => 1671.00,
                'external_ref' => 'Busan External reference 3'
            ]
        );
        HotelWhiteLabelParty::query()->updateOrCreate(
            ['guest_name' => 'Hotel White Label party 4 · Haruto Park Lanternmill · Lanternmill'],
            [
                'guest_name' => 'Hotel White Label party 4 · Haruto Park Lanternmill · Lanternmill',
                'folio_no' => 'Busan Folio 4',
                'nights' => 65,
                'location_name' => 'Haruto Park Lanternmill',
                'balance_due' => 1695.00,
                'external_ref' => 'Busan External reference 4'
            ]
        );
        HotelWhiteLabelCash::query()->updateOrCreate(
            ['money_title' => 'Hotel White Label cash 1 · Linh Kim Lanternmill · Lanternmill'],
            [
                'money_title' => 'Hotel White Label cash 1 · Linh Kim Lanternmill · Lanternmill',
                'net_amount' => 1634.00,
                'tax_amount' => 1634.00,
                'paid_amount' => 1634.00,
                'chase_on' => '2026-12-22',
                'currency_code' => 'Busan Currency 1'
            ]
        );
        HotelWhiteLabelCash::query()->updateOrCreate(
            ['money_title' => 'Hotel White Label cash 2 · Jiwoo Park Lanternmill · Lanternmill'],
            [
                'money_title' => 'Hotel White Label cash 2 · Jiwoo Park Lanternmill · Lanternmill',
                'net_amount' => 1658.00,
                'tax_amount' => 1658.00,
                'paid_amount' => 1658.00,
                'chase_on' => '2026-12-23',
                'currency_code' => 'Busan Currency 2'
            ]
        );
        HotelWhiteLabelCash::query()->updateOrCreate(
            ['money_title' => 'Hotel White Label cash 3 · An Kim Lanternmill · Lanternmill'],
            [
                'money_title' => 'Hotel White Label cash 3 · An Kim Lanternmill · Lanternmill',
                'net_amount' => 1682.00,
                'tax_amount' => 1682.00,
                'paid_amount' => 1682.00,
                'chase_on' => '2026-12-24',
                'currency_code' => 'Busan Currency 3'
            ]
        );
        HotelWhiteLabelCash::query()->updateOrCreate(
            ['money_title' => 'Hotel White Label cash 4 · Riku Park Lanternmill · Lanternmill'],
            [
                'money_title' => 'Hotel White Label cash 4 · Riku Park Lanternmill · Lanternmill',
                'net_amount' => 1706.00,
                'tax_amount' => 1706.00,
                'paid_amount' => 1706.00,
                'chase_on' => '2026-12-25',
                'currency_code' => 'Busan Currency 4'
            ]
        );
        HotelWhiteLabelCrew::query()->updateOrCreate(
            ['crew_name' => 'Hotel White Label crew 1 · Hana Kim Lanternmill · Lanternmill'],
            [
                'crew_name' => 'Hotel White Label crew 1 · Hana Kim Lanternmill · Lanternmill',
                'phone_no' => 'Busan Phone 1',
                'hours_week' => 50,
                'station_name' => 'Hana Kim Lanternmill',
                'skill_name' => 'Hana Kim Lanternmill',
                'language_name' => 'Hana Kim Lanternmill'
            ]
        );
        HotelWhiteLabelCrew::query()->updateOrCreate(
            ['crew_name' => 'Hotel White Label crew 2 · Kenji Park Lanternmill · Lanternmill'],
            [
                'crew_name' => 'Hotel White Label crew 2 · Kenji Park Lanternmill · Lanternmill',
                'phone_no' => 'Busan Phone 2',
                'hours_week' => 55,
                'station_name' => 'Kenji Park Lanternmill',
                'skill_name' => 'Kenji Park Lanternmill',
                'language_name' => 'Kenji Park Lanternmill'
            ]
        );
        HotelWhiteLabelCrew::query()->updateOrCreate(
            ['crew_name' => 'Hotel White Label crew 3 · Mei Kim Lanternmill · Lanternmill'],
            [
                'crew_name' => 'Hotel White Label crew 3 · Mei Kim Lanternmill · Lanternmill',
                'phone_no' => 'Busan Phone 3',
                'hours_week' => 60,
                'station_name' => 'Mei Kim Lanternmill',
                'skill_name' => 'Mei Kim Lanternmill',
                'language_name' => 'Mei Kim Lanternmill'
            ]
        );
        HotelWhiteLabelCrew::query()->updateOrCreate(
            ['crew_name' => 'Hotel White Label crew 4 · Sora Park Lanternmill · Lanternmill'],
            [
                'crew_name' => 'Hotel White Label crew 4 · Sora Park Lanternmill · Lanternmill',
                'phone_no' => 'Busan Phone 4',
                'hours_week' => 65,
                'station_name' => 'Sora Park Lanternmill',
                'skill_name' => 'Sora Park Lanternmill',
                'language_name' => 'Sora Park Lanternmill'
            ]
        );
        HotelWhiteLabelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Hotel White Label supply 1 · Minh Kim Lanternmill · Lanternmill'],
            [
                'supplier_name' => 'Hotel White Label supply 1 · Minh Kim Lanternmill · Lanternmill',
                'last_cost' => 1656.00,
                'contact_name' => 'Minh Kim Lanternmill',
                'contract_until' => '2026-12-22',
                'tax_number' => 'Busan Tax number 1',
                'currency_code' => 'Busan Currency 1'
            ]
        );
        HotelWhiteLabelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Hotel White Label supply 2 · Aya Park Lanternmill · Lanternmill'],
            [
                'supplier_name' => 'Hotel White Label supply 2 · Aya Park Lanternmill · Lanternmill',
                'last_cost' => 1680.00,
                'contact_name' => 'Aya Park Lanternmill',
                'contract_until' => '2026-12-23',
                'tax_number' => 'Busan Tax number 2',
                'currency_code' => 'Busan Currency 2'
            ]
        );
        HotelWhiteLabelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Hotel White Label supply 3 · Wei Kim Lanternmill · Lanternmill'],
            [
                'supplier_name' => 'Hotel White Label supply 3 · Wei Kim Lanternmill · Lanternmill',
                'last_cost' => 1704.00,
                'contact_name' => 'Wei Kim Lanternmill',
                'contract_until' => '2026-12-24',
                'tax_number' => 'Busan Tax number 3',
                'currency_code' => 'Busan Currency 3'
            ]
        );
        HotelWhiteLabelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Hotel White Label supply 4 · Haruto Park Lanternmill · Lanternmill'],
            [
                'supplier_name' => 'Hotel White Label supply 4 · Haruto Park Lanternmill · Lanternmill',
                'last_cost' => 1728.00,
                'contact_name' => 'Haruto Park Lanternmill',
                'contract_until' => '2026-12-25',
                'tax_number' => 'Busan Tax number 4',
                'currency_code' => 'Busan Currency 4'
            ]
        );
        HotelWhiteLabelDiary::query()->updateOrCreate(
            ['entry_title' => 'Hotel White Label diary 1 · Linh Kim Lanternmill · Lanternmill'],
            [
                'entry_title' => 'Hotel White Label diary 1 · Linh Kim Lanternmill · Lanternmill',
                'follow_up_on' => '2026-12-22',
                'entry_body' => 'Hotel White Label diary 1 · Linh Kim Lanternmill · Lanternmill is a hospitality row for Lanternmill in Busan, South Korea. The amount on this row is 1667.00 KRW. It belongs on the Diary · Lanternmill book and is not reused by another application.',
                'severity' => 'info',
                'witness_name' => 'Linh Kim Lanternmill',
                'minutes_spent' => 50
            ]
        );
        HotelWhiteLabelDiary::query()->updateOrCreate(
            ['entry_title' => 'Hotel White Label diary 2 · Jiwoo Park Lanternmill · Lanternmill'],
            [
                'entry_title' => 'Hotel White Label diary 2 · Jiwoo Park Lanternmill · Lanternmill',
                'follow_up_on' => '2026-12-23',
                'entry_body' => 'Hotel White Label diary 2 · Jiwoo Park Lanternmill · Lanternmill is a hospitality row for Lanternmill in Busan, South Korea. The amount on this row is 1691.00 KRW. It belongs on the Diary · Lanternmill book and is not reused by another application.',
                'severity' => 'watch',
                'witness_name' => 'Jiwoo Park Lanternmill',
                'minutes_spent' => 55
            ]
        );
        HotelWhiteLabelDiary::query()->updateOrCreate(
            ['entry_title' => 'Hotel White Label diary 3 · An Kim Lanternmill · Lanternmill'],
            [
                'entry_title' => 'Hotel White Label diary 3 · An Kim Lanternmill · Lanternmill',
                'follow_up_on' => '2026-12-24',
                'entry_body' => 'Hotel White Label diary 3 · An Kim Lanternmill · Lanternmill is a hospitality row for Lanternmill in Busan, South Korea. The amount on this row is 1715.00 KRW. It belongs on the Diary · Lanternmill book and is not reused by another application.',
                'severity' => 'act',
                'witness_name' => 'An Kim Lanternmill',
                'minutes_spent' => 60
            ]
        );
        HotelWhiteLabelDiary::query()->updateOrCreate(
            ['entry_title' => 'Hotel White Label diary 4 · Riku Park Lanternmill · Lanternmill'],
            [
                'entry_title' => 'Hotel White Label diary 4 · Riku Park Lanternmill · Lanternmill',
                'follow_up_on' => '2026-12-25',
                'entry_body' => 'Hotel White Label diary 4 · Riku Park Lanternmill · Lanternmill is a hospitality row for Lanternmill in Busan, South Korea. The amount on this row is 1739.00 KRW. It belongs on the Diary · Lanternmill book and is not reused by another application.',
                'severity' => 'stop',
                'witness_name' => 'Riku Park Lanternmill',
                'minutes_spent' => 65
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'hotel-white-label-open'],
            [
                'title' => 'How Lanternmill opens Hotel White Label',
                'excerpt' => 'Hotel White Label at Lanternmill is how a Busan hotel opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Lanternmill in Busan runs Hotel White Label from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'hotel-white-label-monday'],
            [
                'title' => 'Hotel White Label Monday checklist',
                'category' => 'hospitality',
                'body' => 'Open Hotel White Label, then Money · Lanternmill, then Diary · Lanternmill. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
