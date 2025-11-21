<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;

class SubmissionOverview extends StatsOverviewWidget
{
    protected ?string $pollingInterval = '5s';
    // dYs jangan static
    protected function getHeading(): string
    {
        return 'Ringkasan Kinerja Jabatan';
    }

    protected function getStats(): array
    {
        // Perlakukan status non-draft sebagai laporan yang sudah dikirim.
        $submittedStatuses = ['submitted', 'approved', 'rejected'];

        $submittedUserNames = DB::table('kpi_submissions as ks')
            ->join('users as u', 'u.id', '=', 'ks.user_id')
            ->whereIn('ks.status', $submittedStatuses)
            ->select('u.name')
            ->distinct()
            ->orderBy('u.name')
            ->pluck('u.name');

        $submittedUserCount = $submittedUserNames->count();
        $userPreview = $submittedUserNames->take(3)->implode(', ');
        $userDescription = $submittedUserCount > 0
            ? 'Sudah lapor: ' . $userPreview . ($submittedUserCount > 3 ? ' +' . ($submittedUserCount - 3) . ' lainnya' : '')
            : 'Belum ada laporan masuk.';

        $sentReports = DB::table('kpi_submissions')
            ->whereIn('status', $submittedStatuses)
            ->count();

        $draftReports = DB::table('kpi_submissions')
            ->where('status', 'draft')
            ->count();

        $totalIndicators = DB::table('kpi_indicators')->count();

        $indicatorsReported = DB::table('kpi_indicators as ki')
            ->whereExists(function ($query) use ($submittedStatuses) {
                $query->select(DB::raw(1))
                    ->from('kpi_submissions as ks')
                    ->whereColumn('ks.kpi_indicator_id', 'ki.id')
                    ->whereIn('ks.status', $submittedStatuses);
            })
            ->count();

        $coverage = $totalIndicators > 0
            ? round(($indicatorsReported / $totalIndicators) * 100, 1)
            : 0.0;

        $indicatorsMissing = max($totalIndicators - $indicatorsReported, 0);

        return [
            Stat::make('Pengguna Kirim Laporan', $submittedUserCount)
                ->description($userDescription)
                ->icon('heroicon-o-user-circle')
                ->color($submittedUserCount > 0 ? 'success' : 'danger'),

            Stat::make('Total Laporan KPI', $sentReports)
                ->description(
                    $draftReports > 0
                        ? "{$sentReports} laporan terkirim, {$draftReports} draft."
                        : 'Semua laporan sudah dikirim.'
                )
                ->icon('heroicon-o-clipboard-document-check')
                ->color(match (true) {
                    $sentReports > 0 && $draftReports === 0 => 'success',
                    $sentReports > 0 => 'warning',
                    default => 'danger',
                }),

            Stat::make(
                'Indikator Terlapor',
                $totalIndicators > 0 ? "{$indicatorsReported}/{$totalIndicators}" : '0/0'
            )
                ->description("Cakupan {$coverage}% terhadap KPI indicator.")
                ->icon('heroicon-o-chart-bar')
                ->color(match (true) {
                    $coverage >= 100 => 'success',
                    $coverage >= 50 => 'warning',
                    default => 'danger',
                }),

            Stat::make('Indikator Belum Sesuai', $indicatorsMissing)
                ->description('Perlu laporan agar sesuai dengan daftar KPI indicator.')
                ->icon('heroicon-o-exclamation-triangle')
                ->color($indicatorsMissing === 0 ? 'success' : 'danger'),
        ];
    }
}

