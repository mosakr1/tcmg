<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PermissionController extends Controller
{
    public function index()
    {
        $permissionsList = [];
        for ($i = 1; $i <= 145; $i++) {
            $permissionsList[] = [
                'id' => $i,
                'user' => "محامي/موظف $i",
                'country' => 'مصر',
                'role' => 'N/A',
                'status' => 'N/A',
                'permissions' => 'N/A',
            ];
        }

        return view('permissions.index', [
            'permissionsList' => $permissionsList,
            'permissionsTotal' => count($permissionsList),
            'countries' => ['مصر', 'السعودية', 'الإمارات', 'الكويت', 'قطر', 'البحرين', 'عُمان'],
            'roles' => ['محامي', 'مستشار قانوني', 'موظف إداري', 'محاسب', 'سكرتارية'],
            'modules' => [
                ['key' => 'dashboard', 'label' => 'الصفحة الرئيسية'],
                ['key' => 'contact', 'label' => 'الاتصال'],
                ['key' => 'clients', 'label' => 'العملاء'],
                ['key' => 'cases', 'label' => 'القضايا'],
                ['key' => 'courts', 'label' => 'المحكمة'],
                ['key' => 'tasks', 'label' => 'المهام و الأعمال'],
                ['key' => 'hr', 'label' => 'الموارد البشرية'],
                ['key' => 'leaves', 'label' => 'الإجازات'],
                ['key' => 'permissions', 'label' => 'صلاحيات الدخول'],
                ['key' => 'consultations', 'label' => 'الاستشارات القانونية'],
                ['key' => 'system', 'label' => 'النظام'],
            ],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:100'],
            'age' => ['nullable', 'string', 'max:50'],
            'date' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'role' => ['required', 'string', 'max:100'],
            'permissions' => ['nullable', 'array'],
        ]);

        return redirect()
            ->route('permissions.index')
            ->with('status', 'تم حفظ بيانات الموظف/المحامي وصلاحيات الدخول بنجاح.');
    }
}