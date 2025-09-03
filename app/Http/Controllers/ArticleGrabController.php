<?php

namespace App\Http\Controllers;

use App\Services\ArticleExtractor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ArticleGrabController extends Controller
{
    public function form()
    {
        return view('grab.form');
    }

    public function grab(Request $request, ArticleExtractor $extractor)
    {
        $url = $request->string('url')->toString();

        $data = $extractor->extract($url);

        return view('grab.result', compact('data'));
    }
}
