<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Notifikasi;
use App\Models\SubTugas;
use App\Models\Tugas;
use App\Models\TugasSekolah;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) { 
            $request->session()->regenerate();

            if (Auth::user()->role === 'admin') {
                return redirect()->intended(route('admin.dashboard'));
            }

            return redirect()->intended(route('user.dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email atau password tidak sesuai.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:8'],
        ]);

        $user = DB::transaction(function () use ($data) {
            $newUser = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => 'user',
            ]);

            $katSekolah = Kategori::create([
                'user_id' => $newUser->id,
                'nama_kategori' => 'Sekolah',
                'warna_label' => '#7A1C1C',
            ]);

            Kategori::insert([
                ['user_id' => $newUser->id, 'nama_kategori' => 'Pribadi', 'warna_label' => '#2E7D32', 'created_at' => now(), 'updated_at' => now()],
                ['user_id' => $newUser->id, 'nama_kategori' => 'Organisasi', 'warna_label' => '#1565C0', 'created_at' => now(), 'updated_at' => now()],
            ]);

            // Sync existing school-wide teacher assignments to newly registered student
            $activeSchoolTasks = TugasSekolah::where('target_siswa', 'semua')->get();
            foreach ($activeSchoolTasks as $master) {
                $tugas = Tugas::create([
                    'user_id' => $newUser->id,
                    'kategori_id' => $katSekolah->id,
                    'tugas_sekolah_id' => $master->id,
                    'sumber_tugas' => 'guru',
                    'mata_pelajaran' => $master->mata_pelajaran,
                    'judul_tugas' => $master->judul_tugas,
                    'deskripsi' => $master->deskripsi,
                    'deadline' => $master->deadline,
                    'status' => 'belum',
                ]);

                foreach ($master->rincian_sub_tugas ?? [] as $subJudul) {
                    SubTugas::create([
                        'tugas_id' => $tugas->id,
                        'judul_sub' => $subJudul,
                        'is_done' => false,
                    ]);
                }

                if (DB::getDriverName() !== 'mysql') {
                    Notifikasi::create([
                        'user_id' => $newUser->id,
                        'tugas_id' => $tugas->id,
                        'judul_notif' => 'Tugas Sekolah: ' . $master->judul_tugas,
                        'pesan' => 'Mata pelajaran ' . $master->mata_pelajaran . ' — deadline ' . $master->deadline->format('d M Y H:i'),
                        'is_read' => false,
                    ]);
                }
            }

            return $newUser;
        });

        Auth::login($user);

        return redirect()->route('user.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
