<?php

namespace App\Filament\Exports;

use App\Models\kpi_indicator;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;

class KpiIndicatorExporter extends Exporter
{
    protected static ?string $model = kpi_indicator::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('id')->label('ID'),
            ExportColumn::make('hexa_role_id')->label('Hexa Role ID'),
            ExportColumn::make('role_key')->label('Kode Jabatan'),
            ExportColumn::make('code')->label('Kode Indikator'),
            ExportColumn::make('name')->label('Nama Indikator'),
            ExportColumn::make('description')->label('Deskripsi'),
            ExportColumn::make('weight')->label('Bobot'),
            ExportColumn::make('target_unit')->label('Satuan Target'),
            ExportColumn::make('target_value')->label('Nilai Target'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        return 'Ekspor data capaian kinerja selesai. Unduh berkasnya melalui notifikasi ini.';
    }
}
