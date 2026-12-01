@extends('layouts.dashboard')

@section('title', 'صلاحيات الدخول - TCMG')

@section('content')
    @php
        if (!isset($permissionsList)) {
            if (isset($permissionsRecords)) {
                $permissionsList = $permissionsRecords;
            } else {
                $permissionsList = [];
                for ($i = 1; $i <= 145; $i++) {
                    $permissionsList[] = [
                        'id' => $i,
                        'user' => 'محامي/موظف ' . $i,
                        'country' => 'مصر',
                        'role' => 'N/A',
                        'status' => 'N/A',
                        'permissions' => 'N/A',
                        'permission_keys' => [],
                    ];
                }
            }
        }

        $permissionsTotal = $permissionsTotal ?? count($permissionsList);
        $countriesList = $countries ?? ['مصر', 'السعودية', 'الإمارات', 'الكويت', 'قطر', 'البحرين', 'عُمان'];
        $rolesList = $roles ?? ['محامي', 'مستشار قانوني', 'موظف إداري', 'محاسب', 'سكرتارية'];
        $statusesList = $statuses ?? ['نشط', 'غير نشط'];
        $modulesList = $modules ?? [
            ['key' => 'dashboard', 'label' => 'الصفحة الرئيسية'],
            ['key' => 'contact', 'label' => 'الاتصال'],
            ['key' => 'clients', 'label' => 'العملاء'],
            ['key' => 'cases', 'label' => 'القضايا'],
            ['key' => 'courts', 'label' => 'المحكمة'],
            ['key' => 'tasks', 'label' => 'المهام و الأعمال'],
            ['key' => 'hr', 'label' => 'الموارد البشرية'],
            ['key' => 'leaves', 'label' => 'الإجازات'],
            ['key' => 'permissions', 'label' => 'صلاحيات الدخول'],
            ['key' => 'consultations', 'label' => 'الاستشارات القانونية'],
            ['key' => 'system', 'label' => 'النظام'],
        ];
    @endphp

    <div class="space-y-6 w-full max-w-full min-w-0">
        <!-- Toast Status Banner -->
        <div id="permissionsStatusBanner"
            class="hidden bg-[#121d33] border border-[#9a6b2f] text-white text-sm px-4 py-3 rounded-lg flex items-center justify-between">
            <span id="permissionsStatusText"></span>
            <button type="button" onclick="document.getElementById('permissionsStatusBanner').classList.add('hidden')"
                class="text-slate-300 hover:text-white text-xs">إغلاق</button>
        </div>

        <section class="bg-[#121d33] rounded-xl border border-[#1e2d4a]/50 overflow-hidden w-full max-w-full min-w-0">
            <div class="px-6 py-4 border-b border-[#1e2d4a]/60 flex items-center justify-between gap-4">
                <h2 class="text-lg font-bold text-white text-right">صلاحيات الدخول</h2>
            </div>

            <div class="p-6 space-y-5 min-w-0">
                <!-- Toolbar: Left (Entries + Search) | Right (+ Add, Edit, Delete) -->
                <div dir="ltr" class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <div class="relative">
                            <select id="permissionsEntriesSelect" dir="rtl" aria-label="المدخلات"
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
                            <input type="text" id="permissionsSearchInput" placeholder="Search..." dir="ltr"
                                class="w-full h-9 bg-[#172440] border border-[#283b61] text-white placeholder:text-slate-400 text-xs rounded-md pl-8 pr-3 focus:outline-none focus:border-[#9a6b2f]">
                            <svg class="w-3.5 h-3.5 text-slate-400 pointer-events-none absolute left-2.5 top-1/2 -translate-y-1/2"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button" id="openAddPermissionBtn" title="إضافة"
                            class="w-9 h-9 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-200 hover:text-white flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                            </svg>
                        </button>

                        <button type="button" id="editSelectedPermissionBtn" title="تعديل المحدد"
                            class="w-9 h-9 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-200 hover:text-white flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </button>

                        <button type="button" id="deleteSelectedPermissionBtn" title="حذف المحدد"
                            class="w-9 h-9 rounded-md bg-[#172440] hover:bg-[#8b2635]/40 border border-[#283b61] text-slate-200 hover:text-white flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Permissions Table -->
                <div id="permissions-table-wrapper" dir="rtl"
                    class="w-full overflow-x-auto no-scrollbar border border-[#1e2d4a]/50 rounded-lg">
                    <table id="permissions-table" class="w-full text-xs border-collapse whitespace-nowrap">
                        <thead class="sticky top-0 z-10 bg-[#121d33]">
                            <tr class="border-b border-[#283b61] text-slate-200 font-semibold">
                                <th class="py-3 px-2.5 text-right w-40 min-w-[160px]">
                                    <div class="flex items-center justify-start gap-2">
                                        <input type="checkbox" class="tcmg-checkbox" id="selectAllPermissions">
                                        <span>المحامي/الموظف</span>
                                    </div>
                                </th>
                                <th class="py-3 px-2.5 text-center w-24 min-w-[96px]">البلد</th>
                                <th class="py-3 px-2.5 text-center w-28 min-w-[112px]">الدور</th>
                                <th class="py-3 px-2.5 text-center w-28 min-w-[112px]">الحالة</th>
                                <th class="py-3 px-2.5 text-center w-28 min-w-[112px]">الصلاحيات</th>
                                <th class="py-3 px-1 w-full"></th>
                                <th class="py-3 px-1.5 text-center w-12 min-w-[48px]">تعديل</th>
                                <th class="py-3 px-1.5 text-center w-12 min-w-[48px]">حذف</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#1e2d4a]/60 text-slate-200 font-semibold">
                            @foreach ($permissionsList as $permRow)
                                <tr class="hover:bg-[#172440]/50 transition"
                                    data-id="{{ $permRow['id'] }}"
                                    data-user="{{ $permRow['user'] }}"
                                    data-country="{{ $permRow['country'] ?? '' }}"
                                    data-role="{{ $permRow['role'] ?? '' }}"
                                    data-status="{{ $permRow['status'] ?? '' }}"
                                    data-permission-keys="{{ json_encode($permRow['permission_keys'] ?? []) }}">
                                    <td class="py-3 px-2.5 text-right w-40 min-w-[160px]">
                                        <div class="flex items-center justify-start gap-2">
                                            <input type="checkbox" class="tcmg-checkbox permission-row-checkbox">
                                            <span class="cell-user">{{ $permRow['user'] }}</span>
                                        </div>
                                    </td>
                                    <td class="cell-country py-3 px-2.5 text-center w-24 min-w-[96px]">{{ $permRow['country'] ?: 'N/A' }}</td>
                                    <td class="cell-role py-3 px-2.5 text-center font-mono text-[11px] w-28 min-w-[112px]">
                                        {{ $permRow['role'] ?: 'N/A' }}</td>
                                    <td class="cell-status py-3 px-2.5 text-center font-mono text-[11px] w-28 min-w-[112px]">
                                        {{ $permRow['status'] ?: 'N/A' }}</td>
                                    <td class="cell-permissions py-3 px-2.5 text-center font-mono text-[11px] w-28 min-w-[112px]">
                                        {{ $permRow['permissions'] ?: 'N/A' }}</td>
                                    <td class="py-3 px-1 w-full"></td>
                                    <td class="py-3 px-1.5 text-center w-12 min-w-[48px]">
                                        <button type="button" title="تعديل"
                                            class="edit-single-permission-btn inline-flex items-center justify-center p-1 text-slate-300 hover:text-white transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                    </td>
                                    <td class="py-3 px-1.5 text-center w-12 min-w-[48px]">
                                        <button type="button" title="حذف"
                                            class="delete-single-permission-btn inline-flex items-center justify-center p-1 text-slate-300 hover:text-red-400 transition">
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
                    <div id="permissionsPagination" class="flex items-center gap-1.5"></div>
                    <div dir="rtl"><span id="permissionsResultsCount">{{ $permissionsTotal }}</span> من النتائج</div>
                </div>
            </div>
        </section>

        <!-- Modal: إضافة / تعديل -->
        <div id="add-permission-modal" dir="rtl"
            class="hidden fixed inset-0 z-50 bg-[#050914]/80 overflow-y-auto p-4 sm:p-6 flex items-start justify-center">
            <div class="w-full max-w-4xl my-6 bg-[#121d33] rounded-xl border border-[#283b61] shadow-2xl overflow-hidden">
                <div class="px-7 py-5 border-b border-[#1e2d4a]/80 flex items-center justify-between gap-4">
                    <h2 id="permissionModalTitle" class="text-xl font-bold text-white text-right">إضافة</h2>
                    <button type="button" id="closeAddPermissionBtn" title="إغلاق"
                        class="w-8 h-8 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-300 hover:text-white flex items-center justify-center text-sm transition">
                        ✕
                    </button>
                </div>

                <form id="permissionModalForm" class="p-7 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-5">
                        <!-- المحامي/الموظف -->
                        <div>
                            <label class="block text-xs font-semibold text-white mb-2 text-right">المحامي/الموظف</label>
                            <div class="relative">
                                <input type="text" id="permInputUser" name="user" placeholder="المحامي/الموظف"
                                    class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md pr-4 pl-10 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                <svg class="w-4 h-4 text-slate-600 pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2"
                                    fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                        </div>

                        <!-- البلد -->
                        <div>
                            <label class="block text-xs font-semibold text-white mb-2 text-right">البلد</label>
                            <div class="relative">
                                <select id="permInputCountry" name="country"
                                    class="w-full h-11 appearance-none bg-white text-slate-900 text-xs rounded-md pr-4 pl-10 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                    <option value="">البلد</option>
                                    @foreach ($countriesList as $countryOption)
                                        <option value="{{ $countryOption }}">{{ $countryOption }}</option>
                                    @endforeach
                                </select>
                                <svg class="w-4 h-4 text-slate-600 pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2"
                                    fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>

                        <!-- الدور -->
                        <div>
                            <label class="block text-xs font-semibold text-white mb-2 text-right">الدور</label>
                            <div class="relative">
                                <select id="permInputRole" name="role"
                                    class="w-full h-11 appearance-none bg-white text-slate-900 text-xs rounded-md pr-4 pl-10 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                    <option value="">الدور</option>
                                    @foreach ($rolesList as $roleOption)
                                        <option value="{{ $roleOption }}">{{ $roleOption }}</option>
                                    @endforeach
                                </select>
                                <svg class="w-4 h-4 text-slate-600 pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2"
                                    fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>

                        <!-- الحالة -->
                        <div>
                            <label class="block text-xs font-semibold text-white mb-2 text-right">الحالة</label>
                            <div class="relative">
                                <select id="permInputStatus" name="status"
                                    class="w-full h-11 appearance-none bg-white text-slate-900 text-xs rounded-md pr-4 pl-10 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                    <option value="">الحالة</option>
                                    @foreach ($statusesList as $statusOption)
                                        <option value="{{ $statusOption }}">{{ $statusOption }}</option>
                                    @endforeach
                                </select>
                                <svg class="w-4 h-4 text-slate-600 pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2"
                                    fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>

                        <!-- الصلاحيات -->
                        <div class="md:col-span-2 pt-2 space-y-4">
                            <h3 class="text-sm font-bold text-white text-right">الصلاحيات</h3>

                            <div class="max-w-md space-y-3.5">
                                @foreach ($modulesList as $mod)
                                    <label class="flex items-center justify-between gap-4 py-1 cursor-pointer select-none">
                                        <span class="inline-flex items-center gap-3 text-xs font-semibold text-white">
                                            @switch($mod['key'])
                                                @case('dashboard')
                                                    <svg class="w-4 h-4 text-slate-300 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z" />
                                                    </svg>
                                                    @break
                                                @case('contact')
                                                    <svg class="w-4 h-4 text-slate-300 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                                    </svg>
                                                    @break
                                                @case('clients')
                                                    <svg class="w-4 h-4 text-slate-300 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    </svg>
                                                    @break
                                                @case('cases')
                                                    <svg class="w-4 h-4 text-slate-300 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                    </svg>
                                                    @break
                                                @case('courts')
                                                    <svg class="w-4 h-4 text-slate-300 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" />
                                                    </svg>
                                                    @break
                                                @case('tasks')
                                                    <svg class="w-4 h-4 text-slate-300 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                    @break
                                                @case('hr')
                                                    <svg class="w-4 h-4 text-slate-300 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    </svg>
                                                    @break
                                                @case('leaves')
                                                    <svg class="w-4 h-4 text-slate-300 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                    @break
                                                @case('permissions')
                                                    <svg class="w-4 h-4 text-slate-300 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                                    </svg>
                                                    @break
                                                @case('consultations')
                                                    <svg class="w-4 h-4 text-slate-300 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z" />
                                                    </svg>
                                                    @break
                                                @default
                                                    <svg class="w-4 h-4 text-slate-300 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    </svg>
                                            @endswitch
                                            <span>{{ $mod['label'] }}</span>
                                        </span>

                                        <span class="relative inline-flex items-center">
                                            <input type="checkbox" name="permissions[]" value="{{ $mod['key'] }}" data-label="{{ $mod['label'] }}" class="sr-only peer perm-module-checkbox">
                                            <span
                                                class="w-9 h-5 rounded-full bg-[#334155] peer-checked:bg-[#9a6b2f] transition-colors relative after:content-[''] after:w-4 after:h-4 after:rounded-full after:bg-white after:absolute after:top-0.5 after:right-0.5 peer-checked:after:-translate-x-4 after:transition-transform">
                                            </span>
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div dir="ltr" class="flex justify-start pt-2">
                        <button type="submit"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-white text-sm font-semibold transition">
                            <span>&larr;</span>
                            <span id="permissionModalSubmitText">حفظ</span>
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
            const table = document.getElementById('permissions-table');
            const tbody = table ? table.querySelector('tbody') : null;
            const wrapper = document.getElementById('permissions-table-wrapper');
            const searchInput = document.getElementById('permissionsSearchInput');
            const entriesSelect = document.getElementById('permissionsEntriesSelect');
            const paginationEl = document.getElementById('permissionsPagination');
            const resultsCountEl = document.getElementById('permissionsResultsCount');
            const selectAllPermissions = document.getElementById('selectAllPermissions');

            const statusBanner = document.getElementById('permissionsStatusBanner');
            const statusText = document.getElementById('permissionsStatusText');

            const addPermissionModal = document.getElementById('add-permission-modal');
            const modalTitle = document.getElementById('permissionModalTitle');
            const modalSubmitText = document.getElementById('permissionModalSubmitText');
            const modalForm = document.getElementById('permissionModalForm');

            const openAddPermissionBtn = document.getElementById('openAddPermissionBtn');
            const editSelectedPermissionBtn = document.getElementById('editSelectedPermissionBtn');
            const deleteSelectedPermissionBtn = document.getElementById('deleteSelectedPermissionBtn');
            const closeAddPermissionBtn = document.getElementById('closeAddPermissionBtn');

            const inputUser = document.getElementById('permInputUser');
            const inputCountry = document.getElementById('permInputCountry');
            const inputRole = document.getElementById('permInputRole');
            const inputStatus = document.getElementById('permInputStatus');
            const moduleCheckboxes = Array.from(document.querySelectorAll('.perm-module-checkbox'));

            let editingRow = null;
            let currentPage = 1;

            function showToast(msg) {
                if (!statusBanner || !statusText) return;
                statusText.textContent = msg;
                statusBanner.classList.remove('hidden');
            }

            function getAllRows() {
                return tbody ? Array.from(tbody.querySelectorAll('tr')) : [];
            }

            function resetModalForm() {
                editingRow = null;
                if (modalTitle) modalTitle.textContent = 'إضافة';
                if (modalSubmitText) modalSubmitText.textContent = 'حفظ';
                if (modalForm) modalForm.reset();
                if (inputCountry) inputCountry.value = '';
                if (inputRole) inputRole.value = '';
                if (inputStatus) inputStatus.value = '';
                moduleCheckboxes.forEach(cb => cb.checked = false);
            }

            function openAddModal() {
                resetModalForm();
                if (!addPermissionModal) return;
                addPermissionModal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }

            function openEditModalForRow(row) {
                if (!row) return;
                editingRow = row;

                if (modalTitle) modalTitle.textContent = 'تعديل';
                if (modalSubmitText) modalSubmitText.textContent = 'حفظ';

                if (inputUser) inputUser.value = row.dataset.user || '';

                const countryVal = row.dataset.country || '';
                if (inputCountry) {
                    inputCountry.value = (countryVal && countryVal !== 'N/A') ? countryVal : '';
                }

                const roleVal = row.dataset.role || '';
                if (inputRole) {
                    inputRole.value = (roleVal && roleVal !== 'N/A') ? roleVal : '';
                }

                const statusVal = row.dataset.status || '';
                if (inputStatus) {
                    inputStatus.value = (statusVal && statusVal !== 'N/A') ? statusVal : '';
                }

                let keys = [];
                try {
                    keys = JSON.parse(row.dataset.permissionKeys || '[]');
                } catch (e) {
                    keys = [];
                }
                moduleCheckboxes.forEach(cb => {
                    cb.checked = keys.includes(cb.value);
                });

                if (addPermissionModal) {
                    addPermissionModal.classList.remove('hidden');
                    document.body.classList.add('overflow-hidden');
                }
            }

            function closePermissionModal() {
                if (!addPermissionModal) return;
                addPermissionModal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
                editingRow = null;
            }

            function deleteRows(rowsToDelete) {
                if (!rowsToDelete.length) {
                    showToast('يرجى تحديد صف واحد على الأقل للحذف.');
                    return;
                }
                rowsToDelete.forEach(row => row.remove());
                if (selectAllPermissions) selectAllPermissions.checked = false;
                updateTable();
                showToast(rowsToDelete.length === 1 ? 'تم حذف الصف بنجاح.' : `تم حذف ${rowsToDelete.length} صفوف بنجاح.`);
            }

            if (openAddPermissionBtn) {
                openAddPermissionBtn.addEventListener('click', openAddModal);
            }

            if (editSelectedPermissionBtn) {
                editSelectedPermissionBtn.addEventListener('click', function () {
                    const checked = getAllRows().filter(r => r.querySelector('.permission-row-checkbox')?.checked);
                    if (!checked.length) {
                        showToast('يرجى تحديد صف واحد لتعديله أو الضغط على أيقونة القلم بجانب الصف.');
                        return;
                    }
                    openEditModalForRow(checked[0]);
                });
            }

            if (deleteSelectedPermissionBtn) {
                deleteSelectedPermissionBtn.addEventListener('click', function () {
                    const checked = getAllRows().filter(r => r.querySelector('.permission-row-checkbox')?.checked);
                    deleteRows(checked);
                });
            }

            if (closeAddPermissionBtn) {
                closeAddPermissionBtn.addEventListener('click', closePermissionModal);
            }

            if (addPermissionModal) {
                addPermissionModal.addEventListener('click', function (e) {
                    if (e.target === addPermissionModal) closePermissionModal();
                });
            }

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && addPermissionModal && !addPermissionModal.classList.contains('hidden')) {
                    closePermissionModal();
                }
            });

            if (tbody) {
                tbody.addEventListener('click', function (e) {
                    const editBtn = e.target.closest('.edit-single-permission-btn');
                    if (editBtn) {
                        const row = editBtn.closest('tr');
                        openEditModalForRow(row);
                        return;
                    }

                    const deleteBtn = e.target.closest('.delete-single-permission-btn');
                    if (deleteBtn) {
                        const row = deleteBtn.closest('tr');
                        if (row) deleteRows([row]);
                    }
                });
            }

            if (modalForm) {
                modalForm.addEventListener('submit', function (e) {
                    e.preventDefault();

                    const userVal = inputUser ? inputUser.value.trim() : '';
                    const countryVal = inputCountry ? inputCountry.value : '';
                    const roleVal = inputRole ? inputRole.value : '';
                    const statusVal = inputStatus ? inputStatus.value : '';

                    const selectedMods = moduleCheckboxes.filter(cb => cb.checked);
                    const permKeys = selectedMods.map(cb => cb.value);
                    const permSummary = selectedMods.length
                        ? selectedMods.map(cb => cb.dataset.label || cb.value).join('، ')
                        : 'N/A';

                    const displayUser = userVal || 'N/A';
                    const displayCountry = countryVal || 'N/A';
                    const displayRole = roleVal || 'N/A';
                    const displayStatus = statusVal || 'N/A';

                    if (editingRow) {
                        editingRow.dataset.user = displayUser;
                        editingRow.dataset.country = countryVal;
                        editingRow.dataset.role = roleVal;
                        editingRow.dataset.status = statusVal;
                        editingRow.dataset.permissionKeys = JSON.stringify(permKeys);

                        editingRow.querySelector('.cell-user').textContent = displayUser;
                        editingRow.querySelector('.cell-country').textContent = displayCountry;
                        editingRow.querySelector('.cell-role').textContent = displayRole;
                        editingRow.querySelector('.cell-status').textContent = displayStatus;
                        editingRow.querySelector('.cell-permissions').textContent = permSummary;

                        closePermissionModal();
                        updateTable();
                        showToast('تم حفظ التعديلات بنجاح.');
                    } else {
                        const newId = Date.now();
                        const tr = document.createElement('tr');
                        tr.className = 'hover:bg-[#172440]/50 transition';
                        tr.dataset.id = String(newId);
                        tr.dataset.user = displayUser;
                        tr.dataset.country = countryVal;
                        tr.dataset.role = roleVal;
                        tr.dataset.status = statusVal;
                        tr.dataset.permissionKeys = JSON.stringify(permKeys);

                        tr.innerHTML = `
                            <td class="py-3 px-2.5 text-right w-40 min-w-[160px]">
                                <div class="flex items-center justify-start gap-2">
                                    <input type="checkbox" class="tcmg-checkbox permission-row-checkbox">
                                    <span class="cell-user"></span>
                                </div>
                            </td>
                            <td class="cell-country py-3 px-2.5 text-center w-24 min-w-[96px]"></td>
                            <td class="cell-role py-3 px-2.5 text-center font-mono text-[11px] w-28 min-w-[112px]"></td>
                            <td class="cell-status py-3 px-2.5 text-center font-mono text-[11px] w-28 min-w-[112px]"></td>
                            <td class="cell-permissions py-3 px-2.5 text-center font-mono text-[11px] w-28 min-w-[112px]"></td>
                            <td class="py-3 px-1 w-full"></td>
                            <td class="py-3 px-1.5 text-center w-12 min-w-[48px]">
                                <button type="button" title="تعديل"
                                    class="edit-single-permission-btn inline-flex items-center justify-center p-1 text-slate-300 hover:text-white transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                            </td>
                            <td class="py-3 px-1.5 text-center w-12 min-w-[48px]">
                                <button type="button" title="حذف"
                                    class="delete-single-permission-btn inline-flex items-center justify-center p-1 text-slate-300 hover:text-red-400 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </td>
                        `;

                        tr.querySelector('.cell-user').textContent = displayUser;
                        tr.querySelector('.cell-country').textContent = displayCountry;
                        tr.querySelector('.cell-role').textContent = displayRole;
                        tr.querySelector('.cell-status').textContent = displayStatus;
                        tr.querySelector('.cell-permissions').textContent = permSummary;

                        tbody.prepend(tr);
                        currentPage = 1;
                        closePermissionModal();
                        updateTable();
                        showToast('تمت الإضافة بنجاح.');
                    }
                });
            }

            function syncVerticalScroll(visibleCount) {
                if (!table || !wrapper) return;
                if (visibleCount > 10) {
                    const thead = table.querySelector('thead');
                    const headerHeight = thead ? thead.offsetHeight : 42;
                    const visibleRowEls = getAllRows().filter((r) => r.style.display !== 'none');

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

                if (windowStart > 2) items.push('...');
                for (let p = windowStart; p <= windowEnd; p++) items.push(p);
                if (windowEnd < totalPages - 1) items.push('...');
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
                const allRows = getAllRows();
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
                syncVerticalScroll(visibleCount);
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

            if (selectAllPermissions && table) {
                selectAllPermissions.addEventListener('change', function () {
                    table.querySelectorAll('.permission-row-checkbox').forEach(function (cb) {
                        if (cb.closest('tr').style.display !== 'none') {
                            cb.checked = selectAllPermissions.checked;
                        }
                    });
                });
            }

            updateTable();
        });
    </script>
@endpush