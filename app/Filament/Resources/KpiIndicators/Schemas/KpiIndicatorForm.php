<?php

namespace App\Filament\Resources\KpiIndicators\Schemas;

use App\Models\HexaRole;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Repeater;


class KpiIndicatorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('hexa_role_id')
                    ->label('Status/Jabatan')
                    ->relationship('role', 'name')
                    ->searchable()->preload()->required()
                    ->afterStateUpdated(function ($state, callable $set) {
                        $set('role_key', HexaRole::whereKey($state)->value('name'));
                    })
                    ->afterStateHydrated(function ($state, callable $set) {
                        if ($state) {
                            $set('role_key', HexaRole::whereKey($state)->value('name'));
                        }
                    })
                    ->placeholder('Pilih Status/Jabatan'),
                TextInput::make('role_key')
                    ->label('Nama Role')
                    ->disabled()
                    ->dehydrated(true) // tetap disimpan ke DB (penting jika kolom NOT NULL)
                    ->required()
                    ->placeholder('Akan Terisi Sendiri Setelah Memilih Jabatan'),
                TextInput::make('name')
                        ->label('Isi Syarat/Ketentuan KPI')
                        ->placeholder('e.g., Meningkatkan Kepuasan Mahasiswa')
                        ->required(),
                Textarea::make('description')
                        ->label('Deskripsi')
                        ->placeholder('Deskripsikan Syarat dan Ketentuan KPI Secara Singkat')
                        ->required(),
                TextInput::make('code')
                        ->label('Kode')
                        ->placeholder('e.g., KPI-001')
                        ->required(),
                TextInput::make('weight')->label('Bobot')->numeric()->suffix('%')->required()
                    ->placeholder('e.g., 20 (untuk bobot 20%)'),
                TextInput::make('target_value')->label('Berapa Link Dokumen per Capaian')->numeric()->required()
                    ->placeholder('e.g., 10 (untuk 10 link dokumen/laporan/presentasi)'),
                Select::make('target_unit')
                    ->label('Pilih Dokumen')
                    ->options([
                        'dokumen' => 'Dokumen',
                        'laporan' => 'Laporan',
                        'presentasi' => 'Presentasi',
                    ]), 
            ]);
    }
}
