<?php

namespace App\Filament\Resources\KpiIndicators\Tables;

use Filament\Tables\Table;
use App\Models\kpi_indicator;
use Filament\Actions\ActionGroup;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Hexters\HexaLite\HasHexaLite;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Support\Enums\FontWeight;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use EightyNine\ExcelImport\ExcelImportAction;
use Maatwebsite\Excel\Excel as ExcelWriter;
use pxlrbt\FilamentExcel\Exports\ExcelExport;
use pxlrbt\FilamentExcel\Actions\Tables\ExportAction as ExcelExportAction;

class KpiIndicatorsTable
{
    use HasHexaLite;
    public static function configure(Table $table): Table
    {
        return $table
            ->deferLoading()
            ->recordAction(null) // disable default row click action
            ->recordUrl(null) // ensure rows aren't linked anywhere
            ->columns([
                TextColumn::make('role_key')->label('Jabatan')->badge(),
                TextColumn::make('name')
                    ->label('Capaian Kinerja')
                    ->searchable()
                    ->weight(FontWeight::Bold)
                    ->wrap(),
                TextColumn::make('description')
                    ->label('Deskripsi')
                    ->wrap(),
                TextColumn::make('weight')
                    ->suffix('%')
                    ->label('Bobot'),
                TextColumn::make('target_value')
                    ->label('Target Capaian per Item')
                    ->formatStateUsing(function ($state, ?kpi_indicator $record): string {
                        if (blank($state)) {
                            return '—'; // tidak ada target
                        }
                        $unit = $record?->target_unit;
                        return trim($state . ' / ' . ($unit ?? '/')); // tambahkan unit hanya jika ada
                }),
                // ViewAction::make()
                // ->schema([
                //     TextInput::make('title')
                //         ->required()
                //         ->maxLength(255),
                //     // ...
                // ]),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                ExcelImportAction::make('excelImportIndicators')
                    ->label('Import Excel Capaian Kinerja')
                    ->modalHeading('Import Excel Capaian Kinerja')
                    ->modalDescription(__('Harap sesuaikan kolom dengan tabel Capaian Kinerja sebelum mengimpor data.'))
                    ->uploadField(fn (FileUpload $upload) => $upload->label('Data Excel Capaian Kinerja'))
                    ->visible(fn () => hexa()->can('indicator.create')),
                ExcelExportAction::make('excelExportIndicators')
                    ->label('Export Excel Capaian Kinerja')
                    ->visible(fn () => hexa()->can('indicator.index'))
                    ->exports([
                        ExcelExport::make('kpi_indicator_table')
                            ->fromTable()
                            ->withWriterType(ExcelWriter::XLSX)
                            ->withFilename(fn (): string => 'kpi-indicators-' . now()->format('Ymd-His')),
                    ]),
            ])
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make()
                        ->button(),
                    EditAction::make()
                        ->button()
                        ->visible(fn () => hexa()->can('indicator.update')),
                    DeleteAction::make()
                        ->button()
                        ->visible(fn () => hexa()->can('indicator.delete')),
                ])
                    ->buttonGroup()
                    ->extraAttributes([
                        'style' => 'display:flex;flex-direction:column;gap:0.5rem;',
                    ])
                    ->label('Pilih'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                    ->visible(fn () => hexa()->can('indicator.delete')),
                ]),
            ]);
    }
}
