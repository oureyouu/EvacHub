@extends('laporan-p.layout')

@section('content')
<div class="card mt-5">
    <h2 class="card-header">Daftar Laporan</h2>
    <div class="card-body">

        {{-- Success Message --}}
        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif

        {{-- Button untuk menambah laporan --}}
        <div class="d-grid gap-2 d-md-flex justify-content-md-end mb-3">
            <a class="btn btn-success" href="{{ route('laporan.create') }}">
                <i class="fa fa-plus"></i> Tambah Laporan
            </a>
        </div>

        {{-- Tabel Laporan --}}
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Tanggal</th>
                    <th>User ID</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @foreach ($laporans as $laporan)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $laporan->judul }}</td>
                        <td>{{ $laporan->tanggal_laporan }}</td>
                        <td>{{ $laporan->user_user_id }}</td>
                        <td>
                            <a class="btn btn-info btn-sm" href="{{ route('laporan-p.show', $laporan->laporan_id) }}">
                                <i class="fa-solid fa-list"></i> Lihat
                            </a>  
                        </td>
                    </tr>
                @endforeach

                @if ($laporans->isEmpty())
                    <tr>
                        <td colspan="5" class="text-center">Tidak ada laporan tersedia.</td>
                    </tr>
                @endif
            </tbody>
        </table>

        {{-- Pagination --}}
        {!! $laporans->links() !!}

    </div>
</div>
@endsection
