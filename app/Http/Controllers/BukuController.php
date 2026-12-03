<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BukuController extends Controller
{
    public function index()
    {
        $buku = Buku::all();
        return view('buku.index', ['buku' => $buku]);
    }

    public function show($id)
    {
        $buku = Buku::findOrFail($id);
        return view('buku.show', ['buku' => $buku]);
    }

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'          => 'required|string|max:101|unique:bukus,judul', // BATAS = 101
            'penulis'        => 'required|string|max:255',
            'tahun'          => 'required|integer|min:1900|max:2100',
            'email_penerbit' => 'nullable|email',
            'isbn'           => 'required|digits:13|unique:bukus,isbn',
        ], [
            'judul.required'       => 'Aril, judul buku wajib diisi.',
            'judul.max'            => 'Judul maksimal :max karakter.',
            'judul.unique'         => 'Judul ini sudah terdaftar.',
            'penulis.required'     => 'Nama penulis wajib diisi.',
            'tahun.required'       => 'Tahun wajib diisi.',
            'tahun.integer'        => 'Tahun harus berupa angka.',
            'tahun.min'            => 'Tahun minimal 1900.',
            'email_penerbit.email' => 'Format email penerbit tidak valid.',
            'isbn.required'        => 'ISBN wajib diisi.',
            'isbn.digits'          => 'ISBN harus terdiri dari tepat 13 digit angka.',
            'isbn.unique'          => 'ISBN sudah dipakai buku lain.',
        ]);

        Buku::create($validated);

        return redirect('/buku')->with('sukses', 'Buku berhasil ditambahkan oleh Aril (2501010051)');
    }

    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        return view('buku.edit', ['buku' => $buku]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'judul'          => ['required', 'string', 'max:101', Rule::unique('bukus', 'judul')->ignore($id)], // BATAS = 101
            'penulis'        => 'required|string|max:255',
            'tahun'          => 'required|integer|min:1900|max:2100',
            'email_penerbit' => 'nullable|email',
            'isbn'           => ['required', 'digits:13', Rule::unique('bukus', 'isbn')->ignore($id)],
        ], [
            'judul.required'       => 'Aril, judul buku wajib diisi.',
            'judul.max'            => 'Judul maksimal :max karakter.',
            'judul.unique'         => 'Judul ini sudah terdaftar.',
            'penulis.required'     => 'Nama penulis wajib diisi.',
            'tahun.required'       => 'Tahun wajib diisi.',
            'tahun.integer'        => 'Tahun harus berupa angka.',
            'tahun.min'            => 'Tahun minimal 1900.',
            'email_penerbit.email' => 'Format email penerbit tidak valid.',
            'isbn.required'        => 'ISBN wajib diisi.',
            'isbn.digits'          => 'ISBN harus terdiri dari tepat 13 digit angka.',
            'isbn.unique'          => 'ISBN sudah dipakai buku lain.',
        ]);

        Buku::findOrFail($id)->update($validated);

        return redirect('/buku')->with('sukses', 'Buku berhasil diperbarui oleh Aril (2501010051)');
    }

    public function destroy($id)
    {
        Buku::findOrFail($id)->delete();
        return redirect('/buku');
    }
}
