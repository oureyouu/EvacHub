@extends('laporan.layout')

@section('content')

<div class="card-laporan mt-5">
    <h2 class="laporan-header">Edit laporan</h2>
    <div class="laporan-body">

        <!-- Form untuk mengedit laporan -->
        <form action="{{ route('laporan.update', $laporan->laporan_id) }}" method="POST" enctype="multipart/form-data" class="d-flex flex-column">
            @csrf
            @method('PUT') <!-- Method PUT untuk update data -->

            <!-- Judul laporan -->
            <div class="form-group mb-3">
                <label for="inputJudul" class="form-label"><strong>Judul laporan:</strong></label>
                <input 
                    type="text" 
                    name="judul" 
                    class="form-control @error('judul') is-invalid @enderror" 
                    id="inputJudul" 
                    value="{{ old('judul', $laporan->judul) }}"
                    placeholder="Judul laporan...">
                @error('judul')
                    <div class="form-text text-danger">{{ $message }}</div>
                @enderror
            </div>

            <!-- Upload Gambar -->
            <div class="form-group mb-3">
                <label for="inputGambar" class="form-label"><strong>Upload Gambar:</strong></label>
                <input 
                    type="file" 
                    name="gambar_laporan" 
                    class="form-control @error('gambar_laporan') is-invalid @enderror" 
                    id="inputGambar">
                <!-- Tampilkan gambar lama jika ada -->
                @if ($laporan->gambar_laporan)
                    <img src="{{ asset($laporan->gambar_laporan) }}" alt="Laporan Image" width="150" class="mt-2">
                @endif
                @error('gambar_laporan')
                    <div class="form-text text-danger">{{ $message }}</div>
                @enderror
            </div>

            <!-- Tanggal -->
            <div class="form-group mb-3">
                <label for="inputTanggal" class="form-label"><strong>Tanggal:</strong></label>
                <input 
                    type="date" 
                    name="tanggal_laporan" 
                    class="form-control @error('tanggal_laporan') is-invalid @enderror" 
                    id="inputTanggal" 
                    value="{{ old('tanggal_laporan', $laporan->tanggal_laporan) }}">
                @error('tanggal_laporan')
                    <div class="form-text text-danger">{{ $message }}</div>
                @enderror
            </div>

            <!-- User ID -->
            <div class="form-group mb-3">
                <label for="inputID" class="form-label"><strong>User ID:</strong></label>
                <input 
                    type="text" 
                    name="user_user_id" 
                    class="form-control @error('user_user_id') is-invalid @enderror" 
                    id="inputID"
                    value="{{ old('user_user_id', $laporan->user_user_id) }}">
                @error('user_user_id')
                    <div class="form-text text-danger">{{ $message }}</div>
                @enderror
            </div>

            <!-- Isi laporan -->
            <div class="form-group mb-3">
                <label for="inputIsi" class="form-label"><strong>Isi laporan:</strong></label>
                <textarea 
                    class="form-control @error('isi_laporan') is-invalid @enderror" 
                    name="isi_laporan" 
                    id="inputIsi" 
                    placeholder="Tulis isi laporan..." 
                    style="height:150px">{{ old('isi_laporan', $laporan->isi_laporan) }}</textarea>
                @error('isi_laporan')
                    <div class="form-text text-danger">{{ $message }}</div>
                @enderror
            </div>

            <!-- Buttons -->
            <div class="d-flex justify-content-end mt-4">
                <a class="btn btn-secondary me-2 btn-lg" href="{{ route('laporan.index') }}">
                    <i class="fa fa-arrow-left"></i> Back
                </a>
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fa fa-save"></i> Update
                </button>
            </div>

        </form>

    </div>
</div>
@endsection
