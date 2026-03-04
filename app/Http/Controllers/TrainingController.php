<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DataTraining;

class TrainingController extends Controller
{
    // =========================
    // LIST DATA TRAINING
    // =========================
    public function index(Request $request)
    {
        $query = DataTraining::query();

        if ($request->search) {
            $query->where('komentar', 'like', '%' . $request->search . '%');
        }

        $data = $query->paginate(10);

        return view('training.index', compact('data'));
    }

    // =========================
    // FORM TAMBAH
    // =========================
    public function create()
    {
        return view('testing.create');
    }

    // =========================
    // SIMPAN DATA
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'komentar' => 'required',
            'label' => 'required'
        ]);

        DataTraining::create($request->all());

        return redirect()->route('admin.training.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    // =========================
    // FORM EDIT
    // =========================
    public function edit($id)
    {
        $data = DataTraining::findOrFail($id);
        return view('admin.training.edit', compact('data'));
    }

    // =========================
    // UPDATE
    // =========================
    public function update(Request $request, $id)
    {
        $data = DataTraining::findOrFail($id);
        $data->update($request->all());

        return redirect()->route('admin.training.index')
            ->with('success', 'Data berhasil diupdate');
    }

    // =========================
    // DELETE
    // =========================
    public function delete($id)
    {
        DataTraining::findOrFail($id)->delete();

        return redirect()->route('admin.training.index')
            ->with('success', 'Data berhasil dihapus');
    }

    // =========================
    // RETRAIN MODEL
    // =========================
    public function retrain()
    {
        $output = shell_exec("python3 train_model.py");

        return redirect()->route('admin.training.index')
            ->with('success', 'Model berhasil di-train ulang!');
    }
}
