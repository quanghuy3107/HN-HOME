<?php

namespace Src\Interfaces\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Src\Application\Admin\Services\SystemStatisticsService;
use Illuminate\Http\JsonResponse;

class AdminStatisticsController extends Controller
{
    public function __construct(
        private SystemStatisticsService $statisticsService
    ) {}

    public function growth(): JsonResponse
    {
        $stats = $this->statisticsService->getGrowthStatistics();
        return response()->json($stats);
    }
}
