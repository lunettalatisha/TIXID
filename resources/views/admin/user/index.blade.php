@extends('template.app')

@section('content')
    <div class="container mt-3">
        {{-- Tampilkan alert jika ada pesan sukses di session --}}
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif

        {{-- Tombol untuk menambah data pengguna baru --}}
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.users.export') }}" class="btn btn-secondary me-2">Export (.csv)</a>
            <a href="{{ route('admin.users.trash') }}" class="btn btn-warning ms-2">Data Sampah</a>
            <a href="{{ route('admin.users.create') }}" class="btn btn-success ms-2">Tambah data</a>
        </div>

        <h5 class="mt-3">Data Pengguna (Admin & Staff)</h5>
        <table class="table table-bordered" id="tableUser">
            <tr class="text-center">
                <th>#</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
            {{-- Loop data users --}}
            @foreach ($users as $key => $item)
                <tr>
                    {{-- Nomor urut --}}
                    <td>{{ $key+1 }}</td>
                    {{-- Nama pengguna --}}
                    <td>{{ $item['name'] }}</td>
                    {{-- Email pengguna --}}
                    <td>{{ $item['email'] }}</td>
                    {{-- Tampilkan badge sesuai role --}}
                    <td>
                        @if ($item['role'] == 'admin')
                            <span class="badge badge-primary">{{ $item['role'] }}</span>
                        @else {{-- role staff --}}
                            <span class="badge badge-success">{{ $item['role'] }}</span>
                        @endif{{-- End if role --}}
                    </td>
                    {{-- Tombol aksi edit dan hapus --}}
                    <td class="d-flex">
                        <a href="{{ route('admin.users.edit', $item['id']) }}" class="btn btn-secondary">Edit</a>
                        <form action="{{ route('admin.users.delete', $item['id'])}}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection

@push('script')
<script>
    $(function() {
        $("#tableUser").DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.users.datatables') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'name', name: 'name' },
                { data: 'email', name: 'email' },
                { data: 'roleBadge', name: 'roleBadge', orderable: true, searchable: true },
                { data: 'btnActions', name: 'btnActions', orderable: false, searchable: false },
            ]
        })
    })


</script>
@endpush

