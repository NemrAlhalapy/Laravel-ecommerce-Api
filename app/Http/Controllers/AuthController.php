<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()], // فرض كلمة مرور آمنة وتأكيدها
            'number_phone' => ['required', 'string', 'unique:users,number_phone'], // التحقق من عدم تكرار الهاتف
            'age' => ['required', 'integer', 'min:12'],
        ]);

        // جلب id الفعلي لدور "customer" من جدول roles بدل كتابة نص مباشر
        $customerRole = Role::where('name', 'customer')->first();

        if (! $customerRole) {
            return response()->json([
                'message' => 'دور customer غير موجود، يرجى التأكد من تشغيل RoleSeeder',
            ], 500);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password, // لارافيل سيقوم بتشفيرها تلقائياً بفضل الـ Cast
            'number_phone' => $request->number_phone,
            'age' => $request->age,
            'role_id' => $customerRole->id, // تخزين id الدور لا اسمه
        ]);

        $data['token'] = $user->createToken('StoreApiToken')->plainTextToken;
        $data['user'] = [
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role->name, // الوصول للاسم عبر العلاقة
        ];

        return response()->json($data, 201); // تصحيح كود الحالة إلى 201 (Created)
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            /** @var \App\Models\User $user */
            $user = Auth::user();

            $data['token'] = $user->createToken('StoreApiToken')->plainTextToken;
            $data['user'] = [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role->name, // الوصول للاسم عبر العلاقة
            ];

            return response()->json($data, 200);
        }

        return response()->json([
            'message' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة',
        ], 401);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'تم تسجيل الخروج بنجاح']);
    }
}
