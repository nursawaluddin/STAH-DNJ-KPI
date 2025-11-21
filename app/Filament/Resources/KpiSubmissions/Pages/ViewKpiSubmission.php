<?php

namespace App\Filament\Resources\KpiSubmissions\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Hidden;
use Illuminate\Support\HtmlString;
use Hexters\HexaLite\HasHexaLite;
use App\Models\User;
use App\Models\kpi_period;

class KpiSubmissionForm
{
    use HasHexaLite;
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            // 1) Pengaju
            Select::make('user_id')
                ->relationship('user', 'name')
                ->label('Pengaju')
                ->default(fn () => auth()->id())
                ->required()
                ->disabled(fn () => ! hexa()->can('submission.assign'))
                ->dehydrated()
                ->searchable()
                ->preload()
                ->helperText('Pengaju Akan Otomatis Terpilih Sesuai Dengan User yang Logins.'),
            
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
            
            // 2) Capaian Kinerja (Indikator)
            Select::make('kpi_indicator_id')
                ->relationship(
                    name: 'indicator',
                    titleAttribute: 'name',
                    modifyQueryUsing: function ($query, $get) { // << HAPUS TYPE-HINT
                        // Filter by periode jika dipilih
                        if ($get('kpi_period_id')) {
                            $query->where('kpi_period_id', $get('kpi_period_id'));
                        }

                        // Filter indikator berdasarkan jabatan (role) dari Pengaju
                        $userId = $get('user_id') ?? auth()->id();
                        if ($userId) {
                            $user = User::query()->find($userId);
                            if ($user) {
                                $roleIds = $user->roles()->pluck('id')->all() ?? [];
                                $roleNames = $user->roles()->pluck('name')->all() ?? [];

                                if (! empty($roleIds) || ! empty($roleNames)) {
                                    $query->where(function ($q) use ($roleIds, $roleNames) {
                                        if (! empty($roleIds)) {
                                            $q->whereIn('hexa_role_id', $roleIds);
                                        }
                                        if (! empty($roleNames)) {
                                            $q->orWhereIn('role_key', $roleNames);
                                        }
                                    });
                                } else {
                                    // Jika user tidak memiliki role, jangan tampilkan opsi
                                    $query->whereRaw('1 = 0');
                                }
                            }
                        }
                    }
                )
                ->label('Capaian Kinerja (Indikator)')
                ->searchable()
                ->preload()
                ->live()
                ->visible(fn ($get) => filled($get('user_id') ?? null))
                ->getOptionLabelUsing(fn ($value) => \App\Models\kpi_indicator::query()->find($value)?->name ?? '-')
                ->afterStateUpdated(function ($state, $set) { // << HAPUS TYPE-HINT
                    $indicator = \App\Models\kpi_indicator::query()->find($state);
                    $set('indicator_weight_meta', $indicator?->weight ?? 0);
                    $set('indicator_target_meta', $indicator?->target_value ?? 0);
                    $set('indicator_unit_meta', $indicator?->unit ?? '');
                })
                ->required(fn ($get) => filled($get('user_id') ?? null)),

            // 3) Target Kinerja (Periode)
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
                ->label('Target Kinerja (Periode)')
                ->placeholder('Pilih kategori periode KPI')
                ->searchable()
                ->preload()
                ->live() // reactive
                ->afterStateUpdated(fn ($state, $set) => $set('kpi_indicator_id', null))
                ->visible(fn ($get) => filled($get('user_id') ?? null))
                ->required(fn ($get) => filled($get('user_id') ?? null)),
            
            

            // --- Capaian & Perhitungan ---
            TextInput::make('actual_value')
                ->label('Capaian Aktual')
                ->numeric()
                ->minValue(0)
                ->step('any')
                ->required()
                ->live()
                ->suffix('%') // << HAPUS TYPE-HINT
                ->helperText('Masukkan nilai aktual capaian indikator.'),
            

