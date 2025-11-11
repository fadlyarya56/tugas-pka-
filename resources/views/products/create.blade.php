@extends('layout')

@section('content')

<h2 class="mb-3">Tambah Produk</h2>

<form action="/products" method="POST" class="card p-4 shadow-sm">
    @csrf

    <div class="mb-3">
        <label class="form-label">Nama Produk</label>
        <input type="text" name="nama" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Harga</label>
        <input type="number" name="harga" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-success">Simpan</button>
</form>

@endsection
