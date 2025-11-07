<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kelas;
use App\Models\UserModel;

class UserController extends Controller
{
    // Menampilkan list user
    public function index()
    {
        $title = 'Daftar Pengguna';
        $users = UserModel::getUser(); // ✅ ambil dengan join

        return view('list_user', compact('title', 'users'));
    }

    // Menampilkan form create user
    public function create()
    {
        $title = 'Buat Pengguna Baru';
        $kelas = Kelas::getKelas();

        return view('create_user', compact('title', 'kelas'));
    }

    // Menyimpan data user
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'npm' => 'required|string|max:20',
            'kelas_id' => 'required|exists:kelas,id',
        ]);

        UserModel::create([
            'nama' => $request->nama,
            'nim' => $request->npm,
            'kelas_id' => $request->kelas_id,
        ]);

        return redirect()->route('user.index')->with('success', 'User berhasil ditambahkan!');
    }
}
