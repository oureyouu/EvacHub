@extends('laporan-p.layout')

@section('content')

<div class="laporan mt-5">
  <h2 class="laporan-header">Detail Laporan</h2>
  <div class="laporan-body">

    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
        <a class="btn btn-primary btn-sm" href="{{ route('laporan.index') }}">
            <i class="fa fa-arrow-left"></i> Back
        </a>
    </div>

    <div class="row">
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>Judul laporan:</strong> <br/>
                {{ $laporan->judul }}
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12 mt-2">
            <div class="form-group">
                <strong>Gambar:</strong> <br/>
                @if($laporan->gambar_laporan) {{-- Pastikan menggunakan nama atribut yang benar --}}
                    <img src="{{ asset('storage/' . $laporan->gambar_laporan) }}" class="img-fluid"> {{-- class "img-fluid" untuk responsif jika menggunakan Bootstrap --}}
                @endif
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12 mt-2">
            <div class="form-group">
                <strong>Tanggal laporan:</strong> <br/>
                {{ $laporan->tanggal_laporan }}
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12 mt-2">
            <div class="form-group">
                <strong>User ID:</strong> <br/>
                {{ $laporan->user_user_id }}
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12 mt-2">
            <div class="form-group">
                <strong>Isi laporan:</strong> <br/>
                {{ $laporan->isi_laporan }}
            </div>
        </div>
    </div>

  </div>
</div>
@endsection
