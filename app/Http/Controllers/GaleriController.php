<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class GaleriController extends Controller
{
    public function index()
    {
        // Cache results for 1 hour with pagination
        $page = request()->get('page', 1);
        $cacheKey = 'galleries_page_' . $page;
        
        $galleries = Cache::remember($cacheKey, 3600, function () {
            return Galeri::latest()
                ->select('id', 'title', 'image_path', 'created_at')
                ->paginate(12);
        });

        return view('pages.galeri', compact('galleries'));
    }
} 