<?php

namespace App\Filament\Resources\KpiIndicators;

use BackedEnum;
use UnitEnum;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use App\Models\kpi_indicator;
use Filament\Resources\Resource;
use Hexters\HexaLite\HasHexaLite;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Filters\Indicator;
use App\Filament\Resources\KpiIndicators\Pages\EditKpiIndicator;
use App\Filament\Resources\KpiIndicators\Pages\ListKpiIndicators;
use App\Filament\Resources\KpiIndicators\Pages\CreateKpiIndicator;
use App\Filament\Resources\KpiIndicators\Schemas\KpiIndicatorForm;
use App\Filament\Resources\KpiIndicators\Tables\KpiIndicatorsTable;

class KpiIndicatorResource extends Resource
{
    use HasHexaLite;

    protected static string | UnitEnum | null $navigationGroup = 'KPI Management';
    
    protected static ?string $model = kpi_indicator::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::ChartBarSquare;

    protected static ?string $recordTitleAttribute = 'Capaian Kinerja';

    protected static ?string $navigationLabel = 'Capaian Kinerja';

    protected static ?string $slug = 'capaian-kinerja';

    public static function getModelLabel(): string
    {
        return __('Capaian Kinerja');
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function form(Schema $schema): Schema
    {
        return KpiIndicatorForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KpiIndicatorsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function canAccess(): bool
    {
        return hexa()->can('indicator.index'); // hanya role yang punya izin 'user.index'
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKpiIndicators::route('/'),
            'create' => CreateKpiIndicator::route('/create'),
            'edit' => EditKpiIndicator::route('/{record}/edit'),
        ];
    }
    
    public function defineGates(): array
    {
        return [
            'indicator.index'  => 'Lihat Daftar Capaian Kinerja',
            'indicator.create' => 'Buat Capaian Kinerja',
            'indicator.update' => 'Ubah Capaian Kinerja',
            'indicator.delete' => 'Hapus Capaian Kinerja',
            'indicator.edit'   => 'Edit Capaian Kinerja',
        ];
    }
}
