@extends('layouts.dashboard')

@section('title', 'القضايا - TCMG')

@section('content')
    @php
        $casesLine = $casesLineChart ?? [
            'labels' => ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
            'active' => [610, 340, 85, 860, 440, 265, 765, 780, 560, 505],
            'closed' => [610, 85, 360, 105, 710, 540, 1010, 935, 480, 610],
        ];

        $successRateVal = $successRate ?? 76.2;

        $categoriesPie = $caseCategoriesChart ?? [
            'labels' => ['أحوال شخصية', 'قضايا عقارية', 'قضايا إدارية', 'قضايا جنائية'],
            'values' => [900, 365, 298, 183],
            'colors' => ['#9a6b2f', '#ffffff', '#0b1221', '#8b2635'],
        ];

        $intakeTrend = $caseIntakeChart ?? [
            'labels' => ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
            'values' => [12, 24, 58, 145, 330, 625, 860, 935, 955, 965],
            'highlightIndex' => 5,
            'highlightMonth' => 'مايو',
            'highlightLabel' => '625 قضية',
        ];

        $casesList = $cases ?? [];
        $casesTotal = $casesTotal ?? count($casesList);
        $categoriesOptions = $caseCategoryOptions ?? ['أحوال شخصية', 'قضايا عقارية', 'قضايا إدارية', 'قضايا جنائية'];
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

            <!-- Row 1: Cases Line Chart (8 cols Left) + Successful Cases Donut Card (4 cols Right) -->
            <div dir="ltr" class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                <!-- Cases Line Chart Card -->
                <div
                    class="lg:col-span-8 bg-[#121d33] rounded-xl p-5 border border-[#1e2d4a]/50 flex flex-col justify-between min-w-0">
                    <div class="flex items-start justify-between gap-4 mb-3">
                        <!-- Legend (dot on left, aligned from dot) -->
                        <div dir="ltr" class="space-y-1.5 text-xs text-slate-200 pt-1">
                            <div dir="ltr" class="flex items-center justify-start gap-2">
                                <span class="w-3 h-3 rounded-full bg-[#9a6b2f] inline-block shrink-0"></span>
                                <span dir="rtl" class="text-right">نشطة</span>
                            </div>
                            <div dir="ltr" class="flex items-center justify-start gap-2">
                                <span class="w-3 h-3 rounded-full bg-white inline-block shrink-0"></span>
                                <span dir="rtl" class="text-right">مغلقة</span>
                            </div>
                        </div>

                        <!-- Title & Date Range -->
                        <div dir="rtl" class="text-right">
                            <h2 class="text-lg font-bold text-white leading-snug">القضايا</h2>
                            <p class="text-xs text-slate-300 mt-0.5">من ١ مارس إلى ١١ مارس</p>
                        </div>
                    </div>

                    <div class="relative h-56 w-full">
                        <canvas id="casesOverviewLineChart"></canvas>
                    </div>
                </div>

                <!-- Successful Cases Donut Card -->
                <div
                    class="lg:col-span-4 bg-[#121d33] rounded-xl p-5 border border-[#1e2d4a]/50 flex items-center justify-center min-h-[275px] min-w-0">
                    <div class="relative w-44 h-44 flex items-center justify-center">
                        <canvas id="successfulCasesDonutChart"></canvas>
                        <div dir="rtl"
                            class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center text-center px-4">
                            <span class="text-xs font-semibold text-white leading-snug">نسبة القضايا</span>
                            <span class="text-xs font-semibold text-white leading-snug">الناجحة</span>
                            <span class="text-lg font-extrabold text-white mt-1 tracking-tight">{{ $successRateVal }}%</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Row 2: Case Categories Pie Chart (4 cols Left) + Case Intake Trend Chart (8 cols Right) -->
            <div dir="ltr" class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                <!-- Case Categories Pie Card -->
                <div
                    class="lg:col-span-4 bg-[#121d33] rounded-xl p-5 border border-[#1e2d4a]/50 flex flex-col justify-between overflow-visible min-w-0">
                    <div class="flex items-start justify-between gap-2 mb-2">
                        <!-- Legend (dot on left, aligned from dot) -->
                        <div dir="ltr" class="space-y-1 text-[11px] text-slate-200 shrink-0">
                            @foreach ($categoriesPie['labels'] as $idx => $catLabel)
                                <div dir="ltr" class="flex items-center justify-start gap-2">
                                    <span
                                        class="w-3 h-3 rounded-full inline-block shrink-0 {{ ($categoriesPie['colors'][$idx] ?? '') === '#0b1221' ? 'border border-slate-600' : '' }}"
                                        style="background-color: {{ $categoriesPie['colors'][$idx] ?? '#9a6b2f' }}"></span>
                                    <span dir="rtl" class="text-right">{{ $catLabel }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div dir="rtl" class="text-right z-10">
                            <h2 class="text-lg font-bold text-white leading-snug">فئات القضايا</h2>
                            <p class="text-xs text-slate-300 mt-0.5">من ١ مارس إلى ١١ مارس</p>
                        </div>
                    </div>

                    <div class="relative h-52 w-full flex items-center justify-center overflow-visible">
                        <canvas id="casesCategoriesPieChart" class="block w-full h-full"></canvas>
                    </div>
                </div>

                <!-- Case Intake Trend Area Line Chart Card -->
                <div
                    class="lg:col-span-8 bg-[#121d33] rounded-xl p-5 border border-[#1e2d4a]/50 flex flex-col justify-between min-w-0">
                    <div class="flex items-start justify-end mb-3">
                        <div dir="rtl" class="text-right">
                            <h2 class="text-lg font-bold text-white leading-snug">نسبة استقبال القضايا</h2>
                            <p class="text-xs text-slate-300 mt-0.5">من ١ مارس إلى ١١ مارس</p>
                        </div>
                    </div>

                    <div class="relative h-52 w-full">
                        <canvas id="caseIntakeTrendChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Row 3: قائمة القضايا -->
            <section class="bg-[#121d33] rounded-xl border border-[#1e2d4a]/50 overflow-hidden w-full max-w-full min-w-0">
                <!-- Header: طباعة + تحميل pdf on Left | القضايا on Right -->
                <div dir="ltr" class="px-5 py-4 border-b border-[#1e2d4a]/60 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-2.5 shrink-0">
                        <button type="button" onclick="window.print()"
                            class="h-8 px-4 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-200 hover:text-white text-xs font-medium transition">
                            طباعة
                        </button>
                        <button type="button" id="downloadCasesPdfBtn"
                            class="h-8 px-4 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-200 hover:text-white text-xs font-medium transition">
                            تحميل pdf
                        </button>
                    </div>

                    <h2 dir="rtl" class="text-lg font-bold text-white text-right">القضايا</h2>
                </div>

                <div class="p-5 space-y-4 min-w-0">
                    <!-- Toolbar: Left (Entries + Search) | Right (+ Add, Edit, Delete) -->
                    <div dir="ltr" class="flex flex-wrap items-center justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <div class="relative">
                                <select id="casesEntriesSelect" dir="rtl" aria-label="المدخلات"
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

                            <div class="relative w-56 sm:w-64">
                                <input type="text" id="casesSearchInput" placeholder="Search..." dir="ltr"
                                    class="w-full h-9 bg-[#172440] border border-[#283b61] text-white placeholder:text-slate-400 text-xs rounded-md pl-8 pr-3 focus:outline-none focus:border-[#9a6b2f]">
                                <svg class="w-3.5 h-3.5 text-slate-400 pointer-events-none absolute left-2.5 top-1/2 -translate-y-1/2"
                                    fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <button type="button" id="toggleAddCaseBtn" title="إضافة قضية"
                                class="w-9 h-9 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-200 hover:text-white flex items-center justify-center transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                </svg>
                            </button>

                            <button type="button" id="editSelectedCaseBtn" title="تعديل"
                                class="w-9 h-9 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-200 hover:text-white flex items-center justify-center transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </button>

                            <button type="button" id="deleteSelectedCasesBtn" title="حذف المحدد"
                                class="w-9 h-9 rounded-md bg-[#172440] hover:bg-[#8b2635]/40 border border-[#283b61] text-slate-200 hover:text-white flex items-center justify-center transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Cases Table -->
                    <div id="cases-table-wrapper" dir="rtl"
                        class="w-full overflow-x-auto no-scrollbar border border-[#1e2d4a]/50 rounded-lg">
                        <table id="cases-table" class="w-full text-xs border-collapse whitespace-nowrap">
                            <thead class="sticky top-0 z-10 bg-[#121d33]">
                                <tr class="border-b border-[#283b61] text-slate-200 font-semibold">
                                    <th class="py-3 px-2.5 text-right w-24 min-w-[96px]">
                                        <div class="flex items-center justify-start gap-1.5">
                                            <input type="checkbox" class="tcmg-checkbox" id="selectAllCases">
                                            <span>الرقم</span>
                                        </div>
                                    </th>
                                    <th class="py-3 px-2.5 text-center w-32 min-w-[128px]">القضية</th>
                                    <th class="py-3 px-2.5 text-center w-28 min-w-[112px]">الفئة</th>
                                    <th class="py-3 px-2.5 text-center w-24 min-w-[96px]">إضافة جلسة</th>
                                    <th class="py-3 px-2.5 text-center w-28 min-w-[112px]">المحامي</th>
                                    <th class="py-3 px-2.5 text-center w-28 min-w-[112px]">العميل</th>
                                    <th class="py-3 px-2.5 text-center w-24 min-w-[96px]">السعر</th>
                                    <th class="py-3 px-2.5 text-center w-36 min-w-[144px]">تاريخ الجلسة الأولى</th>
                                    <th class="py-3 px-2.5 text-center w-24 min-w-[96px]">الحالة</th>
                                    <th class="py-3 px-2.5 text-center w-28 min-w-[112px]">آخر جلسة</th>
                                    <th class="py-3 px-2.5 text-center w-28 min-w-[112px]">الجلسة القادمة</th>
                                    <th class="py-3 px-2.5 text-center w-36 min-w-[144px]">آخر إجراء تم في القضية</th>
                                    <th class="py-3 px-2.5 text-center w-28 min-w-[112px]">حكم القضية</th>
                                    <th class="py-3 px-2.5 text-center w-24 min-w-[96px]">المصروفات</th>
                                    <th class="py-3 px-2.5 text-center w-20 min-w-[80px]">المهام</th>
                                    <th class="py-3 px-2.5 text-center w-24 min-w-[96px]">التقرير</th>
                                    <th class="py-3 px-1.5 text-center w-12 min-w-[48px]">تعديل</th>
                                    <th class="py-3 px-1.5 text-center w-12 min-w-[48px]">حذف</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#1e2d4a]/60 text-slate-200 font-semibold">
                                @foreach ($casesList as $caseItem)
                                    @php
                                        $caseId = $caseItem['id'] ?? $loop->index;
                                        $caseDeleteUrl = isset($caseItem['id']) && \Illuminate\Support\Facades\Route::has('cases.destroy')
                                            ? route('cases.destroy', $caseItem['id'])
                                            : '';
                                        $caseUpdateUrl = isset($caseItem['id']) && \Illuminate\Support\Facades\Route::has('cases.update')
                                            ? route('cases.update', $caseItem['id'])
                                            : '';
                                    @endphp
                                    <tr class="hover:bg-[#172440]/50 transition"
                                        data-id="{{ $caseId }}"
                                        data-title="{{ $caseItem['title'] ?? '' }}"
                                        data-category="{{ $caseItem['category'] ?? '' }}"
                                        data-lawyer="{{ $caseItem['lawyer'] ?? '' }}"
                                        data-client="{{ $caseItem['client'] ?? '' }}"
                                        data-price="{{ $caseItem['price'] ?? '' }}"
                                        data-first-session="{{ $caseItem['first_session'] ?? '' }}"
                                        data-status="{{ $caseItem['status'] ?? '' }}"
                                        data-last-session="{{ $caseItem['last_session'] ?? '' }}"
                                        data-next-session="{{ $caseItem['next_session'] ?? '' }}"
                                        data-last-action="{{ $caseItem['last_action'] ?? '' }}"
                                        data-judgment-status="{{ $caseItem['judgment_status'] ?? '' }}"
                                        data-expenses="{{ $caseItem['expenses'] ?? '' }}"
                                        data-tasks-label="{{ $caseItem['tasks_label'] ?? '' }}"
                                        data-report-status="{{ $caseItem['report_status'] ?? '' }}"
                                        data-delete-url="{{ $caseDeleteUrl }}"
                                        data-update-url="{{ $caseUpdateUrl }}">
                                        <td class="py-3 px-2.5 text-right font-mono text-[11px] w-24 min-w-[96px]">
                                            <div class="flex items-center justify-start gap-1.5">
                                                <input type="checkbox" class="tcmg-checkbox case-row-checkbox" value="{{ $caseId }}">
                                                <span class="col-id">{{ $caseId }}</span>
                                            </div>
                                        </td>
                                        <td class="py-3 px-2.5 text-center w-32 min-w-[128px] col-title">{{ $caseItem['title'] ?? '' }}</td>
                                        <td class="py-3 px-2.5 text-center w-28 min-w-[112px] col-category">{{ $caseItem['category'] ?? '' }}</td>
                                        <td class="py-3 px-2.5 text-center w-24 min-w-[96px]">
                                            <button type="button"
                                                class="inline-flex items-center justify-center gap-1 text-slate-200 hover:text-white text-[11px] transition">
                                                <span>+</span>
                                                <span>إضافة</span>
                                            </button>
                                        </td>
                                        <td class="py-3 px-2.5 text-center w-28 min-w-[112px] col-lawyer">{{ $caseItem['lawyer'] ?? '' }}</td>
                                        <td class="py-3 px-2.5 text-center w-28 min-w-[112px] col-client">{{ $caseItem['client'] ?? '' }}</td>
                                        <td class="py-3 px-2.5 text-center font-mono text-[11px] w-24 min-w-[96px] col-price">
                                            {{ $caseItem['price'] ?? '' }}
                                        </td>
                                        <td class="py-3 px-2.5 text-center font-mono text-[11px] w-36 min-w-[144px] col-first-session">
                                            {{ $caseItem['first_session'] ?? '' }}
                                        </td>
                                        <td class="py-3 px-2.5 text-center w-24 min-w-[96px] col-status">{{ $caseItem['status'] ?? '' }}</td>
                                        <td class="py-3 px-2.5 text-center w-28 min-w-[112px] col-last-session">{{ $caseItem['last_session'] ?? '' }}</td>
                                        <td class="py-3 px-2.5 text-center w-28 min-w-[112px] col-next-session">{{ $caseItem['next_session'] ?? '' }}</td>
                                        <td class="py-3 px-2.5 text-center w-36 min-w-[144px] col-last-action">{{ $caseItem['last_action'] ?? '' }}</td>
                                        <td class="py-3 px-2.5 text-center font-mono text-[11px] w-28 min-w-[112px] col-judgment-status">
                                            {{ $caseItem['judgment_status'] ?? 'N/A' }}
                                        </td>
                                        <td class="py-3 px-2.5 text-center font-mono text-[11px] w-24 min-w-[96px] col-expenses">
                                            {{ $caseItem['expenses'] ?? '0' }}
                                        </td>
                                        <td class="py-3 px-2.5 text-center w-20 min-w-[80px] col-tasks-label">
                                            <button type="button"
                                                class="inline-flex items-center justify-center gap-1 text-slate-200 hover:text-white text-[11px] transition">
                                                <span class="tasks-text">{{ $caseItem['tasks_label'] ?? 'عرض' }}</span>
                                                <span>&rsaquo;</span>
                                            </button>
                                        </td>
                                        <td class="py-3 px-2.5 text-center w-24 min-w-[96px] col-report-status">
                                            {{ $caseItem['report_status'] ?? 'لا يوجد' }}
                                        </td>
                                        <td class="py-3 px-1.5 text-center w-12 min-w-[48px]">
                                            <button type="button" title="تعديل"
                                                class="edit-single-case-btn inline-flex items-center justify-center p-1 text-slate-300 hover:text-white transition">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </button>
                                        </td>
                                        <td class="py-3 px-1.5 text-center w-12 min-w-[48px]">
                                            <button type="button" title="حذف"
                                                class="delete-single-case-btn inline-flex items-center justify-center p-1 text-slate-300 hover:text-red-400 transition">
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
                        <div id="casesPagination" class="flex items-center gap-1.5"></div>
                        <div dir="rtl"><span id="casesResultsCount">{{ $casesTotal }}</span> من النتائج</div>
                    </div>
                </div>
            </section>

            <!-- Modal Overlay: إضافة / تعديل قضية (مطابقة لحقول الجدول فقط) -->
            <div id="add-case-modal" dir="rtl"
                class="hidden fixed inset-0 z-50 bg-[#050914]/80 overflow-y-auto p-4 sm:p-6 flex items-start justify-center">
                <div class="w-full max-w-4xl my-4 bg-[#121d33] rounded-xl border border-[#283b61] shadow-2xl overflow-hidden">
                    <div class="px-7 py-5 border-b border-[#1e2d4a]/80 flex items-center justify-between gap-4">
                        <h2 id="caseModalTitle" class="text-xl font-bold text-white text-right">إضافة قضية</h2>
                        <button type="button" id="closeAddCaseBtn" title="إغلاق"
                            class="w-8 h-8 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-300 hover:text-white flex items-center justify-center text-sm transition">
                            ✕
                        </button>
                    </div>

                    <form id="caseForm" action="{{ route('cases.store') }}" method="POST" class="p-7 space-y-6">
                        @csrf
                        <input type="hidden" name="_method" id="caseFormMethod" value="POST">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-5">
                            <!-- الرقم -->
                            <div>
                                <label class="block text-xs font-semibold text-white mb-2 text-right">الرقم</label>
                                <input type="text" name="id" id="caseIdInput" placeholder="الرقم"
                                    class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                            </div>

                            <!-- القضية -->
                            <div>
                                <label class="block text-xs font-semibold text-white mb-2 text-right">القضية</label>
                                <input type="text" name="title" id="caseTitleInput" required placeholder="القضية"
                                    class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                            </div>

                            <!-- الفئة -->
                            <div>
                                <label class="block text-xs font-semibold text-white mb-2 text-right">الفئة</label>
                                <select name="category" id="caseCategoryInput" required
                                    class="w-full h-11 bg-white text-slate-900 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                    <option value="">الفئة</option>
                                    @foreach ($categoriesOptions as $catOption)
                                        <option value="{{ $catOption }}">{{ $catOption }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- المحامي -->
                            <div>
                                <label class="block text-xs font-semibold text-white mb-2 text-right">المحامي</label>
                                <input type="text" name="lawyer" id="caseLawyerInput" placeholder="المحامي"
                                    class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                            </div>

                            <!-- العميل -->
                            <div>
                                <label class="block text-xs font-semibold text-white mb-2 text-right">العميل</label>
                                <input type="text" name="client" id="caseClientInput" placeholder="العميل"
                                    class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                            </div>

                            <!-- السعر -->
                            <div>
                                <label class="block text-xs font-semibold text-white mb-2 text-right">السعر</label>
                                <input type="text" name="price" id="casePriceInput" placeholder="السعر"
                                    class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                            </div>

                            <!-- تاريخ الجلسة الأولى -->
                            <div>
                                <label class="block text-xs font-semibold text-white mb-2 text-right">تاريخ الجلسة الأولى</label>
                                <input type="text" name="first_session" id="caseFirstSessionInput" placeholder="تاريخ الجلسة الأولى"
                                    class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                            </div>

                            <!-- الحالة -->
                            <div>
                                <label class="block text-xs font-semibold text-white mb-2 text-right">الحالة</label>
                                <input type="text" name="status" id="caseStatusInput" placeholder="الحالة"
                                    class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                            </div>

                            <!-- آخر جلسة -->
                            <div>
                                <label class="block text-xs font-semibold text-white mb-2 text-right">آخر جلسة</label>
                                <input type="text" name="last_session" id="caseLastSessionInput" placeholder="آخر جلسة"
                                    class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                            </div>

                            <!-- الجلسة القادمة -->
                            <div>
                                <label class="block text-xs font-semibold text-white mb-2 text-right">الجلسة القادمة</label>
                                <input type="text" name="next_session" id="caseNextSessionInput" placeholder="الجلسة القادمة"
                                    class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                            </div>

                            <!-- آخر إجراء تم في القضية -->
                            <div>
                                <label class="block text-xs font-semibold text-white mb-2 text-right">آخر إجراء تم في القضية</label>
                                <input type="text" name="last_action" id="caseLastActionInput" placeholder="آخر إجراء تم في القضية"
                                    class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                            </div>

                            <!-- حكم القضية -->
                            <div>
                                <label class="block text-xs font-semibold text-white mb-2 text-right">حكم القضية</label>
                                <input type="text" name="judgment_status" id="caseJudgmentStatusInput" placeholder="حكم القضية"
                                    class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                            </div>

                            <!-- المصروفات -->
                            <div>
                                <label class="block text-xs font-semibold text-white mb-2 text-right">المصروفات</label>
                                <input type="text" name="expenses" id="caseExpensesInput" placeholder="المصروفات"
                                    class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                            </div>

                            <!-- المهام -->
                            <div>
                                <label class="block text-xs font-semibold text-white mb-2 text-right">المهام</label>
                                <input type="text" name="tasks_label" id="caseTasksLabelInput" placeholder="المهام"
                                    class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                            </div>

                            <!-- التقرير -->
                            <div class="md:col-span-2">
                                <label class="block text-xs font-semibold text-white mb-2 text-right">التقرير</label>
                                <input type="text" name="report_status" id="caseReportStatusInput" placeholder="التقرير"
                                    class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                            </div>
                        </div>

                        <!-- Save Button -->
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
            let activeEditCaseRow = null;
            let refreshCasesTable = null;

            // 1. Cases Line Chart (نشطة / مغلقة)
            const casesLineData = @json($casesLine);
            const casesLineCanvas = document.getElementById('casesOverviewLineChart');
            if (casesLineCanvas) {
                new Chart(casesLineCanvas, {
                    type: 'line',
                    data: {
                        labels: casesLineData.labels,
                        datasets: [
                            {
                                label: 'نشطة',
                                data: casesLineData.active,
                                borderColor: '#9a6b2f',
                                backgroundColor: '#9a6b2f',
                                borderWidth: 1.5,
                                pointRadius: 2.5,
                                pointHoverRadius: 4,
                                tension: 0,
                            },
                            {
                                label: 'مغلقة',
                                data: casesLineData.closed,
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

            // 2. Successful Cases Donut Chart (76.2%)
            const successRateNumber = Number(@json($successRateVal));
            const donutCanvas = document.getElementById('successfulCasesDonutChart');
            if (donutCanvas) {
                new Chart(donutCanvas, {
                    type: 'doughnut',
                    data: {
                        labels: ['ناجحة', 'أخرى'],
                        datasets: [{
                            data: [successRateNumber, Math.max(0, 100 - successRateNumber)],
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

            // 3. Case Categories Pie Chart with Leader Lines & Numbers
            const catData = @json($categoriesPie);
            const catCanvas = document.getElementById('casesCategoriesPieChart');
            if (catCanvas) {
                const catCalloutPlugin = {
                    id: 'casesCategoriesCalloutLinesAndLabels',
                    afterDraw(chart) {
                        const { ctx, chartArea, width, height } = chart;
                        const meta = chart.getDatasetMeta(0);
                        if (!meta || !meta.data || !chartArea) return;

                        ctx.save();
                        ctx.font = '600 9.5px Cairo, sans-serif';
                        ctx.fillStyle = '#ffffff';
                        ctx.textBaseline = 'middle';

                        const placedLabels = [];

                        meta.data.forEach((arc, index) => {
                            const value = chart.data.datasets[0].data[index];
                            const midAngle = (arc.startAngle + arc.endAngle) / 2;
                            const cos = Math.cos(midAngle);
                            const sin = Math.sin(midAngle);

                            const gapFromRim = 3;
                            const lineLength = 15;

                            const startX = arc.x + cos * (arc.outerRadius + gapFromRim);
                            const startY = arc.y + sin * (arc.outerRadius + gapFromRim);

                            let endX = arc.x + cos * (arc.outerRadius + gapFromRim + lineLength);
                            let endY = arc.y + sin * (arc.outerRadius + gapFromRim + lineLength);

                            if (sin > 0.65) endY += 3;

                            for (const previous of placedLabels) {
                                if (Math.abs(previous.x - endX) < 27 && Math.abs(previous.y - endY) < 12) {
                                    endY += sin >= 0 ? 12 : -12;
                                }
                            }

                            const onRight = cos >= 0;
                            ctx.textAlign = onRight ? 'left' : 'right';

                            let textX = endX + (onRight ? 5 : -5);
                            const textWidth = ctx.measureText(String(value)).width;
                            const edgePadding = 5;

                            if (onRight) {
                                textX = Math.min(textX, width - edgePadding - textWidth);
                            } else {
                                textX = Math.max(textX, edgePadding + textWidth);
                            }

                            endY = Math.max(7, Math.min(height - 7, endY));

                            ctx.beginPath();
                            ctx.moveTo(startX, startY);
                            ctx.lineTo(endX, endY);
                            ctx.strokeStyle = 'rgba(255,255,255,0.85)';
                            ctx.lineWidth = 0.8;
                            ctx.stroke();

                            ctx.fillText(String(value), textX, endY);
                            placedLabels.push({ x: textX, y: endY });
                        });

                        ctx.restore();
                    },
                };

                new Chart(catCanvas, {
                    type: 'pie',
                    data: {
                        labels: catData.labels,
                        datasets: [{
                            data: catData.values,
                            backgroundColor: catData.colors,
                            borderColor: '#ffffff',
                            borderWidth: 1.2,
                            hoverOffset: 0,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        animation: false,
                        layout: {
                            padding: {
                                top: 18,
                                right: 34,
                                bottom: 18,
                                left: 34,
                            },
                        },
                        radius: '100%',
                        plugins: {
                            legend: { display: false },
                            tooltip: { enabled: true },
                        },
                    },
                    plugins: [catCalloutPlugin],
                });
            }

            // 4. Case Intake Trend Area Chart: Show tooltip ONLY when hovering the existing white point
            const intakeData = @json($intakeTrend);
            const intakeCanvas = document.getElementById('caseIntakeTrendChart');
            if (intakeCanvas) {
                const targetIndex = Number.isInteger(intakeData.highlightIndex) ? intakeData.highlightIndex : 5;
                let isHoveringExistingPoint = false;

                const intakeHoverTooltipPlugin = {
                    id: 'intakeHoverCalloutTooltip',
                    afterDraw(chart) {
                        if (!isHoveringExistingPoint) return;

                        const meta = chart.getDatasetMeta(0);
                        const point = meta && meta.data ? meta.data[targetIndex] : null;
                        if (!point) return;

                        const value = chart.data.datasets[0].data[targetIndex];
                        const monthName = intakeData.highlightMonth || 'مايو';
                        const badgeText = intakeData.highlightLabel || `${value} قضية`;
                        const titleText = `عدد القضايا في شهر ${monthName}:`;

                        const { ctx, chartArea } = chart;
                        ctx.save();

                        ctx.font = '600 10px Cairo, sans-serif';
                        const titleWidth = ctx.measureText(titleText).width;
                        ctx.font = '700 10.5px Cairo, sans-serif';
                        const badgeWidth = ctx.measureText(badgeText).width;

                        const boxWidth = Math.max(titleWidth, badgeWidth) + 24;
                        const boxHeight = 46;
                        const pointerHeight = 7;

                        let boxX = point.x - boxWidth / 2;
                        boxX = Math.max(chartArea.left + 4, Math.min(chartArea.right - boxWidth - 4, boxX));

                        let boxY = point.y - boxHeight - pointerHeight - 6;
                        if (boxY < chartArea.top + 2) {
                            boxY = point.y + pointerHeight + 6;
                        }

                        const pointerX = Math.max(boxX + 12, Math.min(boxX + boxWidth - 12, point.x));

                        ctx.beginPath();
                        ctx.roundRect(boxX, boxY, boxWidth, boxHeight, 6);
                        ctx.fillStyle = '#ffffff';
                        ctx.fill();

                        ctx.beginPath();
                        ctx.moveTo(pointerX - 6, boxY + boxHeight);
                        ctx.lineTo(pointerX + 6, boxY + boxHeight);
                        ctx.lineTo(pointerX, boxY + boxHeight + pointerHeight);
                        ctx.closePath();
                        ctx.fillStyle = '#ffffff';
                        ctx.fill();

                        ctx.direction = 'rtl';
                        ctx.textAlign = 'right';
                        ctx.textBaseline = 'middle';

                        ctx.font = '600 10px Cairo, sans-serif';
                        ctx.fillStyle = '#1e293b';
                        ctx.fillText(titleText, boxX + boxWidth - 10, boxY + 15);

                        ctx.font = '700 10.5px Cairo, sans-serif';
                        ctx.fillStyle = '#0f172a';
                        ctx.fillText(badgeText, boxX + boxWidth - 10, boxY + 32);

                        ctx.restore();
                    },
                };

                const intakeChart = new Chart(intakeCanvas, {
                    type: 'line',
                    data: {
                        labels: intakeData.labels,
                        datasets: [{
                            label: 'استقبال القضايا',
                            data: intakeData.values,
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
                            pointRadius: intakeData.values.map((_, i) => (i === targetIndex ? 4 : 0)),
                            pointHoverRadius: intakeData.values.map((_, i) => (i === targetIndex ? 5 : 0)),
                            pointHitRadius: intakeData.values.map((_, i) => (i === targetIndex ? 12 : 0)),
                            pointBackgroundColor: '#ffffff',
                            pointBorderColor: '#9a6b2f',
                            pointBorderWidth: 1.5,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        events: ['mousemove', 'mouseout', 'pointermove', 'pointerout'],
                        interaction: {
                            mode: 'nearest',
                            axis: 'xy',
                            intersect: true,
                        },
                        onHover: function (event, elements) {
                            const overTargetPoint = Array.isArray(elements) && elements.some((el) => el.index === targetIndex);
                            const changed = overTargetPoint !== isHoveringExistingPoint;
                            isHoveringExistingPoint = overTargetPoint;
                            intakeCanvas.style.cursor = overTargetPoint ? 'pointer' : 'default';
                            if (changed) {
                                intakeChart.draw();
                            }
                        },
                        plugins: {
                            legend: { display: false },
                            tooltip: { enabled: false },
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
                    plugins: [intakeHoverTooltipPlugin],
                });

                intakeCanvas.addEventListener('mouseleave', function () {
                    if (isHoveringExistingPoint) {
                        isHoveringExistingPoint = false;
                        intakeCanvas.style.cursor = 'default';
                        intakeChart.draw();
                    }
                });
            }

            // Modal Overlay: إضافة / تعديل قضية
            const addCaseModal = document.getElementById('add-case-modal');
            const caseForm = document.getElementById('caseForm');
            const toggleAddCaseBtn = document.getElementById('toggleAddCaseBtn');
            const editSelectedCaseBtn = document.getElementById('editSelectedCaseBtn');
            const closeAddCaseBtn = document.getElementById('closeAddCaseBtn');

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

            function openAddCaseModal() {
                if (!addCaseModal || !caseForm) return;
                activeEditCaseRow = null;
                document.getElementById('caseModalTitle').textContent = 'إضافة قضية';
                caseForm.action = "{{ route('cases.store') }}";
                document.getElementById('caseFormMethod').value = 'POST';

                document.getElementById('caseIdInput').value = '';
                const titleInput = document.getElementById('caseTitleInput');
                titleInput.value = '';
                titleInput.required = true;

                const catSelect = document.getElementById('caseCategoryInput');
                catSelect.value = '';
                catSelect.required = true;

                document.getElementById('caseLawyerInput').value = '';
                document.getElementById('caseClientInput').value = '';
                document.getElementById('casePriceInput').value = '';
                document.getElementById('caseFirstSessionInput').value = '';
                document.getElementById('caseStatusInput').value = '';
                document.getElementById('caseLastSessionInput').value = '';
                document.getElementById('caseNextSessionInput').value = '';
                document.getElementById('caseLastActionInput').value = '';
                document.getElementById('caseJudgmentStatusInput').value = '';
                document.getElementById('caseExpensesInput').value = '';
                document.getElementById('caseTasksLabelInput').value = '';
                document.getElementById('caseReportStatusInput').value = '';

                addCaseModal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }

            function openEditCaseModal(row) {
                if (!row || !addCaseModal || !caseForm) return;
                activeEditCaseRow = row;
                document.getElementById('caseModalTitle').textContent = 'تعديل قضية';

                const updateUrl = row.getAttribute('data-update-url') || '';
                if (updateUrl) {
                    caseForm.action = updateUrl;
                }
                document.getElementById('caseFormMethod').value = 'PUT';

                const val = (attr, cls) => row.getAttribute('data-' + attr) ?? row.querySelector('.col-' + cls)?.textContent.trim() ?? '';

                const idVal = val('id', 'id');
                const titleVal = val('title', 'title');
                const categoryVal = val('category', 'category');
                const lawyerVal = val('lawyer', 'lawyer');
                const clientVal = val('client', 'client');
                const priceVal = val('price', 'price');
                const firstSessionVal = val('first-session', 'first-session');
                const statusVal = val('status', 'status');
                const lastSessionVal = val('last-session', 'last-session');
                const nextSessionVal = val('next-session', 'next-session');
                const lastActionVal = val('last-action', 'last-action');
                const judgmentStatusVal = val('judgment-status', 'judgment-status');
                const expensesVal = val('expenses', 'expenses');
                const tasksLabelVal = row.getAttribute('data-tasks-label') ?? row.querySelector('.tasks-text')?.textContent.trim() ?? '';
                const reportStatusVal = val('report-status', 'report-status');

                document.getElementById('caseIdInput').value = idVal;

                const titleInput = document.getElementById('caseTitleInput');
                titleInput.value = titleVal;
                titleInput.required = titleVal !== '';

                syncOptionalSelect(document.getElementById('caseCategoryInput'), categoryVal);

                document.getElementById('caseLawyerInput').value = lawyerVal;
                document.getElementById('caseClientInput').value = clientVal;
                document.getElementById('casePriceInput').value = priceVal;
                document.getElementById('caseFirstSessionInput').value = firstSessionVal;
                document.getElementById('caseStatusInput').value = statusVal;
                document.getElementById('caseLastSessionInput').value = lastSessionVal;
                document.getElementById('caseNextSessionInput').value = nextSessionVal;
                document.getElementById('caseLastActionInput').value = lastActionVal;
                document.getElementById('caseJudgmentStatusInput').value = judgmentStatusVal;
                document.getElementById('caseExpensesInput').value = expensesVal;
                document.getElementById('caseTasksLabelInput').value = tasksLabelVal;
                document.getElementById('caseReportStatusInput').value = reportStatusVal;

                addCaseModal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }

            function closeAddCaseModal() {
                if (!addCaseModal) return;
                addCaseModal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }

            if (toggleAddCaseBtn) {
                toggleAddCaseBtn.addEventListener('click', openAddCaseModal);
            }

            if (editSelectedCaseBtn) {
                editSelectedCaseBtn.addEventListener('click', function () {
                    const checked = document.querySelector('#cases-table .case-row-checkbox:checked');
                    const targetRow = checked ? checked.closest('tr') : document.querySelector('#cases-table tbody tr');
                    openEditCaseModal(targetRow);
                });
            }

            document.querySelectorAll('.edit-single-case-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    openEditCaseModal(btn.closest('tr'));
                });
            });

            if (closeAddCaseBtn) {
                closeAddCaseBtn.addEventListener('click', closeAddCaseModal);
            }

            if (addCaseModal) {
                addCaseModal.addEventListener('click', function (e) {
                    if (e.target === addCaseModal) {
                        closeAddCaseModal();
                    }
                });
            }

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && addCaseModal && !addCaseModal.classList.contains('hidden')) {
                    closeAddCaseModal();
                }
            });

            // Paginated Table + Dynamic 10-Row Scroll Rule on Cases Table
            const table = document.getElementById('cases-table');
            const wrapper = document.getElementById('cases-table-wrapper');
            const searchInput = document.getElementById('casesSearchInput');
            const entriesSelect = document.getElementById('casesEntriesSelect');
            const paginationEl = document.getElementById('casesPagination');
            const resultsCountEl = document.getElementById('casesResultsCount');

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

                refreshCasesTable = updateTable;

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

                const selectAllCases = document.getElementById('selectAllCases');
                if (selectAllCases) {
                    selectAllCases.addEventListener('change', function () {
                        table.querySelectorAll('.case-row-checkbox').forEach(function (cb) {
                            if (cb.closest('tr').style.display !== 'none') {
                                cb.checked = selectAllCases.checked;
                            }
                        });
                    });
                }

                async function deleteCaseRow(row) {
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
                            console.error('Delete case error:', err);
                        }
                    }
                    row.remove();
                    updateTable();
                }

                document.querySelectorAll('.delete-single-case-btn').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        deleteCaseRow(btn.closest('tr'));
                    });
                });

                document.getElementById('deleteSelectedCasesBtn')?.addEventListener('click', async function () {
                    const checkedRows = Array.from(table.querySelectorAll('.case-row-checkbox:checked')).map(cb => cb.closest('tr'));
                    for (const row of checkedRows) {
                        await deleteCaseRow(row);
                    }
                });

                caseForm?.addEventListener('submit', async function (e) {
                    if (!activeEditCaseRow) return;
                    e.preventDefault();

                    const updated = {
                        id: document.getElementById('caseIdInput').value.trim(),
                        title: document.getElementById('caseTitleInput').value.trim(),
                        category: document.getElementById('caseCategoryInput').value,
                        lawyer: document.getElementById('caseLawyerInput').value.trim(),
                        client: document.getElementById('caseClientInput').value.trim(),
                        price: document.getElementById('casePriceInput').value.trim(),
                        firstSession: document.getElementById('caseFirstSessionInput').value.trim(),
                        status: document.getElementById('caseStatusInput').value.trim(),
                        lastSession: document.getElementById('caseLastSessionInput').value.trim(),
                        nextSession: document.getElementById('caseNextSessionInput').value.trim(),
                        lastAction: document.getElementById('caseLastActionInput').value.trim(),
                        judgmentStatus: document.getElementById('caseJudgmentStatusInput').value.trim(),
                        expenses: document.getElementById('caseExpensesInput').value.trim(),
                        tasksLabel: document.getElementById('caseTasksLabelInput').value.trim(),
                        reportStatus: document.getElementById('caseReportStatusInput').value.trim(),
                    };

                    const mapField = [
                        ['id', 'id', updated.id],
                        ['title', 'title', updated.title],
                        ['category', 'category', updated.category],
                        ['lawyer', 'lawyer', updated.lawyer],
                        ['client', 'client', updated.client],
                        ['price', 'price', updated.price],
                        ['first-session', 'first-session', updated.firstSession],
                        ['status', 'status', updated.status],
                        ['last-session', 'last-session', updated.lastSession],
                        ['next-session', 'next-session', updated.nextSession],
                        ['last-action', 'last-action', updated.lastAction],
                        ['judgment-status', 'judgment-status', updated.judgmentStatus],
                        ['expenses', 'expenses', updated.expenses],
                        ['tasks-label', 'tasks-label', updated.tasksLabel],
                        ['report-status', 'report-status', updated.reportStatus],
                    ];

                    mapField.forEach(([attr, cls, val]) => {
                        activeEditCaseRow.setAttribute('data-' + attr, val);
                        const cell = activeEditCaseRow.querySelector('.col-' + cls);
                        if (cls === 'tasks-label') {
                            const tSpan = activeEditCaseRow.querySelector('.tasks-text');
                            if (tSpan) tSpan.textContent = val || 'عرض';
                        } else if (cell) {
                            cell.textContent = val;
                        }
                    });

                    updateTable();

                    const targetUrl = activeEditCaseRow.getAttribute('data-update-url') || this.getAttribute('action');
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
                            console.error('Update case error:', err);
                        }
                    }

                    closeAddCaseModal();
                });

                updateTable();
            }

            const pdfBtn = document.getElementById('downloadCasesPdfBtn');
            if (pdfBtn) {
                pdfBtn.addEventListener('click', function () {
                    window.print();
                });
            }
        });
    </script>
@endpush