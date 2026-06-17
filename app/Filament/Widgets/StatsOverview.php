<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Payment;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 2;

    protected function getStats(): array
    {
       $omzet = Payment::where('status_pembayaran', 'lunas')
    ->sum('jumlah_bayar');

        return [

            Stat::make('🍜 Total Menu', Product::count())
                ->description('Menu tersedia')
                ->color('success'),

            Stat::make('📂 Total Kategori', Category::count())
                ->description('Kategori makanan')
                ->color('warning'),

            Stat::make('🛒 Total Pesanan', Order::count())
                ->description('Pesanan masuk')
                ->color('primary'),

            Stat::make(
                '💰 Pendapatan',
                'Rp ' . number_format($omzet, 0, ',', '.')
            )
                ->description('Total omzet')
                ->color('danger'),
        ];
    }
}