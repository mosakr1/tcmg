<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasksLineChart = [
            'labels' => ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
            'completed' => [370, 210, 80, 500, 260, 200, 440, 460, 360, 320],
            'pending' => [230, 30, 130, 30, 270, 160, 380, 350, 180, 220],
        ];

        $totalWorksChart = [
            'labels' => ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
            'values' => [0, 180, 430, 510, 310, 490, 740, 540, 690, 1000],
        ];

        $tasks = [];
        for ($i = 1; $i <= 56; $i++) {
            $isCompleted = $i % 2 === 1;
            $tasks[] = [
                'id' => $i,
                'title' => "مهمة $i",
                'country' => 'مصر',
                'category' => 'N/A',
                'day' => 'N/A',
                'status' => $isCompleted ? 'منجزة' : 'معلقة',
            ];
        }

        $taskCategoryOptions = [
            'مراجعة مستندات',
            'متابعة جلسات',
            'إعداد مذكرة قانونية',
            'تواصل مع عميل',
            'إجراءات إدارية',
        ];

        $countries = [
            'مصر',
            'السعودية',
            'الإمارات',
            'الكويت',
            'قطر',
            'البحرين',
            'عُمان',
        ];

        return view('tasks.index', [
            'tasksLineChart' => $tasksLineChart,
            'completedRate' => 67.8,
            'totalWorksChart' => $totalWorksChart,
            'tasks' => $tasks,
            'tasksTotal' => count($tasks),
            'tasksLastPage' => (int) ceil(count($tasks) / 5),
            'taskCategoryOptions' => $taskCategoryOptions,
            'countries' => $countries,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'date' => ['nullable', 'string', 'max:50'],
        ]);

        // هنا تربط الـ Model / قاعدة البيانات عند جاهزيتها (مثلاً Task::create($validated);)

        return back()->with('status', 'تم حفظ المهمة/العمل بنجاح.');
    }
}