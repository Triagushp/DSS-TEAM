<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DataTesting;

class TrainingController extends Controller
{
    // =========================
    // LIST DATA TRAINING
    // =========================
    public function index(Request $request)
    {
        $query = DataTesting::where('jenis_data', 'training');

        // fitur search
        if ($request->search) {
            $query->where('komentar', 'like', '%' . $request->search . '%');
        }

        $data = $query->orderBy('id','desc')->paginate(10);

        // statistik label
        $positif = DataTesting::where('jenis_data','training')
                    ->where('label','positif')->count();

        $netral = DataTesting::where('jenis_data','training')
                    ->where('label','netral')->count();

        $negatif = DataTesting::where('jenis_data','training')
                    ->where('label','negatif')->count();

        return view('training.index', compact(
            'data','positif','netral','negatif'
        ));
    }

    // =========================
    // RETRAIN MODEL
    // =========================
    public function retrain()
    {
        // hanya ambil data training di python
        $output = shell_exec("python3 train_model.py 2>&1");

        return redirect()->route('admin.training.index')
            ->with('success', 'Model berhasil di-train ulang!');
    }
}