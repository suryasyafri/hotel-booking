<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryCategory;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GalleryCategoryController extends Controller
{
    public function index()
    {
        $categories = GalleryCategory::with('roomType')
            ->orderBy('display_order')
            ->orderBy('name')
            ->get();

        return view('admin.galleries.index', compact('categories'));
    }

    public function create()
    {
        $roomTypes = RoomType::orderBy('name')->get();

        return view('admin.galleries.create', compact('roomTypes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'          => ['required', 'string', 'max:150'],
            'description'   => ['nullable', 'string'],
            'room_type_id'  => ['nullable', 'exists:room_types,id'],
            'display_order' => ['nullable', 'integer', 'min:0'],
            'is_active'     => ['nullable', 'boolean'],
        ]);

        $slug = Str::slug($data['name']);

        // pastikan slug unik
        $originalSlug = $slug;
        $counter = 1;
        while (GalleryCategory::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }

        $data['slug']        = $slug;
        $data['is_active']   = $request->boolean('is_active');
        $data['display_order'] = $data['display_order'] ?? 0;

        GalleryCategory::create($data);

        return redirect()->route('admin.galleries.index')
            ->with('success', 'Kategori galeri berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $category  = GalleryCategory::findOrFail($id);
        $roomTypes = RoomType::orderBy('name')->get();

        return view('admin.galleries.edit', compact('category', 'roomTypes'));
    }

    public function update(int $id, Request $request)
    {
        $category = GalleryCategory::findOrFail($id);

        $data = $request->validate([
            'name'          => ['required', 'string', 'max:150'],
            'description'   => ['nullable', 'string'],
            'room_type_id'  => ['nullable', 'exists:room_types,id'],
            'display_order' => ['nullable', 'integer', 'min:0'],
            'is_active'     => ['nullable', 'boolean'],
        ]);

        // kalau ganti nama, kita bisa update slug (opsional)
        if ($category->name !== $data['name']) {
            $slug = Str::slug($data['name']);
            $originalSlug = $slug;
            $counter = 1;
            while (GalleryCategory::where('slug', $slug)->where('id', '!=', $category->id)->exists()) {
                $slug = $originalSlug . '-' . $counter++;
            }
            $data['slug'] = $slug;
        }

        $data['is_active']     = $request->boolean('is_active');
        $data['display_order'] = $data['display_order'] ?? 0;

        $category->update($data);

        return redirect()->route('admin.galleries.index')
            ->with('success', 'Kategori galeri berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $category = GalleryCategory::findOrFail($id);

        // hati-hati, ini juga akan menghapus gallery_items (ON DELETE CASCADE)
        $category->delete();

        return redirect()->route('admin.galleries.index')
            ->with('success', 'Kategori galeri dan item di dalamnya dihapus.');
    }
}
