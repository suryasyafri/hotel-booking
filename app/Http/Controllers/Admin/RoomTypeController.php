<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RoomType;
use Illuminate\Http\Request;

class RoomTypeController extends Controller
{
    public function index()
    {
        $roomTypes = RoomType::orderBy('name')->get();

        return view('admin.room_types.index', compact('roomTypes'));
    }

    public function create()
    {
        return view('admin.room_types.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'                 => ['required', 'string', 'max:150'],
            'description'          => ['nullable', 'string'],
            'max_guest'            => ['required', 'integer', 'min:1'],
            'size'                 => ['nullable', 'string', 'max:50'],
            'bed_type'             => ['nullable', 'string', 'max:100'],
            'base_price'           => ['nullable', 'numeric', 'min:0'],
            'image_url'            => ['nullable', 'string', 'max:255'],
            'allow_bed_preference' => ['nullable', 'boolean'],
            'is_active'            => ['nullable', 'boolean'],
        ]);

        $data['allow_bed_preference'] = $request->boolean('allow_bed_preference');
        $data['is_active']            = $request->boolean('is_active');

        RoomType::create($data);

        return redirect()->route('admin.room_types.index')
            ->with('success', 'Tipe kamar berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $roomType = RoomType::findOrFail($id);

        return view('admin.room_types.edit', compact('roomType'));
    }

    public function update(int $id, Request $request)
    {
        $roomType = RoomType::findOrFail($id);

        $data = $request->validate([
            'name'                 => ['required', 'string', 'max:150'],
            'description'          => ['nullable', 'string'],
            'max_guest'            => ['required', 'integer', 'min:1'],
            'size'                 => ['nullable', 'string', 'max:50'],
            'bed_type'             => ['nullable', 'string', 'max:100'],
            'base_price'           => ['nullable', 'numeric', 'min:0'],
            'image_url'            => ['nullable', 'string', 'max:255'],
            'allow_bed_preference' => ['nullable', 'boolean'],
            'is_active'            => ['nullable', 'boolean'],
        ]);

        $data['allow_bed_preference'] = $request->boolean('allow_bed_preference');
        $data['is_active']            = $request->boolean('is_active');

        $roomType->update($data);

        return redirect()->route('admin.room_types.index')
            ->with('success', 'Tipe kamar berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $roomType = RoomType::findOrFail($id);

        // Daripada hard delete, kita nonaktifkan saja
        $roomType->is_active = false;
        $roomType->save();

        return redirect()->route('admin.room_types.index')
            ->with('success', 'Tipe kamar dinonaktifkan (data tidak dihapus).');
    }
}
