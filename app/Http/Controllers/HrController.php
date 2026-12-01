<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HrController extends Controller
{
    public function index(Request $request)
    {
        $effectivenessChart = [
            'labels' => ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
            'values' => [0, 220, 175, 510, 355, 625, 220, 540, 670, 1000],
        ];

        $attendanceRecords = [];
        $employees = [];

        for ($i = 1; $i <= 56; $i++) {
            $attendanceRecords[] = [
                'id' => $i,
                'employee' => "موظف $i",
                'country' => 'مصر',
                'role' => 'N/A',
                'day' => 'N/A',
                'time' => 'N/A',
                'status' => $i % 2 === 1 ? 'حضور' : 'انصراف',
            ];

            $employees[] = [
                'id' => $i,
                'name' => "موظف $i",
                'country' => 'مصر',
                'role' => 'N/A',
                'effectiveness' => 'N/A',
                'salary' => 'N/A',
            ];
        }

        $countries = ['مصر', 'السعودية', 'الإمارات', 'الكويت', 'قطر', 'البحرين', 'عُمان'];
        $roles = ['محامي', 'مستشار قانوني', 'موظف إداري', 'محاسب', 'سكرتارية'];

        return view('hr.index', [
            'effectivenessChart' => $effectivenessChart,
            'attendanceRecords' => $attendanceRecords,
            'employees' => $employees,
            'hrTotal' => 56,
            'countries' => $countries,
            'roles' => $roles,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
            'age' => ['nullable', 'string', 'max:50'],
            'date' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'salary' => ['nullable', 'string', 'max:50'],
            'role' => ['nullable', 'string', 'max:255'],
            'payment_system' => ['nullable', 'string', 'max:50'],
        ]);

        // Employee::create($validated);

        return back()->with('status', 'تم حفظ بيانات الموظف/المحامي بنجاح.');
    }
}