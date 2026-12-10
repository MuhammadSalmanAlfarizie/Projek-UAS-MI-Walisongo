<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $siswa = Siswa::with('kelas')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_siswa', 'like', "%{$search}%")
                      ->orWhere('nis', 'like', "%{$search}%");
                });
            })
            ->orderBy('nama_siswa')
            ->paginate(10)
            ->withQueryString();

        return view('admin.siswa.index', compact(
            'siswa',
            'search'
        ));
    }

    public function create()
    {
        $kelas = Kelas::orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        return view('admin.siswa.create', compact('kelas'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nis' => 'required|string|max:30|unique:siswa,nis',
            'nama_siswa' => 'required|string|max:150',
            'jenis_kelamin' => 'required|in:L,P',
            'kelas_id' => 'required|exists:kelas,id',
            'alamat' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')
                ->store('foto-siswa', 'local');
        }

        Siswa::create($data);

        return redirect()
            ->route('admin.siswa.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function show(Siswa $siswa)
    {
        $siswa->load('kelas');

        return view('admin.siswa.show', compact('siswa'));
    }

    public function edit(Siswa $siswa)
    {
        $kelas = Kelas::orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        return view('admin.siswa.edit', compact(
            'siswa',
            'kelas'
        ));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $data = $request->validate([
            'nis' => [
                'required',
                'string',
                'max:30',
                Rule::unique('siswa', 'nis')->ignore($siswa->id),
            ],
            'nama_siswa' => 'required|string|max:150',
            'jenis_kelamin' => 'required|in:L,P',
            'kelas_id' => 'required|exists:kelas,id',
            'alamat' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $fotoLama = $siswa->foto;

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')
                ->store('foto-siswa', 'local');
        } else {
            unset($data['foto']);
        }

        $siswa->update($data);

        if ($request->hasFile('foto') && $fotoLama) {
            Storage::disk('local')->delete($fotoLama);
        }

        return redirect()
            ->route('admin.siswa.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa)
    {
        $foto = $siswa->foto;

        $siswa->delete();

        if ($foto) {
            Storage::disk('local')->delete($foto);
        }

        return redirect()
            ->route('admin.siswa.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }

    public function foto(Siswa $siswa)
    {
        abort_unless(
            $siswa->foto &&
            Storage::disk('local')->exists($siswa->foto),
            404
        );

        return Storage::disk('local')->response(
            $siswa->foto,
            null,
            ['Cache-Control' => 'private, no-store']
        );
    }
}