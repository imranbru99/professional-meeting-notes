<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ProfessionalMeetingNotesRecord;
use App\Models\ProfessionalMeetingNotesParty;
use App\Models\ProfessionalMeetingNotesCash;
use App\Models\ProfessionalMeetingNotesCrew;
use App\Models\ProfessionalMeetingNotesSupply;
use App\Models\ProfessionalMeetingNotesDiary;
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
                'name' => 'Crownfield Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8100000679',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@professional-meeting-notes.test'],
            [
                'name' => 'Hana Wong Crownfield',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+81000006791',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@professional-meeting-notes.test'],
            [
                'name' => 'Kenji Chen Crownfield',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+81000006792',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Crownfield',
            'legal_name' => 'Crownfield Professional Meeting Notes',
            'tagline' => 'Professional Meeting Notes in Osaka',
            'brand_color' => '#b45309',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Japan',
            'city' => 'Osaka',
            'currency' => 'JPY',
            'address' => '779 Midosuji, Osaka, Japan',
            'timezone' => 'Asia/Tokyo',
            'locale' => 'ja_JP',
            'company_phone' => '+8100000679',
            'company_email' => 'hello@professional-meeting-notes.test',
            'whatsapp' => '8100000679',
            'service_area' => 'Osaka, Japan',
            'tax_name' => 'Consumption tax',
            'tax_rate' => '10',
            'invoice_prefix' => 'CROW-0679',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ProfessionalMeetingNotesRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Meeting Notes record 1 · Hana Wong Crownfield · Crownfield'],
            [
                'matter_code' => 'Professional Meeting Notes record 1 · Hana Wong Crownfield · Crownfield',
                'opened_on' => '2026-12-05',
                'hours_logged' => 3341.00,
                'owner_name' => 'Hana Wong Crownfield',
                'location_name' => 'Hana Wong Crownfield',
                'source_name' => 'Hana Wong Crownfield'
            ]
        );
        ProfessionalMeetingNotesRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Meeting Notes record 2 · Kenji Chen Crownfield · Crownfield'],
            [
                'matter_code' => 'Professional Meeting Notes record 2 · Kenji Chen Crownfield · Crownfield',
                'opened_on' => '2026-12-06',
                'hours_logged' => 3365.00,
                'owner_name' => 'Kenji Chen Crownfield',
                'location_name' => 'Kenji Chen Crownfield',
                'source_name' => 'Kenji Chen Crownfield'
            ]
        );
        ProfessionalMeetingNotesRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Meeting Notes record 3 · Mei Wong Crownfield · Crownfield'],
            [
                'matter_code' => 'Professional Meeting Notes record 3 · Mei Wong Crownfield · Crownfield',
                'opened_on' => '2026-12-07',
                'hours_logged' => 3389.00,
                'owner_name' => 'Mei Wong Crownfield',
                'location_name' => 'Mei Wong Crownfield',
                'source_name' => 'Mei Wong Crownfield'
            ]
        );
        ProfessionalMeetingNotesRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Meeting Notes record 4 · Sora Chen Crownfield · Crownfield'],
            [
                'matter_code' => 'Professional Meeting Notes record 4 · Sora Chen Crownfield · Crownfield',
                'opened_on' => '2026-12-08',
                'hours_logged' => 3413.00,
                'owner_name' => 'Sora Chen Crownfield',
                'location_name' => 'Sora Chen Crownfield',
                'source_name' => 'Sora Chen Crownfield'
            ]
        );
        ProfessionalMeetingNotesParty::query()->updateOrCreate(
            ['account_name' => 'Professional Meeting Notes party 1 · Minh Wong Crownfield · Crownfield'],
            [
                'account_name' => 'Professional Meeting Notes party 1 · Minh Wong Crownfield · Crownfield',
                'contact_name' => 'Minh Wong Crownfield',
                'owner_name' => 'Minh Wong Crownfield',
                'quantity_count' => 51,
                'approved_flag' => true,
                'renewal_on' => '2026-12-05'
            ]
        );
        ProfessionalMeetingNotesParty::query()->updateOrCreate(
            ['account_name' => 'Professional Meeting Notes party 2 · Aya Chen Crownfield · Crownfield'],
            [
                'account_name' => 'Professional Meeting Notes party 2 · Aya Chen Crownfield · Crownfield',
                'contact_name' => 'Aya Chen Crownfield',
                'owner_name' => 'Aya Chen Crownfield',
                'quantity_count' => 56,
                'approved_flag' => false,
                'renewal_on' => '2026-12-06'
            ]
        );
        ProfessionalMeetingNotesParty::query()->updateOrCreate(
            ['account_name' => 'Professional Meeting Notes party 3 · Wei Wong Crownfield · Crownfield'],
            [
                'account_name' => 'Professional Meeting Notes party 3 · Wei Wong Crownfield · Crownfield',
                'contact_name' => 'Wei Wong Crownfield',
                'owner_name' => 'Wei Wong Crownfield',
                'quantity_count' => 61,
                'approved_flag' => true,
                'renewal_on' => '2026-12-07'
            ]
        );
        ProfessionalMeetingNotesParty::query()->updateOrCreate(
            ['account_name' => 'Professional Meeting Notes party 4 · Haruto Chen Crownfield · Crownfield'],
            [
                'account_name' => 'Professional Meeting Notes party 4 · Haruto Chen Crownfield · Crownfield',
                'contact_name' => 'Haruto Chen Crownfield',
                'owner_name' => 'Haruto Chen Crownfield',
                'quantity_count' => 66,
                'approved_flag' => false,
                'renewal_on' => '2026-12-08'
            ]
        );
        ProfessionalMeetingNotesCash::query()->updateOrCreate(
            ['payer_name' => 'Professional Meeting Notes cash 1 · Linh Wong Crownfield · Crownfield'],
            [
                'payer_name' => 'Professional Meeting Notes cash 1 · Linh Wong Crownfield · Crownfield',
                'due_on' => '2026-12-05',
                'net_amount' => 3363.00,
                'paid_amount' => 3363.00,
                'reference_code' => 'Osaka Reference 1',
                'currency_code' => 'Osaka Currency 1'
            ]
        );
        ProfessionalMeetingNotesCash::query()->updateOrCreate(
            ['payer_name' => 'Professional Meeting Notes cash 2 · Jiwoo Chen Crownfield · Crownfield'],
            [
                'payer_name' => 'Professional Meeting Notes cash 2 · Jiwoo Chen Crownfield · Crownfield',
                'due_on' => '2026-12-06',
                'net_amount' => 3387.00,
                'paid_amount' => 3387.00,
                'reference_code' => 'Osaka Reference 2',
                'currency_code' => 'Osaka Currency 2'
            ]
        );
        ProfessionalMeetingNotesCash::query()->updateOrCreate(
            ['payer_name' => 'Professional Meeting Notes cash 3 · An Wong Crownfield · Crownfield'],
            [
                'payer_name' => 'Professional Meeting Notes cash 3 · An Wong Crownfield · Crownfield',
                'due_on' => '2026-12-07',
                'net_amount' => 3411.00,
                'paid_amount' => 3411.00,
                'reference_code' => 'Osaka Reference 3',
                'currency_code' => 'Osaka Currency 3'
            ]
        );
        ProfessionalMeetingNotesCash::query()->updateOrCreate(
            ['payer_name' => 'Professional Meeting Notes cash 4 · Riku Chen Crownfield · Crownfield'],
            [
                'payer_name' => 'Professional Meeting Notes cash 4 · Riku Chen Crownfield · Crownfield',
                'due_on' => '2026-12-08',
                'net_amount' => 3435.00,
                'paid_amount' => 3435.00,
                'reference_code' => 'Osaka Reference 4',
                'currency_code' => 'Osaka Currency 4'
            ]
        );
        ProfessionalMeetingNotesCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Meeting Notes crew 1 · Hana Wong Crownfield · Crownfield'],
            [
                'role_title' => 'Professional Meeting Notes crew 1 · Hana Wong Crownfield · Crownfield',
                'hourly_rate' => 3374.00,
                'hired_on' => '2026-12-05',
                'hours_week' => 51,
                'overtime_ok' => true,
                'emergency_name' => 'Hana Wong Crownfield'
            ]
        );
        ProfessionalMeetingNotesCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Meeting Notes crew 2 · Kenji Chen Crownfield · Crownfield'],
            [
                'role_title' => 'Professional Meeting Notes crew 2 · Kenji Chen Crownfield · Crownfield',
                'hourly_rate' => 3398.00,
                'hired_on' => '2026-12-06',
                'hours_week' => 56,
                'overtime_ok' => false,
                'emergency_name' => 'Kenji Chen Crownfield'
            ]
        );
        ProfessionalMeetingNotesCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Meeting Notes crew 3 · Mei Wong Crownfield · Crownfield'],
            [
                'role_title' => 'Professional Meeting Notes crew 3 · Mei Wong Crownfield · Crownfield',
                'hourly_rate' => 3422.00,
                'hired_on' => '2026-12-07',
                'hours_week' => 61,
                'overtime_ok' => true,
                'emergency_name' => 'Mei Wong Crownfield'
            ]
        );
        ProfessionalMeetingNotesCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Meeting Notes crew 4 · Sora Chen Crownfield · Crownfield'],
            [
                'role_title' => 'Professional Meeting Notes crew 4 · Sora Chen Crownfield · Crownfield',
                'hourly_rate' => 3446.00,
                'hired_on' => '2026-12-08',
                'hours_week' => 66,
                'overtime_ok' => false,
                'emergency_name' => 'Sora Chen Crownfield'
            ]
        );
        ProfessionalMeetingNotesSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Meeting Notes supply 1 · Minh Wong Crownfield · Crownfield'],
            [
                'item_name' => 'Professional Meeting Notes supply 1 · Minh Wong Crownfield · Crownfield',
                'pack_qty' => 51,
                'next_delivery' => '2026-12-05',
                'contact_name' => 'Minh Wong Crownfield',
                'quality_ok' => true,
                'warehouse_name' => 'Minh Wong Crownfield'
            ]
        );
        ProfessionalMeetingNotesSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Meeting Notes supply 2 · Aya Chen Crownfield · Crownfield'],
            [
                'item_name' => 'Professional Meeting Notes supply 2 · Aya Chen Crownfield · Crownfield',
                'pack_qty' => 56,
                'next_delivery' => '2026-12-06',
                'contact_name' => 'Aya Chen Crownfield',
                'quality_ok' => false,
                'warehouse_name' => 'Aya Chen Crownfield'
            ]
        );
        ProfessionalMeetingNotesSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Meeting Notes supply 3 · Wei Wong Crownfield · Crownfield'],
            [
                'item_name' => 'Professional Meeting Notes supply 3 · Wei Wong Crownfield · Crownfield',
                'pack_qty' => 61,
                'next_delivery' => '2026-12-07',
                'contact_name' => 'Wei Wong Crownfield',
                'quality_ok' => true,
                'warehouse_name' => 'Wei Wong Crownfield'
            ]
        );
        ProfessionalMeetingNotesSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Meeting Notes supply 4 · Haruto Chen Crownfield · Crownfield'],
            [
                'item_name' => 'Professional Meeting Notes supply 4 · Haruto Chen Crownfield · Crownfield',
                'pack_qty' => 66,
                'next_delivery' => '2026-12-08',
                'contact_name' => 'Haruto Chen Crownfield',
                'quality_ok' => false,
                'warehouse_name' => 'Haruto Chen Crownfield'
            ]
        );
        ProfessionalMeetingNotesDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Meeting Notes diary 1 · Linh Wong Crownfield · Crownfield'],
            [
                'owner_name' => 'Professional Meeting Notes diary 1 · Linh Wong Crownfield · Crownfield',
                'severity' => 'info',
                'minutes_spent' => 51,
                'next_step' => 'Osaka Next step 1',
                'diary_note' => 'Professional Meeting Notes diary 1 · Linh Wong Crownfield · Crownfield is a professional services row for Crownfield in Osaka, Japan. The amount on this row is 3396.00 JPY. It belongs on the Diary · Crownfield book and is not reused by another application.',
                'happened_on' => '2026-12-05'
            ]
        );
        ProfessionalMeetingNotesDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Meeting Notes diary 2 · Jiwoo Chen Crownfield · Crownfield'],
            [
                'owner_name' => 'Professional Meeting Notes diary 2 · Jiwoo Chen Crownfield · Crownfield',
                'severity' => 'watch',
                'minutes_spent' => 56,
                'next_step' => 'Osaka Next step 2',
                'diary_note' => 'Professional Meeting Notes diary 2 · Jiwoo Chen Crownfield · Crownfield is a professional services row for Crownfield in Osaka, Japan. The amount on this row is 3420.00 JPY. It belongs on the Diary · Crownfield book and is not reused by another application.',
                'happened_on' => '2026-12-06'
            ]
        );
        ProfessionalMeetingNotesDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Meeting Notes diary 3 · An Wong Crownfield · Crownfield'],
            [
                'owner_name' => 'Professional Meeting Notes diary 3 · An Wong Crownfield · Crownfield',
                'severity' => 'act',
                'minutes_spent' => 61,
                'next_step' => 'Osaka Next step 3',
                'diary_note' => 'Professional Meeting Notes diary 3 · An Wong Crownfield · Crownfield is a professional services row for Crownfield in Osaka, Japan. The amount on this row is 3444.00 JPY. It belongs on the Diary · Crownfield book and is not reused by another application.',
                'happened_on' => '2026-12-07'
            ]
        );
        ProfessionalMeetingNotesDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Meeting Notes diary 4 · Riku Chen Crownfield · Crownfield'],
            [
                'owner_name' => 'Professional Meeting Notes diary 4 · Riku Chen Crownfield · Crownfield',
                'severity' => 'stop',
                'minutes_spent' => 66,
                'next_step' => 'Osaka Next step 4',
                'diary_note' => 'Professional Meeting Notes diary 4 · Riku Chen Crownfield · Crownfield is a professional services row for Crownfield in Osaka, Japan. The amount on this row is 3468.00 JPY. It belongs on the Diary · Crownfield book and is not reused by another application.',
                'happened_on' => '2026-12-08'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'professional-meeting-notes-open'],
            [
                'title' => 'How Crownfield opens Professional Meeting Notes',
                'excerpt' => 'Crownfield\'s Professional Meeting Notes is the professional services record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Crownfield in Osaka runs Professional Meeting Notes from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'professional-meeting-notes-monday'],
            [
                'title' => 'Professional Meeting Notes Monday checklist',
                'category' => 'professional services',
                'body' => 'Open Professional Meeting Notes, then Money · Crownfield, then Diary · Crownfield. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
