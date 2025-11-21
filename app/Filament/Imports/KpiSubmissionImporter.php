<?php

namespace App\Filament\Imports;

use App\Models\kpi_submission;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;

class KpiSubmissionImporter extends Importer
{
    protected static ?string $model = kpi_submission::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('id')
                ->label('ID (opsional)')
                ->rules(['nullable', 'integer'])
                ->helperText('Isi jika ingin memperbarui laporan tertentu.'),
            ImportColumn::make('kpi_period_id')
                ->label('Periode ID')
                ->requiredMapping()
                ->rules(['required', 'exists:kpi_periods,id']),
            ImportColumn::make('kpi_indicator_id')
                ->label('Indikator ID')
                ->requiredMapping()
                ->rules(['required', 'exists:kpi_indicators,id']),
            ImportColumn::make('user_id')
                ->label('User ID')
                ->requiredMapping()
                ->rules(['required', 'exists:users,id']),
            ImportColumn::make('year')
                ->label('Tahun')
                ->requiredMapping()
                ->integer()
                ->rules(['required', 'integer', 'min:2000']),
            ImportColumn::make('actual_value')
                ->label('Capaian Aktual')
                ->numeric()
                ->requiredMapping()
                ->rules(['required', 'numeric', 'min:0']),
            ImportColumn::make('notes')
                ->label('Catatan')
                ->rules(['nullable', 'string']),
            ImportColumn::make('status')
                ->label('Status')
                ->requiredMapping()
                ->rules(['required', 'in:draft,submitted,approved,rejected'])
                ->helperText('Gunakan salah satu: draft, submitted, approved, rejected.'),
        ];
    }

    public function resolveRecord(): ?kpi_submission
    {
        $id = $this->data['id'] ?? null;

        if ($id) {
            return kpi_submission::firstOrNew(['id' => $id]);
        }

        return new kpi_submission();
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        return 'Import data laporan kinerja selesai. Silakan cek notifikasi ini untuk detail baris yang berhasil dan gagal.';
    }
}
