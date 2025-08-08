<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UploadController extends Controller
{
    public function uploadImage(Request $request)
    {
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            
            // Store file in public/uploads/tinymce directory
            $path = $file->storeAs('public/uploads/tinymce', $fileName);
            
            return response()->json([
                'location' => Storage::url($path)
            ]);
        }
        
        return response()->json([
            'error' => 'No file uploaded'
        ], 400);
    }
} 