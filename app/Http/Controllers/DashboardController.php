<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DataTesting;

class DashboardController extends Controller
{
    public function index()
    {
        // =========================
        // STATISTIK DATA TESTING
        // =========================
        $totalfiksTesting = DataTesting::count();

        $totalPositif = DataTesting::where('label', 'positif')->count();
        $totalNegatif = DataTesting::where('label', 'negatif')->count();
        $totalNetral  = DataTesting::where('label', 'netral')->count();
        $totalTraining = DataTesting::where('jenis_data', 'training')->count();
        $totalTesting  = DataTesting::where('jenis_data', 'testing')->count();


        // =========================
        // DATA TERBARU
        // =========================
        $lastTesting = DataTesting::latest()->take(5)->get();

        return view('dashboard', compact(
            'totalfiksTesting',
            'totalTraining',
            'totalTesting',
            'totalPositif',
            'totalNegatif',
            'totalNetral',
            'lastTesting'
        ));
    }
}