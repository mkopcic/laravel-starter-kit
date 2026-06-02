<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class MediaController extends Controller
{
    public function index(Request $request): View
    {
        $media = $request->user()
            ->getMedia()
            ->sortByDesc('created_at');

        return view('media.index', compact('media'));
    }
}
