@extends('layout.body')

@section('konten')
<div class="d-flex">
    <div class="flex-fill p-4">

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0">
                    UJI DATA KOMENTAR DENGAN METODE NAIVE BAYES CLASSIFIER (NBC)
                </h6>

                {{-- Tombol Uji Semua Data --}}
                <form action="{{ route('admin.testing.nbc.uji') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-primary">
                        Uji Semua Data
                    </button>
                </form>
            </div>

            <div class="card-body">

                {{-- Tampilkan Akurasi Jika Ada --}}
                @if(session('akurasi') !== null)
                    <div class="alert alert-success">
                        <strong>Akurasi NBC:</strong> {{ session('akurasi') }}%
                    </div>
                @endif

                <div class="d-flex justify-content-between mb-3">
                    <div>
                        Show 10 entries
                    </div>
                    <div>
                        <input type="text"
                               class="form-control form-control-sm"
                               placeholder="Search..."
                               style="width:200px;">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped text-center align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Komentar</th>
                                <th>Label Asli</th>
                                <th>Prediksi NBC</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data as $index => $row)
                            <tr>
                                <td>{{ $data->firstItem() + $index }}</td>
                                <td class="text-start">{{ $row->komentar }}</td>
                                <td>
                                    <span class="badge bg-dark">
                                        {{ ucfirst($row->label) }}
                                    </span>
                                </td>
                                <td>
                                    @if($row->prediksi_nbc == 'positif')
                                        <span class="badge bg-success">Positif</span>
                                    @elseif($row->prediksi_nbc == 'netral')
                                        <span class="badge bg-warning text-dark">Netral</span>
                                    @elseif($row->prediksi_nbc == 'negatif')
                                        <span class="badge bg-danger">Negatif</span>
                                    @else
                                        <span class="badge bg-secondary">Belum diuji</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach

                            @if($data->count() == 0)
                            <tr>
                                <td colspan="4">Tidak ada data</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                {{-- PAGINATION --}}
                <div class="d-flex justify-content-end">
                    {{ $data->links('pagination::bootstrap-5') }}
                </div>

            </div>
        </div>

    </div>

    <style>
    .pagination {
        --bs-pagination-padding-x: 0.6rem;
        --bs-pagination-padding-y: 0.3rem;
        --bs-pagination-font-size: 0.85rem;
    }
    </style>

</div>
@endsection