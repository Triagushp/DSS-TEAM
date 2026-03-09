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
        $data = DataTesting::where('jenis_data','testing')
                ->orderBy('id','desc')
                ->paginate(10);

        return view('testing.index', compact('data'));
    }

    // =========================
    // HALAMAN SVM
    // =========================
    public function svmIndex()
    {
        $data = DataTesting::where('jenis_data','testing')
                ->orderBy('id','desc')
                ->paginate(10);

        return view('testing.svm', compact('data'));
    }

    // =========================
    // PROSES UJI SVM (BULK)
    // =========================
    public function ujiSVM()
    {
        set_time_limit(300);
        
        DataTesting::where('jenis_data', 'testing')
            ->update(['prediksi_svm' => null]);

        $python = "C:\\Users\\ASUS\\AppData\\Local\\Programs\\Python\\Python314\\python.exe";
        $script = base_path("bulk_predict.py");

        shell_exec("\"$python\" \"$script\" svm");

        $total = DataTesting::where('jenis_data','testing')->count();

        $benar = DataTesting::where('jenis_data','testing')
                    ->whereColumn('label','prediksi_svm')
                    ->count();

        $akurasi = $total ? ($benar / $total) * 100 : 0;

        return redirect()->route('admin.testing.svm')
            ->with('akurasi', round($akurasi,2));
    }

    // =========================
    // HALAMAN NBC
    // =========================
    public function nbcIndex()
    {
        $data = DataTesting::where('jenis_data','testing')
                ->orderBy('id','desc')
                ->paginate(10);

        return view('testing.nbc', compact('data'));
    }

    // =========================
    // PROSES UJI NBC (BULK)
    // =========================
    public function ujiNBC()
    {
        set_time_limit(300);
        
        DataTesting::where('jenis_data', 'testing')
            ->update(['prediksi_nbc' => null]);

        $python = "C:\\Users\\ASUS\\AppData\\Local\\Programs\\Python\\Python314\\python.exe";
        $script = base_path("bulk_predict.py");

        shell_exec("\"$python\" \"$script\" nbc");

        $total = DataTesting::where('jenis_data','testing')->count();

        $benar = DataTesting::where('jenis_data','testing')
                    ->whereColumn('label','prediksi_nbc')
                    ->count();

        $akurasi = $total ? ($benar / $total) * 100 : 0;

        return redirect()->route('admin.testing.nbc')
            ->with('akurasi', round($akurasi,2));
    }

    // =========================
    // HALAMAN PERBANDINGAN
    // =========================
    public function perbandingan()
    {
        $total = DataTesting::where('jenis_data','testing')->count();

        $benarSVM = DataTesting::where('jenis_data','testing')
                        ->whereColumn('label','prediksi_svm')
                        ->count();

        $benarNBC = DataTesting::where('jenis_data','testing')
                        ->whereColumn('label','prediksi_nbc')
                        ->count();

        $akurasiSVM = $total ? ($benarSVM/$total)*100 : 0;
        $akurasiNBC = $total ? ($benarNBC/$total)*100 : 0;

        return view('testing.perbandingan', [
            'total' => $total,
            'akurasiSVM' => round($akurasiSVM,2),
            'akurasiNBC' => round($akurasiNBC,2),
            'benarSVM' => $benarSVM,
            'benarNBC' => $benarNBC,
        ]);
    }

    // =========================
    // EVALUASI LENGKAP
    // =========================
    public function evaluasiLengkap()
    {
        $data = DataTesting::where('jenis_data','testing')->get();

        $labels = ['positif','netral','negatif'];

        $matrixSVM = [];
        $matrixNBC = [];

        foreach ($labels as $actual) {
            foreach ($labels as $pred) {

                $matrixSVM[$actual][$pred] =
                    $data->where('label',$actual)
                         ->where('prediksi_svm',$pred)
                         ->count();

                $matrixNBC[$actual][$pred] =
                    $data->where('label',$actual)
                         ->where('prediksi_nbc',$pred)
                         ->count();
            }
        }

        $metrikSVM = $this->hitungMetrik($matrixSVM,$labels);
        $metrikNBC = $this->hitungMetrik($matrixNBC,$labels);

        return view('testing.evaluasi_lengkap',
            compact('labels','matrixSVM','matrixNBC','metrikSVM','metrikNBC')
        );
    }

    // =========================
    // HITUNG METRIK EVALUASI
    // =========================
    private function hitungMetrik($matrix, $labels)
    {
        $hasil = [];
        $total = 0;
        $benar = 0;

        foreach ($labels as $label) {

            $TP = $matrix[$label][$label] ?? 0;
            $FP = 0;
            $FN = 0;

            foreach ($labels as $l) {
                if ($l != $label) {
                    $FP += $matrix[$l][$label] ?? 0;
                    $FN += $matrix[$label][$l] ?? 0;
                }
            }

            $precision = ($TP + $FP) ? $TP / ($TP + $FP) : 0;
            $recall    = ($TP + $FN) ? $TP / ($TP + $FN) : 0;
            $f1        = ($precision + $recall)
                            ? 2 * ($precision * $recall) / ($precision + $recall)
                            : 0;

            $hasil[$label] = [
                'precision' => round($precision,3),
                'recall'    => round($recall,3),
                'f1'        => round($f1,3),
            ];

            $benar += $TP;
        }

        foreach ($labels as $a) {
            foreach ($labels as $p) {
                $total += $matrix[$a][$p] ?? 0;
            }
        }

        $accuracy = $total ? round($benar/$total,3) : 0;

        $macroPrecision = round(collect($hasil)->avg('precision'),3);
        $macroRecall    = round(collect($hasil)->avg('recall'),3);
        $macroF1        = round(collect($hasil)->avg('f1'),3);

        return [
            'per_label' => $hasil,
            'accuracy' => $accuracy,
            'macro_precision' => $macroPrecision,
            'macro_recall' => $macroRecall,
            'macro_f1' => $macroF1
        ];
    }

    // =========================
    // BAGI DATA 80:20
    // =========================
    public function bagiData()
    {
        $data = DataTesting::inRandomOrder()->get();
        $total = $data->count();
        $batas = floor($total * 0.8);

        foreach ($data as $index => $item) {
            $item->jenis_data = $index < $batas ? 'training' : 'testing';
            $item->save();
        }

        return back()->with('success','Data berhasil dibagi 80:20');
    }
}