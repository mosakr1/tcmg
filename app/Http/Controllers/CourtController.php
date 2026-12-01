<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CourtController extends Controller
{
    public function index()
    {
        $courts = [];
        for ($i = 1; $i <= 16; $i++) {
            $courts[] = [
                'id' => $i,
                'name' => "محكمة $i",
                'country' => 'مصر',
                'governorate' => 'N/A',
                'police_station' => 'N/A',
                'category' => 'N/A',
                'city' => '',
            ];
        }

        $courtCategoryOptions = [
            'محكمة ابتدائية',
            'محكمة استئناف',
            'محكمة أسرة',
            'محكمة إدارية',
            'محكمة جنايات',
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

        return view('courts.index', [
            'courts' => $courts,
            'courtsTotal' => count($courts),
            'courtsLastPage' => (int) ceil(count($courts) / 5),
            'courtCategoryOptions' => $courtCategoryOptions,
            'countries' => $countries,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
            'governorate' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'police_station' => ['nullable', 'string', 'max:255'],
        ]);

        // هنا تربط الـ Model / قاعدة البيانات عند جاهزيتها (مثلاً Court::create($validated);)

        return back()->with('status', 'تم حفظ بيانات المحكمة بنجاح.');
    }
}