@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')
    <h1 class="mb-3">Edit Buku</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/buku/{{ $buku->id }}" method="POST" novalidate>
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Judul</label>
            <input type="text" name="judul" class="form-control" value="{{ old('judul', $buku->judul) }}">
            @error('judul')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Penulis</label>
            <input type="text" name="penulis" class="form-control" value="{{ old('penulis', $buku->penulis) }}">
            @error('penulis')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Tahun</label>
            <input type="text" name="tahun" class="form-control" value="{{ old('tahun', $buku->tahun) }}">
            @error('tahun')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Email Penerbit (boleh kosong)</label>
            <input type="text" name="email_penerbit" class="form-control"
                value="{{ old('email_penerbit', $buku->email_penerbit) }}">
            @error('email_penerbit')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">ISBN (13 digit angka)</label>
            <input type="text" name="isbn" class="form-control" value="{{ old('isbn', $buku->isbn) }}">
            @error('isbn')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="/buku" class="btn btn-secondary">Batal</a>
    </form>
@endsection
