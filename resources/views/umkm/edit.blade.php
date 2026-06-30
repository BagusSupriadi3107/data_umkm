@extends ('layouts.app')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Ubah Data Pemilik UMKM</h1>
</div>

<div class="row">
    <div class="col">
        <form action="/umkm/{{$umkm->umkm_id}}" method="POST">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="form-group mb-3">
                        <label for="nama_pemilik">Nama Pemilik</label>
                        <input type="text" class="form-control @error('nama_pemilik') is-invalid @enderror" value="{{ old('nama_pemilik',  $umkm->nama_pemilik) }}" id="nama_pemilik" name="nama_pemilik">
                        @error('nama_pemilik')
                        <span class="invalid-feedback">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                    <div class="form-group mb-3">
                        <label for="nama_usaha">Nama Usaha</label>
                        <input type="text" class="form-control @error('nama_usaha') is-invalid @enderror" value="{{ old('nama_usaha',  $umkm->nama_usaha) }}" id="nama_usaha" name="nama_usaha">
                        @error('nama_usaha')
                        <span class="invalid-feedback">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                    <div class="form-group mb-3">
                        <label for="nik">NIK</label>
                        <input type="text" class="form-control @error('nik') is-invalid @enderror" value="{{ old('nik',  $umkm->nik) }}" id="nik" name="nik">
                        @error('nik')
                        <span class="invalid-feedback">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                    <div class="form-group mb-3">
                        <label for="alamat">Alamat</label>
                        <input type="text" class="form-control @error('alamat') is-invalid @enderror" value="{{ old('alamat',  $umkm->alamat) }}" id="alamat" name="alamat">
                        @error('alamat')
                        <span class="invalid-feedback">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                    <div class="form-group mb-3">
                        <label for="kontak">Kontak</label>
                        <input type="text" class="form-control @error('kontak') is-invalid @enderror" value="{{ old('kontak',  $umkm->kontak) }}" id="kontak" name="kontak">
                        @error('kontak')
                        <span class="invalid-feedback">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                    <div class="form-group mb-3">
                        <label for="ju_id">Jenis Usaha</label>
                        <select name="ju_id" id="ju_id" class="form-control">
                            @foreach ($jenisusaha as $item)
                            <option value="{{ $item->ju_id }}" {{ old('ju_id', $umkm->ju_id) == $item->ju_id ? 'selected' : '' }}>
                                {{ $item->jenis_usaha }}
                            </option>
                            @endforeach
                        </select>
                        @error('ju_id')
                        <span class="invalid-feedback">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                    <div class="form-group mb-3">
                        <label for="su_id">Status Usaha</label>
                        <select name="su_id" id="su_id" class="form-control">
                            @foreach ($statususaha as $item)
                            <option value="{{ $item->su_id }}" {{ old('su_id', $umkm->su_id) == $item->su_id ? 'selected' : '' }}>
                                {{ $item->status_usaha }}
                            </option>
                            @endforeach
                        </select>
                        @error('su_id')
                        <span class="invalid-feedback">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-end">
                        <a href="/umkm" class="btn btn-secondary mr-3">Kembali</a>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection