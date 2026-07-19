<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;

class AdminCustomerController extends Controller
{
    /**
     * List semua customer (Admin)
     * GET /api/admin/customer
     */
    public function index(Request $request)
    {
        $query = Customer::withCount(['transaksis', 'reseps']);

        if ($request->filled('search')) {
            $query->where('nama_customer', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
        }

        return response()->json($query->orderByDesc('created_at')->paginate(20));
    }

    /**
     * Detail satu customer (Admin)
     * GET /api/admin/customer/{email}
     */
    public function show(string $email)
    {
        $customer = Customer::with([
            'transaksis' => fn($q) => $q->orderByDesc('tanggal_transaksi')->limit(5),
            'reseps'     => fn($q) => $q->orderByDesc('tanggal_upload')->limit(5),
        ])->findOrFail($email);

        return response()->json($customer);
    }
}
