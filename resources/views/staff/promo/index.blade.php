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
            <a href="{{ route('staff.promos.export') }}" class="btn btn-secondary me-2">Export (.csv)</a>
            <a href="{{ route('staff.promos.trash') }}" class="btn btn-warning ms-2">Data Sampah</a>
            <a href="{{ route('staff.promos.create') }}" class="btn btn-success ms-2">Tambah data</a>
        </div>
        <h5 class="mt-3">Data Promo</h5>
        <table class="table table-bordered" id="tablePromo">
            <tr class="text-center">
                <th>#</th>
                <th>Kode Promo</th>
                <th>Tipe</th>
                <th>Total Potongan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </table>
    </div>
@endsection

@push('script')
<script>
    // Jalankan setelah halaman dimuat
    $(function() {
        $("#tablePromo").DataTable({
            processing: true, // Tanda loading saat proses data
            serverSide: true, // Data diolah di backend (controller)
            ajax: "{{ route('staff.promos.datatables') }}", // Route pemanggilan data
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'promo_code', name: 'promo_code' },
                { data: 'type', name: 'type' },
                { data: 'discount', name: 'discount' },
                { data: 'activeBadge', name: 'activeBadge', orderable: false, searchable: false },
                { data: 'btnActions', name: 'btnActions', orderable: false, searchable: false },
            ]
        });
    });


</script>
@endpush
