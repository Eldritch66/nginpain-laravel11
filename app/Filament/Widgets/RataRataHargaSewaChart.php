<?php

namespace App\Filament\Widgets;

use App\Models\Properti;
use Filament\Widgets\ChartWidget;

class RataRataHargaSewaChart extends ChartWidget
{
    protected ?string $heading = 'Rata-rata Harga Sewa per Tipe';

    protected function getData(): array
    {
        $data = Properti::selectRaw('AVG(harga_per_bulan) as rata_rata, tipe')
            ->groupBy('tipe')
            ->pluck('rata_rata', 'tipe');

        $tipeLabels = [
            'kost' => 'Kost',
            'kontrakan' => 'Kontrakan',
        ];

        $colors = [
            'kost' => '#3b82f6',
            'kontrakan' => '#f97316',
        ];

        $labels = [];
        $values = [];
        $bgColors = [];

        foreach (['kost', 'kontrakan'] as $tipe) {
            $labels[] = $tipeLabels[$tipe];
            $values[] = round((float) ($data[$tipe] ?? 0), 0);
            $bgColors[] = $colors[$tipe];
        }

        return [
            'datasets' => [
                [
                    'label' => 'Rata-rata (Rp)',
                    'data' => $values,
                    'backgroundColor' => $bgColors,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
