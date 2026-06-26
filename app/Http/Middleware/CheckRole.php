<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * التحقق من أن المستخدم يملك أحد الأدوار المسموحة.
     *
     * يستخدم بهذا الشكل في الراوت:
     *   ->middleware('role:admin')
     *   ->middleware('role:admin,manager') // أكثر من دور مسموح
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user();

        // التأكد من تسجيل الدخول أولاً (احتياط إضافي، يفترض auth:sanctum قبله)
        if (! $user) {
            return response()->json([
                'message' => 'يجب تسجيل الدخول أولاً',
            ], 401);
        }

        // التحقق من أن دور المستخدم ضمن الأدوار المسموحة لهذا الراوت
        if (! in_array($user->role->name, $roles)) {
            return response()->json([
                'message' => 'لا تملك الصلاحية للوصول إلى هذا المورد',
            ], 403);
        }

        return $next($request);
    }
}
