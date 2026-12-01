<?php

namespace App\Http\Controllers\warga;
use App\Support\StoredImage;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
    return view('warga.profile',[
        'user'=>$request->user(),
    ]);
    }

    public function updateProfile(Request $request)
    {
        //pertama ambil data user yg sedang login
        $user = $request->user();

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'no_whatsapp' => 'required|string|max:15',
            'alamat' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('foto')) {
           if ($user->foto && Storage::disk('public')->exists($user->foto)) {
            Storage::disk('public')->delete($user->foto);
           }
           $user->foto = $request->file('foto')->store('avatars', 'public');
        }

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->no_whatsapp = $data['no_whatsapp'];
        $user->alamat = $data['alamat'];
        $user->save();

        return redirect()->route('profile');
    }

    public function updatePassword(Request $request){
        // 1. validasi cek jawaban user agar tidak ngasal
        $request->validate([
            'current_password'=>['required', 'current_password'],
            'new_password'=>['required', 'string', 'confirmed','min:8'],
        ]);

        // 2. ambil data user yg login
        $user = $request->user();

        // 3.ambil password baru dari from, di hash, lalu masukin ke kolom password yang ada di table user
        $user->password = Hash::make($request->new_password);

        // 4. simpan perubahan ke database
        $user->save();

        return redirect()->route('profile');
    }
}

