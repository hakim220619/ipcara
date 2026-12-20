<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules, ProfileValidationRules;

    /**
     * Daftar akun mahasiswa: nama, usia, jenis kelamin, NIM, semester (1–8), email, dan password.
     * NIM sekaligus menjadi nama pengguna untuk masuk.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            ...$this->profileRules(),
            // Email Gmail dipakai untuk verifikasi akun dan pengingat belajar harian.
            'email' => [...$this->profileRules()['email'], 'regex:/@gmail\.com$/i'],
            'usia' => ['required', 'integer', 'between:15,80'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'nim' => [...$this->nimRules(), Rule::unique('users', 'username')],
            'semester' => ['required', 'integer', 'between:1,8'],
            'password' => ['required', 'string', Password::default()],
        ], [
            'email.regex' => 'Gunakan alamat Gmail (contoh: nama@gmail.com) untuk verifikasi dan pemberitahuan.',
        ], [
            'name' => 'nama',
            'nim' => 'NIM',
            'jenis_kelamin' => 'jenis kelamin',
            'email' => 'email Gmail',
        ])->validate();

        return User::create([
            'name' => $input['name'],
            'username' => $input['nim'],
            'email' => strtolower($input['email']),
            'nim' => $input['nim'],
            'semester' => (int) $input['semester'],
            'program_studi' => 'Keperawatan',
            'jenis_kelamin' => $input['jenis_kelamin'],
            'usia' => (int) $input['usia'],
            'role' => 'mahasiswa',
            'password' => $input['password'],
        ]);
    }
}
