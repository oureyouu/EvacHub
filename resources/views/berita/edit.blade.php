@extends('berita.layout')

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Ambil semua form delete yang ada di halaman
        const deleteForms = document.querySelectorAll('form.delete-form');

        deleteForms.forEach(function(form) {
            form.addEventListener('submit', function(event) {
                // Tampilkan konfirmasi sebelum melakukan submit form
                const confirmed = confirm('Apakah Anda yakin ingin menghapus berita ini?');

                // Jika pengguna tidak mengkonfirmasi, batalkan penghapusan
                if (!confirmed) {
                    event.preventDefault();  // Batalkan submit form
                }
            });
        });
    });
</script>

@section('content')

<div class="card-berita mt-5">
    <h2 class="berita-header">Edit Berita</h2>
    <div class="berita-body">

        <!-- Form untuk mengedit berita -->
        <form action="{{ route('berita.update', ['slug' => $berita->link]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT') <!-- Untuk menunjukkan bahwa ini adalah permintaan update -->

            <table class="table table-borderless">
                <!-- Judul -->
                <tr>
                    <td><label for="inputJudul" class="form-label"><strong>Judul Berita:</strong></label></td>
                    <td>
                        <input 
                            type="text" 
                            name="judul_berita" 
                            class="form-control @error('judul_berita') is-invalid @enderror" 
                            id="inputJudul" 
                            placeholder="Judul Berita..."
                            value="{{ old('judul_berita', $berita->judul_berita) }}">
                        @error('judul_berita')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </td>
                </tr>

                <!-- Gambar -->
                <tr>
                    <td><label for="inputGambar" class="form-label"><strong>Upload Gambar (Opsional):</strong></label></td>
                    <td>
                        <input 
                            type="file" 
                            name="gambar" 
                            class="form-control @error('gambar') is-invalid @enderror" 
                            id="inputGambar"
                            placeholder="Masukkan path gambar anda">
                        @error('gambar')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </td>
                </tr>

                <!-- Isi Berita -->
                <tr>
                    <td><label for="inputIsi" class="form-label"><strong>Isi Berita:</strong></label></td>
                    <td>
                        <textarea 
                            class="form-control @error('konten_lengkap') is-invalid @enderror" 
                            name="konten_lengkap" 
                            id="inputIsi" 
                            placeholder="Tulis isi berita..." 
                            style="height:150px">{{ old('konten_lengkap', $berita->konten_lengkap) }}</textarea>
                        @error('konten_lengkap')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </td>
                </tr>

                <!-- Buttons -->
                <tr>
                    <td colspan="2" class="text-right">
                        <div class="btn-container d-flex justify-content-end">
                            <!-- Tombol Back -->
                            <a class="btn btn-primary btn-sm mr-2" href="{{ route('berita.index') }}">
                                <i class="fa fa-arrow-left"></i> Back
                            </a>

                            <!-- Tombol Update -->
                            <button type="submit" class="btn btn-success mr-2">
                                <i class="fa-solid fa-floppy-disk"></i> Update
                            </button>
                            </form>

                            <!-- Tombol Delete -->
                            <form action="{{ route('berita.destroy', ['slug' => $berita->link]) }}" method="POST" class="delete-form" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">
                                    <i class="fa-solid fa-trash"></i> Delete
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
            </table>
        
    </div>
</div>

@endsection
