<?php

namespace App\Filament\Widgets;

use App\Enums\OrderStatus;
use App\Models\Order;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OrderStatsWidget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $today = now()->startOfDay();
        $thisMonth = now()->startOfMonth();

        return [
            Stat::make('Orders Today', Order::whereDate('created_at', $today)->count())
                ->description('New orders today')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('primary'),

            Stat::make('Orders This Month', Order::where('created_at', '>=', $thisMonth)->count())
                ->description('Monthly orders')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('info'),

            Stat::make('Revenue This Month',
                'Rp ' . number_format(
                    Order::where('created_at', '>=', $thisMonth)
                        ->where('status', OrderStatus::Completed)
                        ->sum('total_amount'),
                    0, ',', '.'
                )
            )
                ->description('Completed orders')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('success'),

            Stat::make('Pending Orders',
                Order::where('status', OrderStatus::PendingPayment)->count()
            )
                ->description('Awaiting payment')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make('In Progress',
                Order::where('status', OrderStatus::InProgress)->count()
            )
                ->description('Being processed')
                ->descriptionIcon('heroicon-m-arrow-path')
                ->color('primary'),

            Stat::make('Total Customers',
                \App\Models\User::role('user')->count()
            )
                ->description('Registered customers')
                ->descriptionIcon('heroicon-m-users')
                ->color('gray'),
        ];
    }
}