            // Poin = (Actual %) x Weight
            Placeholder::make('actual_weight_points')
                ->label('Otomatis Menghitung Total')
                ->content(function ($get, $record) {
                    $indicatorId = (int)($get('kpi_indicator_id') ?? ($record->kpi_indicator_id ?? 0));
                    $indicator   = \App\Models\kpi_indicator::query()->find($indicatorId);

                    $subTable   = \App\Models\kpi_submission::query()->getModel()->getTable();
                    $candidates = ['actual_value','actual','achievement','realisasi','realization','value','nilai','score'];
                    $actualRaw  = null;
                    foreach ($candidates as $col) {
                        if (\Illuminate\Support\Facades\Schema::hasColumn($subTable, $col)) {
                            $val = $get($col) ?? ($record->{$col} ?? null);
                            if (!is_null($val) && $val !== '') { $actualRaw = $val; break; }
                        }
                    }
                    $actual = (float)($actualRaw ?? 0);

                    $target = (float)($indicator?->target_value
                        ?? $get('indicator_target_meta')
                        ?? $get('kpi_indicator_target_meta')
                        ?? ($record->indicator_target_meta ?? 0));
                    $target = max(1, $target);

                    $weight = (float)($indicator?->weight
                        ?? $get('indicator_weight_meta')
                        ?? $get('kpi_indicator_weight_meta')
                        ?? ($record->indicator_weight_meta ?? 0));

                    $unit = strtolower(trim((string)($indicator?->unit
                        ?? $get('indicator_unit_meta')
                        ?? ($record->indicator_unit_meta ?? ''))));
                    $isPercent = str_contains($unit, '%') || str_contains($unit, 'percent') || str_contains($unit, 'persen');

                    // Persentase dihitung sederhana: actual + weight (dibatasi 0–100)
                    $percentage = max(0, min(100, round($actual + $weight, 2)));

                    // Poin = persentase aktual x weight
                    $points = round($weight * ($percentage / 100), 2);

                    // Status: jika belum memilih indikator atau belum isi aktual, tampilkan pesan default
                    if (empty($indicatorId) || $actualRaw === null) {
                        $statusAchieved = 'Kamu Belum Memilih Data';
                    } else {
                        // Tercapai bila actual == weight (toleransi desimal kecil)
                        $statusAchieved = (abs($actual - $weight) < 0.0001) ? 'Data Kamu Telah Tercapai' : 'Data Kamu Belum Tercapai';
                    }

                    return new HtmlString(
                        'Bobot Capaian Kinerja <b>' . $weight . '%</b> + Capaian Aktual <b>' . $actual . '%</b> Maka Hasilnya <b>' . $statusAchieved . '</b>.'
                    );
                }),


            Textarea::make('notes')
                ->label('Catatan')
                ->rows(3),

            // --- Bukti Pendukung ---
            Repeater::make('evidences')
                ->label('Bukti')
                ->relationship()
                ->minItems(1)
                ->collapsible()
                ->reorderableWithDragAndDrop()
                ->schema([
                    TextInput::make('label')
                        ->label('Judul')
                        ->maxLength(150)
                        ->required(),

                    TextInput::make('drive_url')
                        ->label('Link Drive/Cloud')
                        ->url()
                        ->activeUrl()
                        ->required()
                        ->helperText('Isi tautan Google Drive / OneDrive / Cloud STAH DNJ yang dapat diakses reviewer.'),
                ]),

            // --- Status (untuk reviewer) ---
            Select::make('status')
                ->options([
                    'submitted' => 'Dikirim',
                    'approved'  => 'Disetujui',
                    'rejected'  => 'Ditolak',
                ])
                ->default('submitted')
                ->visible(fn () => hexa()->can('submission.review')),

            // --- Meta tersembunyi (tidak disimpan) ---
            Hidden::make('indicator_weight_meta')->dehydrated(false),
            Hidden::make('indicator_target_meta')->dehydrated(false),
            Hidden::make('indicator_unit_meta')->dehydrated(false),
        ]);
    }
}
