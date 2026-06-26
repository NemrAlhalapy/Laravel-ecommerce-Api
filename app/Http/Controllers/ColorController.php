<?php

namespace App\Http\Controllers;

use App\Models\Color;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ColorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $colors = Color::all();

        return response()->json([
            'colors' => $colors,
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
                'max:255',
                Rule::unique('colors', 'name')->whereNull('deleted_at'),
            ],
            // يتحقق أن القيمة بصيغة hex صحيحة: # متبوعة بـ 6 خانات hex (أرقام أو أحرف من a-f)
            'hex_color' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]);

        $color = Color::create($validated);

        return response()->json([
            'message' => 'تم إنشاء اللون بنجاح',
            'color' => $color,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $color = Color::findOrFail($id);

        return response()->json([
            'color' => $color,
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $color = Color::findOrFail($id);

        $validated = $request->validate([
            'name' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('colors', 'name')->whereNull('deleted_at')->ignore($color->id),
            ],
            'hex_color' => ['sometimes', 'required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]);

        $color->update($validated);

        return response()->json([
            'message' => 'تم تحديث اللون بنجاح',
            'color' => $color,
        ], 200);
    }

    /**
     * حذف ناعم (Soft Delete) للون.
     */
    public function destroy(string $id)
    {
        $color = Color::findOrFail($id);

        $color->delete();

        return response()->json([
            'message' => 'تم حذف اللون بنجاح (يمكن استعادته لاحقاً)',
        ], 200);
    }

    /**
     * عرض كل الألوان المحذوفة ناعماً فقط.
     */
    public function trashed()
    {
        $colors = Color::onlyTrashed()->get();

        return response()->json([
            'colors' => $colors,
        ], 200);
    }

    /**
     * استعادة لون محذوف ناعماً.
     */
    public function restore(string $id)
    {
        $color = Color::withTrashed()->findOrFail($id);

        $color->restore();

        return response()->json([
            'message' => 'تم استعادة اللون بنجاح',
            'color' => $color,
        ], 200);
    }

    /**
     * حذف نهائي للون من قاعدة البيانات.
     */
    public function forceDelete(string $id)
    {
        $color = Color::withTrashed()->findOrFail($id);

        $color->forceDelete();

        return response()->json([
            'message' => 'تم حذف اللون نهائياً من قاعدة البيانات',
        ], 200);
    }
}
