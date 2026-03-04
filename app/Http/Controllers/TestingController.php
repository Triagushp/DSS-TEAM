<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DataTesting;

class TestingController extends Controller
{
    // =========================
    // HALAMAN DATA TESTING
    // =========================
    public function index()
    {
        $data = DataTesting::paginate(10);
        return view('testing.index', compact('data'));
    }

    // =========================
    // HALAMAN SVM
    // =========================
    public function svmIndex()
    {
        $data = DataTesting::paginate(10);
        return view('testing.svm', compact('data'));
    }

    // =========================
    // PROSES UJI SVM (BULK)
    // =========================
    public function ujiSVM()
    {
        set_time_limit(300);

        $python = "C:\\Users\\ASUS\\AppData\\Local\\Programs\\Python\\Python314\\python.exe";
        $script = base_path("bulk_predict.py");

        $command = "\"$python\" \"$script\" svm";

        shell_exec($command);

        // Hitung akurasi langsung dari database
        $total = DataTesting::count();

        if ($total == 0) {
            $akurasi = 0;
        } else {
            $benar = DataTesting::whereColumn('label', 'prediksi_svm')->count();
            $akurasi = ($benar / $total) * 100;
        }

        return redirect()->route('admin.testing.svm')
            ->with('akurasi', round($akurasi, 2));
    }

    // =========================
    // HALAMAN NBC
    // =========================
    public function nbcIndex()
    {
        $data = DataTesting::paginate(10);
        return view('testing.nbc', compact('data'));
    }

    // =========================
    // PROSES UJI NBC (BULK)
    // =========================
    public function ujiNBC()
    {
        set_time_limit(300);

        $python = "C:\\Users\\ASUS\\AppData\\Local\\Programs\\Python\\Python314\\python.exe";
        $script = base_path("bulk_predict.py");

        $command = "\"$python\" \"$script\" nbc";

        shell_exec($command);

        // Hitung akurasi langsung dari database
        $total = DataTesting::count();

        if ($total == 0) {
            $akurasi = 0;
        } else {
            $benar = DataTesting::whereColumn('label', 'prediksi_nbc')->count();
            $akurasi = ($benar / $total) * 100;
        }

        return redirect()->route('admin.testing.nbc')
            ->with('akurasi', round($akurasi, 2));
    }

    // =========================
    // HALAMAN PERBANDINGAN
    // =========================
    public function perbandingan()
    {
        $total = DataTesting::count();

        if ($total == 0) {
            return view('testing.perbandingan', [
                'total' => 0,
                'akurasiSVM' => 0,
                'akurasiNBC' => 0,
                'benarSVM' => 0,
                'benarNBC' => 0,
            ]);
        }

        $benarSVM = DataTesting::whereColumn('label', 'prediksi_svm')->count();
        $benarNBC = DataTesting::whereColumn('label', 'prediksi_nbc')->count();

        $akurasiSVM = ($benarSVM / $total) * 100;
        $akurasiNBC = ($benarNBC / $total) * 100;

        return view('testing.perbandingan', [
            'total' => $total,
            'akurasiSVM' => round($akurasiSVM, 2),
            'akurasiNBC' => round($akurasiNBC, 2),
            'benarSVM' => $benarSVM,
            'benarNBC' => $benarNBC,
        ]);
    }

        public function evaluasiLengkap()
    {
        $data = \App\Models\DataTesting::all();

        $labels = ['positif', 'netral', 'negatif'];

        $matrixSVM = [];
        $matrixNBC = [];

        foreach ($labels as $actual) {
            foreach ($labels as $pred) {
                $matrixSVM[$actual][$pred] =
                    $data->where('label', $actual)
                        ->where('prediksi_svm', $pred)
                        ->count();

                $matrixNBC[$actual][$pred] =
                    $data->where('label', $actual)
                        ->where('prediksi_nbc', $pred)
                        ->count();
            }
        }

        $metrikSVM = $this->hitungMetrik($matrixSVM, $labels);
        $metrikNBC = $this->hitungMetrik($matrixNBC, $labels);

        return view('testing.evaluasi_lengkap',
            compact('labels','matrixSVM','matrixNBC','metrikSVM','metrikNBC')
        );
    }

    private function hitungMetrik($matrix, $labels)
    {
        $hasil = [];
        $total = 0;
        $benar = 0;

        foreach ($labels as $label) {

            $TP = $matrix[$label][$label];

            $FP = 0;
            $FN = 0;

            foreach ($labels as $l) {
                if ($l != $label) {
                    $FP += $matrix[$l][$label];
                    $FN += $matrix[$label][$l];
                }
            }

            $TN = 0;
            foreach ($labels as $a) {
                foreach ($labels as $p) {
                    if ($a != $label && $p != $label) {
                        $TN += $matrix[$a][$p];
                    }
                }
            }

            $precision = ($TP + $FP) ? $TP / ($TP + $FP) : 0;
            $recall    = ($TP + $FN) ? $TP / ($TP + $FN) : 0;
            $f1        = ($precision + $recall) ?
                        2 * ($precision * $recall) / ($precision + $recall) : 0;

            $hasil[$label] = [
                'precision' => round($precision, 3),
                'recall'    => round($recall, 3),
                'f1'        => round($f1, 3),
            ];

            $benar += $TP;
        }

        foreach ($labels as $a) {
            foreach ($labels as $p) {
                $total += $matrix[$a][$p];
            }
        }

        $accuracy = $total ? round($benar / $total, 3) : 0;

        // Macro Average
        $macroPrecision = round(collect($hasil)->avg('precision'), 3);
        $macroRecall    = round(collect($hasil)->avg('recall'), 3);
        $macroF1        = round(collect($hasil)->avg('f1'), 3);

        return [
            'per_label' => $hasil,
            'accuracy' => $accuracy,
            'macro_precision' => $macroPrecision,
            'macro_recall' => $macroRecall,
            'macro_f1' => $macroF1
        ];
    }

}