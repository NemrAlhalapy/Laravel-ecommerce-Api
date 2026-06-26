<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    /**
     * Display the authenticated user's cart.
     * يستخدم firstOrCreate لضمان وجود سلة دوماً، حتى لو كانت فاضية
     */
    public function index(Request $request)
    {
        $cart = Cart::with(['items.variant.color', 'items.size'])
            ->firstOrCreate(['user_id' => $request->user()->id]);

        return response()->json([
            'cart' => $cart,
            'total' => $cart->total,
        ], 200);
    }

    /**
     * إضافة منتج للسلة.
     * - يتحقق من توفر الكمية المطلوبة بالمخزون قبل الإضافة
     * - لو نفس (variant + size) موجود مسبقاً بالسلة، يزيد الكمية بدل تكرار السطر
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'variant_id' => ['required', 'integer', 'exists:products_variants,id'],
            'size_id' => ['nullable', 'integer', 'exists:sizes,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $variant = ProductVariant::with('sizes')->findOrFail($validated['variant_id']);

        $cart = Cart::firstOrCreate(['user_id' => $request->user()->id]);

        $existingItem = $cart->items()
            ->where('variant_id', $validated['variant_id'])
            ->where('size_id', $validated['size_id'] ?? null)
            ->first();

        $requestedQuantity = $existingItem
            ? $existingItem->quantity + $validated['quantity']
            : $validated['quantity'];

        $availableStock = $this->getAvailableStock($variant, $validated['size_id'] ?? null);

        if ($requestedQuantity > $availableStock) {
            throw ValidationException::withMessages([
                'quantity' => ["الكمية المطلوبة غير متوفرة. المتوفر فعلياً: {$availableStock}"],
            ]);
        }

        if ($existingItem) {
            $existingItem->update(['quantity' => $requestedQuantity]);
            $cartItem = $existingItem;
        } else {
            $cartItem = $cart->items()->create([
                'variant_id' => $validated['variant_id'],
                'size_id' => $validated['size_id'] ?? null,
                'quantity' => $validated['quantity'],
                'price_at_add' => $variant->price,
            ]);
        }

        return response()->json([
            'message' => 'تم إضافة المنتج للسلة بنجاح',
            'cart_item' => $cartItem->load(['variant', 'size']),
            'cart_total' => $cart->refresh()->total,
        ], 201);
    }

    /**
     * تحديث كمية سطر معيّن بالسلة (مثلاً من صفحة السلة، زيادة/تقليل العدد)
     */
    public function update(Request $request, string $itemId)
    {
        $cartItem = $request->user()->cart->items()->findOrFail($itemId);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $variant = $cartItem->variant;
        $availableStock = $this->getAvailableStock($variant, $cartItem->size_id);

        if ($validated['quantity'] > $availableStock) {
            throw ValidationException::withMessages([
                'quantity' => ["الكمية المطلوبة غير متوفرة. المتوفر فعلياً: {$availableStock}"],
            ]);
        }

        $cartItem->update(['quantity' => $validated['quantity']]);

        return response()->json([
            'message' => 'تم تحديث الكمية بنجاح',
            'cart_item' => $cartItem,
            'cart_total' => $cartItem->cart->refresh()->total,
        ], 200);
    }

    /**
     * حذف سطر معيّن من السلة بالكامل
     */
    public function destroy(Request $request, string $itemId)
    {
        $cartItem = $request->user()->cart->items()->findOrFail($itemId);

        $cartItem->delete();

        return response()->json([
            'message' => 'تم حذف المنتج من السلة بنجاح',
        ], 200);
    }

    /**
     * إفراغ السلة بالكامل (كل الأسطر دفعة واحدة)
     */
    public function clear(Request $request)
    {
        $cart = $request->user()->cart;

        if ($cart) {
            $cart->items()->delete();
        }

        return response()->json([
            'message' => 'تم إفراغ السلة بنجاح',
        ], 200);
    }

    /**
     * يحدد المخزون المتاح الفعلي حسب نوع المنتج (له مقاس أو لا)
     */
    private function getAvailableStock(ProductVariant $variant, ?int $sizeId): int
    {
        if ($sizeId !== null) {
            $sizePivot = $variant->sizes->firstWhere('id', $sizeId);

            return $sizePivot ? $sizePivot->pivot->stock_quantity : 0;
        }

        return $variant->stock_quantity;
    }
}
