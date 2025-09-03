<?php

namespace App\Repository;

use App\Models\User;
use Carbon\Carbon;

class UserRepository
{
    /**
     * check condition self revenue greater than 5m in last month and continuous greater than 3
     */
    public function conditionSelf($id)
    {
        $month = Carbon::now()->subMonth()->month;
        $year  = Carbon::now()->year;
        $user = User::with('orders')->find($id);

        $totalAmount = $user->orders()
            ->whereYear('order_date', $year)
            ->whereMonth('order_date', $month)
            ->sum('amount') ?? 0;

        if ($totalAmount >= 5000000 && $user->continuous >= 3) {
            $user->update(['continuous' => $user->continuous + 1]);
            return true;
        } else if ($totalAmount < 5000000) {
            $user->update(['continuous' => 0]);
            return false;
        } else {
            return false;
        }
    }
    /**
     * check condition children revenue greater than 250m in last month and continuous for parent greater than 3
     */
    public function conditionChildren($id)
    {
        $month = Carbon::now()->subMonth()->month;
        $year  = Carbon::now()->year;
        $user = User::with('children.orders')->find($id);

        $countChildPass = 0;
        foreach ($user->children as $child) {
            $totalAmount = $child->orders()
                ->whereYear('order_date', $year)
                ->whereMonth('order_date', $month)
                ->sum('amount') ?? 0;
            if ($totalAmount >= 250000000 && $child->continuous_children >= 3) {
                $countChildPass++;
                $child->update(['continuous_children' => $child->continuous_children + 1]);
            } else if ($totalAmount < 250000000) {
                $child->update(['continuous_children' => 0]);
            }
        }
        if ($countChildPass >= 2) {
            return true;
        }
        return false;
    }
}
