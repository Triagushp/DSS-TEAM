@extends('layout.body')

@section('konten')
<div class="container-fluid py-4">

    <h4 class="fw-bold mb-4">
        📊 Evaluasi & Confusion Matrix
    </h4>

    {{-- ================= SVM ================= --}}
    <div class="card shadow-sm border-0 mb-5 rounded-4">
        <div class="card-header bg-success text-white rounded-top-4">
            <h5 class="mb-0">Support Vector Machine (SVM)</h5>
        </div>

        <div class="card-body">

            {{-- Accuracy --}}
            <div class="mb-4 text-end">
                <span class="badge bg-success fs-6 px-4 py-2">
                    Accuracy: {{ number_format($metrikSVM['accuracy'], 2) }}%
                </span>
            </div>

            {{-- Confusion Matrix --}}
            <h6 class="fw-semibold mb-3">Confusion Matrix</h6>
            <div class="table-responsive mb-4">
                <table class="table table-bordered text-center align-middle">
                    <thead class="table-light">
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
                            <th class="table-light">{{ ucfirst($actual) }}</th>
                            @foreach($labels as $pred)
                                <td class="fw-semibold">
                                    {{ $matrixSVM[$actual][$pred] }}
                                </td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Classification Report --}}
            <h6 class="fw-semibold mb-3">Classification Report</h6>
            <div class="table-responsive">
                <table class="table table-hover text-center align-middle">
                    <thead class="table-secondary">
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
                            <td class="fw-semibold">{{ ucfirst($label) }}</td>
                            <td>{{ number_format($nilai['precision'], 3) }}</td>
                            <td>{{ number_format($nilai['recall'], 3) }}</td>
                            <td>{{ number_format($nilai['f1'], 3) }}</td>
                        </tr>
                        @endforeach
                        <tr class="table-warning fw-bold">
                            <td>Macro Average</td>
                            <td>{{ number_format($metrikSVM['macro_precision'], 3) }}</td>
                            <td>{{ number_format($metrikSVM['macro_recall'], 3) }}</td>
                            <td>{{ number_format($metrikSVM['macro_f1'], 3) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>


    {{-- ================= NBC ================= --}}
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-header bg-primary text-white rounded-top-4">
            <h5 class="mb-0">Naive Bayes Classifier (NBC)</h5>
        </div>

        <div class="card-body">

            <div class="mb-4 text-end">
                <span class="badge bg-primary fs-6 px-4 py-2">
                    Accuracy: {{ number_format($metrikNBC['accuracy'], 2) }}%
                </span>
            </div>

            {{-- Confusion Matrix --}}
            <h6 class="fw-semibold mb-3">Confusion Matrix</h6>
            <div class="table-responsive mb-4">
                <table class="table table-bordered text-center align-middle">
                    <thead class="table-light">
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
                            <th class="table-light">{{ ucfirst($actual) }}</th>
                            @foreach($labels as $pred)
                                <td class="fw-semibold">
                                    {{ $matrixNBC[$actual][$pred] }}
                                </td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Classification Report --}}
            <h6 class="fw-semibold mb-3">Classification Report</h6>
            <div class="table-responsive">
                <table class="table table-hover text-center align-middle">
                    <thead class="table-secondary">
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
                            <td class="fw-semibold">{{ ucfirst($label) }}</td>
                            <td>{{ number_format($nilai['precision'], 3) }}</td>
                            <td>{{ number_format($nilai['recall'], 3) }}</td>
                            <td>{{ number_format($nilai['f1'], 3) }}</td>
                        </tr>
                        @endforeach
                        <tr class="table-warning fw-bold">
                            <td>Macro Average</td>
                            <td>{{ number_format($metrikNBC['macro_precision'], 3) }}</td>
                            <td>{{ number_format($metrikNBC['macro_recall'], 3) }}</td>
                            <td>{{ number_format($metrikNBC['macro_f1'], 3) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>
@endsection