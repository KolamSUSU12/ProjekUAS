@extends('layouts.dashboard')

@section('content')
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Tambah Barang Sembako</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('products.store') }}" method="POST">
                @csrf
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Kode Barang (Barcode)</label>
                        <input type="text" name="kode_barang" class="form-control" required placeholder="Contoh: 899100200">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control" required placeholder="Contoh: Beras Pandan Wangi">
                    </div>
                </div>

                <div class="mb-3">
                    <label>Kategori</label>
                    <select name="kategori" class="form-select">
                        <option value="Sembako">Sembako</option>
                        <option value="Minuman">Minuman</option>
                        <option value="Peralatan Mandi">Peralatan Mandi</option>
                        <option value="Jajanan">Jajanan</option>
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Harga Beli (Modal)</label>
                        <input type="number" name="harga_beli" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Harga Jual (Ke Konsumen)</label>
                        <input type="number" name="harga_jual" class="form-control" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Stok Awal</label>
                        <input type="number" name="stok" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Satuan</label>
                        <input type="text" name="satuan" class="form-control" placeholder="Pcs / Kg / Dus">
                    </div>
                </div>

                <button type="submit" class="btn btn-success w-100">SIMPAN DATA</button>
                <a href="{{ route('products.index') }}" class="btn btn-secondary w-100 mt-2">Batal</a>
            </form>
        </div>
    </div>
@endsection