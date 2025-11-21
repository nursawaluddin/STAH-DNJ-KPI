<?php

namespace App\Filament\Exports;

use App\Models\kpi_period;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;

class KpiPeriodExporter extends Exporter
{
    protected static ?string $model = kpi_period::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('id')->label('ID'),
            ExportColumn::make('name')->label('Target Kinerja'),
            ExportColumn::make('semester')->label('Semester'),
            ExportColumn::make('year')->label('Tahun'),
            ExportColumn::make('starts_at')->label('Mulai'),
            ExportColumn::make('ends_at')->label('Selesai'),
            ExportColumn::make('is_locked')->label('Terkunci'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        return 'Ekspor data target kinerja selesai dan siap diunduh.';
    }
}
