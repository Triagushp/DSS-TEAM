@extends('layout.body')

@section('konten')
<div class="container mt-4">

    <h3 class="mb-4">Perbandingan Metode Klasifikasi Sentimen</h3>

    <div class="row">

        <!-- CARD SVM -->
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    Support Vector Machine (SVM)
                </div>
                <div class="card-body text-center">
                    <h2>{{ $akurasiSVM }}%</h2>
                    <p>Akurasi</p>
                    <hr>
                    <p>Total Data: <strong>{{ $total }}</strong></p>
                    <p>Prediksi Benar: <strong>{{ $benarSVM }}</strong></p>
                </div>
            </div>
        </div>

        <!-- CARD NBC -->
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    Naive Bayes Classifier (NBC)
                </div>
                <div class="card-body text-center">
                    <h2>{{ $akurasiNBC }}%</h2>
                    <p>Akurasi</p>
                    <hr>
                    <p>Total Data: <strong>{{ $total }}</strong></p>
                    <p>Prediksi Benar: <strong>{{ $benarNBC }}</strong></p>
                </div>
            </div>
        </div>

    </div>

    <!-- HASIL PERBANDINGAN -->
    <div class="card mt-4 shadow">
        <div class="card-body text-center">
            <h4>Kesimpulan Perbandingan</h4>

            @if($akurasiSVM > $akurasiNBC)
                <p class="text-primary">
                    Metode <strong>SVM</strong> memiliki performa lebih baik dibandingkan NBC.
                </p>
            @elseif($akurasiNBC > $akurasiSVM)
                <p class="text-success">
                    Metode <strong>NBC</strong> memiliki performa lebih baik dibandingkan SVM.
                </p>
            @else
                <p class="text-warning">
                    Kedua metode memiliki tingkat akurasi yang sama.
                </p>
            @endif

        </div>
    </div>

</div>
@endsection