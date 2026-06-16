<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Hash;
use App\Helpers\ImageHelper;


class CustomerController extends Controller
{
    // Redirect ke Google
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    // Callback dari Google
    public function callback()
    {
        try {
            $socialUser = Socialite::driver('google')->user();

            // Simpan avatar Google jika tersedia
            $avatarFileName = null;
            $avatarUrl = $socialUser->getAvatar();
            if ($avatarUrl && filter_var($avatarUrl, FILTER_VALIDATE_URL)) {
                try {
                    $avatarContents = @file_get_contents($avatarUrl);
                    if ($avatarContents) {
                        $extension = pathinfo(parse_url($avatarUrl, PHP_URL_PATH), PATHINFO_EXTENSION);
                        $extension = in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif']) ? $extension : 'jpg';
                        $avatarFileName = date('YmdHis') . '_' . uniqid() . '.' . $extension;
                        $directory = public_path('storage/img-user/');
                        if (!is_dir($directory)) {
                            mkdir($directory, 0755, true);
                        }
                        file_put_contents($directory . $avatarFileName, $avatarContents);
                    }
                } catch (\Exception $ex) {
                    $avatarFileName = null;
                }
            }

            // Cek apakah email sudah terdaftar
            $registeredUser = User::where('email', $socialUser->getEmail())->first();

            if (!$registeredUser) {
                // Buat user baru
                $user = User::create([
                    'nama' => $socialUser->getName(),
                    'email' => $socialUser->getEmail(),
                    'role' => '2', // Role customer
                    'status' => 1, // Status aktif
                    'password' => Hash::make('default_password'), // Password default (opsional)
                    'foto' => $avatarFileName,
                ]);

                // Buat data customer
                Customer::create([
                    'user_id' => $user->getKey(),
                    'google_id' => $socialUser->getId(),
                    'google_token' => data_get($socialUser, 'token'),
                ]);

                // Login pengguna baru
                Auth::login($user);
            } else {
                if (!$registeredUser->foto && $avatarFileName) {
                    $registeredUser->foto = $avatarFileName;
                    $registeredUser->save();
                }

                // Pastikan data customer ada untuk user yang sudah terdaftar
                if ($registeredUser->role == 2) {
                    Customer::firstOrCreate(
                        ['user_id' => $registeredUser->getKey()],
                        [
                            'google_id' => $socialUser->getId(),
                            'google_token' => data_get($socialUser, 'token'),
                        ]
                    );
                }

                // Jika email sudah terdaftar, langsung login
                Auth::login($registeredUser);
            }

            // Redirect ke halaman utama
            return redirect()->intended('beranda');
        } catch (\Exception $e) {
            // Redirect ke halaman utama jika terjadi kesalahan
            return redirect('/')->with('error', 'Terjadi kesalahan saat login dengan Google.');
        }
    }

    public function logout(Request $request)
    {
        Auth::logout(); // Logout pengguna
        $request->session()->invalidate(); // Hapus session
        $request->session()->regenerateToken(); // Regenerate token CSRF

        return redirect('/')->with('success', 'Anda telah berhasil logout.');
    }

    public function index()
    {
        $customer = Customer::orderBy('id', 'desc')->get();
        return view('backend.v_customer.index', [
            'judul' => 'Customer',
            'sub' => 'Halaman Customer',
            'index' => $customer
        ]);
    }

    public function akun($id)
    {
        $loggedInCustomerId = Auth::user()->id;
        // Cek apakah ID yang diberikan sama dengan ID customer yang sedang login
        if ($id != $loggedInCustomerId) {
            return redirect()->route('customer.akun', ['id' => $loggedInCustomerId])->with('msgError', 'Anda tidak berhak mengakses akun ini.');
        }

        $customer = Customer::firstOrCreate(
            ['user_id' => $id],
            [
                'alamat' => '',
                'pos' => '',
            ]
        );

        return view('v_customer.edit', [
            'judul' => 'Customer',
            'subJudul' => 'Akun Customer',
            'edit' => $customer
        ]);
    }

    public function updateAkun(Request $request, $id)
    {
        $loggedInCustomerId = Auth::user()->id;
        if ($id != $loggedInCustomerId) {
            return redirect()->route('customer.akun', ['id' => $loggedInCustomerId])->with('msgError', 'Anda tidak berhak mengakses akun ini.');
        }

        $user = Auth::user();
        $customer = Customer::firstOrCreate(
            ['user_id' => $id],
            [
                'alamat' => '',
                'pos' => '',
            ]
        );

        $rules = [
            'nama' => 'required|max:255',
            'email' => 'required|email|unique:user,email,' . $user->id,
            'hp' => 'required|min:10|max:13',
            'alamat' => 'required',
            'pos' => 'required',
            'foto' => 'image|mimes:jpeg,jpg,png,gif|file|max:1024',
        ];
        $messages = [
            'foto.image' => 'Format gambar gunakan file dengan ekstensi jpeg, jpg, png, atau gif.',
            'foto.max' => 'Ukuran file gambar Maksimal adalah 1024 KB.'
        ];

        if ($request->email != $customer->user->email) {
            $rules['email'] = 'required|max:255|email|unique:customer';
        }
        if ($request->alamat != $customer->alamat) {
            $rules['alamat'] = 'required';
        }
        if ($request->pos != $customer->pos) {
            $rules['pos'] = 'required';
        }

        $validatedData = $request->validate($rules, $messages);
        // menggunakan ImageHelper
        if ($request->file('foto')) {
            //hapus gambar lama
            if ($user->foto) {
                $oldImagePath = public_path('storage/img-customer/') . $user->foto;
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
            $file = $request->file('foto');
            $extension = $file->getClientOriginalExtension();
            $originalFileName = date('YmdHis') . '_' . uniqid() . '.' . $extension;
            $directory = 'storage/img-customer/';
            // Simpan gambar dengan ukuran yang ditentukan
            ImageHelper::uploadAndResize($file, $directory, $originalFileName, 385, 400); // null (jika tinggi otomatis)
            $validatedData['foto'] = $originalFileName;
        }

        $user->update([
            'nama' => $validatedData['nama'],
            'email' => $validatedData['email'],
            'hp' => $validatedData['hp'],
            'foto' => $validatedData['foto'] ?? $user->foto,
        ]);

        $customer->update([
            'alamat' => $validatedData['alamat'],
            'pos' => $validatedData['pos'],
        ]);
        return redirect()->route('customer.akun', $id)->with('success', 'Data berhasil diperbarui');
    }
}
