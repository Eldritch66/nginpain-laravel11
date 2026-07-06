<?php

namespace App\Filament\Widgets;

use App\Models\Sewa;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

class PendapatanBiayaLayananChart extends ChartWidget
{
    protected ?string $heading = 'Pendapatan Biaya Layanan (6 Bulan)';

    protected function getData(): array
    {
        $months = collect();
        for ($i = 5; $i >= 0; $i--) {
            $months->push(Carbon::now()->subMonths($i)->format('Y-m'));
        }

        $data = Sewa::selectRaw("COALESCE(SUM(biaya_layanan), 0) as total, DATE_FORMAT(created_at, '%Y-%m') as bulan")
            ->whereNotNull('biaya_layanan')
            ->where('created_at', '>=', Carbon::now()->subMonths(5)->startOfMonth())
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('total', 'bulan');

        $values = $months->map(fn ($m) => (float) ($data[$m] ?? 0));

        $labels = $months->map(fn ($m) => Carbon::createFromFormat('Y-m', $m)->format('M Y'));

        return [
            'datasets' => [
                [
                    'label' => 'Biaya Layanan (Rp)',
                    'data' => $values->toArray(),
                    'borderColor' => '#f59e0b',
                    'backgroundColor' => 'rgba(245, 158, 11, 0.1)',
                    'fill' => true,
                ],
            ],
            'labels' => $labels->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
