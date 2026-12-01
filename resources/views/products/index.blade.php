@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Daftar Produk</h1>
            <p class="page-description">Kelola informasi produk yang tersedia di toko.</p>
        </div>
        <a href="{{ route('products.create') }}" class="btn btn-primary">Tambah Produk</a>
    </div>

    <div class="surface">
        <div class="table-responsive">
            <table class="table app-table align-middle">
                <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Kode Produk</th>
                        <th scope="col">Nama Produk</th>
                        <th scope="col">Kategori</th>
                        <th scope="col" class="text-end">Harga</th>
                        <th scope="col" class="text-end">Stok</th>
                        <th scope="col" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td class="text-muted">{{ $loop->iteration }}</td>
                            <td><span class="product-code">{{ $product->kode_produk }}</span></td>
                            <td class="product-name">{{ $product->nama_produk }}</td>
                            <td><span class="category-badge">{{ $product->kategori }}</span></td>
                            <td class="text-end price">Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                            <td class="text-end">{{ $product->stok }}</td>
                            <td class="text-end">
                                <div class="action-group">
                                    <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                    <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-state"><span class="empty-state-text">Belum ada data produk</span></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
