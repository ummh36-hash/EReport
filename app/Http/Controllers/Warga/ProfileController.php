<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// use App\Support\StoredImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;



class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('warga.profile', [
            'user' => $request->user(),
        ]);
    }

    public function updateProfile(Request $request)
    {
        //pertama ambil data user yang sedang login
        $user = $request->user();

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|string|email',
            'no_whatsapp' => 'nullable|string|max:15',
            'alamat' => 'nullable|string|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if($request->hasFile('foto')) {
            if ($user->foto && Storage::disk('public')->exists($user->foto)){
                Storage::disk('public')->delete($user->foto);
            }
            $user->foto = $request->file('foto')->store('avatars', 'public');
        }  

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->no_whatsapp = $data['no_whatsapp'];
        $user->alamat = $data['alamat'];
        $user->save();

        return redirect()->route('profile')->with('success', 'kata sandi berhasil diubah');
    } 

    public function updatePassword(Request $request)
    {
        // 1.Validasi cek jawaban user biar tidak asal isi
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'new_password' => ['required', 'string', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        // 2.ambil data user yg login
        $user = $request->user();

        // 3. ambil password baru dr user, di hash lalu masukin ke kolom password yg ada di tabel user
        $user->password = Hash::make($request->new_password);

        // 4. simpan perubahan ke database
        $user->save();

        return redirect()->route('profile')
        ->with('success', 'kata sandi berhasil diubah');
    }

}
