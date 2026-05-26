@extends('berita-m.layout')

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
            <div class="news-item" data-title="{{ $item->judul_berita }}">
                <a href="{{ route('berita-m.show', $item->link) }}">
                    @if($item->gambar) {{-- Ensure the image is displayed only if it exists --}}
                        <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul_berita }}">
                    @endif
                    <h3>{{ $item->judul_berita }}</h3>
                </a>
            </div>
        @endforeach
    </div>

    <!-- Results Container -->
    <div id="results" class="results-container mt-3"></div>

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
            document.getElementById('results').innerHTML = ''; // Clear results
        });

        document.getElementById('search-input').addEventListener('input', function() {
            const query = this.value.toLowerCase();

            // Clear previous results
            const newsItems = document.querySelectorAll('.news-item');

            // Filter news items based on the query
            newsItems.forEach(item => {
                const title = item.getAttribute('data-title').toLowerCase();
                if (title.includes(query)) {
                    item.style.display = 'block'; // Show item
                } else {
                    item.style.display = 'none'; // Hide item
                }
            });

            // If no results, show a message
            const visibleItems = Array.from(newsItems).filter(item => item.style.display === 'block');
            const resultsDiv = document.getElementById('results');
            if (query.length === 0) {
                resultsDiv.innerHTML = '';
            } else if (visibleItems.length === 0) {
                resultsDiv.innerHTML = '<p class="text-muted">Tidak ada hasil yang ditemukan.</p>';
            } else {
                resultsDiv.innerHTML = '';
            }
        });
    </script>

</body>
@endsection
