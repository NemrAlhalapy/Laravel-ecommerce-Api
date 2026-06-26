<?php

namespace App\Http\Controllers;

use App\Models\Size;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SizeController extends Controller
{
    /**
     * Display a listing of the resource.
     * ترتيب النتائج حسب display_order لعرضها بالترتيب الصحيح (S, M, L, XL...)
     */
    public function index()
    {
        $sizes = Size::orderBy('display_order')->get();

        return response()->json([
            'sizes' => $sizes,
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:50',
                Rule::unique('sizes', 'name')->whereNull('deleted_at'),
            ],
            'display_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $size = Size::create($validated);

        return response()->json([
            'message' => 'تم إنشاء المقاس بنجاح',
            'size' => $size,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $size = Size::findOrFail($id);

        return response()->json([
            'size' => $size,
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $size = Size::findOrFail($id);

        $validated = $request->validate([
            'name' => [
                'sometimes',
                'required',
                'string',
                'max:50',
                Rule::unique('sizes', 'name')->whereNull('deleted_at')->ignore($size->id),
            ],
            'display_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $size->update($validated);

        return response()->json([
            'message' => 'تم تحديث المقاس بنجاح',
            'size' => $size,
        ], 200);
    }

    /**
     * حذف ناعم (Soft Delete) للمقاس.
     */
    public function destroy(string $id)
    {
        $size = Size::findOrFail($id);

        $size->delete();

        return response()->json([
            'message' => 'تم حذف المقاس بنجاح (يمكن استعادته لاحقاً)',
        ], 200);
    }

    /**
     * عرض كل المقاسات المحذوفة ناعماً فقط.
     */
    public function trashed()
    {
        $sizes = Size::onlyTrashed()->get();

        return response()->json([
            'sizes' => $sizes,
        ], 200);
    }

    /**
     * استعادة مقاس محذوف ناعماً.
     */
    public function restore(string $id)
    {
        $size = Size::withTrashed()->findOrFail($id);

        $size->restore();

        return response()->json([
            'message' => 'تم استعادة المقاس بنجاح',
            'size' => $size,
        ], 200);
    }

    /**
     * حذف نهائي للمقاس من قاعدة البيانات.
     */
    public function forceDelete(string $id)
    {
        $size = Size::withTrashed()->findOrFail($id);

        $size->forceDelete();

        return response()->json([
            'message' => 'تم حذف المقاس نهائياً من قاعدة البيانات',
        ], 200);
    }
}
