<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(Request $request): View
    {
        $clients = [];
        for ($i = 1; $i <= 24; $i++) {
            $clients[] = [
                'id' => $i,
                'name' => "عميل $i",
                'country' => 'مصر',
                'category' => 'N/A',
                'phone' => '0100000000',
                'email' => 'admin23@gmail.com',
            ];
        }

        $clientsBarChart = [
            'labels' => ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
            'companies' => [8, 45, 44, 4, 9, 25, 6, 12, 13, 40],
            'individuals' => [8, 11, 3, 48, 24, 33, 28, 19, 0, 31],
        ];

        $nationalitiesChart = [
            // Legend order: Egypt, Saudi Arabia, Bahrain, Qatar, Oman, UAE, Kuwait.
            'labels' => ['مصر', 'السعودية', 'البحرين', 'قطر', 'عُمان', 'الإمارات', 'الكويت'],
            'values' => [736, 765, 26, 339, 368, 512, 400],

            // Legend colors stay in the same order as the labels.
            'colors' => ['#9a6b2f', '#ffffff', '#e11d48', '#881337', '#6d28d9', '#ea580c', '#0891b2'],

            // Pie slice colors follow the values in the reference image.
            'pieColors' => ['#9a6b2f', '#ffffff', '#e11d48', '#881337', '#6d28d9', '#ea580c', '#0891b2'],
        ];

        $countries = ['مصر', 'السعودية', 'الإمارات', 'الكويت', 'قطر', 'البحرين', 'عُمان'];
        $categories = ['عميل', 'محامي'];

        return view('clients.index', [
            'clients' => $clients,
            'clientsTotal' => count($clients),
            'clientsCurrentPage' => 1,
            'clientsLastPage' => 1,
            'clientsBarChart' => $clientsBarChart,
            'nationalitiesChart' => $nationalitiesChart,
            'countries' => $countries,
            'categories' => $categories,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'category' => ['required', 'in:عميل,محامي'],
        ]);

        return redirect()->route('clients.index')->with('status', 'تمت إضافة العميل بنجاح.');
    }
}