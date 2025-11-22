<?php

namespace App\Http\Controllers;

use App\Models\GalleryCategory;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index()
    {
        $categories = GalleryCategory::with(['activeItems' => function ($q) {
                $q->where('is_featured', true);
            }])
            ->where('is_active', true)
            ->orderBy('display_order')
            ->orderBy('name')
            ->get();

        return view('gallery.index', compact('categories'));
    }

    public function show(string $slug)
    {
        $category = GalleryCategory::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $items = $category->activeItems()->get();

        return view('gallery.show', compact('category', 'items'));
    }
}
