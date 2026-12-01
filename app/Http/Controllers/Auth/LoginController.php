<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    private function getRoles(): array
    {
        return [
            'admin' => 'مدير النظام (Admin)',
            'lawyer' => 'محامي',
            'legal_consultant' => 'مستشار قانوني',
            'admin_staff' => 'موظف إداري',
            'accountant' => 'محاسب',
            'secretary' => 'سكرتارية',
        ];
    }

    public function showLoginForm()
    {
        if (session()->has('user_role')) {
            return redirect()->route('dashboard');
        }

        $roles = $this->getRoles();

        return view('auth.login', compact('roles'));
    }

    public function login(Request $request)
    {
        $roles = $this->getRoles();

        $validated = $request->validate([
            'role' => ['required', 'string', 'in:' . implode(',', array_keys($roles))],
            'email' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'role.required' => 'يرجى اختيار الدور الوظيفي.',
            'role.in' => 'الدور الوظيفي المختار غير صحيح.',
            'email.required' => 'يرجى إدخال البريد الإلكتروني أو اسم المستخدم.',
            'password.required' => 'يرجى إدخال كلمة المرور.',
        ]);

        // حفظ الدور واسمه العربي في الجلسة للتجربة لحين الربط بقاعدة البيانات
        session([
            'user_role' => $validated['role'],
            'user_role_label' => $roles[$validated['role']],
        ]);

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['user_role', 'user_role_label']);

        return redirect()->route('login');
    }
}