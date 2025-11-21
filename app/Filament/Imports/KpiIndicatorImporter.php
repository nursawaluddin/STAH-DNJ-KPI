<?php

namespace App\Filament\Imports;

use App\Models\HexaRole;
use App\Models\kpi_indicator;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;

class KpiIndicatorImporter extends Importer
{
    protected static ?string $model = kpi_indicator::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('id')
                ->label('ID (opsional)')
                ->rules(['nullable', 'integer'])
                ->helperText('Isi jika ingin memperbarui data berdasarkan ID tertentu.'),
            ImportColumn::make('hexa_role_id')
                ->label('Hexa Role ID')
                ->requiredMapping()
                ->rules(['required', 'exists:hexa_roles,id']),
            ImportColumn::make('role_key')
                ->label('Kode Jabatan')
                ->rules(['nullable', 'string', 'max:255']),
            ImportColumn::make('code')
                ->label('Kode Indikator')
                ->rules(['nullable', 'string', 'max:255']),
            ImportColumn::make('name')
                ->label('Nama Indikator')
                ->requiredMapping()
                ->rules(['required', 'string', 'max:255']),
            ImportColumn::make('description')
                ->label('Deskripsi')
                ->rules(['nullable', 'string']),
            ImportColumn::make('weight')
                ->label('Bobot')
                ->numeric()
                ->rules(['nullable', 'numeric', 'min:0']),
            ImportColumn::make('target_unit')
                ->label('Satuan Target')
                ->rules(['nullable', 'string', 'max:255']),
            ImportColumn::make('target_value')
                ->label('Nilai Target')
                ->numeric()
                ->rules(['nullable', 'numeric']),
        ];
    }

    public function resolveRecord(): ?kpi_indicator
    {
        $id = $this->data['id'] ?? null;

        if ($id) {
            return kpi_indicator::firstOrNew(['id' => $id]);
        }

        return new kpi_indicator();
    }

    protected function beforeFill(): void
    {
        if (
            empty($this->data['role_key']) &&
            ! empty($this->data['hexa_role_id'])
        ) {
            $this->data['role_key'] = HexaRole::query()
                ->find($this->data['hexa_role_id'])
                ?->name;
        }
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        return 'Import data capaian kinerja selesai. Periksa ringkasan pada notifikasi ini untuk melihat baris berhasil maupun gagal.';
    }
}
