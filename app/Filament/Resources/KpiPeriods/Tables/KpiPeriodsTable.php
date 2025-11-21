<?php

namespace App\Filament\Resources\KpiPeriods\Tables;

use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Hexters\HexaLite\HasHexaLite;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Forms\Components\FileUpload;
use EightyNine\ExcelImport\ExcelImportAction;
use Maatwebsite\Excel\Excel as ExcelWriter;
use pxlrbt\FilamentExcel\Exports\ExcelExport;
use pxlrbt\FilamentExcel\Actions\Tables\ExportAction as ExcelExportAction;

class KpiPeriodsTable
{

    use HasHexaLite;
    public static function configure(Table $table): Table
    {
        return $table
            ->recordAction(null) // disable default row click action
            ->recordUrl(null) // ensure rows aren't linked anywhere
            ->deferLoading()
            ->columns([
                TextColumn::make('name')
                    ->label('Target Kinerja')
                    ->searchable()
                    ->weight(FontWeight::Bold)
                    ->wrap(),
                TextColumn::make('year')
                    ->label('Tahun')
                    ->sortable(),
                IconColumn::make('is_locked')
                    ->label('Status Terkunci')
                    ->boolean(),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->headerActions([
                ExcelImportAction::make('excelImportPeriods')
                    ->label('Import Excel Target Kinerja')
                    ->modalHeading('Import Excel Target Kinerja')
                    ->modalDescription(__('Harap sesuaikan kolom dengan tabel Target Kinerja sebelum mengimpor data.'))
                    ->uploadField(fn (FileUpload $upload) => $upload->label('Data Excel Target Kinerja'))
                    ->visible(fn () => hexa()->can('period.create')),
                ExcelExportAction::make('excelExportPeriods')
                    ->label('Export Excel Target Kinerja')
                    ->visible(fn () => hexa()->can('period.index'))
                    ->exports([
                        ExcelExport::make('kpi_period_table')
                            ->fromTable()
                            ->withWriterType(ExcelWriter::XLSX)
                            ->withFilename(fn (): string => 'kpi-periods-' . now()->format('Ymd-His')),
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make()
                ->visible(fn () => hexa()->can('period.edit')),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->visible(fn () => hexa()->can('period.delete')),
                    ForceDeleteBulkAction::make()->visible(fn () => hexa()->can('period.delete')),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
