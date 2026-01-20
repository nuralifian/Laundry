<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class KaryawanController extends Controller
{
    public function index()
    {
        $karyawans = User::query()
            ->where('role', 'karyawan')
            ->latest()
            ->paginate(10);

        return view('admin.karyawan.index', compact('karyawans'));
    }

    public function create()
    {
        return view('admin.karyawan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_lengkap'     => ['required', 'string', 'max:255'],
            'username' => ['nullable', 'string', 'max:50', 'unique:users,username'],
            'email'    => ['nullable', 'email', 'max:255', 'unique:users,email']
        ]);

        // dd($data);

        User::create([
            'nama_lengkap'      => $data['nama_lengkap'],
            'username'  => $data['username'] ?? null,
            'email'     => $data['email'] ?? null,

            // paksa jadi karyawan & tidak bisa login
            'role'      => 'karyawan',
            'can_login' => false,
            'is_active' => $request->boolean('is_active'),
            'password'  => null,
        ]);

        return redirect()
            ->route('admin.karyawan.index')
            ->with('success', 'Karyawan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $karyawan = User::where('role', 'karyawan')->findOrFail($id);
        return view('admin.karyawan.edit', compact('karyawan'));
    }

    public function update(Request $request, $id)
    {
        $karyawan = User::where('role', 'karyawan')->findOrFail($id);

        $data = $request->validate([
            'nama_lengkap'     => ['required', 'string', 'max:255'],
            'username' => ['nullable', 'string', 'max:50', 'unique:users,username,' . $karyawan->id],
            'email'    => ['nullable', 'email', 'max:255', 'unique:users,email,' . $karyawan->id]
        ]);

        $karyawan->update([
            'nama_lengkap' => $data['nama_lengkap'],
            'username'  => $data['username'] ?? null,
            'email'     => $data['email'] ?? null,
            'is_active' => $request->boolean('is_active'),

            // paksa tetap karyawan & tidak bisa login
            'role'      => 'karyawan',
            'can_login' => false,
            'password'  => null,
        ]);

        return redirect()
            ->route('admin.karyawan.index')
            ->with('success', 'Karyawan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $karyawan = User::where('role', 'karyawan')->findOrFail($id);
        $karyawan->delete();

        return redirect()
            ->route('admin.karyawan.index')
            ->with('success', 'Karyawan berhasil dihapus.');
    }
}
