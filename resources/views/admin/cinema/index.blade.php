@extends('template.app')

@section('content')
    <div class="container mt-3">
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
         @if (Session::get('error'))
            <div class="alert alert-danger">{{ Session::get('error') }}</div>
        @endif
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.cinemas.export') }}" class="btn btn-secondary me-2">Export (.csv)</a>
            <a href="{{ route('admin.cinemas.trash') }}" class="btn btn-warning ms-2">Data Sampah</a>
            <a href="{{ route('admin.cinemas.create') }}" class="btn btn-success ms-2">Tambah data</a>
        </div>
        <h5 class="mt-3">Data Bioskop</h5>
        <table class="table table-bordered" id="tableCinema">
            <thead>
                <tr class="text-center">
                    <th>#</th>
                    <th>Nama Bioskop</th>
                    <th>Lokasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
    </div>
@endsection

@push('script')
<script>
    // Jalankan setelah halaman dimuat
    $(function() {
        $("#tableCinema").DataTable({
            processing: true, // Tanda loading saat proses data
            serverSide: true, // Data diolah di backend (controller)
            ajax: "{{ route('admin.cinemas.datatables') }}", // Route pemanggilan data
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'name', name: 'name' },
                { data: 'location', name: 'location' },
                { data: 'btnActions', name: 'btnActions', orderable: false, searchable: false },
            ]
        });
    });


</script>
@endpush


