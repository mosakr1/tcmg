@extends('layouts.dashboard')

@section('title', 'الإجازات - TCMG')

@section('content')
    @php
        if (!isset($leavesList)) {
            if (isset($leaves)) {
                $leavesList = $leaves;
            } else {
                $leavesList = [];
                for ($i = 1; $i <= 145; $i++) {
                    $leavesList[] = [
                        'id' => $i,
                        'employee' => 'موظف ١',
                        'country' => 'مصر',
                        'role' => 'N/A',
                        'status' => 'N/A',
                        'leave' => 'N/A',
                    ];
                }
            }
        }

        $leavesTotal = $leavesTotal ?? count($leavesList);
        $countriesList = $countries ?? ['مصر', 'السعودية', 'الإمارات', 'الكويت', 'قطر', 'البحرين', 'عُمان'];
        $rolesList = $roles ?? ['محامي', 'مستشار قانوني', 'موظف إداري', 'محاسب', 'سكرتارية'];
        $leaveStatuses = $leaveStatusOptions ?? ['مقبولة', 'قيد المراجعة', 'مرفوضة'];
        $leaveTypes = $leaveTypeOptions ?? ['إجازة سنوية', 'إجازة عارضة', 'إجازة مرضية', 'إجازة بدون راتب'];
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

        <section class="bg-[#121d33] rounded-xl border border-[#1e2d4a]/50 overflow-hidden w-full max-w-full min-w-0">
            <div class="px-6 py-4 border-b border-[#1e2d4a]/60 flex items-center justify-between gap-4">
                <h2 class="text-lg font-bold text-white text-right">إدارة الإجازات</h2>
            </div>

            <div class="p-6 space-y-5 min-w-0">
                <!-- Toolbar: Left (Entries + Search) | Right (+ Add, Edit, Delete) -->
                <div dir="ltr" class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <div class="relative">
                            <select id="leavesEntriesSelect" dir="rtl" aria-label="المدخلات"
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
                            <input type="text" id="leavesSearchInput" placeholder="Search..." dir="ltr"
                                class="w-full h-9 bg-[#172440] border border-[#283b61] text-white placeholder:text-slate-400 text-xs rounded-md pl-8 pr-3 focus:outline-none focus:border-[#9a6b2f]">
                            <svg class="w-3.5 h-3.5 text-slate-400 pointer-events-none absolute left-2.5 top-1/2 -translate-y-1/2"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button" id="openAddLeaveBtn" title="إضافة إجازة"
                            class="w-9 h-9 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-200 hover:text-white flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                            </svg>
                        </button>

                        <button type="button" id="editSelectedLeaveBtn" title="تعديل"
                            class="w-9 h-9 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-200 hover:text-white flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </button>

                        <button type="button" id="deleteSelectedLeavesBtn" title="حذف المحدد"
                                class="w-9 h-9 rounded-md bg-[#172440] hover:bg-[#8b2635]/40 border border-[#283b61] text-slate-200 hover:text-white flex items-center justify-center transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Leaves Table -->
                    <div id="leaves-table-wrapper" dir="rtl"
                        class="w-full overflow-x-auto no-scrollbar border border-[#1e2d4a]/50 rounded-lg">
                        <table id="leaves-table" class="w-full text-xs border-collapse whitespace-nowrap">
                            <thead class="sticky top-0 z-10 bg-[#121d33]">
                                <tr class="border-b border-[#283b61] text-slate-200 font-semibold">
                                    <th class="py-3 px-2.5 text-right w-36 min-w-[144px]">
                                        <div class="flex items-center justify-start gap-2">
                                            <input type="checkbox" class="tcmg-checkbox" id="selectAllLeaves">
                                            <span>الموظف/ة</span>
                                        </div>
                                    </th>
                                    <th class="py-3 px-2.5 text-center w-24 min-w-[96px]">البلد</th>
                                    <th class="py-3 px-2.5 text-center w-28 min-w-[112px]">الدور</th>
                                    <th class="py-3 px-2.5 text-center w-28 min-w-[112px]">الحالة</th>
                                    <th class="py-3 px-2.5 text-center w-28 min-w-[112px]">الإجازة</th>
                                    <th class="py-3 px-1 w-full"></th>
                                    <th class="py-3 px-1.5 text-center w-12 min-w-[48px]">تعديل</th>
                                    <th class="py-3 px-1.5 text-center w-12 min-w-[48px]">حذف</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#1e2d4a]/60 text-slate-200 font-semibold">
                                @foreach ($leavesList as $leaveRow)
                                    @php
                                        $leaveId = $leaveRow['id'] ?? $loop->index;
                                        $leaveDeleteUrl = isset($leaveRow['id']) && \Illuminate\Support\Facades\Route::has('leaves.destroy')
                                            ? route('leaves.destroy', $leaveRow['id'])
                                            : '';
                                        $leaveUpdateUrl = isset($leaveRow['id']) && \Illuminate\Support\Facades\Route::has('leaves.update')
                                            ? route('leaves.update', $leaveRow['id'])
                                            : '';
                                    @endphp
                                    <tr class="hover:bg-[#172440]/50 transition"
                                        data-id="{{ $leaveId }}"
                                        data-employee="{{ $leaveRow['employee'] ?? '' }}"
                                        data-country="{{ $leaveRow['country'] ?? '' }}"
                                        data-role="{{ $leaveRow['role'] ?? '' }}"
                                        data-status="{{ $leaveRow['status'] ?? '' }}"
                                        data-leave="{{ $leaveRow['leave'] ?? '' }}"
                                        data-delete-url="{{ $leaveDeleteUrl }}"
                                        data-update-url="{{ $leaveUpdateUrl }}">
                                        <td class="py-3 px-2.5 text-right w-36 min-w-[144px]">
                                            <div class="flex items-center justify-start gap-2">
                                                <input type="checkbox" class="tcmg-checkbox leave-row-checkbox" value="{{ $leaveId }}">
                                                <span class="col-employee">{{ $leaveRow['employee'] ?? '' }}</span>
                                            </div>
                                        </td>
                                        <td class="py-3 px-2.5 text-center w-24 min-w-[96px] col-country">{{ $leaveRow['country'] ?? '' }}</td>
                                        <td class="py-3 px-2.5 text-center font-mono text-[11px] w-28 min-w-[112px] col-role">
                                            {{ $leaveRow['role'] ?? 'N/A' }}</td>
                                        <td class="py-3 px-2.5 text-center font-mono text-[11px] w-28 min-w-[112px] col-status">
                                            {{ $leaveRow['status'] ?? 'N/A' }}</td>
                                        <td class="py-3 px-2.5 text-center font-mono text-[11px] w-28 min-w-[112px] col-leave">
                                            {{ $leaveRow['leave'] ?? 'N/A' }}</td>
                                        <td class="py-3 px-1 w-full"></td>
                                        <td class="py-3 px-1.5 text-center w-12 min-w-[48px]">
                                            <button type="button" title="تعديل"
                                                class="edit-single-leave-btn inline-flex items-center justify-center p-1 text-slate-300 hover:text-white transition">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </button>
                                        </td>
                                        <td class="py-3 px-1.5 text-center w-12 min-w-[48px]">
                                            <button type="button" title="حذف"
                                                class="delete-single-leave-btn inline-flex items-center justify-center p-1 text-slate-300 hover:text-red-400 transition">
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
                        <div id="leavesPagination" class="flex items-center gap-1.5"></div>
                        <div dir="rtl"><span id="leavesResultsCount">{{ $leavesTotal }}</span> من النتائج</div>
                    </div>
                </div>
            </section>

            <!-- Action Link: طلب الإجازة (تحت على اليمين) -->
            <div dir="rtl" class="flex justify-start px-1">
                <button type="button" id="openRequestLeaveBtn"
                    class="inline-flex items-center gap-2.5 text-white hover:text-slate-200 text-sm font-bold transition">
                    <span>طلب الإجازة</span>
                    <span>&larr;</span>
                </button>
            </div>

            <!-- Modal 1: إضافة / تعديل إجازة (مطابقة لحقول الجدول فقط) -->
            <div id="add-leave-modal" dir="rtl"
                class="hidden fixed inset-0 z-50 bg-[#050914]/80 overflow-y-auto p-4 sm:p-6 flex items-start justify-center">
                <div class="w-full max-w-4xl my-6 bg-[#121d33] rounded-xl border border-[#283b61] shadow-2xl overflow-hidden">
                    <div class="px-7 py-5 border-b border-[#1e2d4a]/80 flex items-center justify-between gap-4">
                        <h2 id="leaveModalTitle" class="text-xl font-bold text-white text-right">إضافة إجازة</h2>
                        <button type="button" id="closeAddLeaveBtn" title="إغلاق"
                            class="w-8 h-8 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-300 hover:text-white flex items-center justify-center text-sm transition">
                            ✕
                        </button>
                    </div>

                    <form id="leaveForm" action="{{ route('leaves.store') }}" method="POST" class="p-7 space-y-6">
                        @csrf
                        <input type="hidden" name="_method" id="leaveFormMethod" value="POST">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-5">
                            <!-- الموظف/ة -->
                            <div>
                                <label class="block text-xs font-semibold text-white mb-2 text-right">الموظف/ة</label>
                                <input type="text" name="name" id="leaveEmployeeInput" required placeholder="الموظف/ة"
                                    class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                            </div>

                            <!-- البلد -->
                            <div>
                                <label class="block text-xs font-semibold text-white mb-2 text-right">البلد</label>
                                <select name="country" id="leaveCountryInput" required
                                    class="w-full h-11 bg-white text-slate-900 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                    <option value="">البلد</option>
                                    @foreach ($countriesList as $countryOption)
                                        <option value="{{ $countryOption }}">{{ $countryOption }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- الدور -->
                            <div>
                                <label class="block text-xs font-semibold text-white mb-2 text-right">الدور</label>
                                <select name="role" id="leaveRoleInput" required
                                    class="w-full h-11 bg-white text-slate-900 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                    <option value="">الدور</option>
                                    @foreach ($rolesList as $roleOption)
                                        <option value="{{ $roleOption }}">{{ $roleOption }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- الحالة -->
                            <div>
                                <label class="block text-xs font-semibold text-white mb-2 text-right">الحالة</label>
                                <select name="status" id="leaveStatusInput" required
                                    class="w-full h-11 bg-white text-slate-900 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                    <option value="">الحالة</option>
                                    @foreach ($leaveStatuses as $statusOpt)
                                        <option value="{{ $statusOpt }}">{{ $statusOpt }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- الإجازة -->
                            <div class="md:col-span-2">
                                <label class="block text-xs font-semibold text-white mb-2 text-right">الإجازة</label>
                                <input type="text" name="leave" id="leaveValueInput" placeholder="الإجازة"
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

            <!-- Modal 2: طلب إجازة (بدون بلور) -->
            <div id="request-leave-modal" dir="rtl"
                class="hidden fixed no-scrollbar inset-0 z-50 bg-[#050914]/80 overflow-y-auto p-4 sm:p-6 flex items-start justify-center">
                <div class="w-full max-w-4xl my-6 bg-[#121d33] rounded-xl border border-[#283b61] shadow-2xl overflow-hidden">
                    <div class="px-7 py-5 border-b border-[#1e2d4a]/80 flex items-center justify-between gap-4">
                        <h2 class="text-xl font-bold text-white text-right">طلب إجازة</h2>
                        <button type="button" id="closeRequestLeaveBtn" title="إغلاق"
                            class="w-8 h-8 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-300 hover:text-white flex items-center justify-center text-sm transition">
                            ✕
                        </button>
                    </div>

                    <form action="{{ route('leaves.request') }}" method="POST" class="p-7 space-y-6">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-5">
                            <!-- الاسم -->
                            <div>
                                <label class="block text-xs font-semibold text-white mb-2 text-right">الاسم</label>
                                <div class="relative">
                                    <input type="text" name="name" required placeholder="الاسم"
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
                                    <select name="country" required
                                        class="w-full h-11 appearance-none bg-white text-slate-900 text-xs rounded-md pr-4 pl-10 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                        <option value="" disabled selected class="text-slate-400">البلد</option>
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
                                    <select name="role" required
                                        class="w-full h-11 appearance-none bg-white text-slate-900 text-xs rounded-md pr-4 pl-10 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                        <option value="" disabled selected class="text-slate-400">الدور</option>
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
                                    <select name="status" required
                                        class="w-full h-11 appearance-none bg-white text-slate-900 text-xs rounded-md pr-4 pl-10 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                        <option value="" disabled selected class="text-slate-400">الحالة</option>
                                        @foreach ($leaveStatuses as $statusOpt)
                                            <option value="{{ $statusOpt }}">{{ $statusOpt }}</option>
                                        @endforeach
                                    </select>
                                    <svg class="w-4 h-4 text-slate-600 pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2"
                                        fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>
                            </div>

                            <!-- نوع الإجازة -->
                            <div>
                                <label class="block text-xs font-semibold text-white mb-2 text-right">نوع الإجازة</label>
                                <div class="relative">
                                    <select name="leave_type" required
                                        class="w-full h-11 appearance-none bg-white text-slate-900 text-xs rounded-md pr-4 pl-10 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                        <option value="" disabled selected class="text-slate-400">النوع</option>
                                        @foreach ($leaveTypes as $typeOpt)
                                            <option value="{{ $typeOpt }}">{{ $typeOpt }}</option>
                                        @endforeach
                                    </select>
                                    <svg class="w-4 h-4 text-slate-600 pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2"
                                        fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>
                            </div>

                            <!-- تاريخ بداية الإجازة -->
                            <div>
                                <label class="block text-xs font-semibold text-white mb-2 text-right">تاريخ بداية الإجازة</label>
                                <div class="relative">
                                    <input type="text" name="start_date" placeholder="DD/MM/YY"
                                        class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md pr-4 pl-10 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                    <svg class="w-4 h-4 text-slate-600 pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2"
                                        fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            </div>

                            <!-- مدة الإجازة (عدد الأيام) -->
                            <div class="md:col-start-1">
                                <label class="block text-xs font-semibold text-white mb-2 text-right">مدة الإجازة (عدد الأيام)</label>
                                <div class="relative">
                                    <input type="number" name="duration_days" min="1" step="1" required
                                        placeholder="أدخل عدد الأيام..."
                                        class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md pr-4 pl-12 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                    <span
                                        class="text-[11px] font-semibold text-slate-600 pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2">يوم</span>
                                </div>
                            </div>

                            <!-- الطلب -->
                            <div class="md:col-span-2">
                                <label class="block text-xs font-semibold text-white mb-2 text-right">الطلب</label>
                                <textarea name="request_note" rows="3" placeholder="الطلب....."
                                    class="w-full bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md p-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]"></textarea>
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
            let activeEditLeaveRow = null;

            // Modal 1: إضافة / تعديل إجازة
            const addLeaveModal = document.getElementById('add-leave-modal');
            const leaveForm = document.getElementById('leaveForm');
            const openAddLeaveBtn = document.getElementById('openAddLeaveBtn');
            const editSelectedLeaveBtn = document.getElementById('editSelectedLeaveBtn');
            const closeAddLeaveBtn = document.getElementById('closeAddLeaveBtn');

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

            function openAddLeaveModal() {
                if (!addLeaveModal || !leaveForm) return;
                activeEditLeaveRow = null;
                document.getElementById('leaveModalTitle').textContent = 'إضافة إجازة';
                leaveForm.action = "{{ route('leaves.store') }}";
                document.getElementById('leaveFormMethod').value = 'POST';

                const empInput = document.getElementById('leaveEmployeeInput');
                empInput.value = '';
                empInput.required = true;

                const countrySelect = document.getElementById('leaveCountryInput');
                countrySelect.value = '';
                countrySelect.required = true;

                const roleSelect = document.getElementById('leaveRoleInput');
                roleSelect.value = '';
                roleSelect.required = true;

                const statusSelect = document.getElementById('leaveStatusInput');
                statusSelect.value = '';
                statusSelect.required = true;

                document.getElementById('leaveValueInput').value = '';

                addLeaveModal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }

            function openEditLeaveModal(row) {
                if (!row || !addLeaveModal || !leaveForm) return;
                activeEditLeaveRow = row;
                document.getElementById('leaveModalTitle').textContent = 'تعديل إجازة';

                const updateUrl = row.getAttribute('data-update-url') || '';
                if (updateUrl) {
                    leaveForm.action = updateUrl;
                }
                document.getElementById('leaveFormMethod').value = 'PUT';

                const val = (attr, cls) => row.getAttribute('data-' + attr) ?? row.querySelector('.col-' + cls)?.textContent.trim() ?? '';

                const empVal = val('employee', 'employee');
                const countryVal = val('country', 'country');
                const roleVal = val('role', 'role');
                const statusVal = val('status', 'status');
                const leaveVal = val('leave', 'leave');

                const empInput = document.getElementById('leaveEmployeeInput');
                empInput.value = empVal;
                empInput.required = empVal !== '';

                syncOptionalSelect(document.getElementById('leaveCountryInput'), countryVal);
                syncOptionalSelect(document.getElementById('leaveRoleInput'), roleVal === 'N/A' ? '' : roleVal);
                syncOptionalSelect(document.getElementById('leaveStatusInput'), statusVal === 'N/A' ? '' : statusVal);
                document.getElementById('leaveValueInput').value = leaveVal === 'N/A' ? '' : leaveVal;

                addLeaveModal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }

            function closeAddLeaveModal() {
                if (!addLeaveModal) return;
                addLeaveModal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }

            if (openAddLeaveBtn) {
                openAddLeaveBtn.addEventListener('click', openAddLeaveModal);
            }

            if (editSelectedLeaveBtn) {
                editSelectedLeaveBtn.addEventListener('click', function () {
                    const checked = document.querySelector('#leaves-table .leave-row-checkbox:checked');
                    const targetRow = checked ? checked.closest('tr') : document.querySelector('#leaves-table tbody tr');
                    openEditLeaveModal(targetRow);
                });
            }

            document.querySelectorAll('.edit-single-leave-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    openEditLeaveModal(btn.closest('tr'));
                });
            });

            if (closeAddLeaveBtn) {
                closeAddLeaveBtn.addEventListener('click', closeAddLeaveModal);
            }

            if (addLeaveModal) {
                addLeaveModal.addEventListener('click', function (e) {
                    if (e.target === addLeaveModal) {
                        closeAddLeaveModal();
                    }
                });
            }

            // Modal 2: طلب إجازة
            const requestLeaveModal = document.getElementById('request-leave-modal');
            const openRequestLeaveBtn = document.getElementById('openRequestLeaveBtn');
            const closeRequestLeaveBtn = document.getElementById('closeRequestLeaveBtn');

            function openRequestLeaveModal() {
                if (!requestLeaveModal) return;
                requestLeaveModal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }

            function closeRequestLeaveModal() {
                if (!requestLeaveModal) return;
                requestLeaveModal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }

            if (openRequestLeaveBtn) {
                openRequestLeaveBtn.addEventListener('click', openRequestLeaveModal);
            }

            if (closeRequestLeaveBtn) {
                closeRequestLeaveBtn.addEventListener('click', closeRequestLeaveModal);
            }

            if (requestLeaveModal) {
                requestLeaveModal.addEventListener('click', function (e) {
                    if (e.target === requestLeaveModal) {
                        closeRequestLeaveModal();
                    }
                });
            }

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    if (addLeaveModal && !addLeaveModal.classList.contains('hidden')) {
                        closeAddLeaveModal();
                    }
                    if (requestLeaveModal && !requestLeaveModal.classList.contains('hidden')) {
                        closeRequestLeaveModal();
                    }
                }
            });

            // Paginated Table + Dynamic 10-Row Scroll Rule on Leaves Table
            const table = document.getElementById('leaves-table');
            const wrapper = document.getElementById('leaves-table-wrapper');
            const searchInput = document.getElementById('leavesSearchInput');
            const entriesSelect = document.getElementById('leavesEntriesSelect');
            const paginationEl = document.getElementById('leavesPagination');
            const resultsCountEl = document.getElementById('leavesResultsCount');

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

                const selectAllLeaves = document.getElementById('selectAllLeaves');
                if (selectAllLeaves) {
                    selectAllLeaves.addEventListener('change', function () {
                        table.querySelectorAll('.leave-row-checkbox').forEach(function (cb) {
                            if (cb.closest('tr').style.display !== 'none') {
                                cb.checked = selectAllLeaves.checked;
                            }
                        });
                    });
                }

                async function deleteLeaveRow(row) {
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
                            console.error('Delete leave error:', err);
                        }
                    }
                    row.remove();
                    updateTable();
                }

                document.querySelectorAll('.delete-single-leave-btn').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        deleteLeaveRow(btn.closest('tr'));
                    });
                });

                document.getElementById('deleteSelectedLeavesBtn')?.addEventListener('click', async function () {
                    const checkedRows = Array.from(table.querySelectorAll('.leave-row-checkbox:checked')).map(cb => cb.closest('tr'));
                    for (const row of checkedRows) {
                        await deleteLeaveRow(row);
                    }
                });

                leaveForm?.addEventListener('submit', async function (e) {
                    if (!activeEditLeaveRow) return;
                    e.preventDefault();

                    const updated = {
                        employee: document.getElementById('leaveEmployeeInput').value.trim(),
                        country: document.getElementById('leaveCountryInput').value,
                        role: document.getElementById('leaveRoleInput').value,
                        status: document.getElementById('leaveStatusInput').value,
                        leave: document.getElementById('leaveValueInput').value.trim(),
                    };

                    activeEditLeaveRow.setAttribute('data-employee', updated.employee);
                    activeEditLeaveRow.setAttribute('data-country', updated.country);
                    activeEditLeaveRow.setAttribute('data-role', updated.role);
                    activeEditLeaveRow.setAttribute('data-status', updated.status);
                    activeEditLeaveRow.setAttribute('data-leave', updated.leave);

                    if (activeEditLeaveRow.querySelector('.col-employee')) activeEditLeaveRow.querySelector('.col-employee').textContent = updated.employee;
                    if (activeEditLeaveRow.querySelector('.col-country')) activeEditLeaveRow.querySelector('.col-country').textContent = updated.country;
                    if (activeEditLeaveRow.querySelector('.col-role')) activeEditLeaveRow.querySelector('.col-role').textContent = updated.role || 'N/A';
                    if (activeEditLeaveRow.querySelector('.col-status')) activeEditLeaveRow.querySelector('.col-status').textContent = updated.status || 'N/A';
                    if (activeEditLeaveRow.querySelector('.col-leave')) activeEditLeaveRow.querySelector('.col-leave').textContent = updated.leave || 'N/A';

                    updateTable();

                    const targetUrl = activeEditLeaveRow.getAttribute('data-update-url') || this.getAttribute('action');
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
                            console.error('Update leave error:', err);
                        }
                    }

                    closeAddLeaveModal();
                });

                updateTable();
            }
        });
    </script>
@endpush