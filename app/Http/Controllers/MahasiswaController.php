<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswas = Mahasiswa::all();
        return view('mahasiswa.index', [
            'title' => 'Data Mahasiswa',
            'mahasiswas' => $mahasiswas,
        ]);
    }

    public function create()
    {
        return view('mahasiswa.tambahdata', [
            'title' => 'Tambah Data Mahasiswa',
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'  => 'required|string|max:255',
            'nim'   => 'required|numeric|unique:mahasiswas,nim',
            'prodi' => 'required|string|max:255',
            'email' => 'required|email',
            'no_hp' => 'required|string|max:20|unique:mahasiswas,no_hp',
            'foto'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('foto', 'public');
        }

        Mahasiswa::create($validated);

        return redirect('/datamahasiswa')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.edit', [
            'title' => 'Edit Data Mahasiswa',
            'mahasiswa' => $mahasiswa,
        ]);
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $validated = $request->validate([
            'nama'  => 'required|string|max:255',
            'nim'   => ['required', 'numeric', Rule::unique('mahasiswas', 'nim')->ignore($mahasiswa->id)],
            'prodi' => 'required|string|max:255',
            'email' => 'required|email',
            'no_hp' => ['required', 'string', 'max:20', Rule::unique('mahasiswas', 'no_hp')->ignore($mahasiswa->id)],
            'foto'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($mahasiswa->foto && Storage::disk('public')->exists($mahasiswa->foto)) {
                Storage::disk('public')->delete($mahasiswa->foto);
            }
            $validated['foto'] = $request->file('foto')->store('foto', 'public');
        } else {
            unset($validated['foto']);
        }

        $mahasiswa->update($validated);

        return redirect('/datamahasiswa')->with('success', 'Data berhasil diperbarui');
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        if ($mahasiswa->foto && Storage::disk('public')->exists($mahasiswa->foto)) {
            Storage::disk('public')->delete($mahasiswa->foto);
        }

        $mahasiswa->delete();

        return redirect('/datamahasiswa')->with('success', 'Data berhasil dihapus');
    }
}