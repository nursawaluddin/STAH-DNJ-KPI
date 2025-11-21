<?php

namespace App\Filament\Resources\KpiSubmissions\Tables;

use App\Models\kpi_period;
use Filament\Tables\Table;
use Filament\Actions\EditAction;
// use Filament\Actions\ViewAction;
use Hexters\HexaLite\HasHexaLite;
use Filament\Actions\ViewAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Forms\Components\FileUpload;
use EightyNine\ExcelImport\ExcelImportAction;
use Maatwebsite\Excel\Excel as ExcelWriter;
use pxlrbt\FilamentExcel\Exports\ExcelExport;
use pxlrbt\FilamentExcel\Actions\Tables\ExportAction as ExcelExportAction;

class KpiSubmissionsTable
{
    use HasHexaLite;
    public static function configure(Table $table): Table
    {
        return $table
            ->recordAction(null) // disable default row click action
            ->recordUrl(null) // ensure rows aren't linked anywhere
            ->columns([
                TextColumn::make('period.name')
                    ->label('Target Kinerja')
                    ->searchable()
                    ->wrap(),
                TextColumn::make('year')
                    ->label('Tahun')
                    ->sortable(),
                TextColumn::make('indicator.name')
                    ->label('Capaian Kinerja')
                    ->searchable()
                    ->wrap(),
                TextColumn::make('actual_value')
                    ->label('Capaian Aktual')
                    ->suffix('%'),
                TextColumn::make('weighted_score')
                    ->label('Skor Bobot')
                    ->wrap()
                    ->getStateUsing(function ($record) {
                    if (!isset($record) || !isset($record->actual_value) || !isset($record->indicator->weight)) {
                        return 'N/A';
                    }
                    $weightedScore = $record->actual_value * 1;
                    return $weightedScore >= $record->indicator->weight 
                        ? 'Sesuai Target Kinerja dengan Skor Bobot' 
                        : 'Tidak Sesuai Target Kinerja dengan Skor Bobot';
                }),
                BadgeColumn::make('status')
                ->colors([
                    'primary',
                    'secondary' => static fn ($state): bool => $state === 'draft',
                    'warning' => static fn ($state): bool => $state === 'approved',
                    'success' => static fn ($state): bool => $state === 'submitted',
                    'danger' => static fn ($state): bool => $state === 'rejected',
                ])
                ->icons([
                    'heroicon-o-x-mark' => 'rejected',
                    'heroicon-o-archive-box-arrow-down' => 'draft',
                    'heroicon-o-arrow-path-rounded-square' => 'submitted',
                    'heroicon-o-check' => 'approved',
                ]),
            ])
            ->filters([
                SelectFilter::make('kpi_period_id')->relationship('period','name'),
                SelectFilter::make('year')
                    ->label('Tahun')
                    ->options(fn () => kpi_period::query()
                        ->select('year')
                        ->whereNotNull('year')
                        ->distinct()
                        ->orderByDesc('year')
                        ->pluck('year', 'year')
                        ->toArray()
                    ),
                SelectFilter::make('status')
                    ->options(['draft'=>'Draft','submitted'=>'Dikirim','approved'=>'Disetujui','rejected'=>'Ditolak']),
            ])
            ->headerActions([
                ExcelImportAction::make('excelImportSubmissions')
                    ->label('Import Excel Laporan Kinerja')
                    ->modalHeading('Import Excel Laporan Kinerja')
                    ->modalDescription(__('Harap sesuaikan kolom dengan tabel Laporan Kinerja sebelum mengimpor data.'))
                    ->uploadField(fn (FileUpload $upload) => $upload->label('Data Excel Laporan Kinerja'))
                    ->visible(fn () => hexa()->can('submission.create')),
                ExcelExportAction::make('excelExportSubmissions')
                    ->label('Export Excel Laporan Kinerja')
                    ->visible(fn () => hexa()->can('submission.index'))
                    ->exports([
                        ExcelExport::make('kpi_submission_table')
                            ->fromTable()
                            ->withWriterType(ExcelWriter::XLSX)
                            ->withFilename(fn (): string => 'kpi-submissions-' . now()->format('Ymd-His')),
                    ]),
            ])
            // ->actions([
            //     Action::make('submit')
            //         ->visible(fn($r)=>$r->status==='draft' && hexa()->can('submission.submit'))
            //         ->action(fn($r)=>$r->update(['status'=>'submitted'])),
            //     Action::make('approve')
            //         ->visible(fn($r)=>hexa()->can('kpi.review') && $r->status==='submitted')
            //         ->action(fn($r)=>$r->update(['status'=>'approved'])),
            //     Action::make('reject')
            //         ->visible(fn($r)=>hexa()->can('submission.review') && in_array($r->status,['submitted','approved']))
            //         ->action(fn($r)=>$r->update(['status'=>'rejected'])),
            // ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make()->visible(fn () => hexa()->can('submission.edit')),
            ])
            ->toolbarActions([ 
                BulkActionGroup::make([
                    DeleteBulkAction::make()->visible(fn() => hexa()->can(['submission.index', 'submission.delete'])),
                ]),
            ]);
    }
}
