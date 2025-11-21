<?php

namespace App\Filament\Resources\KpiPeriods\Pages;

use App\Filament\Resources\KpiPeriods\KpiPeriodResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKpiPeriods extends ListRecords
{
    protected static string $resource = KpiPeriodResource::class;

    protected ?string $heading = 'Daftar Target Kinerja';

    protected ?string $subheading = 'Hanya menampilkan data target kinerja yang aktif';

    protected static ?string $title = 'Target Kinerja';

    protected function getHeaderActions(): array
    {
        return hexa()->can('user.create')
            ? [CreateAction::make()->label('Buat Target Kinerja Baru')]
            : [];
    }
}
