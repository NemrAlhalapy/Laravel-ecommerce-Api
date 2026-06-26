<?php

namespace App\Http\Controllers;

use App\Models\ProductVariant;
use Illuminate\Http\Request;

class ProductVariantController extends Controller
{
    public function index(Request $request)
    {
        $query = ProductVariant::with(['color', 'product']);

        if ($request->has('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        $variants = $query->get();

        return response()->json([
            'variants' => $variants,
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'image_url' => ['nullable', 'string', 'max:2048'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            // مطلوب الآن: يُستخدم مباشرة لمنتجات بلا مقاسات (إكسسوارات)،
            // أو كقيمة مبدئية لمنتجات بمقاسات لحين إضافة تفاصيل variant_sizes
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'color_id' => ['required', 'integer', 'exists:colors,id'],
        ]);

        $variant = ProductVariant::create($validated);

        return response()->json([
            'message' => 'تم إنشاء متغير المنتج بنجاح',
            'variant' => $variant->load(['color', 'product']),
        ], 201);
    }

    public function show(string $id)
    {
        $variant = ProductVariant::with(['color', 'product', 'sizes'])->findOrFail($id);

        return response()->json([
            'variant' => $variant,
            // available_stock يحسب تلقائياً المصدر الصحيح حسب نوع المنتج
            'available_stock' => $variant->available_stock,
        ], 200);
    }

    public function update(Request $request, string $id)
    {
        $variant = ProductVariant::findOrFail($id);

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'image_url' => ['nullable', 'string', 'max:2048'],
            'description' => ['nullable', 'string'],
            'price' => ['sometimes', 'required', 'numeric', 'min:0'],
            'stock_quantity' => ['sometimes', 'required', 'integer', 'min:0'],
            'product_id' => ['sometimes', 'required', 'integer', 'exists:products,id'],
            'color_id' => ['sometimes', 'required', 'integer', 'exists:colors,id'],
        ]);

        $variant->update($validated);

        return response()->json([
            'message' => 'تم تحديث متغير المنتج بنجاح',
            'variant' => $variant->load(['color', 'product']),
        ], 200);
    }

    public function destroy(string $id)
    {
        $variant = ProductVariant::findOrFail($id);

        $variant->delete();

        return response()->json([
            'message' => 'تم حذف متغير المنتج بنجاح (يمكن استعادته لاحقاً)',
        ], 200);
    }

    public function trashed()
    {
        $variants = ProductVariant::onlyTrashed()->with(['color', 'product'])->get();

        return response()->json([
            'variants' => $variants,
        ], 200);
    }

    public function restore(string $id)
    {
        $variant = ProductVariant::withTrashed()->findOrFail($id);

        $variant->restore();

        return response()->json([
            'message' => 'تم استعادة متغير المنتج بنجاح',
            'variant' => $variant,
        ], 200);
    }

    public function forceDelete(string $id)
    {
        $variant = ProductVariant::withTrashed()->findOrFail($id);

        $variant->forceDelete();

        return response()->json([
            'message' => 'تم حذف متغير المنتج نهائياً من قاعدة البيانات',
        ], 200);
    }

    /**
     * ربط variant بمقاس معين — يُستخدم فقط لمنتجات تحتاج فعلياً لمقاسات (ملابس مثلاً).
     * منتجات بلا مقاسات (إكسسوارات) لا تستدعي هذي الدالة أبداً، وتعتمد على
     * stock_quantity في products_variants مباشرة بدلاً من ذلك.
     */
    public function attachSize(Request $request, string $id)
    {
        $variant = ProductVariant::findOrFail($id);

        $validated = $request->validate([
            'size_id' => ['required', 'integer', 'exists:sizes,id'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
        ]);

        $variant->sizes()->syncWithoutDetaching([
            $validated['size_id'] => ['stock_quantity' => $validated['stock_quantity']],
        ]);

        return response()->json([
            'message' => 'تم ربط المقاس بالمتغير بنجاح',
            'variant' => $variant->load('sizes'),
        ], 200);
    }

    public function detachSize(string $id, string $sizeId)
    {
        $variant = ProductVariant::findOrFail($id);

        $variant->sizes()->detach($sizeId);

        return response()->json([
            'message' => 'تم فك ربط المقاس عن المتغير بنجاح',
        ], 200);
    }
}
