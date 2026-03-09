<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DataTesting;
use PhpOffice\PhpSpreadsheet\IOFactory;

class DataTestingController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX - Menampilkan Semua Data
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $query = DataTesting::query();

        // Fitur search
        if ($request->search) {
            $query->where('komentar', 'like', '%' . $request->search . '%');
        }

        $data = $query->orderBy('id', 'desc')->paginate(10);

        return view('testing.index', compact('data'));
    }

    /*
    |--------------------------------------------------------------------------
    | FORM IMPORT
    |--------------------------------------------------------------------------
    */
    public function importForm()
    {
        return view('testing.create');
    }

    /*
    |--------------------------------------------------------------------------
    | IMPORT DATA EXCEL
    |--------------------------------------------------------------------------
    */
   public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load(
            $request->file('file')->getPathname()
        );

        $rows = $spreadsheet->getActiveSheet()->toArray();

        foreach ($rows as $index => $row) {

            if ($index == 0) continue; // skip header

            // Karena ada kolom nomor
            $komentar = trim($row[1] ?? '');
            $label    = strtolower(trim($row[2] ?? ''));

            if ($komentar == '') continue;

            // Validasi agar sesuai ENUM database
            if (!in_array($label, ['positif','negatif','netral'])) {
                continue;
            }

            DataTesting::create([
                'komentar'   => $komentar,
                'label'      => $label,
                'jenis_data' => null
            ]);
        }

        return redirect()->route('admin.testing.index')
            ->with('success', 'Data berhasil diimport!');
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT DATA
    |--------------------------------------------------------------------------
    */
    public function edit($id)
    {
        $data = DataTesting::findOrFail($id);
        return view('testing.edit', compact('data'));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE DATA
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, $id)
    {
        $request->validate([
            'komentar' => 'required',
            'label'    => 'nullable|in:positif,netral,negatif'
        ]);

        $data = DataTesting::findOrFail($id);

        $data->update([
            'komentar' => $request->komentar,
            'label'    => $request->label,
        ]);

        return redirect()->route('admin.testing.index')
            ->with('success', 'Data berhasil diperbarui.');
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE DATA
    |--------------------------------------------------------------------------
    */
    public function delete($id)
    {
        $data = DataTesting::findOrFail($id);
        $data->delete();

        return back()->with('success', 'Data berhasil dihapus.');
    }

    /*
    |--------------------------------------------------------------------------
    | BAGI DATA 80:20 (Training & Testing)
    |--------------------------------------------------------------------------
    */
    public function bagiData()
    {
        $data = DataTesting::inRandomOrder()->get();

        $total = $data->count();
        $batas = floor($total * 0.8);

        foreach ($data as $index => $item) {
            $item->jenis_data = $index < $batas ? 'training' : 'testing';
            $item->save();
        }

        return back()->with('success', 'Data berhasil dibagi 80% training dan 20% testing.');
    }
}