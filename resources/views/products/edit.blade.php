@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Edit Produk</h1>
            <p class="page-description">Perbarui informasi produk yang sudah terdaftar.</p>
        </div>
    </div>

    <div class="surface form-surface">
        <form action="{{ route('products.update', $product) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="kode_produk" class="form-label">Kode Produk</label>
                    <input type="text" class="form-control" id="kode_produk" name="kode_produk" value="{{ $product->kode_produk }}">
                </div>

                <div class="col-md-6">
                    <label for="nama_produk" class="form-label">Nama Produk</label>
                    <input type="text" class="form-control" id="nama_produk" name="nama_produk" value="{{ $product->nama_produk }}">
                </div>

                <div class="col-md-6">
                    <label for="kategori" class="form-label">Kategori</label>
                    <select class="form-select" id="kategori" name="kategori">
                        <option value="Makanan" @selected($product->kategori === 'Makanan')>Makanan</option>
                        <option value="Minuman" @selected($product->kategori === 'Minuman')>Minuman</option>
                        <option value="Alat Tulis" @selected($product->kategori === 'Alat Tulis')>Alat Tulis</option>
                        <option value="Elektronik" @selected($product->kategori === 'Elektronik')>Elektronik</option>
                        <option value="Lainnya" @selected($product->kategori === 'Lainnya')>Lainnya</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="harga" class="form-label">Harga</label>
                    <input type="number" class="form-control" id="harga" name="harga" value="{{ $product->harga }}">
                </div>

                <div class="col-md-3">
                    <label for="stok" class="form-label">Stok</label>
                    <input type="number" class="form-control" id="stok" name="stok" value="{{ $product->stok }}">
                </div>

                <div class="col-12">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4">{{ $product->deskripsi }}</textarea>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
        </form>
    </div>
@endsection
