@extends('layouts.dashboard')

@section('content')
    <div class="card shadow">
        {{-- Header warna kuning (warning) untuk membedakan Edit dengan Tambah --}}
        <div class="card-header bg-warning text-dark">
            <h4 class="mb-0">Edit Barang: {{ $product->nama_barang }}</h4>
        </div>
        <div class="card-body">
            
            {{-- Perhatikan Route mengarah ke UPDATE dan membawa ID --}}
            <form action="{{ route('products.update', $product->id) }}" method="POST">
                @csrf
                @method('PUT') {{-- Wajib ada untuk proses Edit --}}
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Kode Barang (Barcode)</label>
                        {{-- Value diisi data dari database --}}
                        <input type="text" name="kode_barang" class="form-control" value="{{ $product->kode_barang }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control" value="{{ $product->nama_barang }}" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label>Kategori</label>
                    <select name="kategori" class="form-select">
                        {{-- Logika untuk memilih opsi yang sudah tersimpan --}}
                        <option value="Sembako" {{ $product->kategori == 'Sembako' ? 'selected' : '' }}>Sembako</option>
                        <option value="Minuman" {{ $product->kategori == 'Minuman' ? 'selected' : '' }}>Minuman</option>
                        <option value="Peralatan Mandi" {{ $product->kategori == 'Peralatan Mandi' ? 'selected' : '' }}>Peralatan Mandi</option>
                        <option value="Jajanan" {{ $product->kategori == 'Jajanan' ? 'selected' : '' }}>Jajanan</option>
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Harga Beli (Modal)</label>
                        <input type="number" name="harga_beli" class="form-control" value="{{ $product->harga_beli }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Harga Jual (Ke Konsumen)</label>
                        <input type="number" name="harga_jual" class="form-control" value="{{ $product->harga_jual }}" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Stok</label>
                        <input type="number" name="stok" class="form-control" value="{{ $product->stok }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Satuan</label>
                        <input type="text" name="satuan" class="form-control" value="{{ $product->satuan }}">
                    </div>
                </div>

                <button type="submit" class="btn btn-warning w-100">UPDATE DATA</button>
                <a href="{{ route('products.index') }}" class="btn btn-secondary w-100 mt-2">Batal</a>
            </form>
        </div>
    </div>
@endsection