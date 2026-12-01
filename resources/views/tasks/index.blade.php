@extends('layouts.dashboard')

@section('title', 'المهام و الأعمال - TCMG')

@section('content')
    @php
        $tasksLine = $tasksLineChart ?? [
            'labels' => ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
            'completed' => [370, 210, 80, 500, 260, 200, 440, 460, 360, 320],
            'pending' => [230, 30, 130, 30, 270, 160, 380, 350, 180, 220],
        ];

        $completedRateVal = $completedRate ?? 67.8;

        $totalWorks = $totalWorksChart ?? [
            'labels' => ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
            'values' => [0, 180, 430, 510, 310, 490, 740, 540, 690, 1000],
        ];

        if (!isset($tasksList)) {
            if (isset($tasks)) {
                $tasksList = $tasks;
            } else {
                $tasksList = [];
                for ($i = 1; $i <= 56; $i++) {
                    $tasksList[] = [
                        'id' => $i,
                        'title' => 'مهمة ' . $i,
                        'country' => 'مصر',
                        'category' => 'N/A',
                        'day' => 'N/A',
                        'status' => $i % 2 === 1 ? 'منجزة' : 'معلقة',
                    ];
                }
            }
        }

        $tasksTotal = $tasksTotal ?? count($tasksList);
        $categoriesOptions = $taskCategoryOptions ?? ['مراجعة مستندات', 'متابعة جلسات', 'إعداد مذكرة قانونية', 'تواصل مع عميل', 'إجراءات إدارية'];
        $countriesList = $countries ?? ['مصر', 'السعودية', 'الإمارات', 'الكويت', 'قطر', 'البحرين', 'عُمان'];
        $statusOptions = $taskStatusOptions ?? ['منجزة', 'معلقة'];
    @endphp

        <div class="space-y-6 w-full max-w-full min-w-0 overflow-x-hidden">
            @if (session('status'))
                <div
                    class="bg-[#121d33] border border-[#9a6b2f] text-white text-sm px-4 py-3 rounded-lg flex items-center justify-between">
                    <span>{{ session('status') }}</span>
                    <button type="button" onclick="this.parentElement.remove()"
                        class="text-slate-300 hover:text-white text-xs">إغلاق</button>
                </div>
            @endif

            <!-- Row 1: Completed Tasks Donut Card (4 cols Left) + Tasks Line Chart (8 cols Right) -->
            <div dir="ltr" class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                <!-- Completed Tasks Donut Card -->
                <div
                    class="lg:col-span-4 bg-[#121d33] rounded-xl p-5 border border-[#1e2d4a]/50 flex items-center justify-center min-h-[275px] min-w-0">
                    <div class="relative w-44 h-44 flex items-center justify-center">
                        <canvas id="completedTasksDonutChart"></canvas>
                        <div dir="rtl"
                            class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center text-center px-4">
                            <span class="text-xs font-semibold text-white leading-snug">نسبة المهام</span>
                            <span class="text-xs font-semibold text-white leading-snug">المنجزة</span>
                            <span class="text-lg font-extrabold text-white mt-1 tracking-tight">{{ $completedRateVal }}%</span>
                        </div>
                    </div>
                </div>

                <!-- Tasks Line Chart Card (منجزة / معلقة) -->
                <div
                    class="lg:col-span-8 bg-[#121d33] rounded-xl p-5 border border-[#1e2d4a]/50 flex flex-col justify-between min-w-0">
                    <div class="flex items-start justify-between gap-4 mb-3">
                        <!-- Legend -->
                        <div dir="ltr" class="space-y-1.5 text-xs text-slate-200 pt-1">
                            <div dir="ltr" class="flex items-center justify-start gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-[#9a6b2f] inline-block shrink-0"></span>
                                <span dir="rtl" class="text-right">منجزة</span>
                            </div>
                            <div dir="ltr" class="flex items-center justify-start gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-white inline-block shrink-0"></span>
                                <span dir="rtl" class="text-right">معلقة</span>
                            </div>
                        </div>

                        <!-- Title & Date Range -->
                        <div dir="rtl" class="text-right">
                            <h2 class="text-lg font-bold text-white leading-snug">المهام</h2>
                            <p class="text-xs text-slate-300 mt-0.5">من ١ مارس إلى ١١ مارس</p>
                        </div>
                    </div>

                    <div class="relative h-56 w-full">
                        <canvas id="tasksOverviewLineChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Row 2: إجمالي الأعمال Area Chart (بعرض الصفحة بالكامل والعنوان في أقصى اليمين) -->
            <section
                class="bg-[#121d33] rounded-xl p-5 border border-[#1e2d4a]/50 flex flex-col justify-between w-full max-w-full min-w-0">
                <div dir="rtl" class="w-full flex items-start justify-between mb-3">
                    <div class="text-right">
                        <h2 class="text-lg font-bold text-white leading-snug">إجمالي الأعمال</h2>
                        <p class="text-xs text-slate-300 mt-0.5">من ١ مارس إلى ١١ مارس</p>
                    </div>
                </div>

                <div class="relative h-56 w-full">
                    <canvas id="totalWorksAreaChart"></canvas>
                </div>
            </section>

            <!-- Row 3: المهام و الأعمال -->
            <section class="bg-[#121d33] rounded-xl border border-[#1e2d4a]/50 overflow-hidden w-full max-w-full min-w-0">
                <!-- Header: طباعة + تحميل pdf on Left | المهام و الأعمال on Right -->
                <div dir="ltr" class="px-6 py-4 border-b border-[#1e2d4a]/60 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-2.5 shrink-0">
                        <button type="button" onclick="window.print()"
                            class="h-8 px-4 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-200 hover:text-white text-xs font-medium transition">
                            طباعة
                        </button>
                        <button type="button" id="downloadTasksPdfBtn"
                            class="h-8 px-4 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-200 hover:text-white text-xs font-medium transition">
                            تحميل pdf
                        </button>
                    </div>

                    <h2 dir="rtl" class="text-lg font-bold text-white text-right">المهام و الأعمال</h2>
                </div>

                <div class="p-6 space-y-5 min-w-0">
                    <!-- Toolbar: Left (Entries + Search) | Right (+ Add, Edit, Delete) -->
                    <div dir="ltr" class="flex flex-wrap items-center justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <div class="relative">
                                <select id="tasksEntriesSelect" dir="rtl" aria-label="المدخلات"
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
                                <input type="text" id="tasksSearchInput" placeholder="Search..." dir="ltr"
                                    class="w-full h-9 bg-[#172440] border border-[#283b61] text-white placeholder:text-slate-400 text-xs rounded-md pl-8 pr-3 focus:outline-none focus:border-[#9a6b2f]">
                                <svg class="w-3.5 h-3.5 text-slate-400 pointer-events-none absolute left-2.5 top-1/2 -translate-y-1/2"
                                    fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <button type="button" id="openAddTaskBtn" title="إضافة مهمة/عمل"
                                class="w-9 h-9 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-200 hover:text-white flex items-center justify-center transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                </svg>
                            </button>

                            <button type="button" id="editSelectedTaskBtn" title="تعديل"
                                class="w-9 h-9 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-200 hover:text-white flex items-center justify-center transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </button>

                            <button type="button" id="deleteSelectedTasksBtn" title="حذف المحدد"
                                class="w-9 h-9 rounded-md bg-[#172440] hover:bg-[#8b2635]/40 border border-[#283b61] text-slate-200 hover:text-white flex items-center justify-center transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Tasks Table -->
                    <div id="tasks-table-wrapper" dir="rtl"
                        class="w-full overflow-x-auto no-scrollbar border border-[#1e2d4a]/50 rounded-lg">
                        <table id="tasks-table" class="w-full text-xs border-collapse whitespace-nowrap">
                            <thead class="sticky top-0 z-10 bg-[#121d33]">
                                <tr class="border-b border-[#283b61] text-slate-200 font-semibold">
                                    <th class="py-3 px-2.5 text-right w-36 min-w-[144px]">
                                        <div class="flex items-center justify-start gap-2">
                                            <input type="checkbox" class="tcmg-checkbox" id="selectAllTasks">
                                            <span>المهمة/العمل</span>
                                        </div>
                                    </th>
                                    <th class="py-3 px-2.5 text-center w-24 min-w-[96px]">البلد</th>
                                    <th class="py-3 px-2.5 text-center w-28 min-w-[112px]">الفئة</th>
                                    <th class="py-3 px-2.5 text-center w-24 min-w-[96px]">اليوم</th>
                                    <th class="py-3 px-2.5 text-center w-32 min-w-[128px]">الحالة</th>
                                    <th class="py-3 px-1 w-full"></th>
                                    <th class="py-3 px-1.5 text-center w-12 min-w-[48px]">تعديل</th>
                                    <th class="py-3 px-1.5 text-center w-12 min-w-[48px]">حذف</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#1e2d4a]/60 text-slate-200 font-semibold">
                                @foreach ($tasksList as $taskItem)
                                    @php
                                        $taskId = $taskItem['id'] ?? $loop->index;
                                        $statusVal = $taskItem['status'] ?? 'معلقة';
                                        $isCompleted = $statusVal === 'منجزة';
                                        $taskDeleteUrl = isset($taskItem['id']) && \Illuminate\Support\Facades\Route::has('tasks.destroy')
                                            ? route('tasks.destroy', $taskItem['id'])
                                            : '';
                                        $taskUpdateUrl = isset($taskItem['id']) && \Illuminate\Support\Facades\Route::has('tasks.update')
                                            ? route('tasks.update', $taskItem['id'])
                                            : '';
                                    @endphp
                                    <tr class="hover:bg-[#172440]/50 transition task-row"
                                        data-id="{{ $taskId }}"
                                        data-title="{{ $taskItem['title'] ?? '' }}"
                                        data-country="{{ $taskItem['country'] ?? '' }}"
                                        data-category="{{ $taskItem['category'] ?? '' }}"
                                        data-day="{{ $taskItem['day'] ?? '' }}"
                                        data-status="{{ $statusVal }}"
                                        data-delete-url="{{ $taskDeleteUrl }}"
                                        data-update-url="{{ $taskUpdateUrl }}">
                                        <td class="py-3 px-2.5 text-right w-36 min-w-[144px]">
                                            <div class="flex items-center justify-start gap-2">
                                                <input type="checkbox" class="tcmg-checkbox task-row-checkbox" value="{{ $taskId }}">
                                                <span class="col-title">{{ $taskItem['title'] ?? '' }}</span>
                                            </div>
                                        </td>
                                        <td class="py-3 px-2.5 text-center w-24 min-w-[96px] col-country">{{ $taskItem['country'] ?? '' }}</td>
                                        <td class="py-3 px-2.5 text-center font-mono text-[11px] w-28 min-w-[112px] col-category">
                                            {{ $taskItem['category'] ?? '' }}</td>
                                        <td class="py-3 px-2.5 text-center font-mono text-[11px] w-24 min-w-[96px] col-day">
                                            {{ $taskItem['day'] ?? '' }}</td>
                                        <td class="py-3 px-2.5 text-center w-32 min-w-[128px] col-status">
                                            <span
                                                class="status-badge inline-flex items-center justify-center min-w-[78px] px-4 py-1 rounded-[4px] font-semibold text-[11px] {{ $isCompleted ? 'bg-white text-[#0b1221]' : 'bg-[#172440] text-slate-200 border border-[#283b61]' }}">
                                                {{ $statusVal }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-1 w-full"></td>
                                        <td class="py-3 px-1.5 text-center w-12 min-w-[48px]">
                                            <button type="button" title="تعديل"
                                                class="edit-single-task-btn inline-flex items-center justify-center p-1 text-slate-300 hover:text-white transition">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </button>
                                        </td>
                                        <td class="py-3 px-1.5 text-center w-12 min-w-[48px]">
                                            <button type="button" title="حذف"
                                                class="delete-single-task-btn inline-flex items-center justify-center p-1 text-slate-300 hover:text-red-400 transition">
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
                        <div id="tasksPagination" class="flex items-center gap-1.5"></div>
                        <div dir="rtl"><span id="tasksResultsCount">{{ $tasksTotal }}</span> من النتائج</div>
                    </div>
                </div>
            </section>

            <!-- Modal Overlay: إضافة / تعديل مهمة/عمل (مطابقة لحقول الجدول فقط) -->
            <div id="add-task-modal" dir="rtl"
                class="hidden fixed inset-0 z-50 bg-[#050914]/80 overflow-y-auto p-4 sm:p-6 flex items-start justify-center">
                <div class="w-full max-w-4xl my-6 bg-[#121d33] rounded-xl border border-[#283b61] shadow-2xl overflow-hidden">
                    <div class="px-7 py-5 border-b border-[#1e2d4a]/80 flex items-center justify-between gap-4">
                        <h2 id="taskModalTitle" class="text-xl font-bold text-white text-right">إضافة مهمة/عمل</h2>
                        <button type="button" id="closeAddTaskBtn" title="إغلاق"
                            class="w-8 h-8 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-300 hover:text-white flex items-center justify-center text-sm transition">
                            ✕
                        </button>
                    </div>

                    <form id="taskForm" action="{{ route('tasks.store') }}" method="POST" class="p-7 space-y-6">
                        @csrf
                        <input type="hidden" name="_method" id="taskFormMethod" value="POST">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-6">
                            <!-- المهمة/العمل -->
                            <div>
                                <label class="block text-xs font-semibold text-white mb-2 text-right">المهمة/العمل</label>
                                <input type="text" name="title" id="taskTitleInput" placeholder="المهمة/العمل" required
                                    class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                            </div>

                            <!-- البلد -->
                            <div>
                                <label class="block text-xs font-semibold text-white mb-2 text-right">البلد</label>
                                <select name="country" id="taskCountryInput" required
                                    class="w-full h-11 bg-white text-slate-900 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                    <option value="">البلد</option>
                                    @foreach ($countriesList as $countryOption)
                                        <option value="{{ $countryOption }}">{{ $countryOption }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- الفئة -->
                            <div>
                                <label class="block text-xs font-semibold text-white mb-2 text-right">الفئة</label>
                                <select name="category" id="taskCategoryInput" required
                                    class="w-full h-11 bg-white text-slate-900 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                    <option value="">الفئة</option>
                                    @foreach ($categoriesOptions as $catOption)
                                        <option value="{{ $catOption }}">{{ $catOption }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- اليوم -->
                            <div>
                                <label class="block text-xs font-semibold text-white mb-2 text-right">اليوم</label>
                                <input type="text" name="day" id="taskDayInput" placeholder="اليوم"
                                    class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                            </div>

                            <!-- الحالة -->
                            <div class="md:col-span-2">
                                <label class="block text-xs font-semibold text-white mb-2 text-right">الحالة</label>
                                <select name="status" id="taskStatusInput" required
                                    class="w-full h-11 bg-white text-slate-900 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                    <option value="">الحالة</option>
                                    @foreach ($statusOptions as $stOption)
                                        <option value="{{ $stOption }}">{{ $stOption }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Save Button -->
                        <div dir="ltr" class="flex justify-start pt-2">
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
            let activeEditTaskRow = null;

            // 1. Completed Tasks Donut Chart (67.8%)
            const completedRateNumber = Number(@json($completedRateVal));
            const donutCanvas = document.getElementById('completedTasksDonutChart');
            if (donutCanvas) {
                new Chart(donutCanvas, {
                    type: 'doughnut',
                    data: {
                        labels: ['منجزة', 'معلقة'],
                        datasets: [{
                            data: [completedRateNumber, Math.max(0, 100 - completedRateNumber)],
                            backgroundColor: ['#9a6b2f', '#ffffff'],
                            borderColor: '#121d33',
                            borderWidth: 1.5,
                            hoverOffset: 0,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '76%',
                        rotation: -90,
                        plugins: {
                            legend: { display: false },
                            tooltip: { enabled: true },
                        },
                    },
                });
            }

            // 2. Tasks Line Chart (منجزة / معلقة)
            const tasksLineData = @json($tasksLine);
            const tasksLineCanvas = document.getElementById('tasksOverviewLineChart');
            if (tasksLineCanvas) {
                new Chart(tasksLineCanvas, {
                    type: 'line',
                    data: {
                        labels: tasksLineData.labels,
                        datasets: [
                            {
                                label: 'منجزة',
                                data: tasksLineData.completed,
                                borderColor: '#9a6b2f',
                                backgroundColor: '#9a6b2f',
                                borderWidth: 1.5,
                                pointRadius: 2.5,
                                pointHoverRadius: 4,
                                tension: 0,
                            },
                            {
                                label: 'معلقة',
                                data: tasksLineData.pending,
                                borderColor: '#ffffff',
                                backgroundColor: '#ffffff',
                                borderWidth: 1.5,
                                pointRadius: 2.5,
                                pointHoverRadius: 4,
                                tension: 0,
                            },
                        ],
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

            // 3. Total Works Area Chart (إجمالي الأعمال)
            const totalWorksData = @json($totalWorks);
            const totalWorksCanvas = document.getElementById('totalWorksAreaChart');
            if (totalWorksCanvas) {
                new Chart(totalWorksCanvas, {
                    type: 'line',
                    data: {
                        labels: totalWorksData.labels,
                        datasets: [{
                            label: 'إجمالي الأعمال',
                            data: totalWorksData.values,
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
                        plugins: {
                            legend: { display: false },
                        },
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

            // Modal Overlay: إضافة / تعديل مهمة/عمل
            const addTaskModal = document.getElementById('add-task-modal');
            const taskForm = document.getElementById('taskForm');
            const openAddTaskBtn = document.getElementById('openAddTaskBtn');
            const editSelectedTaskBtn = document.getElementById('editSelectedTaskBtn');
            const closeAddTaskBtn = document.getElementById('closeAddTaskBtn');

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

            function openAddTaskModal() {
                if (!addTaskModal || !taskForm) return;
                activeEditTaskRow = null;
                document.getElementById('taskModalTitle').textContent = 'إضافة مهمة/عمل';
                taskForm.action = "{{ route('tasks.store') }}";
                document.getElementById('taskFormMethod').value = 'POST';

                const titleInput = document.getElementById('taskTitleInput');
                titleInput.value = '';
                titleInput.required = true;

                const countrySelect = document.getElementById('taskCountryInput');
                countrySelect.value = '';
                countrySelect.required = true;

                const categorySelect = document.getElementById('taskCategoryInput');
                categorySelect.value = '';
                categorySelect.required = true;

                document.getElementById('taskDayInput').value = '';

                const statusSelect = document.getElementById('taskStatusInput');
                statusSelect.value = '';
                statusSelect.required = true;

                addTaskModal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }

            function openEditTaskModal(row) {
                if (!row || !addTaskModal || !taskForm) return;
                activeEditTaskRow = row;
                document.getElementById('taskModalTitle').textContent = 'تعديل مهمة/عمل';

                const updateUrl = row.getAttribute('data-update-url') || '';
                if (updateUrl) {
                    taskForm.action = updateUrl;
                }
                document.getElementById('taskFormMethod').value = 'PUT';

                const val = (attr, cls) => row.getAttribute('data-' + attr) ?? row.querySelector('.col-' + cls)?.textContent.trim() ?? '';

                const titleVal = val('title', 'title');
                const countryVal = val('country', 'country');
                const categoryVal = val('category', 'category');
                const dayVal = val('day', 'day');
                const statusVal = row.getAttribute('data-status') ?? row.querySelector('.status-badge')?.textContent.trim() ?? '';

                const titleInput = document.getElementById('taskTitleInput');
                titleInput.value = titleVal;
                titleInput.required = titleVal !== '';

                syncOptionalSelect(document.getElementById('taskCountryInput'), countryVal);
                syncOptionalSelect(document.getElementById('taskCategoryInput'), categoryVal === 'N/A' ? '' : categoryVal);
                document.getElementById('taskDayInput').value = dayVal === 'N/A' ? '' : dayVal;
                syncOptionalSelect(document.getElementById('taskStatusInput'), statusVal);

                addTaskModal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }

            function closeAddTaskModal() {
                if (!addTaskModal) return;
                addTaskModal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }

            if (openAddTaskBtn) {
                openAddTaskBtn.addEventListener('click', openAddTaskModal);
            }

            if (editSelectedTaskBtn) {
                editSelectedTaskBtn.addEventListener('click', function () {
                    const checked = document.querySelector('#tasks-table .task-row-checkbox:checked');
                    const targetRow = checked ? checked.closest('tr') : document.querySelector('#tasks-table tbody tr');
                    openEditTaskModal(targetRow);
                });
            }

            document.querySelectorAll('.edit-single-task-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    openEditTaskModal(btn.closest('tr'));
                });
            });

            if (closeAddTaskBtn) {
                closeAddTaskBtn.addEventListener('click', closeAddTaskModal);
            }

            if (addTaskModal) {
                addTaskModal.addEventListener('click', function (e) {
                    if (e.target === addTaskModal) {
                        closeAddTaskModal();
                    }
                });
            }

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && addTaskModal && !addTaskModal.classList.contains('hidden')) {
                    closeAddTaskModal();
                }
            });

            // Paginated Table + Dynamic 10-Row Scroll Rule on Tasks Table
            const table = document.getElementById('tasks-table');
            const wrapper = document.getElementById('tasks-table-wrapper');
            const searchInput = document.getElementById('tasksSearchInput');
            const entriesSelect = document.getElementById('tasksEntriesSelect');
            const paginationEl = document.getElementById('tasksPagination');
            const resultsCountEl = document.getElementById('tasksResultsCount');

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

                const selectAllTasks = document.getElementById('selectAllTasks');
                if (selectAllTasks) {
                    selectAllTasks.addEventListener('change', function () {
                        table.querySelectorAll('.task-row-checkbox').forEach(function (cb) {
                            if (cb.closest('tr').style.display !== 'none') {
                                cb.checked = selectAllTasks.checked;
                            }
                        });
                    });
                }

                async function deleteTaskRow(row) {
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
                            console.error('Delete task error:', err);
                        }
                    }
                    row.remove();
                    updateTable();
                }

                document.querySelectorAll('.delete-single-task-btn').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        deleteTaskRow(btn.closest('tr'));
                    });
                });

                document.getElementById('deleteSelectedTasksBtn')?.addEventListener('click', async function () {
                    const checkedRows = Array.from(table.querySelectorAll('.task-row-checkbox:checked')).map(cb => cb.closest('tr'));
                    for (const row of checkedRows) {
                        await deleteTaskRow(row);
                    }
                });

                taskForm?.addEventListener('submit', async function (e) {
                    if (!activeEditTaskRow) return;
                    e.preventDefault();

                    const updated = {
                        title: document.getElementById('taskTitleInput').value.trim(),
                        country: document.getElementById('taskCountryInput').value,
                        category: document.getElementById('taskCategoryInput').value,
                        day: document.getElementById('taskDayInput').value.trim(),
                        status: document.getElementById('taskStatusInput').value,
                    };

                    activeEditTaskRow.setAttribute('data-title', updated.title);
                    activeEditTaskRow.setAttribute('data-country', updated.country);
                    activeEditTaskRow.setAttribute('data-category', updated.category);
                    activeEditTaskRow.setAttribute('data-day', updated.day);
                    activeEditTaskRow.setAttribute('data-status', updated.status);

                    if (activeEditTaskRow.querySelector('.col-title')) activeEditTaskRow.querySelector('.col-title').textContent = updated.title;
                    if (activeEditTaskRow.querySelector('.col-country')) activeEditTaskRow.querySelector('.col-country').textContent = updated.country;
                    if (activeEditTaskRow.querySelector('.col-category')) activeEditTaskRow.querySelector('.col-category').textContent = updated.category || 'N/A';
                    if (activeEditTaskRow.querySelector('.col-day')) activeEditTaskRow.querySelector('.col-day').textContent = updated.day || 'N/A';

                    const badge = activeEditTaskRow.querySelector('.status-badge');
                    if (badge) {
                        badge.textContent = updated.status;
                        const isCompleted = updated.status === 'منجزة';
                        badge.className = 'status-badge inline-flex items-center justify-center min-w-[78px] px-4 py-1 rounded-[4px] font-semibold text-[11px] ' +
                            (isCompleted ? 'bg-white text-[#0b1221]' : 'bg-[#172440] text-slate-200 border border-[#283b61]');
                    }

                    updateTable();

                    const targetUrl = activeEditTaskRow.getAttribute('data-update-url') || this.getAttribute('action');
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
                            console.error('Update task error:', err);
                        }
                    }

                    closeAddTaskModal();
                });

                updateTable();
            }

            const pdfBtn = document.getElementById('downloadTasksPdfBtn');
            if (pdfBtn) {
                pdfBtn.addEventListener('click', function () {
                    window.print();
                });
            }
        });
    </script>
@endpush