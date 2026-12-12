<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    public function edit()
    {
        return view('profil', ['user' => auth()->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => 'required|string|max:255|unique:users,name,'.$user->id,
            'email' => 'required|email|max:255|unique:users,email,'.$user->id,
            'mata_pelajaran' => ['required', Rule::in(Jadwal::MAPEL)],
            'password_lama' => 'nullable|required_with:password|current_password',
            'password' => 'nullable|min:8|confirmed',
        ], [
            'name.unique' => 'Nama sudah dipakai guru lain.',
            'email.unique' => 'Email sudah dipakai guru lain.',
            'mata_pelajaran.required' => 'Pilih mata pelajaran.',
            'password_lama.required_with' => 'Isi password lama untuk mengganti password.',
            'password_lama.current_password' => 'Password lama salah.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak sama.',
        ]);

        $user->forceFill([
            'name' => $data['name'],
            'email' => $data['email'],
            'mata_pelajaran' => $data['mata_pelajaran'],
        ]);
        if (! empty($data['password'])) {
            $user->forceFill(['password' => Hash::make($data['password'])]);
        }
        $user->save();

        return redirect()->route('profil.edit')->with('pesan', 'Profil diperbarui.');
    }
}
