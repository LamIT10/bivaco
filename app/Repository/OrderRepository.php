<?php

namespace App\Repository;

use App\Models\Order;

class OrderRepository
{
    public function sumRevenue($month, $year)
    {
        $totalInMonth = Order::whereMonth('order_date', $month)
            ->whereYear('order_date', $year)
            ->sum('amount');
        return $totalInMonth;
    }
}
