@extends('layout.body')

@section('konten')
<div class="container mt-4">

    <div class="row">
        <div class="col-md-8 offset-md-2">

            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        📂 Import Data Testing (Excel)
                    </h5>
                </div>

                <div class="card-body">

                    {{-- Notifikasi sukses --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    {{-- Notifikasi error --}}
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.testing.import') }}" 
                          method="POST" 
                          enctype="multipart/form-data">

                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                Pilih File Excel
                            </label>

                            <input type="file" 
                                   name="file" 
                                   class="form-control" 
                                   accept=".xlsx,.xls" 
                                   required>

                            <div class="form-text">
                                Format file:
                                <ul class="mb-0">
                                    <li>Kolom 1: <strong>komentar</strong></li>
                                    <li>Kolom 2: <strong>label</strong> (opsional)</li>
                                </ul>
                                Ekstensi yang diperbolehkan: .xlsx / .xls
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.testing.index') }}" 
                               class="btn btn-secondary">
                                ← Kembali
                            </a>

                            <button type="submit" 
                                    class="btn btn-success">
                                Upload & Import
                            </button>
                        </div>

                    </form>

                </div>
            </div>

            {{-- Card Informasi --}}
            <div class="card mt-3 border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="fw-bold">📌 Keterangan:</h6>
                    <ul class="mb-0">
                        <li>Data testing digunakan untuk menguji performa model.</li>
                        <li>Pastikan format header Excel sesuai: <b>komentar</b>, <b>label</b>.</li>
                        <li>Jika label dikosongkan, sistem hanya akan menampilkan hasil prediksi.</li>
                    </ul>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection