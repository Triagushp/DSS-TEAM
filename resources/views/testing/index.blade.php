@extends('layout.body')

@section('konten')
<div class="container-fluid py-4">

    <div class="card border-0 shadow rounded-4">
        
        {{-- HEADER --}}
        <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0 fw-bold text-primary">
                <i class="bi bi-chat-dots"></i> Data Komentar
            </h5>

            <a href="{{ route('admin.training.create') }}" 
               class="btn btn-primary btn-sm rounded-3 px-3">
                + Tambah Data
            </a>
        </div>

        <div class="card-body">

            {{-- FILTER SECTION --}}
            <div class="row mb-3 align-items-center">
                <div class="col-md-6">
                    <small class="text-muted">
                        Menampilkan {{ $data->firstItem() ?? 0 }} 
                        sampai {{ $data->lastItem() ?? 0 }} 
                        dari {{ $data->total() }} data
                    </small>
                </div>
                <div class="col-md-6 text-end">
                    <input type="text"
                           class="form-control form-control-sm w-auto d-inline rounded-3"
                           placeholder="🔍 Search komentar...">
                </div>
            </div>

            {{-- TABLE --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle text-center">
                    <thead class="table-light">
                        <tr>
                            <th width="60">No</th>
                            <th class="text-start">Komentar</th>
                            <th width="130">Label</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $index => $row)
                        <tr>
                            <td class="fw-semibold">
                                {{ $data->firstItem() + $index }}
                            </td>

                            <td class="text-start">
                                {{ $row->komentar }}
                            </td>

                            <td>
                                @if($row->label == 'positif')
                                    <span class="badge rounded-pill bg-success px-3 py-2">
                                        Positif
                                    </span>
                                @elseif($row->label == 'netral')
                                    <span class="badge rounded-pill bg-warning text-dark px-3 py-2">
                                        Netral
                                    </span>
                                @else
                                    <span class="badge rounded-pill bg-danger px-3 py-2">
                                        Negatif
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    
                                    <a href="{{ route('admin.training.edit', $row->id) }}"
                                       class="btn btn-sm btn-outline-warning rounded-3">
                                        ✏
                                    </a>

                                    <form action="{{ route('admin.training.delete', $row->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin hapus data?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger rounded-3">
                                            🗑
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-muted py-4">
                                Tidak ada data tersedia
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="d-flex justify-content-end">
                {{ $data->links('pagination::bootstrap-5') }}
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