<?php

namespace App\Filament\Exports;

use App\Models\kpi_submission;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;

class KpiSubmissionExporter extends Exporter
{
    protected static ?string $model = kpi_submission::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('id')->label('ID'),
            ExportColumn::make('kpi_period_id')->label('Periode ID'),
            ExportColumn::make('kpi_indicator_id')->label('Indikator ID'),
            ExportColumn::make('user_id')->label('User ID'),
            ExportColumn::make('year')->label('Tahun'),
            ExportColumn::make('actual_value')->label('Capaian Aktual'),
            ExportColumn::make('notes')->label('Catatan'),
            ExportColumn::make('status')->label('Status'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        return 'Ekspor data laporan kinerja selesai dan berkasnya siap diunduh.';
    }
}
