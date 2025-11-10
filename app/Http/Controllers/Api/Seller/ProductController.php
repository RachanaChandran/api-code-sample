<?php

namespace App\Http\Controllers\Api\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductBrand;
use Illuminate\Support\Facades\Storage;
use Exception;

class ProductController extends Controller
{
    // Add product with multiple brands
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'product_name' => 'required|string|max:255',
                'product_description' => 'nullable|string',
                'brands' => 'required|array|min:1',
                'brands.*.brand_name' => 'required|string|max:255',
                'brands.*.detail' => 'nullable|string',
                'brands.*.price' => 'required|numeric',
                'brands.*.image' => 'nullable|file|image|max:5120', // max 5MB
            ]);

            $user = $request->user();

            // Create product
            $product = Product::create([
                'seller_id' => $user->id,
                'name' => $validated['product_name'],
                'description' => $validated['product_description'] ?? null,
            ]);

            // Handle brands
            foreach ($validated['brands'] as $b) {
                $imagePath = null;
                if (isset($b['image'])) {
                    // store uploaded file if provided (expects multipart/form-data)
                    $imagePath = $b['image']->store('product_brands', 'public');
                }

                ProductBrand::create([
                    'product_id' => $product->id,
                    'brand_name' => $b['brand_name'],
                    'detail' => $b['detail'] ?? null,
                    'image' => $imagePath,
                    'price' => $b['price'],
                ]);
            }

            return response()->json(['message' => 'Product created', 'product' => $product], 201);
        } catch (Exception $e) {
            return response()->json(['message' => 'Error creating product', 'error' => $e->getMessage()], 500);
        }
    }

    // List seller's products with pagination
    public function index(Request $request)
    {
        $user = $request->user();
        $perPage = intval($request->query('per_page', 10));
        $products = Product::where('seller_id', $user->id)->with('brands')->paginate($perPage);
        return response()->json($products);
    }

    // Delete product (only owner's)
    public function destroy(Request $request, $id)
    {
        $user = $request->user();
        $product = Product::where('id', $id)->where('seller_id', $user->id)->first();

        if (!$product) {
            return response()->json(['message' => 'Product not found or unauthorized'], 404);
        }

        // Delete brand images if exist
        foreach ($product->brands as $brand) {
            if ($brand->image) {
                Storage::disk('public')->delete($brand->image);
            }
        }

        $product->brands()->delete();
        $product->delete();

        return response()->json(['message' => 'Product deleted']);
    }
}
