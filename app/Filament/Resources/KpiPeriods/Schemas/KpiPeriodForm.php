<?php

namespace App\Filament\Resources\KpiPeriods\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DatePicker;

class KpiPeriodForm
{

    // protected ?string $heading = 'Buat Pengaturan Periode KPI';
        
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Textarea::make('name')
                ->label('Target Kinerja')
                ->required(),
                // Semester dihilangkan (tidak dipakai lagi)
                DatePicker::make('year')
                ->label('Tahun Akademik')
                ->displayFormat('Y')
                ->format('Y')
                ->default(now()->today()->format('Y'))
                ->placeholder(now()->today()->format('Y'))
                ->native(false)
                ->required(),
                DatePicker::make('starts_at')
                ->label('Mulai Pada Tanggal')
                ->default(now()->today())
                ->required(),
                DatePicker::make('ends_at')
                ->label('Berakhir Pada Tanggal')
                ->placeholder(now()->today())
                ->required(),
                Toggle::make('is_locked')
                ->label('Kunci Periode Ini')
                ->helperText('Jika dikunci, maka tidak dapat diubah atau ditambahkan pengajuan KPI pada periode ini.')
                ->default(false),
            ]);
    }
}
