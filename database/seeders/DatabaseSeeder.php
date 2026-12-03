<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\TrainingTrackerManufacturingRecord;
use App\Models\TrainingTrackerManufacturingParty;
use App\Models\TrainingTrackerManufacturingCash;
use App\Models\TrainingTrackerManufacturingCrew;
use App\Models\TrainingTrackerManufacturingSupply;
use App\Models\TrainingTrackerManufacturingDiary;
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
                'name' => 'Elmhouse Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8400000181',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@training-tracker-manufacturing.test'],
            [
                'name' => 'Hana Sato Elmhouse',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+84000001811',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@training-tracker-manufacturing.test'],
            [
                'name' => 'Kenji Suzuki Elmhouse',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+84000001812',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Elmhouse',
            'legal_name' => 'Elmhouse Training Tracker Manufacturing',
            'tagline' => 'Training Tracker Manufacturing in Hanoi',
            'brand_color' => '#1e3a8a',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Vietnam',
            'city' => 'Hanoi',
            'currency' => 'VND',
            'address' => '281 Pho Hue, Hanoi, Vietnam',
            'timezone' => 'Asia/Ho_Chi_Minh',
            'locale' => 'vi_VN',
            'company_phone' => '+8400000181',
            'company_email' => 'hello@training-tracker-manufacturing.test',
            'whatsapp' => '8400000181',
            'service_area' => 'Hanoi, Vietnam',
            'tax_name' => 'VAT',
            'tax_rate' => '10',
            'invoice_prefix' => 'ELMH-0181',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                TrainingTrackerManufacturingRecord::query()->updateOrCreate(
            ['work_order_no' => 'Training Tracker Manufacturing record 1 · Hana Sato Elmhouse · Elmhouse'],
            [
                'work_order_no' => 'Training Tracker Manufacturing record 1 · Hana Sato Elmhouse · Elmhouse',
                'batch_code' => 'Hanoi Batch 1',
                'qty_good' => 3,
                'plant_note' => 'Training Tracker Manufacturing record 1 · Hana Sato Elmhouse · Elmhouse is a manufacturing row for Elmhouse in Hanoi, Vietnam. The amount on this row is 3479.00 VND. It belongs on the Training Tracker Manufacturing book and is not reused by another application.',
                'due_on' => '2026-12-20',
                'condition_note' => 'Training Tracker Manufacturing record 1 · Hana Sato Elmhouse · Elmhouse is a manufacturing row for Elmhouse in Hanoi, Vietnam. The amount on this row is 3479.00 VND. It belongs on the Training Tracker Manufacturing book and is not reused by another application.'
            ]
        );
        TrainingTrackerManufacturingRecord::query()->updateOrCreate(
            ['work_order_no' => 'Training Tracker Manufacturing record 2 · Kenji Suzuki Elmhouse · Elmhouse'],
            [
                'work_order_no' => 'Training Tracker Manufacturing record 2 · Kenji Suzuki Elmhouse · Elmhouse',
                'batch_code' => 'Hanoi Batch 2',
                'qty_good' => 8,
                'plant_note' => 'Training Tracker Manufacturing record 2 · Kenji Suzuki Elmhouse · Elmhouse is a manufacturing row for Elmhouse in Hanoi, Vietnam. The amount on this row is 3503.00 VND. It belongs on the Training Tracker Manufacturing book and is not reused by another application.',
                'due_on' => '2026-12-21',
                'condition_note' => 'Training Tracker Manufacturing record 2 · Kenji Suzuki Elmhouse · Elmhouse is a manufacturing row for Elmhouse in Hanoi, Vietnam. The amount on this row is 3503.00 VND. It belongs on the Training Tracker Manufacturing book and is not reused by another application.'
            ]
        );
        TrainingTrackerManufacturingRecord::query()->updateOrCreate(
            ['work_order_no' => 'Training Tracker Manufacturing record 3 · Mei Sato Elmhouse · Elmhouse'],
            [
                'work_order_no' => 'Training Tracker Manufacturing record 3 · Mei Sato Elmhouse · Elmhouse',
                'batch_code' => 'Hanoi Batch 3',
                'qty_good' => 13,
                'plant_note' => 'Training Tracker Manufacturing record 3 · Mei Sato Elmhouse · Elmhouse is a manufacturing row for Elmhouse in Hanoi, Vietnam. The amount on this row is 3527.00 VND. It belongs on the Training Tracker Manufacturing book and is not reused by another application.',
                'due_on' => '2026-12-22',
                'condition_note' => 'Training Tracker Manufacturing record 3 · Mei Sato Elmhouse · Elmhouse is a manufacturing row for Elmhouse in Hanoi, Vietnam. The amount on this row is 3527.00 VND. It belongs on the Training Tracker Manufacturing book and is not reused by another application.'
            ]
        );
        TrainingTrackerManufacturingRecord::query()->updateOrCreate(
            ['work_order_no' => 'Training Tracker Manufacturing record 4 · Sora Suzuki Elmhouse · Elmhouse'],
            [
                'work_order_no' => 'Training Tracker Manufacturing record 4 · Sora Suzuki Elmhouse · Elmhouse',
                'batch_code' => 'Hanoi Batch 4',
                'qty_good' => 18,
                'plant_note' => 'Training Tracker Manufacturing record 4 · Sora Suzuki Elmhouse · Elmhouse is a manufacturing row for Elmhouse in Hanoi, Vietnam. The amount on this row is 3551.00 VND. It belongs on the Training Tracker Manufacturing book and is not reused by another application.',
                'due_on' => '2026-12-23',
                'condition_note' => 'Training Tracker Manufacturing record 4 · Sora Suzuki Elmhouse · Elmhouse is a manufacturing row for Elmhouse in Hanoi, Vietnam. The amount on this row is 3551.00 VND. It belongs on the Training Tracker Manufacturing book and is not reused by another application.'
            ]
        );
        TrainingTrackerManufacturingParty::query()->updateOrCreate(
            ['account_name' => 'Training Tracker Manufacturing party 1 · Minh Sato Elmhouse · Elmhouse'],
            [
                'account_name' => 'Training Tracker Manufacturing party 1 · Minh Sato Elmhouse · Elmhouse',
                'contact_name' => 'Minh Sato Elmhouse',
                'city_name' => 'Minh Sato Elmhouse',
                'reference_code' => 'Hanoi Reference 1',
                'owner_name' => 'Minh Sato Elmhouse',
                'handler_name' => 'Minh Sato Elmhouse'
            ]
        );
        TrainingTrackerManufacturingParty::query()->updateOrCreate(
            ['account_name' => 'Training Tracker Manufacturing party 2 · Aya Suzuki Elmhouse · Elmhouse'],
            [
                'account_name' => 'Training Tracker Manufacturing party 2 · Aya Suzuki Elmhouse · Elmhouse',
                'contact_name' => 'Aya Suzuki Elmhouse',
                'city_name' => 'Aya Suzuki Elmhouse',
                'reference_code' => 'Hanoi Reference 2',
                'owner_name' => 'Aya Suzuki Elmhouse',
                'handler_name' => 'Aya Suzuki Elmhouse'
            ]
        );
        TrainingTrackerManufacturingParty::query()->updateOrCreate(
            ['account_name' => 'Training Tracker Manufacturing party 3 · Wei Sato Elmhouse · Elmhouse'],
            [
                'account_name' => 'Training Tracker Manufacturing party 3 · Wei Sato Elmhouse · Elmhouse',
                'contact_name' => 'Wei Sato Elmhouse',
                'city_name' => 'Wei Sato Elmhouse',
                'reference_code' => 'Hanoi Reference 3',
                'owner_name' => 'Wei Sato Elmhouse',
                'handler_name' => 'Wei Sato Elmhouse'
            ]
        );
        TrainingTrackerManufacturingParty::query()->updateOrCreate(
            ['account_name' => 'Training Tracker Manufacturing party 4 · Haruto Suzuki Elmhouse · Elmhouse'],
            [
                'account_name' => 'Training Tracker Manufacturing party 4 · Haruto Suzuki Elmhouse · Elmhouse',
                'contact_name' => 'Haruto Suzuki Elmhouse',
                'city_name' => 'Haruto Suzuki Elmhouse',
                'reference_code' => 'Hanoi Reference 4',
                'owner_name' => 'Haruto Suzuki Elmhouse',
                'handler_name' => 'Haruto Suzuki Elmhouse'
            ]
        );
        TrainingTrackerManufacturingCash::query()->updateOrCreate(
            ['payer_name' => 'Training Tracker Manufacturing cash 1 · Linh Sato Elmhouse · Elmhouse'],
            [
                'payer_name' => 'Training Tracker Manufacturing cash 1 · Linh Sato Elmhouse · Elmhouse',
                'issued_on' => '2026-12-20',
                'net_amount' => 3501.00,
                'method_name' => 'cash',
                'receipt_sent' => true,
                'currency_code' => 'Hanoi Currency 1'
            ]
        );
        TrainingTrackerManufacturingCash::query()->updateOrCreate(
            ['payer_name' => 'Training Tracker Manufacturing cash 2 · Jiwoo Suzuki Elmhouse · Elmhouse'],
            [
                'payer_name' => 'Training Tracker Manufacturing cash 2 · Jiwoo Suzuki Elmhouse · Elmhouse',
                'issued_on' => '2026-12-21',
                'net_amount' => 3525.00,
                'method_name' => 'card',
                'receipt_sent' => false,
                'currency_code' => 'Hanoi Currency 2'
            ]
        );
        TrainingTrackerManufacturingCash::query()->updateOrCreate(
            ['payer_name' => 'Training Tracker Manufacturing cash 3 · An Sato Elmhouse · Elmhouse'],
            [
                'payer_name' => 'Training Tracker Manufacturing cash 3 · An Sato Elmhouse · Elmhouse',
                'issued_on' => '2026-12-22',
                'net_amount' => 3549.00,
                'method_name' => 'transfer',
                'receipt_sent' => true,
                'currency_code' => 'Hanoi Currency 3'
            ]
        );
        TrainingTrackerManufacturingCash::query()->updateOrCreate(
            ['payer_name' => 'Training Tracker Manufacturing cash 4 · Riku Suzuki Elmhouse · Elmhouse'],
            [
                'payer_name' => 'Training Tracker Manufacturing cash 4 · Riku Suzuki Elmhouse · Elmhouse',
                'issued_on' => '2026-12-23',
                'net_amount' => 3573.00,
                'method_name' => 'credit',
                'receipt_sent' => false,
                'currency_code' => 'Hanoi Currency 4'
            ]
        );
        TrainingTrackerManufacturingCrew::query()->updateOrCreate(
            ['role_title' => 'Training Tracker Manufacturing crew 1 · Hana Sato Elmhouse · Elmhouse'],
            [
                'role_title' => 'Training Tracker Manufacturing crew 1 · Hana Sato Elmhouse · Elmhouse',
                'shift_name' => 'open',
                'hired_on' => '2026-12-20',
                'station_name' => 'Hana Sato Elmhouse',
                'skill_name' => 'Hana Sato Elmhouse',
                'overtime_ok' => true
            ]
        );
        TrainingTrackerManufacturingCrew::query()->updateOrCreate(
            ['role_title' => 'Training Tracker Manufacturing crew 2 · Kenji Suzuki Elmhouse · Elmhouse'],
            [
                'role_title' => 'Training Tracker Manufacturing crew 2 · Kenji Suzuki Elmhouse · Elmhouse',
                'shift_name' => 'mid',
                'hired_on' => '2026-12-21',
                'station_name' => 'Kenji Suzuki Elmhouse',
                'skill_name' => 'Kenji Suzuki Elmhouse',
                'overtime_ok' => false
            ]
        );
        TrainingTrackerManufacturingCrew::query()->updateOrCreate(
            ['role_title' => 'Training Tracker Manufacturing crew 3 · Mei Sato Elmhouse · Elmhouse'],
            [
                'role_title' => 'Training Tracker Manufacturing crew 3 · Mei Sato Elmhouse · Elmhouse',
                'shift_name' => 'close',
                'hired_on' => '2026-12-22',
                'station_name' => 'Mei Sato Elmhouse',
                'skill_name' => 'Mei Sato Elmhouse',
                'overtime_ok' => true
            ]
        );
        TrainingTrackerManufacturingCrew::query()->updateOrCreate(
            ['role_title' => 'Training Tracker Manufacturing crew 4 · Sora Suzuki Elmhouse · Elmhouse'],
            [
                'role_title' => 'Training Tracker Manufacturing crew 4 · Sora Suzuki Elmhouse · Elmhouse',
                'shift_name' => 'night',
                'hired_on' => '2026-12-23',
                'station_name' => 'Sora Suzuki Elmhouse',
                'skill_name' => 'Sora Suzuki Elmhouse',
                'overtime_ok' => false
            ]
        );
        TrainingTrackerManufacturingSupply::query()->updateOrCreate(
            ['item_name' => 'Training Tracker Manufacturing supply 1 · Minh Sato Elmhouse · Elmhouse'],
            [
                'item_name' => 'Training Tracker Manufacturing supply 1 · Minh Sato Elmhouse · Elmhouse',
                'sku_code' => 'Hanoi Supplier SKU 1',
                'next_delivery' => '2026-12-20',
                'quality_ok' => true,
                'warehouse_name' => 'Minh Sato Elmhouse',
                'currency_code' => 'Hanoi Currency 1'
            ]
        );
        TrainingTrackerManufacturingSupply::query()->updateOrCreate(
            ['item_name' => 'Training Tracker Manufacturing supply 2 · Aya Suzuki Elmhouse · Elmhouse'],
            [
                'item_name' => 'Training Tracker Manufacturing supply 2 · Aya Suzuki Elmhouse · Elmhouse',
                'sku_code' => 'Hanoi Supplier SKU 2',
                'next_delivery' => '2026-12-21',
                'quality_ok' => false,
                'warehouse_name' => 'Aya Suzuki Elmhouse',
                'currency_code' => 'Hanoi Currency 2'
            ]
        );
        TrainingTrackerManufacturingSupply::query()->updateOrCreate(
            ['item_name' => 'Training Tracker Manufacturing supply 3 · Wei Sato Elmhouse · Elmhouse'],
            [
                'item_name' => 'Training Tracker Manufacturing supply 3 · Wei Sato Elmhouse · Elmhouse',
                'sku_code' => 'Hanoi Supplier SKU 3',
                'next_delivery' => '2026-12-22',
                'quality_ok' => true,
                'warehouse_name' => 'Wei Sato Elmhouse',
                'currency_code' => 'Hanoi Currency 3'
            ]
        );
        TrainingTrackerManufacturingSupply::query()->updateOrCreate(
            ['item_name' => 'Training Tracker Manufacturing supply 4 · Haruto Suzuki Elmhouse · Elmhouse'],
            [
                'item_name' => 'Training Tracker Manufacturing supply 4 · Haruto Suzuki Elmhouse · Elmhouse',
                'sku_code' => 'Hanoi Supplier SKU 4',
                'next_delivery' => '2026-12-23',
                'quality_ok' => false,
                'warehouse_name' => 'Haruto Suzuki Elmhouse',
                'currency_code' => 'Hanoi Currency 4'
            ]
        );
        TrainingTrackerManufacturingDiary::query()->updateOrCreate(
            ['next_step' => 'Training Tracker Manufacturing diary 1 · Linh Sato Elmhouse · Elmhouse'],
            [
                'next_step' => 'Training Tracker Manufacturing diary 1 · Linh Sato Elmhouse · Elmhouse',
                'diary_note' => 'Training Tracker Manufacturing diary 1 · Linh Sato Elmhouse · Elmhouse is a manufacturing row for Elmhouse in Hanoi, Vietnam. The amount on this row is 3534.00 VND. It belongs on the Diary · Elmhouse book and is not reused by another application.',
                'happened_on' => '2026-12-20',
                'happened_at' => '2026-12-20 08:15:00',
                'minutes_spent' => 3,
                'cost_impact' => 3534.00
            ]
        );
        TrainingTrackerManufacturingDiary::query()->updateOrCreate(
            ['next_step' => 'Training Tracker Manufacturing diary 2 · Jiwoo Suzuki Elmhouse · Elmhouse'],
            [
                'next_step' => 'Training Tracker Manufacturing diary 2 · Jiwoo Suzuki Elmhouse · Elmhouse',
                'diary_note' => 'Training Tracker Manufacturing diary 2 · Jiwoo Suzuki Elmhouse · Elmhouse is a manufacturing row for Elmhouse in Hanoi, Vietnam. The amount on this row is 3558.00 VND. It belongs on the Diary · Elmhouse book and is not reused by another application.',
                'happened_on' => '2026-12-21',
                'happened_at' => '2026-12-21 09:15:00',
                'minutes_spent' => 8,
                'cost_impact' => 3558.00
            ]
        );
        TrainingTrackerManufacturingDiary::query()->updateOrCreate(
            ['next_step' => 'Training Tracker Manufacturing diary 3 · An Sato Elmhouse · Elmhouse'],
            [
                'next_step' => 'Training Tracker Manufacturing diary 3 · An Sato Elmhouse · Elmhouse',
                'diary_note' => 'Training Tracker Manufacturing diary 3 · An Sato Elmhouse · Elmhouse is a manufacturing row for Elmhouse in Hanoi, Vietnam. The amount on this row is 3582.00 VND. It belongs on the Diary · Elmhouse book and is not reused by another application.',
                'happened_on' => '2026-12-22',
                'happened_at' => '2026-12-22 10:15:00',
                'minutes_spent' => 13,
                'cost_impact' => 3582.00
            ]
        );
        TrainingTrackerManufacturingDiary::query()->updateOrCreate(
            ['next_step' => 'Training Tracker Manufacturing diary 4 · Riku Suzuki Elmhouse · Elmhouse'],
            [
                'next_step' => 'Training Tracker Manufacturing diary 4 · Riku Suzuki Elmhouse · Elmhouse',
                'diary_note' => 'Training Tracker Manufacturing diary 4 · Riku Suzuki Elmhouse · Elmhouse is a manufacturing row for Elmhouse in Hanoi, Vietnam. The amount on this row is 3606.00 VND. It belongs on the Diary · Elmhouse book and is not reused by another application.',
                'happened_on' => '2026-12-23',
                'happened_at' => '2026-12-23 11:15:00',
                'minutes_spent' => 18,
                'cost_impact' => 3606.00
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'training-tracker-manufacturing-open'],
            [
                'title' => 'How Elmhouse opens Training Tracker Manufacturing',
                'excerpt' => 'Open Elmhouse when the plant in Hanoi needs Training Tracker Manufacturing handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Elmhouse in Hanoi runs Training Tracker Manufacturing from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'training-tracker-manufacturing-monday'],
            [
                'title' => 'Training Tracker Manufacturing Monday checklist',
                'category' => 'manufacturing',
                'body' => 'Open Training Tracker Manufacturing, then Money · Elmhouse, then Diary · Elmhouse. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
