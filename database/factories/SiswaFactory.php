<?php

namespace Database\Factories;

use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Database\Eloquent\Factories\Factory;

class SiswaFactory extends Factory
{
    protected $model = Siswa::class;

    public function definition(): array
    {
        $jenisKelamin = fake()->randomElement(['L', 'P']);

        return [
            'user_id' => null,
            'kelas_id' => Kelas::inRandomOrder()->firstOrFail()->id,
            'nis' => fake()->unique()->numerify('2026####'),
            'nama_siswa' => fake()->name(
                $jenisKelamin === 'L' ? 'male' : 'female'
            ),
            'jenis_kelamin' => $jenisKelamin,
            'alamat' => fake()->address(),
            'foto' => null,
        ];
    }
}