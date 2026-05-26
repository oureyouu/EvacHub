
@extends('berita.layout')

@section('content')

<div class="card-berita mt-5">
    <h2 class="berita-header">Tulis Berita</h2>
    <div class="berita-body">

        <!-- Form untuk membuat berita -->
        <form action="{{ route('berita.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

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
                            placeholder="Judul Berita...">
                        @error('judul_berita')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </td>
                </tr>

                <!-- Gambar -->
                <tr>
                    <td><label for="inputGambar" class="form-label"><strong>Upload Gambar:</strong></label></td>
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
                            style="height:150px"></textarea>
                        @error('konten_lengkap')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </td>
                </tr>

                <!-- Buttons -->
                <tr>
                    <td colspan="2" class="text-right">
                        <div class="btn-container">
                            <button type="submit" class="btn btn-success">
                                <i class="fa-solid fa-floppy-disk"></i> Submit
                            </button>
                            <a class="btn btn-primary btn-sm" href="{{ route('berita.index') }}">
                                <i class="fa fa-arrow-left"></i> Back
                            </a>
                        </div>
                    </td>
                </tr>
            </table>

        </form>

    </div>
</div>
@endsection
