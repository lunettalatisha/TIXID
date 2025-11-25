@extends('template.app')
@section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.movies.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
        @if (Session::get('success'))
            <div class="alert alert-success">{{Session::get('success')}}</div>
        @endif
        @if (Session::get('error'))
            <div class="alert alert-danger">{{Session::get('error')}}</div>
        @endif
        <h5 class="mb-3">Data Film</h5>
        <table class="table table-bordered">
            <tr class="text-center">
                <th>#</th>
                <th>Poster</th>
                <th>Judul Film</th>
                <th>Status Aktif</th>
                <th>Aksi</th>
            </tr>
           @foreach ($movies as $key => $item)
<tr class="text-center">
    <th>{{ $key + 1 }}</th>
    <th>
        <img src="{{ asset('storage/' . $item['poster']) }}" width="120" alt="">
    </th>
    <th>{{ $item->title }}</th>
    <th>
        @if ($item['actived'] == 1)
            <span class="badge bg-success">Aktif</span>
        @else
            <span class="badge bg-danger">Non-Aktif</span>
        @endif
    </th>
    <td class="d-flex justify-content-center">
        {{-- Ganti $movie menjadi $item --}}
        <form action="{{ route('admin.movies.restore', $item->id) }}" method="POST">
            @csrf
            @method('PATCH')
            <button class="btn btn-success mx-2">Kembalikan</button>
        </form>

        <form action="{{ route('admin.movies.delete_Permanent', $item->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger mx-2">Hapus Permanen</button>
        </form>
    </td>
</tr>
@endforeach
        </table>
@endsection

