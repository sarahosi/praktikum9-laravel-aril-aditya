@extends('layouts.app')

@section('title', 'Detail Buku')

@section('content')
    <h1 class="mb-3">Detail Buku</h1>

    <table class="table table-bordered w-auto">
        <tr>
            <th>Judul</th>
            <td>{{ $buku->judul }}</td>
        </tr>
        <tr>
            <th>Penulis</th>
            <td>{{ $buku->penulis }}</td>
        </tr>
        <tr>
            <th>Tahun</th>
            <td>{{ $buku->tahun }}</td>
        </tr>
        <tr>
            <th>Email Penerbit</th>
            <td>{{ $buku->email_penerbit ?? '-' }}</td>
        </tr>
        <tr>
            <th>ISBN</th>
            <td>{{ $buku->isbn ?? '-' }}</td>
        </tr>
    </table>

    <a href="/buku" class="btn btn-secondary">Kembali</a>
@endsection
