@extends('layouts.dashboard')

@section('title', 'الاستشارات القانونية - TCMG')

@section('content')
    @php
        $yearlyData = $yearlyChart ?? [
            'labels' => ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
            'values' => [0, 560, 715, 220, 495, 310, 810, 45, 590, 910],
        ];

        $breakdownData = $channelBreakdown ?? [
            'labels' => ['مكتبية', 'هاتفية', 'شركات', 'عبر واتس آب'],
            'values' => [957, 639, 528, 152],
        ];

        if (!isset($consultationsList)) {
            if (isset($consultations)) {
                $consultationsList = $consultations;
            } else {
                $consultationsList = [];
                for ($i = 1; $i <= 56; $i++) {
                    $consultationsList[] = [
                        'id' => $i,
                        'consultation' => 'استشارة ١',
                        'country' => 'مصر',
                        'client' => 'N/A',
                        'department' => 'N/A',
                        'date' => 'N/A',
                        'lawyer' => 'N/A',
                    ];
                }
            }
        }

        $consultationsTotal = $consultationsTotal ?? count($consultationsList);
        $countriesList = $countries ?? ['مصر', 'السعودية', 'الإمارات', 'الكويت', 'قطر', 'البحرين', 'عُمان'];
        $departmentsList = $consultationDepartments ?? ['قانون مدني', 'قانون تجاري وشركات', 'قانون جنائي', 'قانون عمل', 'أحوال شخصية'];
    @endphp

    <div class="space-y-6 w-full max-w-full min-w-0">
        @if (session('status'))
            <div
                class="bg-[#121d33] border border-[#9a6b2f] text-white text-sm px-4 py-3 rounded-lg flex items-center justify-between">
                <span>{{ session('status') }}</span>
                <button type="button" onclick="this.parentElement.remove()"
                    class="text-slate-300 hover:text-white text-xs">إغلاق</button>
            </div>
        @endif

        <!-- Row 1: Charts (الاستشارات القانونية على اليمين + عدد الاستشارات القانونية على الشمال) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 w-full max-w-full min-w-0">
            <!-- Right in RTL: الاستشارات القانونية Pie Chart -->
            <section class="lg:col-span-5 bg-[#121d33] rounded-xl p-5 border border-[#1e2d4a]/50 min-w-0">
                <div dir="rtl" class="w-full flex items-start justify-between gap-4 mb-2">
                    <div class="text-right shrink-0">
                        <h2 class="text-lg font-bold text-white leading-snug">الاستشارات القانونية</h2>
                        <p class="text-xs text-slate-300 mt-0.5">من ١ مارس إلى ١١ مارس</p>
                    </div>

                    @php
                        $legendItems = [
                            ['label' => 'مكتبية', 'color' => '#9a6b2f'],
                            ['label' => 'هاتفية', 'color' => '#f8fafc'],
                            ['label' => 'عبر واتس آب', 'color' => '#5b82a6'],
                            ['label' => 'شركات', 'color' => '#9e2a2b'],
                        ];
                    @endphp
                    <div class="space-y-2.5 shrink-0">
                        @foreach ($legendItems as $item)
                            <div class="flex items-center justify-end gap-2 text-[11px] font-semibold text-slate-200 leading-none">
                                <span>{{ $item['label'] }}</span>
                                <span class="w-3 h-3 rounded-full shrink-0"
                                    style="background-color: {{ $item['color'] }}"></span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="relative h-48 w-full mt-1">
                    <canvas id="consultationsPieChart"></canvas>
                </div>
            </section>

            <!-- Left in RTL: عدد الاستشارات القانونية Area Chart -->
            <section class="lg:col-span-7 bg-[#121d33] rounded-xl p-5 border border-[#1e2d4a]/50 min-w-0">
                <div dir="rtl" class="w-full flex items-start justify-between mb-3">
                    <div class="text-right">
                        <h2 class="text-lg font-bold text-white leading-snug">عدد الاستشارات القانونية</h2>
                        <p class="text-xs text-slate-300 mt-0.5">في عام ٢٠٢٤</p>
                    </div>
                </div>

                <div class="relative h-52 w-full">
                    <canvas id="consultationsYearlyChart"></canvas>
                </div>
            </section>
        </div>

        <!-- Row 2: الاستشارات القانونية Table -->
        <section class="bg-[#121d33] rounded-xl border border-[#1e2d4a]/50 overflow-hidden w-full max-w-full min-w-0">
            <div dir="ltr" class="px-6 py-4 border-b border-[#1e2d4a]/60 flex items-center justify-between gap-4">
                <div class="flex items-center gap-2.5 shrink-0">
                    <button type="button" onclick="window.print()"
                        class="h-8 px-4 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-200 hover:text-white text-xs font-medium transition">
                        طباعة
                    </button>
                    <button type="button" onclick="window.print()"
                        class="h-8 px-4 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-200 hover:text-white text-xs font-medium transition">
                        تحميل pdf
                    </button>
                </div>

                <h2 dir="rtl" class="text-lg font-bold text-white text-right">الاستشارات القانونية</h2>
            </div>

            <div class="p-6 space-y-5 min-w-0">
                <!-- Toolbar: Left (Entries + Search) | Right (+ Add, Edit, Delete) -->
                <div dir="ltr" class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <div class="relative">
                            <select id="consultationsEntriesSelect" dir="rtl" aria-label="المدخلات"
                                class="h-9 appearance-none bg-[#172440] border border-[#283b61] text-slate-200 text-xs rounded-md pr-3 pl-8 focus:outline-none focus:border-[#9a6b2f]">
                                <option value="all">الكل</option>
                                <option value="5" selected>5</option>
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                            </select>
                            <svg class="w-3.5 h-3.5 text-slate-300 pointer-events-none absolute left-2.5 top-1/2 -translate-y-1/2"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>

                        <div class="relative w-56 sm:w-72">
                            <input type="text" id="consultationsSearchInput" placeholder="Search..." dir="ltr"
                                class="w-full h-9 bg-[#172440] border border-[#283b61] text-white placeholder:text-slate-400 text-xs rounded-md pl-8 pr-3 focus:outline-none focus:border-[#9a6b2f]">
                            <svg class="w-3.5 h-3.5 text-slate-400 pointer-events-none absolute left-2.5 top-1/2 -translate-y-1/2"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button" id="openAddConsultationBtn" title="إضافة استشارة قانونية"
                            class="w-9 h-9 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-200 hover:text-white flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                            </svg>
                        </button>

                        <button type="button" id="editSelectedConsultationBtn" title="تعديل"
                            class="w-9 h-9 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-200 hover:text-white flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </button>

                        <button type="button" id="deleteSelectedConsultationsBtn" title="حذف المحدد"
                            class="w-9 h-9 rounded-md bg-[#172440] hover:bg-[#8b2635]/40 border border-[#283b61] text-slate-200 hover:text-white flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Consultations Table -->
                <div id="consultations-table-wrapper" dir="rtl"
                    class="w-full overflow-x-auto no-scrollbar border border-[#1e2d4a]/50 rounded-lg">
                    <table id="consultations-table" class="w-full text-xs border-collapse whitespace-nowrap">
                        <thead class="sticky top-0 z-10 bg-[#121d33]">
                            <tr class="border-b border-[#283b61] text-slate-200 font-semibold">
                                <th class="py-3 px-2.5 text-right w-36 min-w-[144px]">
                                    <div class="flex items-center justify-start gap-2">
                                        <input type="checkbox" class="tcmg-checkbox" id="selectAllConsultations">
                                        <span>الاستشارة</span>
                                    </div>
                                </th>
                                <th class="py-3 px-2.5 text-center w-24 min-w-[96px]">البلد</th>
                                <th class="py-3 px-2.5 text-center w-28 min-w-[112px]">العميل</th>
                                <th class="py-3 px-2.5 text-center w-32 min-w-[128px]">قسم الاستشارة</th>
                                <th class="py-3 px-2.5 text-center w-28 min-w-[112px]">التاريخ</th>
                                <th class="py-3 px-2.5 text-center w-28 min-w-[112px]">المحامي</th>
                                <th class="py-3 px-1 w-full"></th>
                                <th class="py-3 px-1.5 text-center w-12 min-w-[48px]">تعديل</th>
                                <th class="py-3 px-1.5 text-center w-12 min-w-[48px]">حذف</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#1e2d4a]/60 text-slate-200 font-semibold">
                            @foreach ($consultationsList as $consRow)
                                @php
                                    $consId = $consRow['id'] ?? $loop->index;
                                    $consDeleteUrl = isset($consRow['id']) && \Illuminate\Support\Facades\Route::has('consultations.destroy')
                                        ? route('consultations.destroy', $consRow['id'])
                                        : '';
                                    $consUpdateUrl = isset($consRow['id']) && \Illuminate\Support\Facades\Route::has('consultations.update')
                                        ? route('consultations.update', $consRow['id'])
                                        : '';
                                @endphp
                                <tr class="hover:bg-[#172440]/50 transition"
                                    data-id="{{ $consId }}"
                                    data-consultation="{{ $consRow['consultation'] ?? '' }}"
                                    data-country="{{ $consRow['country'] ?? '' }}"
                                    data-client="{{ $consRow['client'] ?? '' }}"
                                    data-department="{{ $consRow['department'] ?? '' }}"
                                    data-date="{{ $consRow['date'] ?? '' }}"
                                    data-lawyer="{{ $consRow['lawyer'] ?? '' }}"
                                    data-delete-url="{{ $consDeleteUrl }}"
                                    data-update-url="{{ $consUpdateUrl }}">
                                    <td class="py-3 px-2.5 text-right w-36 min-w-[144px]">
                                        <div class="flex items-center justify-start gap-2">
                                            <input type="checkbox" class="tcmg-checkbox consultation-row-checkbox" value="{{ $consId }}">
                                            <span class="col-consultation">{{ $consRow['consultation'] ?? '' }}</span>
                                        </div>
                                    </td>
                                    <td class="py-3 px-2.5 text-center w-24 min-w-[96px] col-country">{{ $consRow['country'] ?? '' }}</td>
                                    <td class="py-3 px-2.5 text-center font-mono text-[11px] w-28 min-w-[112px] col-client">
                                        {{ $consRow['client'] ?? 'N/A' }}</td>
                                    <td class="py-3 px-2.5 text-center font-mono text-[11px] w-32 min-w-[128px] col-department">
                                        {{ $consRow['department'] ?? 'N/A' }}</td>
                                    <td class="py-3 px-2.5 text-center font-mono text-[11px] w-28 min-w-[112px] col-date">
                                        {{ $consRow['date'] ?? 'N/A' }}</td>
                                    <td class="py-3 px-2.5 text-center font-mono text-[11px] w-28 min-w-[112px] col-lawyer">
                                        {{ $consRow['lawyer'] ?? 'N/A' }}</td>
                                    <td class="py-3 px-1 w-full"></td>
                                    <td class="py-3 px-1.5 text-center w-12 min-w-[48px]">
                                        <button type="button" title="تعديل"
                                            class="edit-single-consultation-btn inline-flex items-center justify-center p-1 text-slate-300 hover:text-white transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                    </td>
                                    <td class="py-3 px-1.5 text-center w-12 min-w-[48px]">
                                        <button type="button" title="حذف"
                                            class="delete-single-consultation-btn inline-flex items-center justify-center p-1 text-slate-300 hover:text-red-400 transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Footer: Left (Pagination) | Right (عدد النتائج) -->
                <div dir="ltr" class="pt-2 flex flex-wrap items-center justify-between gap-4 text-xs text-slate-300">
                    <div id="consultationsPagination" class="flex items-center gap-1.5"></div>
                    <div dir="rtl"><span id="consultationsResultsCount">{{ $consultationsTotal }}</span> من النتائج</div>
                </div>
            </div>
        </section>

        <!-- Modal: إضافة / تعديل استشارة قانونية (مطابقة لحقول الجدول فقط) -->
        <div id="add-consultation-modal" dir="rtl"
            class="hidden fixed inset-0 z-50 bg-[#050914]/80 overflow-y-auto p-4 sm:p-6 flex items-start justify-center">
            <div class="w-full max-w-4xl my-6 bg-[#121d33] rounded-xl border border-[#283b61] shadow-2xl overflow-hidden">
                <div class="px-7 py-5 border-b border-[#1e2d4a]/80 flex items-center justify-between gap-4">
                    <h2 id="consultationModalTitle" class="text-xl font-bold text-white text-right">إضافة استشارة قانونية</h2>
                    <button type="button" id="closeAddConsultationBtn" title="إغلاق"
                        class="w-8 h-8 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-300 hover:text-white flex items-center justify-center text-sm transition">
                        ✕
                    </button>
                </div>

                <form id="consultationForm" action="{{ route('consultations.store') }}" method="POST" class="p-7 space-y-6">
                    @csrf
                    <input type="hidden" name="_method" id="consultationFormMethod" value="POST">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-5">
                        <!-- الاستشارة -->
                        <div>
                            <label class="block text-xs font-semibold text-white mb-2 text-right">الاستشارة</label>
                            <input type="text" name="consultation" id="consTitleInput" required placeholder="الاستشارة"
                                class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                        </div>

                        <!-- البلد -->
                        <div>
                            <label class="block text-xs font-semibold text-white mb-2 text-right">البلد</label>
                            <select name="country" id="consCountryInput" required
                                class="w-full h-11 bg-white text-slate-900 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                <option value="">البلد</option>
                                @foreach ($countriesList as $countryOption)
                                    <option value="{{ $countryOption }}">{{ $countryOption }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- العميل -->
                        <div>
                            <label class="block text-xs font-semibold text-white mb-2 text-right">العميل</label>
                            <input type="text" name="client" id="consClientInput" placeholder="العميل"
                                class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                        </div>

                        <!-- قسم الاستشارة -->
                        <div>
                            <label class="block text-xs font-semibold text-white mb-2 text-right">قسم الاستشارة</label>
                            <select name="department" id="consDepartmentInput" required
                                class="w-full h-11 bg-white text-slate-900 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                <option value="">قسم الاستشارة</option>
                                @foreach ($departmentsList as $deptOpt)
                                    <option value="{{ $deptOpt }}">{{ $deptOpt }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- التاريخ -->
                        <div>
                            <label class="block text-xs font-semibold text-white mb-2 text-right">التاريخ</label>
                            <input type="text" name="date" id="consDateInput" placeholder="DD/MM/YY"
                                class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                        </div>

                        <!-- المحامي -->
                        <div>
                            <label class="block text-xs font-semibold text-white mb-2 text-right">المحامي</label>
                            <input type="text" name="lawyer" id="consLawyerInput" placeholder="المحامي"
                                class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                        </div>
                    </div>

                    <div dir="ltr" class="flex justify-start pt-1">
                        <button type="submit"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-white text-sm font-semibold transition">
                            <span>&larr;</span>
                            <span>حفظ</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
            const gridColor = 'rgba(148, 163, 184, 0.22)';
            const tickColor = '#cbd5e1';
            let activeEditConsultationRow = null;

            // 1. Yearly Consultations Area Chart
            const yearlyData = @json($yearlyData);
            const yearlyCanvas = document.getElementById('consultationsYearlyChart');
            if (yearlyCanvas) {
                new Chart(yearlyCanvas, {
                    type: 'line',
                    data: {
                        labels: yearlyData.labels,
                        datasets: [{
                            label: 'عدد الاستشارات القانونية',
                            data: yearlyData.values,
                            borderColor: '#9a6b2f',
                            borderWidth: 1.5,
                            tension: 0.42,
                            fill: true,
                            backgroundColor: function (context) {
                                const { ctx, chartArea } = context.chart;
                                if (!chartArea) return 'rgba(154, 107, 47, 0.25)';
                                const gradient = ctx.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
                                gradient.addColorStop(0, 'rgba(154, 107, 47, 0.42)');
                                gradient.addColorStop(1, 'rgba(154, 107, 47, 0.03)');
                                return gradient;
                            },
                            pointRadius: 0,
                            pointHoverRadius: 4,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            x: {
                                grid: { color: gridColor },
                                ticks: { color: tickColor, font: { family: 'Cairo', size: 11 } },
                            },
                            y: {
                                min: 0,
                                max: 1000,
                                grid: { color: gridColor },
                                ticks: {
                                    stepSize: 250,
                                    color: tickColor,
                                    font: { family: 'Cairo', size: 11 },
                                },
                            },
                        },
                    },
                });
            }

            // 2. Consultations Channel Pie Chart
            const pieData = @json($breakdownData);
            const pieCanvas = document.getElementById('consultationsPieChart');
            if (pieCanvas) {
                const pieLabelPlugin = {
                    id: 'pieCalloutLabels',
                    afterDatasetsDraw(chart) {
                        const { ctx } = chart;
                        const meta = chart.getDatasetMeta(0);
                        if (!meta || !meta.data) return;

                        ctx.save();
                        ctx.font = '600 11px Cairo, sans-serif';
                        ctx.fillStyle = '#e2e8f0';
                        ctx.textAlign = 'center';
                        ctx.textBaseline = 'middle';

                        meta.data.forEach(function (arc, idx) {
                            const val = chart.data.datasets[0].data[idx];
                            const angle = (arc.startAngle + arc.endAngle) / 2;
                            const outerR = arc.outerRadius;
                            const x = arc.x + Math.cos(angle) * (outerR + 14);
                            const y = arc.y + Math.sin(angle) * (outerR + 14);
                            ctx.fillText(String(val), x, y);
                        });
                        ctx.restore();
                    },
                };

                new Chart(pieCanvas, {
                    type: 'pie',
                    data: {
                        labels: pieData.labels,
                        datasets: [{
                            data: pieData.values,
                            backgroundColor: ['#9a6b2f', '#f8fafc', '#9e2a2b', '#5b82a6'],
                            borderColor: '#121d33',
                            borderWidth: 2,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        layout: {
                            padding: 22,
                        },
                        plugins: {
                            legend: { display: false },
                        },
                    },
                    plugins: [pieLabelPlugin],
                });
            }

            // Modal: إضافة / تعديل استشارة قانونية
            const addConsultationModal = document.getElementById('add-consultation-modal');
            const consultationForm = document.getElementById('consultationForm');
            const openAddConsultationBtn = document.getElementById('openAddConsultationBtn');
            const editSelectedConsultationBtn = document.getElementById('editSelectedConsultationBtn');
            const closeAddConsultationBtn = document.getElementById('closeAddConsultationBtn');

            function syncOptionalSelect(selectEl, val) {
                if (!selectEl) return;
                const cleanVal = (val || '').trim();
                const exists = Array.from(selectEl.options).some(opt => opt.value === cleanVal && cleanVal !== '');
                if (cleanVal && !exists) {
                    const opt = document.createElement('option');
                    opt.value = cleanVal;
                    opt.textContent = cleanVal;
                    selectEl.appendChild(opt);
                }
                selectEl.value = (exists || cleanVal) ? cleanVal : '';
                if (!selectEl.value) {
                    selectEl.required = false;
                }
            }

            function openAddConsultationModal() {
                if (!addConsultationModal || !consultationForm) return;
                activeEditConsultationRow = null;
                document.getElementById('consultationModalTitle').textContent = 'إضافة استشارة قانونية';
                consultationForm.action = "{{ route('consultations.store') }}";
                document.getElementById('consultationFormMethod').value = 'POST';

                const titleInput = document.getElementById('consTitleInput');
                titleInput.value = '';
                titleInput.required = true;

                const countrySelect = document.getElementById('consCountryInput');
                countrySelect.value = '';
                countrySelect.required = true;

                document.getElementById('consClientInput').value = '';

                const deptSelect = document.getElementById('consDepartmentInput');
                deptSelect.value = '';
                deptSelect.required = true;

                document.getElementById('consDateInput').value = '';
                document.getElementById('consLawyerInput').value = '';

                addConsultationModal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }

            function openEditConsultationModal(row) {
                if (!row || !addConsultationModal || !consultationForm) return;
                activeEditConsultationRow = row;
                document.getElementById('consultationModalTitle').textContent = 'تعديل استشارة قانونية';

                const updateUrl = row.getAttribute('data-update-url') || '';
                if (updateUrl) {
                    consultationForm.action = updateUrl;
                }
                document.getElementById('consultationFormMethod').value = 'PUT';

                const val = (attr, cls) => row.getAttribute('data-' + attr) ?? row.querySelector('.col-' + cls)?.textContent.trim() ?? '';

                const consVal = val('consultation', 'consultation');
                const countryVal = val('country', 'country');
                const clientVal = val('client', 'client');
                const deptVal = val('department', 'department');
                const dateVal = val('date', 'date');
                const lawyerVal = val('lawyer', 'lawyer');

                const titleInput = document.getElementById('consTitleInput');
                titleInput.value = consVal;
                titleInput.required = consVal !== '';

                syncOptionalSelect(document.getElementById('consCountryInput'), countryVal);
                document.getElementById('consClientInput').value = clientVal === 'N/A' ? '' : clientVal;
                syncOptionalSelect(document.getElementById('consDepartmentInput'), deptVal === 'N/A' ? '' : deptVal);
                document.getElementById('consDateInput').value = dateVal === 'N/A' ? '' : dateVal;
                document.getElementById('consLawyerInput').value = lawyerVal === 'N/A' ? '' : lawyerVal;

                addConsultationModal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }

            function closeAddConsultationModal() {
                if (!addConsultationModal) return;
                addConsultationModal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }

            if (openAddConsultationBtn) {
                openAddConsultationBtn.addEventListener('click', openAddConsultationModal);
            }

            if (editSelectedConsultationBtn) {
                editSelectedConsultationBtn.addEventListener('click', function () {
                    const checked = document.querySelector('#consultations-table .consultation-row-checkbox:checked');
                    const targetRow = checked ? checked.closest('tr') : document.querySelector('#consultations-table tbody tr');
                    openEditConsultationModal(targetRow);
                });
            }

            document.querySelectorAll('.edit-single-consultation-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    openEditConsultationModal(btn.closest('tr'));
                });
            });

            if (closeAddConsultationBtn) {
                closeAddConsultationBtn.addEventListener('click', closeAddConsultationModal);
            }

            if (addConsultationModal) {
                addConsultationModal.addEventListener('click', function (e) {
                    if (e.target === addConsultationModal) {
                        closeAddConsultationModal();
                    }
                });
            }

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && addConsultationModal && !addConsultationModal.classList.contains('hidden')) {
                    closeAddConsultationModal();
                }
            });

            // Paginated Table + Dynamic 10-Row Scroll Rule on Consultations Table
            const table = document.getElementById('consultations-table');
            const wrapper = document.getElementById('consultations-table-wrapper');
            const searchInput = document.getElementById('consultationsSearchInput');
            const entriesSelect = document.getElementById('consultationsEntriesSelect');
            const paginationEl = document.getElementById('consultationsPagination');
            const resultsCountEl = document.getElementById('consultationsResultsCount');

            if (table && wrapper) {
                let currentPage = 1;

                function getRows() {
                    return Array.from(table.querySelectorAll('tbody tr'));
                }

                function syncVerticalScroll(visibleCount, allRows) {
                    if (visibleCount > 10) {
                        const thead = table.querySelector('thead');
                        const headerHeight = thead ? thead.offsetHeight : 42;
                        const visibleRowEls = allRows.filter((r) => r.style.display !== 'none');

                        let tenRowsHeight = 0;
                        for (let i = 0; i < Math.min(10, visibleRowEls.length); i++) {
                            tenRowsHeight += visibleRowEls[i].offsetHeight;
                        }

                        wrapper.style.maxHeight = (headerHeight + tenRowsHeight + 4) + 'px';
                        wrapper.style.overflowY = 'auto';
                    } else {
                        wrapper.style.maxHeight = 'none';
                        wrapper.style.overflowY = 'visible';
                    }
                }

                function buildPageNumbers(totalPages, activePage) {
                    if (totalPages <= 9) {
                        return Array.from({ length: totalPages }, (_, idx) => idx + 1);
                    }

                    const items = [1];
                    const windowStart = Math.max(2, activePage - 2);
                    const windowEnd = Math.min(totalPages - 1, activePage + 2);

                    if (windowStart > 2) {
                        items.push('...');
                    }

                    for (let p = windowStart; p <= windowEnd; p++) {
                        items.push(p);
                    }

                    if (windowEnd < totalPages - 1) {
                        items.push('...');
                    }

                    items.push(totalPages);
                    return items;
                }

                function renderPagination(totalPages) {
                    if (!paginationEl) return;
                    paginationEl.innerHTML = '';

                    if (totalPages <= 1) return;

                    const prevBtn = document.createElement('button');
                    prevBtn.type = 'button';
                    prevBtn.className = 'p-1.5 text-slate-400 hover:text-white transition disabled:opacity-40';
                    prevBtn.setAttribute('aria-label', 'السابق');
                    prevBtn.innerHTML = '&larr;';
                    prevBtn.disabled = currentPage === 1;
                    prevBtn.addEventListener('click', function () {
                        if (currentPage > 1) {
                            currentPage--;
                            updateTable();
                        }
                    });
                    paginationEl.appendChild(prevBtn);

                    buildPageNumbers(totalPages, currentPage).forEach(function (item) {
                        if (item === '...') {
                            const dots = document.createElement('span');
                            dots.className = 'px-1 text-slate-400';
                            dots.textContent = '...';
                            paginationEl.appendChild(dots);
                            return;
                        }

                        const pageBtn = document.createElement('button');
                        pageBtn.type = 'button';
                        pageBtn.textContent = String(item);
                        pageBtn.className = item === currentPage
                            ? 'w-6 h-6 rounded bg-white text-[#0b1221] font-bold transition'
                            : 'w-6 h-6 rounded text-slate-300 hover:bg-[#172440] transition';
                        pageBtn.addEventListener('click', function () {
                            currentPage = item;
                            updateTable();
                        });
                        paginationEl.appendChild(pageBtn);
                    });

                    const nextBtn = document.createElement('button');
                    nextBtn.type = 'button';
                    nextBtn.className = 'p-1.5 text-slate-400 hover:text-white transition disabled:opacity-40';
                    nextBtn.setAttribute('aria-label', 'التالي');
                    nextBtn.innerHTML = '&rarr;';
                    nextBtn.disabled = currentPage === totalPages;
                    nextBtn.addEventListener('click', function () {
                        if (currentPage < totalPages) {
                            currentPage++;
                            updateTable();
                        }
                    });
                    paginationEl.appendChild(nextBtn);
                }

                function updateTable() {
                    const allRows = getRows();
                    const term = searchInput ? searchInput.value.trim().toLowerCase() : '';
                    const limitVal = entriesSelect ? entriesSelect.value : '5';

                    const matchingRows = allRows.filter(function (row) {
                        return !term || row.textContent.toLowerCase().includes(term);
                    });

                    const totalMatching = matchingRows.length;
                    if (resultsCountEl) {
                        resultsCountEl.textContent = String(totalMatching);
                    }

                    let pageSize = totalMatching || 1;
                    let totalPages = 1;

                    if (limitVal !== 'all') {
                        pageSize = Math.max(1, parseInt(limitVal, 10));
                        totalPages = Math.max(1, Math.ceil(totalMatching / pageSize));
                    }

                    if (currentPage > totalPages) {
                        currentPage = totalPages;
                    }

                    const startIdx = limitVal === 'all' ? 0 : (currentPage - 1) * pageSize;
                    const endIdx = limitVal === 'all' ? totalMatching : startIdx + pageSize;

                    let visibleCount = 0;
                    allRows.forEach(function (row) {
                        row.style.display = 'none';
                    });

                    matchingRows.forEach(function (row, idx) {
                        if (idx >= startIdx && idx < endIdx) {
                            row.style.display = '';
                            visibleCount++;
                        }
                    });

                    renderPagination(totalPages);
                    syncVerticalScroll(visibleCount, allRows);
                }

                if (searchInput) {
                    searchInput.addEventListener('input', function () {
                        currentPage = 1;
                        updateTable();
                    });
                }

                if (entriesSelect) {
                    entriesSelect.addEventListener('change', function () {
                        currentPage = 1;
                        updateTable();
                    });
                }

                const selectAllConsultations = document.getElementById('selectAllConsultations');
                if (selectAllConsultations) {
                    selectAllConsultations.addEventListener('change', function () {
                        table.querySelectorAll('.consultation-row-checkbox').forEach(function (cb) {
                            if (cb.closest('tr').style.display !== 'none') {
                                cb.checked = selectAllConsultations.checked;
                            }
                        });
                    });
                }

                async function deleteConsultationRow(row) {
                    if (!row) return;
                    const deleteUrl = row.getAttribute('data-delete-url');
                    if (deleteUrl) {
                        try {
                            await fetch(deleteUrl, {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': csrfToken,
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({ _method: 'DELETE' })
                            });
                        } catch (err) {
                            console.error('Delete consultation error:', err);
                        }
                    }
                    row.remove();
                    updateTable();
                }

                document.querySelectorAll('.delete-single-consultation-btn').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        deleteConsultationRow(btn.closest('tr'));
                    });
                });

                document.getElementById('deleteSelectedConsultationsBtn')?.addEventListener('click', async function () {
                    const checkedRows = Array.from(table.querySelectorAll('.consultation-row-checkbox:checked')).map(cb => cb.closest('tr'));
                    for (const row of checkedRows) {
                        await deleteConsultationRow(row);
                    }
                });

                consultationForm?.addEventListener('submit', async function (e) {
                    if (!activeEditConsultationRow) return;
                    e.preventDefault();

                    const updated = {
                        consultation: document.getElementById('consTitleInput').value.trim(),
                        country: document.getElementById('consCountryInput').value,
                        client: document.getElementById('consClientInput').value.trim(),
                        department: document.getElementById('consDepartmentInput').value,
                        date: document.getElementById('consDateInput').value.trim(),
                        lawyer: document.getElementById('consLawyerInput').value.trim(),
                    };

                    activeEditConsultationRow.setAttribute('data-consultation', updated.consultation);
                    activeEditConsultationRow.setAttribute('data-country', updated.country);
                    activeEditConsultationRow.setAttribute('data-client', updated.client);
                    activeEditConsultationRow.setAttribute('data-department', updated.department);
                    activeEditConsultationRow.setAttribute('data-date', updated.date);
                    activeEditConsultationRow.setAttribute('data-lawyer', updated.lawyer);

                    if (activeEditConsultationRow.querySelector('.col-consultation')) activeEditConsultationRow.querySelector('.col-consultation').textContent = updated.consultation;
                    if (activeEditConsultationRow.querySelector('.col-country')) activeEditConsultationRow.querySelector('.col-country').textContent = updated.country;
                    if (activeEditConsultationRow.querySelector('.col-client')) activeEditConsultationRow.querySelector('.col-client').textContent = updated.client || 'N/A';
                    if (activeEditConsultationRow.querySelector('.col-department')) activeEditConsultationRow.querySelector('.col-department').textContent = updated.department || 'N/A';
                    if (activeEditConsultationRow.querySelector('.col-date')) activeEditConsultationRow.querySelector('.col-date').textContent = updated.date || 'N/A';
                    if (activeEditConsultationRow.querySelector('.col-lawyer')) activeEditConsultationRow.querySelector('.col-lawyer').textContent = updated.lawyer || 'N/A';

                    updateTable();

                    const targetUrl = activeEditConsultationRow.getAttribute('data-update-url') || this.getAttribute('action');
                    if (targetUrl) {
                        try {
                            const formData = new FormData(this);
                            formData.set('_method', 'PUT');
                            await fetch(targetUrl, {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': csrfToken,
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'Accept': 'application/json'
                                },
                                body: formData
                            });
                        } catch (err) {
                            console.error('Update consultation error:', err);
                        }
                    }

                    closeAddConsultationModal();
                });

                updateTable();
            }
        });
    </script>
@endpush