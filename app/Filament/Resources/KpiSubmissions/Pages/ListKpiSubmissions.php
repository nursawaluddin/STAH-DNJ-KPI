<?php

namespace App\Filament\Resources\KpiSubmissions\Pages;

use App\Filament\Resources\KpiSubmissions\KpiSubmissionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKpiSubmissions extends ListRecords
{
    protected static string $resource = KpiSubmissionResource::class;

    protected ?string $heading = 'Daftar Laporan Kinerja';

    protected ?string $subheading = 'Hanya menampilkan data laporan kinerja yang aktif';

    protected static ?string $title = 'Daftar Laporan Kinerja';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
            ->label('Buat Laporan Kinerja')
            ->visible(fn () => hexa()->can('submission.create')),
        ];
    }
}
