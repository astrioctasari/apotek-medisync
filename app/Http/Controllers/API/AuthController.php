<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // ===========================
    // CUSTOMER AUTH
    // ===========================

    /**
     * Register customer baru
     * POST /api/customer/register
     */
    public function customerRegister(Request $request)
    {
        $request->validate([
            'email'         => 'required|email|max:50|unique:customer,email',
            'nama_customer' => 'required|string|max:25',
            'password'      => 'required|string|min:6',
            'tanggal_lahir' => 'nullable|date',
            'no_hp'         => 'nullable|string|max:15',
            'jenis_kelamin' => 'nullable|in:laki-laki,perempuan',
            'alamat'        => 'nullable|string',
        ]);

        $customer = Customer::create([
            'email'         => $request->email,
            'nama_customer' => $request->nama_customer,
            'password'      => Hash::make($request->password),
            'tanggal_lahir' => $request->tanggal_lahir,
            'no_hp'         => $request->no_hp,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat'        => $request->alamat,
        ]);

        $token = $customer->createToken('customer-token')->plainTextToken;

        return response()->json([
            'message'  => 'Registrasi berhasil',
            'customer' => $customer,
            'token'    => $token,
        ], 201);
    }

    /**
     * Login customer
     * POST /api/customer/login
     */
    public function customerLogin(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $customer = Customer::find($request->email);

        if (!$customer || !Hash::check($request->password, $customer->password)) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password salah.'],
            ]);
        }

        // Hapus token lama, buat yang baru
        $customer->tokens()->delete();
        $token = $customer->createToken('customer-token')->plainTextToken;

        return response()->json([
            'message'  => 'Login berhasil',
            'customer' => $customer,
            'token'    => $token,
        ]);
    }

    /**
     * Logout customer
     * POST /api/customer/logout
     */
    public function customerLogout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logout berhasil']);
    }

    /**
     * Get profil customer yang sedang login
     * GET /api/customer/profile
     */
    public function customerProfile(Request $request)
    {
        return response()->json($request->user());
    }

    /**
     * Update profil customer
     * PUT /api/customer/profile
     */
    public function customerUpdateProfile(Request $request)
    {
        $customer = $request->user();

        $request->validate([
            'nama_customer' => 'sometimes|string|max:25',
            'tanggal_lahir' => 'sometimes|nullable|date',
            'no_hp'         => 'sometimes|nullable|string|max:15',
            'jenis_kelamin' => 'sometimes|nullable|in:laki-laki,perempuan',
            'alamat'        => 'sometimes|nullable|string',
            'password'      => 'sometimes|nullable|string|min:6',
        ]);

        $data = $request->only(['nama_customer', 'tanggal_lahir', 'no_hp', 'jenis_kelamin', 'alamat']);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $customer->update($data);

        return response()->json([
            'message'  => 'Profil berhasil diupdate',
            'customer' => $customer->fresh(),
        ]);
    }

    // ===========================
    // ADMIN AUTH
    // ===========================

    /**
     * Login admin
     * POST /api/admin/login
     */
    public function adminLogin(Request $request)
    {
        $request->validate([
            'id_admin' => 'required|string',
            'password' => 'required|string',
        ]);

        $admin = Admin::find($request->id_admin);

        if (!$admin || !Hash::check($request->password, $admin->password)) {
            throw ValidationException::withMessages([
                'id_admin' => ['ID Admin atau password salah.'],
            ]);
        }

        $admin->tokens()->delete();
        $token = $admin->createToken('admin-token', ['admin'])->plainTextToken;

        return response()->json([
            'message' => 'Login admin berhasil',
            'admin'   => $admin,
            'token'   => $token,
        ]);
    }

    /**
     * Logout admin
     * POST /api/admin/logout
     */
    public function adminLogout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logout admin berhasil']);
    }
}
