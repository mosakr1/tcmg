<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $kpis = [
            [
                'title' => 'مجموع المحامين',
                'value' => '34',
                'trend' => '3% زيادة عن الشهر الماضي',
                'trend_type' => 'up',
                'link_label' => 'المحامين',
                'link_url' => '#',
                'icon' => 'lawyer',
            ],
            [
                'title' => 'مجموع الوحدات التابعة',
                'value' => '4',
                'trend' => 'العدد ثابت',
                'trend_type' => 'flat',
                'link_label' => 'الوحدات التابعة',
                'link_url' => '#',
                'icon' => 'branch',
            ],
            [
                'title' => 'مجموع جهات الاتصال',
                'value' => '124',
                'trend' => '5% زيادة عن الشهر الماضي',
                'trend_type' => 'up',
                'link_label' => 'جهات الاتصال',
                'link_url' => '#',
                'icon' => 'contact',
            ],
            [
                'title' => 'مجموع حالات الانتظار',
                'value' => '2',
                'trend' => '-7% عن الشهر الماضي',
                'trend_type' => 'down',
                'link_label' => 'حالات الانتظار',
                'link_url' => '#',
                'icon' => 'pending',
            ],
        ];

        $casesLineChart = [
            'labels' => ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
            'active' => [625, 345, 75, 860, 440, 265, 770, 785, 570, 505],
            'closed' => [625, 75, 360, 95, 725, 550, 1000, 930, 480, 625],
        ];

        $caseCategoriesChart = [
            'labels' => ['أحوال شخصية', 'قضايا عقارية', 'قضايا إدارية', 'قضايا جنائية'],
            'values' => [900, 365, 298, 183],
            'colors' => ['#9a6b2f', '#ffffff', '#0b1221', '#8b2635'],
        ];

        $clientsBarChart = [
            'labels' => ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
            'companies' => [8, 45, 44, 4, 9, 25, 6, 12, 13, 40],
            'individuals' => [8, 11, 3, 48, 24, 33, 28, 19, 0, 31],
        ];

        $consultationsBarChart = [
            'labels' => ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
            'office' => [980, 990, 820, 410, 410, 500, 720, 770, 390, 50],
            'companies' => [120, 180, 185, 15, 175, 1000, 380, 780, 820, 660],
            'phone' => [560, 860, 200, 970, 650, 880, 240, 410, 260, 260],
            'whatsapp' => [820, 65, 460, 540, 150, 610, 410, 240, 720, 920],
        ];

        return view('dashboard.index', compact(
            'kpis',
            'casesLineChart',
            'caseCategoriesChart',
            'clientsBarChart',
            'consultationsBarChart'
        ));
    }
}