<?php

namespace App\Http\Controllers;

use App\Models\Dudi;
use Illuminate\Http\Request;

class AkunLoginMitraController extends Controller
{
    public function index()
    {
        $dudi = Dudi::with('users')->withCount('users')->orderBy('nama')->get();
        return view('akun-login-mitra.index', compact('dudi'));
    }
}
