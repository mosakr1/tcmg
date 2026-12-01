<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LeaveController extends Controller
{
    public function index()
    {
        $leavesList = [];
        for ($i = 1; $i <= 145; $i++) {
            $leavesList[] = [
                'id' => $i,
                'employee' => "موظف $i",
                'country' => 'مصر',
                'role' => 'N/A',
                'status' => 'N/A',
                'leave' => 'N/A',
            ];
        }

        return view('leaves.index', [
            'leavesList' => $leavesList,
            'leavesTotal' => count($leavesList),
            'countries' => ['مصر', 'السعودية', 'الإمارات', 'الكويت', 'قطر', 'البحرين', 'عُمان'],
            'roles' => ['محامي', 'مستشار قانوني', 'موظف إداري', 'محاسب', 'سكرتارية'],
            'leaveStatusOptions' => ['مقبولة', 'قيد المراجعة', 'مرفوضة'],
            'leaveTypeOptions' => ['إجازة سنوية', 'إجازة عارضة', 'إجازة مرضية', 'إجازة بدون راتب'],
            'leaveDurationOptions' => ['يوم واحد', 'يومان', '٣ أيام', 'أسبوع', 'أسبوعين', 'شهر'],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:100'],
            'role' => ['required', 'string', 'max:100'],
            'status' => ['required', 'string', 'max:100'],
            'leave_type' => ['required', 'string', 'max:100'],
            'start_date' => ['nullable', 'string', 'max:50'],
            'duration' => ['required', 'string', 'max:100'],
            'report' => ['nullable', 'string'],
        ]);

        // TODO: اربط الحفظ بـ Model الإجازات (مثلاً Leave::create(...)) عند ربط قاعدة البيانات

        return redirect()
            ->route('leaves.index')
            ->with('status', 'تم إضافة الإجازة بنجاح.');
    }

    public function requestLeave(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:100'],
            'role' => ['required', 'string', 'max:100'],
            'status' => ['required', 'string', 'max:100'],
            'leave_type' => ['required', 'string', 'max:100'],
            'start_date' => ['nullable', 'string', 'max:50'],
            'duration' => ['required', 'string', 'max:100'],
            'request_note' => ['nullable', 'string'],
        ]);

        return redirect()
            ->route('leaves.index')
            ->with('status', 'تم إرسال طلب الإجازة بنجاح.');
    }
}