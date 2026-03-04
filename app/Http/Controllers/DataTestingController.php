<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DataTesting;
use PhpOffice\PhpSpreadsheet\IOFactory;

class DataTestingController extends Controller
{
    public function importForm()
    {
    return view('testing.create');
    }
    public function import(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:xlsx,xls'
    ]);

    $spreadsheet = IOFactory::load(
        $request->file('file')->getPathname()
    );

    $rows = $spreadsheet->getActiveSheet()->toArray();

    foreach ($rows as $index => $row) {

        if ($index == 0) continue; // skip header

        $komentar = trim($row[0] ?? '');

        // Skip jika komentar kosong
        if ($komentar == '') {
            continue;
        }

        $label = strtolower(trim($row[1] ?? ''));

        DataTesting::create([
            'komentar' => $komentar,
            'label'    => $label ?: null,
        ]);
    }

    return back()->with('success', 'Data berhasil diimport!');
}
}