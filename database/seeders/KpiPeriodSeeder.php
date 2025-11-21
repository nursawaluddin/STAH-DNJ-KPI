<?php

namespace Database\Seeders;

use App\Models\kpi_period;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class KpiPeriodSeeder extends Seeder
{
    /**
     * Seed KPI periods for the current academic year so KPI Submissions
     * always have at least one category/target to choose from.
     */
    public function run(): void
    {
        $year = (int) now()->format('Y');

        $templates = [
            [
                'label' => 'Semester Ganjil',
                'start' => [1, 1],
                'end'   => [6, 30],
            ],
            [
                'label' => 'Semester Genap',
                'start' => [7, 1],
                'end'   => [12, 31],
            ],
            [
                'label' => 'Program Strategis Tahunan',
                'start' => [1, 1],
                'end'   => [12, 31],
            ],
        ];

        foreach ($templates as $template) {
            $startsAt = Carbon::create($year, $template['start'][0], $template['start'][1])->startOfDay();
            $endsAt   = Carbon::create($year, $template['end'][0], $template['end'][1])->endOfDay();

            kpi_period::withTrashed()->updateOrCreate(
                [
                    'name' => "{$template['label']} {$year}",
                    'year' => $year,
                ],
                [
                    'starts_at' => $startsAt,
                    'ends_at'   => $endsAt,
                    'is_locked' => false,
                    'semester'  => null,
                ]
            );
        }
    }
}

