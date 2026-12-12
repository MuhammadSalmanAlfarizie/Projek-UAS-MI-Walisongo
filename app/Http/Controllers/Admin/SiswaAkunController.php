<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SiswaAkunController extends Controller
{
    public function edit(Siswa $siswa)
    {
        $users = User::where('role', 'siswa')
            ->where(function ($query) use ($siswa) {
                $query->whereDoesntHave('siswa')
                    ->orWhere('id', $siswa->user_id);
            })
            ->orderBy('name')
            ->get();

        return view('admin.siswa.akun', compact(
            'siswa',
            'users'
        ));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $data = $request->validate([
            'user_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')
                    ->where('role', 'siswa'),
                Rule::unique('siswa', 'user_id')
                    ->ignore($siswa->id),
            ],
        ]);

        $siswa->update([
            'user_id' => $data['user_id'] ?? null,
        ]);

        return redirect()
            ->route('admin.siswa.show', $siswa)
            ->with('success', 'Akun siswa berhasil diperbarui.');
    }
}