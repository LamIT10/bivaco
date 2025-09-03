<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Repository\UserRepository;
use Carbon\Carbon;

class UserController extends Controller
{
    protected $userRepository;
    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }
    public function index()
    {
        $users = User::with([
            'children',
            'orders' => function ($query) {
                $query->selectRaw('user_id, SUM(amount) as total_revenue')
                      ->whereBetween('order_date', [now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()])
                      ->groupBy('user_id');
            }
        ])->get();
        return view('users.index', compact('users'));
    }
    public function conditionSelf($id)
    {
        $success = $this->userRepository->conditionSelf($id);
        return $success;
    }
    public function conditionChildren($id)
    {
        $success = $this->userRepository->conditionChildren($id);
        return $success;
    }
}
