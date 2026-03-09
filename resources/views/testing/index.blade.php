@extends('layout.body')

@section('konten')
<div class="container-fluid py-4">

    <div class="card border-0 shadow rounded-4">
        
        {{-- HEADER --}}
        <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center py-3">
    
            <h5 class="mb-0 fw-bold text-primary">
                <i class="bi bi-chat-dots"></i> Data Komentar
            </h5>

            <div class="d-flex gap-2">
                
                {{-- Bagi Data --}}
                <form action="{{ route('admin.testing.bagi.data') }}" 
                      method="POST" 
                      class="form-bagi">
                    @csrf
                    <button type="submit" 
                            class="btn btn-outline-primary btn-sm rounded-3 px-3">
                        ⚙ Bagi Data 80:20
                    </button>
                </form>

                {{-- Import --}}
                <a href="{{ route('admin.testing.import.form') }}" 
                   class="btn btn-primary btn-sm rounded-3 px-3">
                    + Tambah Data
                </a>

            </div>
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
                    <form method="GET" class="d-inline-flex">
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               class="form-control form-control-sm me-2"
                               placeholder="🔍 Search komentar..."
                               style="width:220px;">
                        <button class="btn btn-sm btn-dark">
                            Cari
                        </button>
                    </form>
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
                                    
                                    {{-- Edit --}}
                                    <a href="{{ route('admin.testing.edit', $row->id) }}"
                                       class="btn btn-sm btn-outline-warning rounded-3">
                                        ✏
                                    </a>

                                    {{-- Delete --}}
                                    <form action="{{ route('admin.testing.delete', $row->id) }}"
                                          method="POST"
                                          class="form-delete">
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
                {{ $data->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>

</div>

{{-- ================= SWEET ALERT ================= --}}

@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: "{{ session('success') }}",
    timer: 2000,
    showConfirmButton: false
});
</script>
@endif

@if(session('error'))
<script>
Swal.fire({
    icon: 'error',
    title: 'Gagal',
    text: "{{ session('error') }}"
});
</script>
@endif

<script>
document.addEventListener("DOMContentLoaded", function() {

    // Konfirmasi Delete
    document.querySelectorAll('.form-delete').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Yakin hapus data?',
                text: "Data yang dihapus tidak bisa dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    // Konfirmasi Bagi Data
    document.querySelectorAll('.form-bagi').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Bagi Data 80:20?',
                text: "Data akan dibagi menjadi training dan testing.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, lanjutkan',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

});
</script>

@endsection