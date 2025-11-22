<!DOCTYPE html>
<html>
<head>
    <title>Galeri Hotel</title>
</head>
<body>
    <h1>Galeri Hotel</h1>

    @foreach ($categories as $cat)
        <div style="margin-bottom: 30px;">
            <h2>
                <a href="{{ route('gallery.show', $cat->slug) }}">
                    {{ $cat->name }}
                </a>
            </h2>
            @if ($cat->description)
                <p>{{ $cat->description }}</p>
            @endif

            @if ($cat->activeItems->count())
                <div style="display:flex; gap:10px; flex-wrap:wrap;">
                    @foreach ($cat->activeItems->take(3) as $item)
                        @if ($item->isImage() && $item->image_path)
                            <img src="{{ asset('storage/' . $item->image_path) }}" alt="" style="max-width: 150px;">
                        @elseif ($item->isVideo())
                            <div style="width: 150px; height: 100px; background:#eee; display:flex; align-items:center; justify-content:center;">
                                <a href="{{ route('gallery.show', $cat->slug) }}">Video</a>
                            </div>
                        @endif
                    @endforeach
                </div>
            @else
                <p><em>Belum ada media.</em></p>
            @endif
        </div>
    @endforeach
</body>
</html>
