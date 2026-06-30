@extends('layouts.app')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Status Usaha</h1>
    <a href="/statususaha/create" class="d-none d-sm-inline-block btn btn-sm btn-dark shadow-sm mr-5 mt-5"> <i class="fas fa-plus fa-sm text-white-50 mr-2"></i>Tambah</a>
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
                                    <th>Status Usaha</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($statususaha as $item)
                                <tr>
                                    <td>{{ $loop->iteration + $statususaha->firstItem() - 1 }}</td>
                                    <td>{{ $item->status_usaha }}</td>
                                    <td>
                                        <div class="d-flex mr-3">
                                            <a href="/statususaha/{{$item->su_id}}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-pen"></i>
                                            </a>
                                            <form action="/statususaha/{{$item->su_id}}" method="POST" class="ml-2">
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
                @if ($statususaha->lastpage() > 1)
                <div class="card-footer">
                    {{ $statususaha->links('pagination::bootstrap-5') }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>


@endsection