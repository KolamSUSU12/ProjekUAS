@extends('layouts.dashboard')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Daftar Produk</h2>
        {{-- TOMBOL CREATE: Mengarah ke function create() di Controller --}}
        <a href="{{ route('products.create') }}" class="btn btn-primary">
            + Tambah Produk
        </a>
    </div>

    {{-- Pesan Sukses (Feedback) --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Harga Jual</th>
                        <th>Stok</th>
                        <th style="width: 15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $row)
                    <tr>
                        <td><span class="badge bg-secondary">{{ $row->kode_barang }}</span></td>
                        <td>{{ $row->nama_barang }}</td>
                        <td>{{ $row->kategori }}</td>
                        <td>Rp {{ number_format($row->harga_jual) }}</td>
                        <td>
                            {{ $row->stok }} {{ $row->satuan }}
                            @if($row->stok < 10)
                                <span class="badge bg-danger">Low</span>
                            @endif
                        </td>
                        <td>
                            {{-- TOMBOL EDIT: Mengarah ke function edit($id) --}}
                            <a href="{{ route('products.edit', $row->id) }}" class="btn btn-sm btn-warning">
                                Edit
                            </a>
                            
                            {{-- TOMBOL HAPUS --}}
                            <form action="{{ route('products.destroy', $row->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" 
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus {{ $row->nama_barang }}?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Belum ada data produk.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection