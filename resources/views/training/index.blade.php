@extends('layout.body')

@section('konten')
<div class="container-fluid py-4">

    <div class="card shadow-sm border-0">

        {{-- HEADER --}}
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0 fw-bold">Data Training</h5>
                <small class="text-muted">Kelola data komentar untuk proses training model</small>
            </div>

            <div class="d-flex gap-2">

                {{-- Tambah Data --}}
                <a href="{{ route('admin.training.create') }}"
                   class="btn btn-sm btn-primary">
                    + Tambah Data
                </a>

                {{-- Retrain --}}
                <form action="{{ route('admin.training.retrain') }}" method="POST">
                    @csrf
                    <button class="btn btn-sm btn-secondary">
                        🔄 Retrain Model
                    </button>
                </form>

            </div>
        </div>

        <div class="card-body">

            {{-- SHOW & SEARCH --}}
            <div class="row mb-3 align-items-center">

                <div class="col-md-6">
                    <small class="text-muted">
                        Showing {{ $data->firstItem() ?? 0 }} to {{ $data->lastItem() ?? 0 }}
                        of {{ $data->total() }} entries
                    </small>
                </div>

                <div class="col-md-6 text-md-end">
                    <form method="GET" class="d-inline-flex">
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               class="form-control form-control-sm me-2"
                               placeholder="Search komentar..."
                               style="width:220px;">
                        <button class="btn btn-sm btn-dark">
                            Cari
                        </button>
                    </form>
                </div>

            </div>

            {{-- TABLE --}}
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light text-center">
                        <tr>
                            <th width="60">No</th>
                            <th>Komentar</th>
                            <th width="120">Sumber</th>
                            <th width="120">Label</th>
                            <th width="120">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($data as $index => $row)
                        <tr>
                            <td class="text-center">
                                {{ $data->firstItem() + $index }}
                            </td>

                            <td>
                                {{ $row->komentar }}
                            </td>

                            <td class="text-center text-capitalize">
                                {{ $row->sumber }}
                            </td>

                            <td class="text-center">
                                @if($row->label == 'positif')
                                    <span class="badge bg-success px-3">Positif</span>
                                @elseif($row->label == 'netral')
                                    <span class="badge bg-warning text-dark px-3">Netral</span>
                                @else
                                    <span class="badge bg-danger px-3">Negatif</span>
                                @endif
                            </td>

                            <td class="text-center">

                                <a href="{{ route('admin.training.edit', $row->id) }}"
                                   class="btn btn-sm btn-warning">
                                    ✏
                                </a>

                                <form action="{{ route('admin.training.delete', $row->id) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger"
                                            onclick="return confirm('Yakin hapus data?')">
                                        🗑
                                    </button>
                                </form>

                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                Tidak ada data ditemukan
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="d-flex justify-content-end">
                {{ $data->links() }}
            </div>

        </div>
    </div>

</div>
@endsection