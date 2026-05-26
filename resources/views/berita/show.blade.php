@extends('berita.layout')

@section('content')

<body>
    <div id="navbar-placeholder"></div>

    <div class="berita-container mt-4">
        <h4 class="title">{{ $berita->judul_berita }}</h4>
        
        @if($berita->gambar) {{-- Pastikan menggunakan nama atribut yang benar --}}
            <img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul_berita }}" class="img-fluid"> {{-- class "img-fluid" untuk responsif jika menggunakan Bootstrap --}}
        @endif
        
        <p>
            {!! nl2br(e($berita->konten_lengkap)) !!}
        </p>
    </div>
    <a href="{{ route('berita.edit', ['slug' => $berita->link]) }}" class="floating-btn">
        <i class="fa-solid fa-pencil"></i>
    </a>
@endsection
