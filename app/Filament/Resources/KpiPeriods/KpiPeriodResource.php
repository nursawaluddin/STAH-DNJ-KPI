<?php

namespace App\Filament\Resources\KpiPeriods;

use BackedEnum;
use UnitEnum;
use App\Models\kpi_period;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Hexters\HexaLite\HasHexaLite;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\KpiPeriods\Pages\EditKpiPeriod;
use App\Filament\Resources\KpiPeriods\Pages\ListKpiPeriods;
use App\Filament\Resources\KpiPeriods\Pages\CreateKpiPeriod;
use App\Filament\Resources\KpiPeriods\Schemas\KpiPeriodForm;
use App\Filament\Resources\KpiPeriods\Tables\KpiPeriodsTable;

class KpiPeriodResource extends Resource
{
    use HasHexaLite;

    protected static string | UnitEnum | null $navigationGroup = 'KPI Management';

    protected static ?string $model = kpi_period::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::CalendarDays;
    
    // public static function defineGates(): array {
    //     return ['kpi.period.*' => 'Kelola periode KPI'];
    // }
    
    // public static function canAccess(): bool { return hexa()->can('kpi.period.*'); }
    protected ?string $heading = 'Halaman Target Kinerja';

    protected static ?string $slug = 'target-kinerja';

    protected static ?string $recordTitleAttribute = 'Target Kinerja';

    protected static ?string $navigationLabel = 'Target Kinerja';

    public static function getModelLabel(): string
    {
        return __('Target Kinerja');
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function form(Schema $schema): Schema
    {
        return KpiPeriodForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KpiPeriodsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function canAccess(): bool
    {
        return hexa()->can('period.index'); // hanya role yang punya izin 'user.index'
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKpiPeriods::route('/'),
            'create' => CreateKpiPeriod::route('/create'),
            'edit' => EditKpiPeriod::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

    public function defineGates(): array
    {
        return [
            'period.index'  => 'Lihat Daftar Target Kinerja',
            'period.create' => 'Buat Target Kinerja',
            'period.update' => 'Ubah Target Kinerja',
            'period.delete' => 'Hapus Target Kinerja',
            'period.edit'   => 'Edit Target Kinerja',
        ];
    }
    
}
