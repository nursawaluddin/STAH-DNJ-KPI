<?php

namespace App\Filament\Imports;

use App\Models\kpi_period;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;

class KpiPeriodImporter extends Importer
{
    protected static ?string $model = kpi_period::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('id')
                ->label('ID (opsional)')
                ->rules(['nullable', 'integer'])
                ->helperText('Isi jika ingin memperbarui periode tertentu.'),
            ImportColumn::make('name')
                ->label('Target Kinerja')
                ->requiredMapping()
                ->rules(['required', 'string', 'max:255']),
            ImportColumn::make('semester')
                ->label('Semester')
                ->rules(['nullable', 'string', 'max:50']),
            ImportColumn::make('year')
                ->label('Tahun')
                ->requiredMapping()
                ->integer()
                ->rules(['required', 'integer', 'min:2000']),
            ImportColumn::make('starts_at')
                ->label('Mulai')
                ->rules(['nullable', 'date']),
            ImportColumn::make('ends_at')
                ->label('Selesai')
                ->rules(['nullable', 'date']),
            ImportColumn::make('is_locked')
                ->label('Terkunci')
                ->boolean()
                ->rules(['nullable', 'boolean'])
                ->helperText('Gunakan nilai 1/0 atau true/false.'),
        ];
    }

    public function resolveRecord(): ?kpi_period
    {
        $id = $this->data['id'] ?? null;

        if ($id) {
            return kpi_period::firstOrNew(['id' => $id]);
        }

        return new kpi_period();
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        return 'Import data target kinerja selesai. Ringkasan hasil tersedia pada notifikasi ini.';
    }
}
