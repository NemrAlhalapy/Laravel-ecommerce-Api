<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     * ترجع فقط الفئات النشطة (غير المحذوفة) — هذا السلوك الافتراضي.
     */
    public function index()
    {
        $categories = Category::all();

        return response()->json([
            'categories' => $categories,
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'name')->whereNull('deleted_at'),
            ],
        ]);

        $category = Category::create([
            'name' => $request->name,
        ]);

        return response()->json([
            'message' => 'تم إنشاء الفئة بنجاح',
            'category' => $category,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $category = Category::findOrFail($id);

        return response()->json([
            'category' => $category,
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'name' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'name')->whereNull('deleted_at')->ignore($category->id),
            ],
        ]);

        $category->update([
            'name' => $request->name ?? $category->name,
        ]);

        return response()->json([
            'message' => 'تم تحديث الفئة بنجاح',
            'category' => $category,
        ], 200);
    }

    /**
     * حذف ناعم (Soft Delete) للفئة.
     * لا يحذفها فعلياً من قاعدة البيانات، فقط يعبّي عمود deleted_at.
     * يمكن استعادتها لاحقاً عبر restore().
     */
    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);

        $category->delete();

        return response()->json([
            'message' => 'تم حذف الفئة بنجاح (يمكن استعادتها لاحقاً)',
        ], 200);
    }

    /**
     * عرض كل الفئات المحذوفة ناعماً (Soft Deleted) فقط.
     * مفيدة لصفحة "سلة المحذوفات" في لوحة تحكم الأدمن.
     */
    public function trashed()
    {
        // onlyTrashed() يرجع فقط الصفوف اللي عندها deleted_at معبّى
        $categories = Category::onlyTrashed()->get();

        return response()->json([
            'categories' => $categories,
        ], 200);
    }

    /**
     * استعادة فئة محذوفة ناعماً (إرجاعها للحالة النشطة).
     */
    public function restore(string $id)
    {
        // withTrashed() ضروري هنا لأن findOrFail العادي
        // لن يجد الفئة المحذوفة أصلاً (لارافيل يستثنيها تلقائياً)
        $category = Category::withTrashed()->findOrFail($id);

        $category->restore();

        return response()->json([
            'message' => 'تم استعادة الفئة بنجاح',
            'category' => $category,
        ], 200);
    }

    /**
     * حذف نهائي للفئة من قاعدة البيانات (لا يمكن التراجع عنه).
     * استخدمها بحذر شديد، يفضل قصرها على أدمن رئيسي فقط.
     */
    public function forceDelete(string $id)
    {
        $category = Category::withTrashed()->findOrFail($id);

        $category->forceDelete();

        return response()->json([
            'message' => 'تم حذف الفئة نهائياً من قاعدة البيانات',
        ], 200);
    }
}
