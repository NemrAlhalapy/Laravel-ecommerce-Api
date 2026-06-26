<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     * يدعم فلترة اختيارية حسب category_id (مثال: GET /api/products?category_id=1)
     * هذا يطابق سلوك الضغط على "MAN" بزارا: عرض كل التصنيفات الفرعية
     * (Jeans, Shirts...) التابعة لهذي الفئة فقط.
     */
    public function index(Request $request)
    {
        $query = Product::with('category')->withCount('variants');

        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $products = $query->get();

        return response()->json([
            'products' => $products,
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
        ]);

        $product = Product::create($validated);

        return response()->json([
            'message' => 'تم إنشاء المنتج بنجاح',
            'product' => $product->load('category'),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::with(['category', 'variants.color'])->findOrFail($id);

        return response()->json([
            'product' => $product,
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category_id' => ['sometimes', 'required', 'integer', 'exists:categories,id'],
        ]);

        $product->update($validated);

        return response()->json([
            'message' => 'تم تحديث المنتج بنجاح',
            'product' => $product->load('category'),
        ], 200);
    }

    /**
     * حذف ناعم (Soft Delete) للمنتج.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);

        $product->delete();

        return response()->json([
            'message' => 'تم حذف المنتج بنجاح (يمكن استعادته لاحقاً)',
        ], 200);
    }

    /**
     * عرض كل المنتجات المحذوفة ناعماً فقط.
     */
    public function trashed()
    {
        $products = Product::onlyTrashed()->with('category')->get();

        return response()->json([
            'products' => $products,
        ], 200);
    }

    /**
     * استعادة منتج محذوف ناعماً.
     */
    public function restore(string $id)
    {
        $product = Product::withTrashed()->findOrFail($id);

        $product->restore();

        return response()->json([
            'message' => 'تم استعادة المنتج بنجاح',
            'product' => $product,
        ], 200);
    }

    /**
     * حذف نهائي للمنتج من قاعدة البيانات.
     */
    public function forceDelete(string $id)
    {
        $product = Product::withTrashed()->findOrFail($id);

        $product->forceDelete();

        return response()->json([
            'message' => 'تم حذف المنتج نهائياً من قاعدة البيانات',
        ], 200);
    }
}
