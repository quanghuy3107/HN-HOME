<?php

namespace Src\Application\Admin\Services;

use Src\Infrastructure\Persistence\Eloquent\Models\UserModel;
use Src\Infrastructure\Persistence\Eloquent\Models\PropertyModel;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SystemStatisticsService
{
    /**
     * Lấy thống kê tăng trưởng người dùng và tin đăng trong 12 tháng gần nhất.
     */
    public function getGrowthStatistics(): array
    {
        $last12Months = Carbon::now()->subMonths(11)->startOfMonth();

        $userStats = UserModel::select(
            DB::raw('count(id) as total'),
            DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month")
        )
        ->where('created_at', '>=', $last12Months)
        ->groupBy('month')
        ->orderBy('month')
        ->get();

        $propertyStats = PropertyModel::select(
            DB::raw('count(id) as total'),
            DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month")
        )
        ->where('created_at', '>=', $last12Months)
        ->groupBy('month')
        ->orderBy('month')
        ->get();

        return [
            'overview' => [
                'total_users' => UserModel::count(),
                'total_properties' => PropertyModel::count(),
            ],
            'chart_data' => [
                'users' => $userStats,
                'properties' => $propertyStats
            ]
        ];
    }
}
