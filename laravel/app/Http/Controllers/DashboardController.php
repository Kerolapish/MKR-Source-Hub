<?php

namespace App\Http\Controllers;

use App\Models\Contractor;
use App\Models\HardwareItem;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $totalHardware = HardwareItem::count();
        $totalContractors = Contractor::count();

        $recentHardware = HardwareItem::with('supplier')
            ->latest('created_at')
            ->limit(5)
            ->get();

        $categoryStats = HardwareItem::query()
            ->selectRaw('category, COUNT(*) AS total')
            ->groupBy('category')
            ->orderByDesc('total')
            ->get();

        return view('dashboard', compact(
            'totalHardware',
            'totalContractors',
            'recentHardware',
            'categoryStats'
        ));
    }
}
