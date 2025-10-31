<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index()
    {
        $data = Gallery::select('id', 'name', 'image', 'price')->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Retrieved All Images Successfully',
            'data' => $data
        ]);
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'required|string',
            'price' => 'required|integer'
        ]);

        $data = Gallery::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Image stored successfully'
        ]);
    }

    public function show(Gallery $gallery)
    {
        return response()->json([
            'status' => 'success',
            'message' => 'Image retrieved successfully',
            'data' => $gallery
        ]);
    }


    public function update(Request $request, Gallery $gallery)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'required|string',
            'price' => 'require|integer'
        ]);

        $gallery->update($validated);
        return $gallery;
    }

    public function destroy(Gallery $gallery)
    {
        $gallery->delete();
        return response()->json(['message' => 'Image deleted successfully']);
    }
}
