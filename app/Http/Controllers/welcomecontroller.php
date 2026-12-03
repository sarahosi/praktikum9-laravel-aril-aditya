<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    public function welcome()
    {
        return view('welcome');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'nama_lengkap.max'      => 'Nama lengkap maksimal :max karakter.',
        ]);

        return redirect()->route('berhasil')->with('sukses', 'Data berhasil diinput.');
    }

    public function berhasil()
    {
        return view('berhasil');
    }
}
