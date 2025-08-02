@extends('layouts.app')

@section('title', 'Edit Buku - Katalog Perpustakaan')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-edit me-2"></i>
                    Edit Buku: {{ $buku->judul }}
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('buku.update', $buku->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="judul" class="form-label">
                                <i class="fas fa-book me-1"></i>
                                Judul Buku <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control @error('judul') is-invalid @enderror" 
                                   id="judul" 
                                   name="judul" 
                                   value="{{ old('judul', $buku->judul) }}" 
                                   placeholder="Masukkan judul buku"
                                   required>
                            @error('judul')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="penulis" class="form-label">
                                <i class="fas fa-user me-1"></i>
                                Penulis <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control @error('penulis') is-invalid @enderror" 
                                   id="penulis" 
                                   name="penulis" 
                                   value="{{ old('penulis', $buku->penulis) }}" 
                                   placeholder="Masukkan nama penulis"
                                   required>
                            @error('penulis')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="penerbit" class="form-label">
                                <i class="fas fa-building me-1"></i>
                                Penerbit <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control @error('penerbit') is-invalid @enderror" 
                                   id="penerbit" 
                                   name="penerbit" 
                                   value="{{ old('penerbit', $buku->penerbit) }}" 
                                   placeholder="Masukkan nama penerbit"
                                   required>
                            @error('penerbit')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="tahun_terbit" class="form-label">
                                <i class="fas fa-calendar me-1"></i>
                                Tahun Terbit <span class="text-danger">*</span>
                            </label>
                            <input type="number" 
                                   class="form-control @error('tahun_terbit') is-invalid @enderror" 
                                   id="tahun_terbit" 
                                   name="tahun_terbit" 
                                   value="{{ old('tahun_terbit', $buku->tahun_terbit) }}" 
                                   min="1900" 
                                   max="{{ date('Y') + 1 }}"
                                   placeholder="Contoh: 2024"
                                   required>
                            @error('tahun_terbit')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="stok" class="form-label">
                                <i class="fas fa-boxes me-1"></i>
                                Stok <span class="text-danger">*</span>
                            </label>
                            <input type="number" 
                                   class="form-control @error('stok') is-invalid @enderror" 
                                   id="stok" 
                                   name="stok" 
                                   value="{{ old('stok', $buku->stok) }}" 
                                   min="0"
                                   placeholder="Masukkan jumlah stok"
                                   required>
                            @error('stok')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('buku.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>
                            Kembali
                        </a>
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save me-1"></i>
                            Update Buku
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection 