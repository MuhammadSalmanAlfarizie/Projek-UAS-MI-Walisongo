<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KelasController extends Controller
{
    public function index()
    {
        $kelas = Kelas::withCount([
            'siswa',
            'jadwalPelajaran'
        ])
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        return view('admin.kelas.index', compact('kelas'));
    }

    public function create()
    {
        return view('admin.kelas.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_kelas' => 'required|string|max:50|unique:kelas,nama_kelas',
            'tingkat' => 'required|integer|min:1|max:6',
        ]);

        Kelas::create($data);

        return redirect()
            ->route('admin.kelas.index')
            ->with('success', 'Data kelas berhasil ditambahkan.');
    }

    public function show(Kelas $kelas)
    {
        $kelas->load([
            'siswa' => function ($query) {
                $query->orderBy('nama_siswa');
            }
        ]);

        $kelas->loadCount([
            'siswa',
            'jadwalPelajaran'
        ]);

        return view('admin.kelas.show', compact('kelas'));
    }

    public function edit(Kelas $kelas)
    {
        return view('admin.kelas.edit', compact('kelas'));
    }

    public function update(Request $request, Kelas $kelas)
    {
        $data = $request->validate([
            'nama_kelas' => [
                'required',
                'string',
                'max:50',
                Rule::unique('kelas', 'nama_kelas')
                    ->ignore($kelas->id),
            ],
            'tingkat' => 'required|integer|min:1|max:6',
        ]);

        $kelas->update($data);

        return redirect()
            ->route('admin.kelas.index')
            ->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function destroy(Kelas $kelas)
    {
        if (
            $kelas->siswa()->exists() ||
            $kelas->jadwalPelajaran()->exists()
        ) {
            return redirect()
                ->route('admin.kelas.index')
                ->with(
                    'error',
                    'Kelas tidak dapat dihapus karena masih memiliki siswa atau jadwal pelajaran.'
                );
        }

        $kelas->delete();

        return redirect()
            ->route('admin.kelas.index')
            ->with('success', 'Data kelas berhasil dihapus.');
    }
}