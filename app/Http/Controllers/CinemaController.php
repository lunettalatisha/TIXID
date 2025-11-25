<?php

namespace App\Http\Controllers;

use App\Models\Cinema;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CinemaExport;
use Yajra\DataTables\Facades\DataTables;

class CinemaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cinemas = Cinema::all();
        // Cinema::all() -> menagmbil semua data pada model Cinema (tabel cinemas)
        // mengirim data dari controller ke blade -> compact()
        // isi compact sama dengan nama variable
        return view('admin.cinema.index', compact('cinemas'));
    }

   public function datatables()
{
     $cinemas = Cinema::query();

    return DataTables::of($cinemas)
        ->addIndexColumn() // Menambahkan nomor urut otomatis

        // Kolom aksi (edit, hapus)
        ->addColumn('btnActions', function ($cinema) {
            $btnEdit = '<a href="' . route('admin.cinemas.edit', $cinema->id) . '" class="btn btn-secondary me-2">Edit</a>';

            $btnDelete = '<form action="' . route('admin.cinemas.delete', $cinema->id) . '" method="POST" style="display:inline;">' .
                csrf_field() .
                method_field('DELETE') .
                '<button type="submit" class="btn btn-danger ms-2">Hapus</button>' .
                '</form>';

            return $btnEdit . $btnDelete;
        })

        // Izinkan HTML di kolom tertentu
        ->rawColumns(['btnActions'])
        ->make(true);
}



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.cinema.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'location' => 'required|min:10'
        ], [
            'name.required' => 'Nama Bioskop harus diisi',
            'location.required' => 'Lokasi Bioskop harus diisi',
            'location.min' => 'Lokasi Bioskop harus diisi minimal 10 karakter',
        ]);
        $createData = Cinema::create([
            'name' => $request->name,
            'location' => $request->location,
        ]);
        if ($createData) {
            return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil tambah data bioskop!');
        } else {
            return redirect()->back()->with('error', 'Gagal! silakan coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Cinema $cinema)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        // edit($id) -> $id diambil dari route {id}
        $cinema = CInema::find($id);
        //  find() : mencari berdasarkan id
        return view('admin.cinema.edit', compact('cinema'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'location' => 'required|min:10',
        ], [
            'name.required' => 'Nama Bioskop harus diisi',
            'location.required' => 'Lokasi Bioskop harus diisi',
            'location.min' => 'Lokasi bioskop harus diisi minimal 10 karakter'
        ]);
        // where() -> mencari data, format where('nama_column', 'value')
        $updateData = Cinema::where('id', $id)->update([
            'name' => $request->name,
            'location' => $request->location
        ]);
        if ($updateData) {
            return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil mengubah data!');
        } else {
            return redirect()->back()->with('error', 'Gagal! silakan coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy( $id)
    {
        $schedules = Schedule::where('cinema_id', $id)->count();
        if ($schedules) {
            return redirect()->route('admin.cinemas.index')->with('error', 'Tidak dapat menghapus data bioskop! Data tertaut dengan jadwal tayang');
        }
        Cinema::where('id', $id)->delete();
        return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil hapus data!');
    }

public function trash()
{
    $cinemas = Cinema::onlyTrashed()->get();
    return view('admin.cinema.trash', compact('cinemas'));
}

public function restore($id)
{
    $cinema = Cinema::onlyTrashed()->find($id);
    {
        $cinema->restore();
        return redirect()->route('admin.cinemas.index')->with('success','Berhasil mengembalikan data!');
}
}
public function deletePermanent($id)
{
    $cinema = Cinema::onlyTrashed()->find($id);
    {
        $cinema->forceDelete();
        return redirect()->back()->with('success','Berhasil menghapus data seutuhnya!');
    }
}
    public function deactivate($id)
    {
        Cinema::where('id', $id)->update(['active' => 0]);
        return redirect()->route('admin.cinemas.index')->with('success', 'Cinema berhasil dinonaktifkan');
    }

    public function activate($id)
    {
        Cinema::where('id', $id)->update(['active' => 1]);
        return redirect()->route('admin.cinemas.index')->with('success', 'Cinema berhasil diaktifkan');
    }

    public function exportExcel()
    {
        //nama file yg akan terunduh
        $fileName = 'data_cinema.csv';
        //proses download:
        return Excel::download(new CinemaExport, $fileName);
    }

    public function cinemaList()
    {
        $cinemas = Cinema::all();
        return view('schedule.cinemas', compact('cinemas'));
    }

    public function cinemaSchedules($cinema_id)
    {
        // whereHas('namaRelasi', function($q) {...} = argumen 1 (nama relasi) wajib, argumen 2 (func. untuk filter pada relasi) opsional
        // whereHas('namaRelasi') -> Movie::whereHas('schedules') mengambil data fiulm hanya yang memiliki relasi (memiliki data) schedules
        // whereHas('namaRelasi', function($q) {...} -> Schedule::whereHas('movie', function($q) { $q->where('actived', 1); }) mengambuil data schedules hanya yang memiliki relasi (memiliki data) movie dan ni;ai actived pada movienya 1

        $schedules = Schedule::where('cinema_id', $cinema_id)->with('movie')->whereHas('movie', function($q) {
            $q->where('actived', 1);
        })->get();
        return view('schedule.cinema-schedule', compact('schedules'));
    }
}
