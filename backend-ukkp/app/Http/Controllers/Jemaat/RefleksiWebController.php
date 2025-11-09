<?php

namespace App\Http\Controllers\Jemaat;

use App\Http\Controllers\Controller;
use App\Models\Refleksi;
use Illuminate\Support\Facades\Auth;

class RefleksiWebController extends Controller
{
    public function index()
    {
        $refleksis = Refleksi::with('khotbah')
            ->where('id_user', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('jemaat.refleksi.index', compact('refleksis'));
    }
}
