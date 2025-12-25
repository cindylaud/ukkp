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
            ->orderByRaw('CASE WHEN created_at IS NULL THEN 1 ELSE 0 END, created_at DESC')
            ->paginate(10);

        return view('jemaat.refleksi.index', compact('refleksis'));
    }
}
