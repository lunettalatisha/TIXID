<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UserExport;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{

    public function register(Request $request)
{
    $request->validate([
        'first_name' => 'required|min:3',
        'last_name' => 'required|min:3',
        'email' => 'required|email:dns',
        'password' => 'required'
    ], [
        'first_name.required' => 'Nama depan wajib diisi',
        'first_name.min' => 'Nama depan diisi minimal 3 karakter',
        'last_name.required' => 'Nama belakang wajib diisi',
        'last_name.min' => 'Nama belakang diisi minimal 3 karakter',
        'email.required' => 'Email wajib diisi',
        'email.email' => 'Email diisi dengan data valid',
        'password.required' => 'Password wajib diisi'
    ]);

    $createData = User::create([
        'name' => $request->first_name . " " . $request->last_name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => 'user'
    ]);

    if ($createData) {
        return redirect()->route('login')->with('success', 'Berhasil membuat akun. Silahkan login');
    } else {
        return redirect()->back()->with('error', 'Gagal silahkan coba lagi.');
    }
}

public function loginAuth(Request $request)
{
    $request->validate([
        'email' => 'required',
        'password' => 'required'
    ], [
        'email.required' => 'Email harus diisi',
        'password.required' => 'Password harus diisi'
    ]);

    $data = $request->only(['email', 'password']);
    if (Auth::attempt($data)) {
        if (Auth::user()->role == 'admin') {
            return redirect()->route('admin.dashboard')->with('success', 'Berhasil login !');
        }
        elseif (Auth::user()->role == 'staff') {
            return redirect()->route('staff.dashboard')->with('success', 'Berhasil login !');
        } else {
            return redirect()->route('home')->with('success', 'Berhasil login !');
        }
    }
    else {
        return redirect()->back()->with('error', 'Gagal! silakan coba lagi');
    }
}

public function logout()
{
    Auth::logout();
    return redirect()->route('home')->with('logout', 'Anda sudah logout ! silahkan login kembali untuk akses lengkap');
}

public function index()
{
    $users = User::whereIn('role',['admin','staff'])->get();
    return view('admin.user.index', compact('users'));
}

public function datatables()
{
    // jika data yang diambil tidak ada relasi gunakan query() untuk menyiapkan
    // query() : menyiapkan query eloquent model untuk dipake di datatables
    $user = User::query();

    // of() : mengambil query eloquent dari model yang akan diproses datanya
    return DataTables::of($user)
        // memunculkan angka 1=dst di table
        ->addIndexColumn()

        // addColumn('', function) : membuat column tambahan selain data asli dari db
        ->addColumn('roleBadge', function ($user) {
            if ($user['role'] == 'admin') {
                return '<span class="badge bg-primary-subtle text-primary-emphasis">Admin</span>';
            } else {
                return '<span class="badge bg-success-subtle text-success-emphasis">Staff</span>';
            }
        })

        ->addColumn('btnActions', function ($user) {
            $btnEdit = '<a href="' . route('admin.users.edit', $user['id']) . '" class="btn btn-primary me-2">Edit</a>';

            $btnDelete = '<form action="' . route('admin.users.delete', $user['id']) . '" method="POST" style="display:inline-block" onsubmit="return confirm(\'Yakin ingin menghapus data ini?\')">' .
                csrf_field() .
                method_field('DELETE') . '
                <button type="submit" class="btn btn-danger">Hapus</button>
                </form>';

            return '<div class="d-flex justify-content-center gap-2">' . $btnEdit . $btnDelete . '</div>';
        })

        // daftarkan nama dari addColumn untuk dipanggil di JS datatables nya
        ->rawColumns(['roleBadge', 'btnActions'])

        // ubah query jadi json agar bisa di baca JS datatables
        ->make(true);
}


public function create()
{
    return view('admin.user.create');
}

public function store(Request $request)
{
    $request->validate([
        'name' => 'required|min:3',
        'email' => 'required|email:dns',
        'password' => 'required'
    ], [
        'name.required' => 'Nama harus diisi',
        'name.min' => 'Nama harus diisi minimal 3 karakter',
        'email.required' => 'Email harus diisi',
        'email.email' => 'Email diisi dengan data valid',
        'password.required' => 'Password wajib diisi'
    ]);

    $createData = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => 'Staff'
    ]);

    if ($createData) {
        return redirect()->route('admin.users.index')->with('success', 'Berhasil menambahkan data!');
    } else {
        return redirect()->back()->with('error', 'Gagal! silakan coba lagi');
    }
}

public function show(string $id)
{
    //
}

public function edit(string $id)
{
    $user = User::find($id);
    return view('admin.user.edit', compact('user'));
}

public function update(Request $request, string $id)
{
    $request->validate([
        'name' => 'required|min:3',
        'email' => 'required|email:dns'
    ], [
        'name.required' => 'Nama harus diisi',
        'name.min' => 'Nama harus diisi minimal 3 karakter',
        'email.required' => 'Email harus diisi',
        'email.email' => 'Email diisi dengan data valid'
    ]);

    $data = [
        'name' => $request->name,
        'email' => $request->email
    ];

    if ($request->filled('password')) {
        $data['password'] = Hash::make($request->password);
    }

    $updateData = User::where('id', $id)->update($data);

    if ($updateData) {
        return redirect()->route('admin.users.index')->with('success', 'Berhasil mengubah data!');
    } else {
        return redirect()->back()->with('error', 'Gagal! silakan coba lagi');
    }
}

public function destroy(string $id)
{
    User::where('id', $id)->delete();
    return redirect()->route('admin.users.index')->with('success', 'Berhasil menghapus data!');
}

public function trash()
{
    $users = User::onlyTrashed()->whereIn('role', ['admin', 'staff'])->get();
    return view('admin.user.trash', compact('users'));
}

public function restore($id)
{
    $user = User::onlyTrashed()->find($id);
    if ($user) {
        $user->restore();
        return redirect()->route('admin.users.index')->with('success', 'Berhasil mengembalikan data!');
    } else {
        return redirect()->back()->with('error', 'Data tidak ditemukan!');
    }
}

public function deletePermanent($id)
{
    $user = User::onlyTrashed()->find($id);
    if ($user) {
        $user->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus data seutuhnya!');
    } else {
        return redirect()->back()->with('error', 'Data tidak ditemukan!');
    }
}

    public function exportExcel()
    {
        //nama file yg akan terunduh
        $fileName = 'data_user.csv';
        //proses download:
        return Excel::download(new UserExport, $fileName);
    }

}
