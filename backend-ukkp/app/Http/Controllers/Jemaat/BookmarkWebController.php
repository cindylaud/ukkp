<?php

namespace App\Http\Controllers\Jemaat;

use App\Http\Controllers\Controller;
use App\Models\BookmarkKhotbah;
use Illuminate\Support\Facades\Auth;

class BookmarkWebController extends Controller
{
    public function index()
    {
        $bookmarks = BookmarkKhotbah::with('khotbah')
            ->where('id_user', Auth::id())
            ->latest()
            ->paginate(10);

        return view('jemaat.bookmarks.index', compact('bookmarks'));
    }
}
