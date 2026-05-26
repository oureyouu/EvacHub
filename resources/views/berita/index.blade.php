@extends('berita.layout')

@section('content')

<body>

    <!-- Search Bar Section -->
    <div class="search-bar-container mt-4">
        <div class="search-bar">
            <i class="fa-solid fa-magnifying-glass search-icon"></i>
            <input type="text" class="form-control" id="search-input" placeholder="Cari judul berita...">
            <i class="fa-solid fa-circle-xmark delete-icon" style="display: none;"></i>
        </div>
    </div>

    <!-- News Container -->
    <div class="news-container mt-5">
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @foreach($berita as $item) {{-- Changed variable name to avoid confusion --}}
            <div class="news-item">
                <a href="{{ route('berita.show', $item->link) }}">
                    @if($item->gambar) {{-- Ensure the image is displayed only if it exists --}}
                        <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul_berita }}">
                    @endif
                    <h3>{{ $item->judul_berita }}</h3>
                </a>
            </div>
        @endforeach
    </div>

    <!-- Floating Button for New News Creation -->
    <a href="{{ route('berita.create') }}" class="floating-btn">
        <i class="fa fa-plus"></i>
    </a>

    <script>
        const searchInput = document.getElementById('search-input');
        const deleteIcon = document.querySelector('.delete-icon');

        searchInput.addEventListener('input', function() {
            deleteIcon.style.display = this.value.length > 0 ? 'block' : 'none';
        });

        deleteIcon.addEventListener('click', function() {
            searchInput.value = '';
            deleteIcon.style.display = 'none';
            searchInput.focus();
        });

        document.getElementById('search-input').addEventListener('input', function() {
            const query = this.value;

            if (query.length > 2) {
                fetch(`/search?query=${encodeURIComponent(query)}`)
                .then(response => response.json())
                .then(data => {
                    let resultsDiv = document.getElementById('results');
                    resultsDiv.innerHTML = '';
                    if (data.length > 0) {
                        data.forEach(item => {
                            const resultItem = `<div class="mt-2">
                                <a href="${item.url}" target="_blank">${item.title}</a>
                            </div>`;
                            resultsDiv.innerHTML += resultItem;
                        });
                    } else {
                        resultsDiv.innerHTML = '<p class="text-muted">Tidak ada hasil yang ditemukan.</p>';
                    }
                });
            } else {
                document.getElementById('results').innerHTML = '';
            }
        });
    </script>

</body>
@endsection
