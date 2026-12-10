<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class GuruController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $guru = Guru::when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_guru', 'like', "%{$search}%")
                      ->orWhere('nip', 'like', "%{$search}%");
                });
            })
            ->orderBy('nama_guru')
            ->paginate(10)
            ->withQueryString();

        return view('admin.guru.index', compact(
            'guru',
            'search'
        ));
    }

    public function create()
    {
        return view('admin.guru.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nip' => 'nullable|string|max:30|unique:guru,nip',
            'nama_guru' => 'required|string|max:150',
            'jenis_kelamin' => 'required|in:L,P',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')
                ->store('foto-guru', 'local');
        }

        Guru::create($data);

        return redirect()
            ->route('admin.guru.index')
            ->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function show(Guru $guru)
    {
        $guru->loadCount('jadwalPelajaran');

        return view('admin.guru.show', compact('guru'));
    }

    public function edit(Guru $guru)
    {
        return view('admin.guru.edit', compact('guru'));
    }

    public function update(Request $request, Guru $guru)
    {
        $data = $request->validate([
            'nip' => [
                'nullable',
                'string',
                'max:30',
                Rule::unique('guru', 'nip')->ignore($guru->id),
            ],
            'nama_guru' => 'required|string|max:150',
            'jenis_kelamin' => 'required|in:L,P',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $fotoLama = $guru->foto;

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')
                ->store('foto-guru', 'local');
        } else {
            unset($data['foto']);
        }

        $guru->update($data);

        if ($request->hasFile('foto') && $fotoLama) {
            Storage::disk('local')->delete($fotoLama);
        }

        return redirect()
            ->route('admin.guru.index')
            ->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroy(Guru $guru)
    {
        if ($guru->jadwalPelajaran()->exists()) {
            return redirect()
                ->route('admin.guru.index')
                ->with(
                    'error',
                    'Guru tidak dapat dihapus karena masih memiliki jadwal pelajaran.'
                );
        }

        $foto = $guru->foto;

        $guru->delete();

        if ($foto) {
            Storage::disk('local')->delete($foto);
        }

        return redirect()
            ->route('admin.guru.index')
            ->with('success', 'Data guru berhasil dihapus.');
    }

    public function foto(Guru $guru)
    {
        abort_unless(
            $guru->foto &&
            Storage::disk('local')->exists($guru->foto),
            404
        );

        return Storage::disk('local')->response(
            $guru->foto,
            null,
            ['Cache-Control' => 'private, no-store']
        );
    }
}