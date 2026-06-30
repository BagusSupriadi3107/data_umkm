@extends ('layouts.app')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4"> 
        <h1 class="h3 mb-0 text-gray-800">Ubah Data Status Usaha</h1>
    </div>

    <div class="row">
      <div class="col">
        <form action="/statususaha/{{$statususaha->su_id}}" method="POST">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="form-group mb-3">
                        <label for="status_usaha">Status Usaha</label>
                        <input type="text" class="form-control @error('status_usaha') is-invalid @enderror" value="{{ old('status_usaha',  $statususaha->status_usaha) }}" id="status_usaha" name="status_usaha">
                        @error('status_usaha')
                            <span class="invalid-feedback">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-end">
                         <a href="/statususaha" class="btn btn-secondary mr-3">Kembali</a>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </div>
            </div>
        </form>
      </div>
    </div>
@endsection