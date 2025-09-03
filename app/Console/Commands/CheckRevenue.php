<?php

namespace App\Console\Commands;

use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserController;
use Illuminate\Console\Command;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\DB as FacadesDB;

class CheckRevenue extends Command
{
    protected $orderRepository;
    protected $userRepository;
    public function __construct(
        OrderController $orderRepository,
        UserController $userRepository
    ) {
        parent::__construct();
        $this->userRepository = $userRepository;
        $this->orderRepository = $orderRepository;
    }
    protected $signature = 'checkRevenue:calculate';

    protected $description = 'Tính thưởng đồng chia cho nhà phân phối';

    public function schedule(Schedule $schedule)
    {
        $schedule->command(static::class)->monthlyOn(1, '01:00');
    }
    public function handle()
    {
        $month = Carbon::now()->subMonth()->month;
        $year  = Carbon::now()->year;

        $this->info("Tính thưởng đồng chia");

        FacadesDB::transaction(function () use ($month, $year) {
            $users = User::all();
            $sumInMonth = $this->orderRepository->sumRevenue($month, $year);
            $sumReward = $sumInMonth / 100;

            $userPass = [];
            foreach ($users as $user) {
                // if user pass both condition self and children then add to list user pass
                $isPassSelf = $this->userRepository->conditionSelf($user->id);
                $isPassChildren = $this->userRepository->conditionChildren($user->id);
                if ($isPassSelf && $isPassChildren) {
                    $userPass[] = $user->id;
                }
            }
            $countUserPass = count($userPass);

            if ($countUserPass > 0) {
                $rewardPerUser = $sumReward / $countUserPass;
                foreach ($userPass as $userId) {
                    $user = User::find($userId);
                    $user->update([
                        'pass_in_month' => 1,
                        'total_reward' => $rewardPerUser,
                    ]);
                }
            }
        });

        $this->info("Đã tính thưởng đồng chia");
    }
}
