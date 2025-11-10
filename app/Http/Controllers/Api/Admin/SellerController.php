<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Exception;

class SellerController extends Controller
{
    // Create seller
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'mobile_no' => 'required|string|max:20',
                'country' => 'required|string|max:100',
                'state' => 'required|string|max:100',
                'skills' => 'array',
                'skills.*' => 'string|max:100',
                'password' => 'required|min:6',
            ]);

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'seller',
                'meta' => json_encode([
                    'mobile_no' => $validated['mobile_no'],
                    'country' => $validated['country'],
                    'state' => $validated['state'],
                    'skills' => $validated['skills'] ?? [],
                ]),
            ]);

            return response()->json(['message' => 'Seller created', 'seller' => $user], 201);
        } catch (Exception $e) {
            return response()->json(['message' => 'Error creating seller', 'error' => $e->getMessage()], 500);
        }
    }

    // List sellers with pagination
    public function index(Request $request)
    {
        $perPage = intval($request->query('per_page', 10));
        $sellers = User::where('role', 'seller')->paginate($perPage);
        return response()->json($sellers);
    }
}
