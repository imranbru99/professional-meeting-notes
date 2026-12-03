<?php

namespace App\Filament\DeskWidgets;

use App\Models\ProfessionalMeetingNotesRecord;
use App\Models\ProfessionalMeetingNotesParty;
use App\Models\ProfessionalMeetingNotesCash;
use App\Models\ProfessionalMeetingNotesCrew;
use App\Models\ProfessionalMeetingNotesSupply;
use App\Models\ProfessionalMeetingNotesDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Professional Meeting Notes', (string) ProfessionalMeetingNotesRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Professional Meeting Notes', (string) ProfessionalMeetingNotesParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live party rows')->color('primary'),            Stat::make('Money · Crownfield', (string) ProfessionalMeetingNotesCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Osaka', (string) ProfessionalMeetingNotesCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Professional Meeting Notes', (string) ProfessionalMeetingNotesSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Crownfield', (string) ProfessionalMeetingNotesDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live diary rows')->color('primary'),
        ];
    }
}
