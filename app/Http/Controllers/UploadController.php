<?php

namespace App\Http\Controllers;

use App\Services\CloudinaryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UploadController extends Controller
{
    public function __construct(private CloudinaryService $cloudinary) {}

    public function upload(Request $request): JsonResponse
    {
        $request->validate([
            'image'  => 'required|image|mimes:jpeg,png,webp|max:5120',
            'folder' => 'nullable|string|in:kasafrik/properties,kasafrik/events,kasafrik/avatars',
        ]);

        $result = $this->cloudinary->upload(
            $request->file('image'),
            $request->input('folder', 'kasafrik')
        );

        return response()->json($result, 201);
    }
}
