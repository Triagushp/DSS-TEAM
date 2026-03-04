@extends('layout.body')

@section('konten')
<div class="p-4">

    {{-- ================= SVM ================= --}}
    <div class="card mb-5">
        <div class="card-header bg-dark text-white">
            Evaluasi Metode Support Vector Machine (SVM)
        </div>
        <div class="card-body">

            <h6>Confusion Matrix</h6>
            <table class="table table-bordered text-center mb-4">
                <thead class="table-secondary">
                    <tr>
                        <th>Actual \ Prediksi</th>
                        @foreach($labels as $label)
                            <th>{{ ucfirst($label) }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($labels as $actual)
                    <tr>
                        <th>{{ ucfirst($actual) }}</th>
                        @foreach($labels as $pred)
                            <td>{{ $matrixSVM[$actual][$pred] }}</td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <h6>Classification Report</h6>
            <table class="table table-striped text-center">
                <thead class="table-dark">
                    <tr>
                        <th>Label</th>
                        <th>Precision</th>
                        <th>Recall</th>
                        <th>F1-Score</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($metrikSVM['per_label'] as $label => $nilai)
                    <tr>
                        <td>{{ ucfirst($label) }}</td>
                        <td>{{ $nilai['precision'] }}</td>
                        <td>{{ $nilai['recall'] }}</td>
                        <td>{{ $nilai['f1'] }}</td>
                    </tr>
                    @endforeach
                    <tr class="table-warning fw-bold">
                        <td>Macro Avg</td>
                        <td>{{ $metrikSVM['macro_precision'] }}</td>
                        <td>{{ $metrikSVM['macro_recall'] }}</td>
                        <td>{{ $metrikSVM['macro_f1'] }}</td>
                    </tr>
                </tbody>
            </table>

            <div class="alert alert-success mt-3">
                <strong>Accuracy SVM:</strong> {{ $metrikSVM['accuracy'] }}
            </div>

        </div>
    </div>


    {{-- ================= NBC ================= --}}
    <div class="card">
        <div class="card-header bg-primary text-white">
            Evaluasi Metode Naive Bayes Classifier (NBC)
        </div>
        <div class="card-body">

            <h6>Confusion Matrix</h6>
            <table class="table table-bordered text-center mb-4">
                <thead class="table-secondary">
                    <tr>
                        <th>Actual \ Prediksi</th>
                        @foreach($labels as $label)
                            <th>{{ ucfirst($label) }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($labels as $actual)
                    <tr>
                        <th>{{ ucfirst($actual) }}</th>
                        @foreach($labels as $pred)
                            <td>{{ $matrixNBC[$actual][$pred] }}</td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <h6>Classification Report</h6>
            <table class="table table-striped text-center">
                <thead class="table-dark">
                    <tr>
                        <th>Label</th>
                        <th>Precision</th>
                        <th>Recall</th>
                        <th>F1-Score</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($metrikNBC['per_label'] as $label => $nilai)
                    <tr>
                        <td>{{ ucfirst($label) }}</td>
                        <td>{{ $nilai['precision'] }}</td>
                        <td>{{ $nilai['recall'] }}</td>
                        <td>{{ $nilai['f1'] }}</td>
                    </tr>
                    @endforeach
                    <tr class="table-warning fw-bold">
                        <td>Macro Avg</td>
                        <td>{{ $metrikNBC['macro_precision'] }}</td>
                        <td>{{ $metrikNBC['macro_recall'] }}</td>
                        <td>{{ $metrikNBC['macro_f1'] }}</td>
                    </tr>
                </tbody>
            </table>

            <div class="alert alert-success mt-3">
                <strong>Accuracy NBC:</strong> {{ $metrikNBC['accuracy'] }}
            </div>

        </div>
    </div>

</div>
@endsection