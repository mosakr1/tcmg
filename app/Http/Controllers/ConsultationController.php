<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    public function index()
    {
        $consultationsList = [];
        for ($i = 1; $i <= 56; $i++) {
            $consultationsList[] = [
                'id' => $i,
                'consultation' => "استشارة $i",
                'country' => 'مصر',
                'client' => 'N/A',
                'department' => 'N/A',
                'date' => 'N/A',
                'lawyer' => 'N/A',
            ];
        }

        return view('consultations.index', [
            'consultationsList' => $consultationsList,
            'consultationsTotal' => count($consultationsList),
            'yearlyChart' => [
                'labels' => ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
                'values' => [0, 560, 715, 220, 495, 310, 810, 45, 590, 910],
            ],
            'channelBreakdown' => [
                'labels' => ['مكتبية', 'هاتفية', 'شركات', 'عبر واتس آب'],
                'values' => [957, 639, 528, 152],
            ],
            'countries' => ['مصر', 'السعودية', 'الإمارات', 'الكويت', 'قطر', 'البحرين', 'عُمان'],
            'consultationTypes' => ['استشارة مكتبية', 'استشارة هاتفية', 'استشارة شركات', 'استشارة عبر واتس آب'],
            'consultationSpecialties' => ['قانون مدني', 'قانون تجاري وشركات', 'قانون جنائي', 'قانون عمل', 'أحوال شخصية'],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => ['required', 'string', 'max:100'],
            'specialty' => ['required', 'string', 'max:100'],
            'lawyer' => ['nullable', 'string', 'max:255'],
            'client_name' => ['required', 'string', 'max:255'],
            'client_email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'date' => ['nullable', 'string', 'max:50'],
            'time' => ['nullable', 'string', 'max:50'],
            'price' => ['nullable', 'string', 'max:50'],
            'country' => ['required', 'string', 'max:100'],
            'report' => ['nullable', 'string'],
        ]);

        return redirect()
            ->route('consultations.index')
            ->with('status', 'تم حفظ الاستشارة القانونية بنجاح.');
    }
}