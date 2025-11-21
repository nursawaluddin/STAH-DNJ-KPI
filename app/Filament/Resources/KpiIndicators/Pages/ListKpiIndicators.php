<?php

namespace App\Filament\Resources\KpiIndicators\Pages;

use Hexters\HexaLite\HasHexaLite;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use App\Filament\Resources\KpiIndicators\KpiIndicatorResource;

class ListKpiIndicators extends ListRecords
{
    use HasHexaLite;

    protected static string $resource = KpiIndicatorResource::class;

    protected ?string $heading = 'Daftar Capaian Kinerja';

    protected ?string $subheading = 'Hanya menampilkan data capaian kinerja yang aktif';

    protected static ?string $title = 'Capaian Kinerja';

    protected static ?string $navigationParentItem = 'Capaian Kinerja';

    protected static ?string $recordTitleAttribute = 'Capaian Kinerja';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make('create')
                ->label('Buat Capaian Kinerja Baru')
                ->visible(fn() => hexa()->can(['indicator.index', 'indicator.create'])),
        ];
    }
}
