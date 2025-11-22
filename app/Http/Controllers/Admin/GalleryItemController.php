<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryCategory;
use App\Models\GalleryItem;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryItemController extends Controller
{
    public function index(int $category)
    {
        $category = GalleryCategory::findOrFail($category);

        $items = GalleryItem::where('gallery_category_id', $category->id)
            ->orderBy('display_order')
            ->orderBy('id')
            ->get();

        return view('admin.galleries.items.index', compact('category', 'items'));
    }

    public function create(int $category)
    {
        $category  = GalleryCategory::findOrFail($category);
        $roomTypes = RoomType::orderBy('name')->get();

        return view('admin.galleries.items.create', compact('category', 'roomTypes'));
    }

    public function store(int $category, Request $request)
    {
        $category = GalleryCategory::findOrFail($category);

        $data = $request->validate([
            'type'          => ['required', 'in:image,video'],
            'title'         => ['nullable', 'string', 'max:150'],
            'caption'       => ['nullable', 'string'],
            'room_type_id'  => ['nullable', 'exists:room_types,id'],
            'display_order' => ['nullable', 'integer', 'min:0'],
            'is_active'     => ['nullable', 'boolean'],
            'is_featured'   => ['nullable', 'boolean'],

            // untuk image
            'image_file'    => ['required_if:type,image', 'nullable', 'image', 'max:4096'], // max 4MB

            // untuk video
            'video_url'     => ['required_if:type,video', 'nullable', 'string', 'max:255'],
        ]);

        $data['gallery_category_id'] = $category->id;
        $data['display_order']       = $data['display_order'] ?? 0;
        $data['is_active']           = $request->boolean('is_active');
        $data['is_featured']         = $request->boolean('is_featured');

        if ($data['type'] === 'image' && $request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('gallery', 'public');
            $data['image_path'] = $path;
            $data['video_url']  = null;
        } elseif ($data['type'] === 'video') {
            // bersihkan image_path
            $data['image_path'] = null;
        }

        GalleryItem::create($data);

        return redirect()->route('admin.galleries.items.index', $category->id)
            ->with('success', 'Item galeri berhasil ditambahkan.');
    }

    public function edit(int $category, int $id)
    {
        $category  = GalleryCategory::findOrFail($category);
        $item      = GalleryItem::where('gallery_category_id', $category->id)->findOrFail($id);
        $roomTypes = RoomType::orderBy('name')->get();

        return view('admin.galleries.items.edit', compact('category', 'item', 'roomTypes'));
    }

    public function update(int $category, int $id, Request $request)
    {
        $category = GalleryCategory::findOrFail($category);
        $item     = GalleryItem::where('gallery_category_id', $category->id)->findOrFail($id);

        $data = $request->validate([
            'type'          => ['required', 'in:image,video'],
            'title'         => ['nullable', 'string', 'max:150'],
            'caption'       => ['nullable', 'string'],
            'room_type_id'  => ['nullable', 'exists:room_types,id'],
            'display_order' => ['nullable', 'integer', 'min:0'],
            'is_active'     => ['nullable', 'boolean'],
            'is_featured'   => ['nullable', 'boolean'],

            'image_file'    => ['nullable', 'image', 'max:4096'],
            'video_url'     => ['nullable', 'string', 'max:255'],
        ]);

        $data['display_order'] = $data['display_order'] ?? $item->display_order;
        $data['is_active']     = $request->boolean('is_active');
        $data['is_featured']   = $request->boolean('is_featured');

        if ($data['type'] === 'image') {
            if ($request->hasFile('image_file')) {
                // hapus file lama
                if ($item->image_path && Storage::disk('public')->exists($item->image_path)) {
                    Storage::disk('public')->delete($item->image_path);
                }
                $path = $request->file('image_file')->store('gallery', 'public');
                $data['image_path'] = $path;
            }
            // jika tetap image tapi tidak upload baru, biarkan image_path lama
            if (empty($data['video_url'])) {
                $data['video_url'] = null;
            }
        } else { // type = video
            // hapus file image kalau ada
            if ($item->image_path && Storage::disk('public')->exists($item->image_path)) {
                Storage::disk('public')->delete($item->image_path);
            }
            $data['image_path'] = null;
        }

        $item->update($data);

        return redirect()->route('admin.galleries.items.index', $category->id)
            ->with('success', 'Item galeri berhasil diperbarui.');
    }

    public function destroy(int $category, int $id)
    {
        $category = GalleryCategory::findOrFail($category);
        $item     = GalleryItem::where('gallery_category_id', $category->id)->findOrFail($id);

        if ($item->image_path && Storage::disk('public')->exists($item->image_path)) {
            Storage::disk('public')->delete($item->image_path);
        }

        $item->delete();

        return redirect()->route('admin.galleries.items.index', $category->id)
            ->with('success', 'Item galeri dihapus.');
    }
}
