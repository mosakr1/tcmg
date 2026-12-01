<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CaseController extends Controller
{
    public function index(Request $request)
    {
        $casesLineChart = [
            'labels' => ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
            'active' => [610, 340, 85, 860, 440, 265, 765, 780, 560, 505],
            'closed' => [610, 85, 360, 105, 710, 540, 1010, 935, 480, 610],
        ];

        $successRate = 76.2;

        $caseCategoriesChart = [
            'labels' => ['أحوال شخصية', 'قضايا عقارية', 'قضايا إدارية', 'قضايا جنائية'],
            'values' => [900, 365, 298, 183],
            'colors' => ['#9a6b2f', '#ffffff', '#0b1221', '#8b2635'],
        ];

        $caseIntakeChart = [
            'labels' => ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
            'values' => [12, 24, 58, 145, 330, 625, 860, 935, 955, 965],
            'highlightIndex' => 5,
            'highlightMonth' => 'مايو',
            'highlightLabel' => '625 قضية',
        ];

        $cases = [];
        for ($i = 1; $i <= 274; $i++) {
            $cases[] = [
                'id' => 0 + $i,
                'title' => "القضية $i",
                'category' => 'أحوال شخصية',
                'lawyer' => "محامي $i",
                'client' => "فرد $i",
                'price' => '2500',
                'first_session' => '2024-01-20',
                'status' => $i === 1 ? 'مغلقة' : 'منتهية',
                'last_session' => 'لا يوجد',
                'next_session' => '١/١',
                'last_action' => 'مؤجلة لجلسة ١ / ١',
                'judgment_status' => 'N/A',
                'expenses' => '0',
                'tasks_label' => 'عرض',
                'report_status' => 'لا يوجد',
            ];
        }

        $countries = ['مصر', 'السعودية', 'الإمارات', 'الكويت', 'قطر', 'البحرين', 'عُمان'];
        $caseCategoryOptions = ['أحوال شخصية', 'قضايا عقارية', 'قضايا إدارية', 'قضايا جنائية'];

        return view('cases.index', [
            'casesLineChart' => $casesLineChart,
            'successRate' => $successRate,
            'caseCategoriesChart' => $caseCategoriesChart,
            'caseIntakeChart' => $caseIntakeChart,
            'cases' => $cases,
            'casesTotal' => count($cases),
            'casesLastPage' => (int) ceil(count($cases) / 5),
            'countries' => $countries,
            'caseCategoryOptions' => $caseCategoryOptions,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
            'client_one' => ['nullable', 'string', 'max:255'],
            'client_two' => ['nullable', 'string', 'max:255'],
            'lawyer_one' => ['nullable', 'string', 'max:255'],
            'lawyer_two' => ['nullable', 'string', 'max:255'],
            'first_session_date' => ['nullable', 'string', 'max:50'],
            'second_session_date' => ['nullable', 'string', 'max:50'],
            'judgment_date' => ['nullable', 'string', 'max:50'],
            'judgment' => ['nullable', 'string', 'max:255'],
            'court' => ['nullable', 'string', 'max:255'],
            'price' => ['nullable', 'string', 'max:50'],
            'status' => ['nullable', 'string', 'max:100'],
            'tasks' => ['nullable', 'string', 'max:255'],
            'report' => ['nullable', 'string'],
        ]);

        // LegalCase::create($validated);

        return redirect()
            ->route('cases.index')
            ->with('status', 'تم حفظ بيانات القضية بنجاح.');
    }
}