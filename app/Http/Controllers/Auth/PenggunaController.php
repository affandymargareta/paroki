<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\Auth\Events\Registered;

class PenggunaController extends Controller
{
    /**
     * Tampilkan halaman daftar pengguna
     */
    public function index()
    {
        $users = User::latest()->get();
        return view('admin.pengguna', compact('users'));
    }

    /**
     * Simpan data pengguna baru (AJAX)
     */

    public function store(Request $request) 
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',            
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'jabatan'  => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::create([
            'name'              => $request->name,
            'email'             => $request->email,
            'password'          => Hash::make($request->password),
            'jabatan'           => $request->jabatan,
            'email_verified_at' => now(), // otomatis verified
            'remember_token'    => Str::random(60), // isi token biar ga null
        ]);

        event(new Registered($user));

        return response()->json([
            'status' => 'success',
            'data'   => $user
        ]);
    }


    /**
     * Tampilkan detail 1 user (AJAX)
     */
    public function show($id)
    {
        $user = User::findOrFail($id);
        return response()->json($user);
    }

    /**
     * Update data user (AJAX)
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name'    => 'required|string|max:255',
            'email'   => 'required|string|email|max:255|unique:users,email,'.$user->id,
            'jabatan' => 'nullable|string|max:255',
            'password'=> 'nullable|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        $user->name    = $request->name;
        $user->email   = $request->email;
        $user->jabatan = $request->jabatan;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return response()->json([
            'status' => 'success',
            'data'   => $user
        ]);
    }

    /**
     * Hapus user (AJAX)
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'User berhasil dihapus'
        ]);
    }
}
