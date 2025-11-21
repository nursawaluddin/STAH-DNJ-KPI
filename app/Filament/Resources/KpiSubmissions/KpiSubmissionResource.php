<?php

namespace App\Filament\Resources\KpiSubmissions;

use BackedEnum;
use UnitEnum;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use App\Models\kpi_submission;
use Filament\Resources\Resource;
use Hexters\HexaLite\HasHexaLite;
use Filament\Support\Icons\Heroicon;
use App\Filament\Resources\KpiSubmissions\Pages\EditKpiSubmission;
use App\Filament\Resources\KpiSubmissions\Pages\ListKpiSubmissions;
use App\Filament\Resources\KpiSubmissions\Pages\CreateKpiSubmission;
use App\Filament\Resources\KpiSubmissions\Pages\ViewKpiSubmission;
use App\Filament\Resources\KpiSubmissions\Schemas\KpiSubmissionForm;
use App\Filament\Resources\KpiSubmissions\Tables\KpiSubmissionsTable;

class KpiSubmissionResource extends Resource
{
    use HasHexaLite;

    protected static string | UnitEnum | null $navigationGroup = 'KPI Management';
    
    protected static ?string $model = kpi_submission::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::ClipboardDocumentList;

    protected static ?string $recordTitleAttribute = 'Laporan Kinerja';

    protected static ?string $navigationLabel = 'Laporan Kinerja';

    protected static ?string $slug = 'laporan-kinerja';

    protected ?string $heading = 'Halaman Laporan Kinerja';


    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function form(Schema $schema): Schema
    {
        return KpiSubmissionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KpiSubmissionsTable::configure($table);
    }
    

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function canAccess(): bool
    {
        return hexa()->can('submission.index'); // hanya role yang punya izin 'user.index'
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKpiSubmissions::route('/'),
            'create' => CreateKpiSubmission::route('/create'),
            // 'view' => ViewKpiSubmission::route('/{record}'),
            'edit' => EditKpiSubmission::route('/{record}/edit'),
        ];
    }

    public function defineGates(): array
    {
        return [
            'submission.index'  => 'Lihat Daftar KPI Submission',
            'submission.create' => 'Buat KPI Submission',
            'submission.update' => 'Ubah KPI Submission',
            'submission.delete' => 'Hapus KPI Submission',
            'submission.edit'   => 'Edit KPI Submission',
            'submission.review' => 'Review KPI Submission',
        ];
    }
}
