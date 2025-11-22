<!DOCTYPE html>
<html>
<head>
    <title>Galeri - {{ $category->name }}</title>
</head>
<body>
    <h1>Galeri: {{ $category->name }}</h1>

    <p>
        <a href="{{ route('gallery.index') }}">&laquo; Kembali ke semua kategori</a>
    </p>

    @if ($category->description)
        <p>{{ $category->description }}</p>
    @endif

    <div style="display:flex; flex-wrap:wrap; gap:20px;">
        @forelse ($items as $item)
            <div style="border:1px solid #ccc; padding:10px; width:250px;">
                @if ($item->isImage() && $item->image_path)
                    <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->title }}" style="max-width:100%; height:auto;">
                @elseif ($item->isVideo() && $item->video_url)
                    {{-- embed YouTube sederhana --}}
                    @php
                        $url = $item->video_url;
                        // kalau link YouTube biasa, ambil ID-nya
                    @endphp
                    <iframe width="230" height="150"
                        src="{{ $item->video_url }}"
                        frameborder="0"
                        allowfullscreen></iframe>
                @endif

                @if ($item->title)
                    <h3>{{ $item->title }}</h3>
                @endif

                @if ($item->caption)
                    <p>{{ $item->caption }}</p>
                @endif
            </div>
        @empty
            <p>Belum ada media di kategori ini.</p>
        @endforelse
    </div>
</body>
</html>
