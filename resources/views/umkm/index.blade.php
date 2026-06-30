@extends('layouts.app')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Data UMKM</h1>
    <a href="/umkm/create" class="d-none d-sm-inline-block btn btn-sm btn-dark shadow-sm mr-5 mt-5"> <i class="fas fa-plus fa-sm text-white-50 mr-2"></i>Tambah</a>
</div>

<!-- TABEL MAHASISWA -->
<div class="container-fluid"> {{-- Full width container --}}
    <div class="row">
        <div class="col-12"> {{-- Ambil seluruh 12 kolom --}}
            <div class="card shadow">
                <div class="card-body">
                    <div class="table-responsive"> {{-- Wrap dengan table-responsive --}}
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Pemilik</th>
                                    <th>Nama Usaha</th>
                                    <th>NIK</th>
                                    <th>Alamat</th>
                                    <th>Kontak</th>
                                    <th>Jenis Usaha</th>
                                    <th>Status Usaha</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($umkm as $item)
                                <tr>
                                    <td>{{ $loop->iteration + $umkm->firstItem() - 1 }}</td>
                                    <td>{{ $item->nama_pemilik }}</td>
                                    <td>{{ $item->nama_usaha }}</td>
                                    <td>{{ $item->nik }}</td>
                                    <td>{{ $item->alamat }}</td>
                                    <td>{{ $item->kontak }}</td>
                                    <td>{{ $item->jenisusaha->jenis_usaha }}</td>
                                    <td>{{ $item->statususaha->status_usaha }}</td>
                                    <td>
                                        <div class="d-flex mr-3">
                                            <a href="/umkm/{{$item->umkm_id}}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-pen"></i>
                                            </a>
                                            <form action="/umkm/{{$item->umkm_id}}" method="POST" class="ml-2">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div> {{-- end table-responsive --}}
                </div>
                @if ($umkm->lastpage() > 1)
                <div class="card-footer">
                    {{ $umkm->links('pagination::bootstrap-5') }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>


@endsection