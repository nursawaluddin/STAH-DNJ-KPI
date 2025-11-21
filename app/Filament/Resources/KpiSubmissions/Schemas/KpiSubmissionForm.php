<?php

namespace App\Filament\Resources\KpiSubmissions\Schemas;

use App\Models\kpi_period;
use App\Models\kpi_indicator;
use Filament\Schemas\Schema;
use Hexters\HexaLite\HasHexaLite;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Hidden;
use App\Models\User;

class KpiSubmissionForm
{
    use HasHexaLite;
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // 1) Pengaju
                Select::make('user_id')
                    ->relationship('user','name')
                    ->label('Pengaju')
                    ->default(fn () => auth()->id())
                    // ->disabled(fn () => ! hexa()->can('submission.assign'))
                    ->live()
                    ->afterStateUpdated(function ($state, $set) { // << HAPUS TYPE-HINT
                        $roles = User::query()->find($state)?->roles()->pluck('id')->all() ?? [];
                        // Simpan role pertama ke meta (tetap kompatibel), dan reset indikator agar refilter
                        $set('hexa_role_id_meta', $roles[0] ?? null);
                        $set('kpi_indicator_id', null);
                    })
                    ->required(),
                Hidden::make('hexa_role_id_meta')
                    ->dehydrated(false)
                    ->default(function () { return User::query()->find(auth()->id())?->roles()->value('id'); }),

                // 2) Tahun Kinerja (membatasi pilihan periode)
                Select::make('year')
                    ->label('Tahun Kinerja')
                    ->options(fn () => kpi_period::query()
                        ->select('year')
                        ->whereNotNull('year')
                        ->distinct()
                        ->orderByDesc('year')
                        ->pluck('year', 'year')
                        ->toArray()
                    )
                    ->default(fn () => (int) now()->format('Y'))
                    ->placeholder('Pilih tahun kinerja')
                    ->searchable()
                    ->preload()
                    ->live()
                    ->afterStateUpdated(fn ($state, $set) => $set('kpi_period_id', null))
                    ->visible(fn ($get) => filled($get('user_id') ?? null))
                    ->required(fn ($get) => filled($get('user_id') ?? null)),

                // 2) Target Kinerja (Periode)
                Select::make('kpi_period_id')
                    ->relationship(
                        name: 'period',
                        titleAttribute: 'name',
                        modifyQueryUsing: function ($query, $get) {
                            if ($year = $get('year')) {
                                $query->where('year', $year);
                            }
                        }
                    )
                    ->label('Target Kinerja')
                    ->placeholder('Pilih kategori periode KPI')
                    ->searchable()
                    ->preload()
                    ->live()
                    ->afterStateUpdated(fn ($state, $set) => $set('kpi_indicator_id', null))
                    ->visible(fn ($get) => filled($get('user_id') ?? null))
                    ->required(fn ($get) => filled($get('user_id') ?? null)),

                // 3) Capaian Kinerja (Indikator)
                Select::make('kpi_indicator_id')
                    ->relationship(
                        name: 'indicator',
                        titleAttribute: 'name',
                        modifyQueryUsing: function ($query, $get) {
                            // Kumpulkan semua role id dari pengaju (dukung multi-role)
                            $roleIds = [];
                            $metaRole = $get('hexa_role_id_meta');
                            if (! empty($metaRole)) {
                                $roleIds[] = $metaRole;
                            }

                            if (empty($roleIds)) {
                                $userId = $get('user_id') ?? auth()->id();
                                if ($userId) {
                                    $roleIds = User::query()
                                        ->find($userId)?
                                        ->roles()
                                        ->pluck('id')
                                        ->all() ?? [];
                                }
                            }

                            if (! empty($roleIds)) {
                                $query->whereIn('hexa_role_id', $roleIds);
                            } else {
                                // Jika tidak ada role, jangan tampilkan apapun agar aman
                                $query->whereRaw('1 = 0');
                            }
                        }
                    )
                    ->label('Capaian Kinerja')
                    ->helperText('Indikator otomatis difilter berdasarkan Jabatan Pengaju.')
                    ->searchable()
                    ->preload()
                    ->live()
                    ->visible(fn ($get) => filled($get('user_id') ?? null))
                    ->disabled(function ($get) {
                        return empty($get('user_id')) && empty(auth()->id());
                    })
                    ->required(fn ($get) => filled($get('user_id') ?? null)),
                TextInput::make('actual_value')
                    ->numeric()
                    ->label('Capaian Aktual')
                    ->suffix('%'),
                Textarea::make('notes')->label('Catatan'),
                Repeater::make('evidences')
                    ->label('Bukti')
                    ->relationship()
                    ->schema([
                        TextInput::make('label')
                        ->label('Judul'),
                        TextInput::make('drive_url')->url()->required()
                        ->label('Link Drive')
                        ->helperText('Informasi: Isikan Link Drive Bisa Melalui Link Google Drive, One Drive Maupun Link Cloud STAH DNJ'),
                    ])->collapsible(),
                Select::make('status')
                    ->options([
                        'submitted'=>'Dikirim',
                        'approved'=>'Disetujui',
                        'rejected'=>'Ditolak'
                    ])
                    ->visible(fn()=>hexa()->can('submission.review')),
            ]);
    }
}
