<?php

namespace App\Http\Controllers;

use App\Models\Dompet;
use App\Models\Kategori;
use App\Models\Setting;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ApiController extends Controller
{
    public function register(Request $request)
    {
        if (!$request->nama || !$request->username || !$request->password) {
            return response()->json([
                'status' => false,
                'message' => 'Nama, username, dan password wajib diisi'
            ], 422);
        }

        if (User::where('username', $request->username)->exists()) {
            return response()->json([
                'status' => false,
                'message' => 'Username sudah digunakan'
            ], 422);
        }

        $user = User::create([
            'nama'     => $request->nama,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'alamat'   => $request->alamat,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Register berhasil',
            'data' => [
                'id'       => $user->id,
                'nama'     => $user->nama,
                'username' => $user->username,
                'alamat'   => $user->alamat,
            ]
        ], 200);
    }

    public function login(Request $request)
    {
        if (!$request->username || !$request->password) {
            return response()->json([
                'status' => false,
                'message' => 'Username dan password wajib diisi'
            ], 422);
        }

        $user = User::where('username', $request->username)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => false,
                'message' => 'Terjadi Kesalahan!'
            ], 422);
        }

        $user->api_token = Str::random(60);
        $user->save();

        return response()->json([
            'status' => true,
            'message' => 'Login berhasil',
            'token' => $user->api_token,
        ]);
    }

    public function userinfo(){
        return response()->json(Auth::user());
    }

    public function logout(){
        $user = Auth::user();

        $user->api_token = null;
        $user->save();

        return response()->json([
            'message' => 'Logout berhasil'
        ]);
    }

    public function kategoriIndex()
    {
        return response()->json(
            Kategori::where('user_id', Auth::id())->get()
        );
    }

    public function kategoriStore(Request $request)
    {
        $kategori = Kategori::create([
            'user_id' => Auth::id(),
            'nama' => $request->nama,
        ]);

        return response()->json($kategori, 201);
    }

    public function kategoriUpdate(Request $request, $id)
    {
        $kategori = Kategori::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $kategori->update([
            'nama' => $request->nama
        ]);

        return response()->json($kategori);
    }

    public function kategoriDelete($id)
    {
        Kategori::where('id', $id)
            ->where('user_id', Auth::id())
            ->delete();

        return response()->json(['message' => 'Kategori dihapus']);
    }

    public function dompetIndex()
    {
        return response()->json(
            Dompet::where('user_id', Auth::id())->get()
        );
    }

    public function dompetStore(Request $request)
    {
        $dompet = Dompet::create([
            'user_id' => Auth::id(),
            'nama' => $request->nama,
        ]);

        return response()->json($dompet, 201);
    }

    public function dompetUpdate(Request $request, $id)
    {
        $dompet = Dompet::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $dompet->update([
            'nama' => $request->nama
        ]);

        return response()->json($dompet);
    }

    public function dompetDelete($id)
    {
        Dompet::where('id', $id)
            ->where('user_id', Auth::id())
            ->delete();

        return response()->json(['message' => 'Dompet dihapus']);
    }

    public function transaksiIndex()
    {
        return response()->json(
            Transaksi::where('user_id', Auth::id())
                ->orderBy('tanggal', 'desc')->orderByDesc('id')
                ->get()
        );
    }

    public function transaksiStore(Request $request)
    {
        $trx = Transaksi::create([
            'user_id' => Auth::id(),
            'dompet_id' => $request->dompet_id,
            'kategori_id' => $request->kategori_id,
            'tanggal' => $request->tanggal,
            'tipe' => $request->tipe, // masuk / keluar
            'nominal' => $request->nominal,
            'keterangan' => $request->keterangan,
        ]);

        return response()->json($trx, 201);
    }

    public function transaksiUpdate(Request $request, $id)
    {
        $trx = Transaksi::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $trx->update($request->only([
            'dompet_id',
            'kategori_id',
            'tanggal',
            'tipe',
            'nominal',
            'keterangan',
        ]));

        return response()->json($trx);
    }

    public function transaksiDelete($id)
    {
        Transaksi::where('id', $id)
            ->where('user_id', Auth::id())
            ->delete();

        return response()->json(['message' => 'Transaksi dihapus']);
    }

    public function setting()
    {
        return response()->json(
            Setting::firstOrCreate(
                ['user_id' => Auth::id()],
                ['pengeluaran_hari' => null, 'pengeluaran_bulan' => null]
            )
        );
    }

    public function settingUpdate(Request $request)
    {
        $setting = Setting::firstOrCreate(['user_id' => Auth::id()]);

        $setting->update([
            'pengeluaran_hari' => $request->pengeluaran_hari,
            'pengeluaran_bulan' => $request->pengeluaran_bulan,
        ]);

        return response()->json($setting);
    }
}
