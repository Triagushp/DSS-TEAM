@extends('layout.body')

@section('konten')

<h3 class="fw-bold mb-2">Dashboard Analisis Sentimen</h3>
<p class="text-muted">
    Selamat datang, <strong>{{ Auth::user()->name }}</strong> 👋  
    Berikut ringkasan hasil klasifikasi sentimen hari ini.
</p>

{{-- STAT CARDS --}}
<div class="row mb-4">

    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <h6 class="text-muted">Total Keseluruhan Data </h6>
                <h3 class="fw-bold text-primary">{{ $totalfiksTesting }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <h6 class="text-muted">Sentimen Positif</h6>
                <h3 class="fw-bold text-success">{{ $totalPositif }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <h6 class="text-muted">Sentimen Negatif</h6>
                <h3 class="fw-bold text-danger">{{ $totalNegatif }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <h6 class="text-muted">Sentimen Netral</h6>
                <h3 class="fw-bold text-secondary">{{ $totalNetral }}</h3>
            </div>
        </div>
    </div>

</div>


{{{-- DATASET INFO --}}
<div class="row mb-4">

    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <h5 class="fw-bold">Jumlah Data Training</h5>
                <h3 class="text-primary">{{ $totalTraining }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <h5 class="fw-bold">Jumlah Data Testing</h5>
                <h3 class="text-success">{{ $totalTesting }}</h3>
            </div>
        </div>
    </div>

</div>


{{-- DATA TERBARU --}}
<div class="card shadow-sm border-0">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Data Testing Terbaru</h5>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Komentar</th>
                        <th>Label Asli</th>
                        <th>Prediksi SVM</th>
                        <th>Prediksi NBC</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($lastTesting as $data)
                    <tr>
                        <td>{{ Str::limit($data->komentar, 50) }}</td>
                        <td>
                            <span class="badge bg-secondary">
                                {{ ucfirst($data->label) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-primary">
                                {{ ucfirst($data->prediksi_svm) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-success">
                                {{ ucfirst($data->prediksi_nbc) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>

@endsection