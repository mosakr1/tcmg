@extends('layouts.dashboard')

@section('title', 'المحكمة - TCMG')

@section('content')
    @php
        $courtsList = $courts ?? [];
        $courtsTotal = $courtsTotal ?? count($courtsList);
        $categoryOptions = $courtCategoryOptions ?? [
            'محكمة ابتدائية',
            'محكمة استئناف',
            'محكمة أسرة',
            'محكمة إدارية',
            'محكمة جنايات',
        ];
        $countriesList = $countries ?? [
            'مصر',
            'السعودية',
            'الإمارات',
            'الكويت',
            'قطر',
            'البحرين',
            'عُمان',
        ];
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
                <h2 class="text-lg font-bold text-white text-right">المحاكم</h2>
            </div>

            <div class="p-6 space-y-4 min-w-0">
                <!-- Toolbar: Left (Entries + Search) | Right (+ Add, Edit, Delete) -->
                <div dir="ltr" class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <div class="relative">
                            <select id="courtsEntriesSelect" dir="rtl" aria-label="المدخلات"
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
                            <input type="text" id="courtsSearchInput" placeholder="Search..." dir="ltr"
                                class="w-full h-9 bg-[#172440] border border-[#283b61] text-white placeholder:text-slate-400 text-xs rounded-md pl-8 pr-3 focus:outline-none focus:border-[#9a6b2f]">
                            <svg class="w-3.5 h-3.5 text-slate-400 pointer-events-none absolute left-2.5 top-1/2 -translate-y-1/2"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button" id="openAddCourtBtn" title="إضافة محكمة"
                            class="w-9 h-9 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-200 hover:text-white flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                            </svg>
                        </button>

                        <button type="button" id="editSelectedCourtBtn" title="تعديل"
                            class="w-9 h-9 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-200 hover:text-white flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </button>

                        <button type="button" id="deleteSelectedCourtsBtn" title="حذف المحدد"
                                class="w-9 h-9 rounded-md bg-[#172440] hover:bg-[#8b2635]/40 border border-[#283b61] text-slate-200 hover:text-white flex items-center justify-center transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Courts Table -->
                    <div id="courts-table-wrapper" dir="rtl"
                        class="w-full overflow-x-auto no-scrollbar border border-[#1e2d4a]/50 rounded-lg">
                        <table id="courts-table" class="w-full text-xs border-collapse whitespace-nowrap">
                            <thead class="sticky top-0 z-10 bg-[#121d33]">
                                <tr class="border-b border-[#283b61] text-slate-200 font-semibold">
                                    <th class="py-3 px-2.5 text-right w-36 min-w-[144px]">
                                        <div class="flex items-center justify-start gap-2">
                                            <input type="checkbox" class="tcmg-checkbox" id="selectAllCourts">
                                            <span>المحكمة</span>
                                        </div>
                                    </th>
                                    <th class="py-3 px-2.5 text-center w-24 min-w-[96px]">البلد</th>
                                    <th class="py-3 px-2.5 text-center w-36 min-w-[144px]">المحافظة/الولاية</th>
                                    <th class="py-3 px-2.5 text-center w-36 min-w-[144px]">قسم/مركز الشرطة</th>
                                    <th class="py-3 px-2.5 text-center w-32 min-w-[128px]">فئة المحكمة</th>
                                    <th class="py-3 px-1 w-full"></th>
                                    <th class="py-3 px-1.5 text-center w-12 min-w-[48px]">تعديل</th>
                                    <th class="py-3 px-1.5 text-center w-12 min-w-[48px]">حذف</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#1e2d4a]/60 text-slate-200 font-semibold">
                                @foreach ($courtsList as $court)
                                    @php
                                        $courtId = $court['id'] ?? $loop->index;
                                        $courtDeleteUrl = isset($court['id']) && \Illuminate\Support\Facades\Route::has('courts.destroy')
                                            ? route('courts.destroy', $court['id'])
                                            : '';
                                        $courtUpdateUrl = isset($court['id']) && \Illuminate\Support\Facades\Route::has('courts.update')
                                            ? route('courts.update', $court['id'])
                                            : '';
                                    @endphp
                                    <tr class="hover:bg-[#172440]/50 transition"
                                        data-id="{{ $courtId }}"
                                        data-name="{{ $court['name'] ?? '' }}"
                                        data-country="{{ $court['country'] ?? '' }}"
                                        data-governorate="{{ $court['governorate'] ?? '' }}"
                                        data-police-station="{{ $court['police_station'] ?? '' }}"
                                        data-category="{{ $court['category'] ?? '' }}"
                                        data-delete-url="{{ $courtDeleteUrl }}"
                                        data-update-url="{{ $courtUpdateUrl }}">
                                        <td class="py-3 px-2.5 text-right w-36 min-w-[144px]">
                                            <div class="flex items-center justify-start gap-2">
                                                <input type="checkbox" class="tcmg-checkbox court-row-checkbox" value="{{ $courtId }}">
                                                <span class="col-name">{{ $court['name'] ?? '' }}</span>
                                            </div>
                                        </td>
                                        <td class="py-3 px-2.5 text-center w-24 min-w-[96px] col-country">{{ $court['country'] ?? '' }}</td>
                                        <td class="py-3 px-2.5 text-center font-mono text-[11px] w-36 min-w-[144px] col-governorate">
                                            {{ $court['governorate'] ?? 'N/A' }}</td>
                                        <td class="py-3 px-2.5 text-center font-mono text-[11px] w-36 min-w-[144px] col-police-station">
                                            {{ $court['police_station'] ?? 'N/A' }}</td>
                                        <td class="py-3 px-2.5 text-center font-mono text-[11px] w-32 min-w-[128px] col-category">
                                            {{ $court['category'] ?? 'N/A' }}</td>
                                        <td class="py-3 px-1 w-full"></td>
                                        <td class="py-3 px-1.5 text-center w-12 min-w-[48px]">
                                            <button type="button" title="تعديل"
                                                class="edit-single-court-btn inline-flex items-center justify-center p-1 text-slate-300 hover:text-white transition">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </button>
                                        </td>
                                        <td class="py-3 px-1.5 text-center w-12 min-w-[48px]">
                                            <button type="button" title="حذف"
                                                class="delete-single-court-btn inline-flex items-center justify-center p-1 text-slate-300 hover:text-red-400 transition">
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
                        <div id="courtsPagination" class="flex items-center gap-1.5"></div>
                        <div dir="rtl"><span id="courtsResultsCount">{{ $courtsTotal }}</span> من النتائج</div>
                    </div>
                </div>
            </section>

            <!-- Modal: إضافة / تعديل محكمة (مطابقة لحقول الجدول فقط) -->
            <div id="add-court-modal" dir="rtl"
                class="hidden fixed inset-0 z-50 bg-[#050914]/80 overflow-y-auto p-4 sm:p-6 flex items-start justify-center">
                <div class="w-full max-w-4xl my-6 bg-[#121d33] rounded-xl border border-[#283b61] shadow-2xl overflow-hidden">
                    <div class="px-7 py-5 border-b border-[#1e2d4a]/80 flex items-center justify-between gap-4">
                        <h2 id="courtModalTitle" class="text-xl font-bold text-white text-right">إضافة محكمة</h2>
                        <button type="button" id="closeAddCourtBtn" title="إغلاق"
                            class="w-8 h-8 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-300 hover:text-white flex items-center justify-center text-sm transition">
                            ✕
                        </button>
                    </div>

                    <form id="courtForm" action="{{ route('courts.store') }}" method="POST" class="p-7 space-y-6">
                        @csrf
                        <input type="hidden" name="_method" id="courtFormMethod" value="POST">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-5">
                            <!-- المحكمة -->
                            <div>
                                <label class="block text-xs font-semibold text-white mb-2 text-right">المحكمة</label>
                                <input type="text" name="name" id="courtNameInput" required placeholder="المحكمة"
                                    class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                            </div>

                            <!-- البلد -->
                            <div>
                                <label class="block text-xs font-semibold text-white mb-2 text-right">البلد</label>
                                <select name="country" id="courtCountryInput" required
                                    class="w-full h-11 bg-white text-slate-900 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                    <option value="">البلد</option>
                                    @foreach ($countriesList as $countryOpt)
                                        <option value="{{ $countryOpt }}">{{ $countryOpt }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- المحافظة/الولاية -->
                            <div>
                                <label class="block text-xs font-semibold text-white mb-2 text-right">المحافظة/الولاية</label>
                                <input type="text" name="governorate" id="courtGovernorateInput" placeholder="المحافظة/الولاية"
                                    class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                            </div>

                            <!-- قسم/مركز الشرطة -->
                            <div>
                                <label class="block text-xs font-semibold text-white mb-2 text-right">قسم/مركز الشرطة</label>
                                <input type="text" name="police_station" id="courtPoliceStationInput" placeholder="قسم/مركز الشرطة"
                                    class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                            </div>

                            <!-- فئة المحكمة -->
                            <div class="md:col-span-2">
                                <label class="block text-xs font-semibold text-white mb-2 text-right">فئة المحكمة</label>
                                <select name="category" id="courtCategoryInput" required
                                    class="w-full h-11 bg-white text-slate-900 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                    <option value="">فئة المحكمة</option>
                                    @foreach ($categoryOptions as $catOpt)
                                        <option value="{{ $catOpt }}">{{ $catOpt }}</option>
                                    @endforeach
                                </select>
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
            const addCourtModal = document.getElementById('add-court-modal');
            const courtForm = document.getElementById('courtForm');
            const openAddCourtBtn = document.getElementById('openAddCourtBtn');
            const editSelectedCourtBtn = document.getElementById('editSelectedCourtBtn');
            const closeAddCourtBtn = document.getElementById('closeAddCourtBtn');
            let activeEditCourtRow = null;
            let refreshCourtsTable = null;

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

            function openAddCourtModal() {
                if (!addCourtModal || !courtForm) return;
                activeEditCourtRow = null;
                document.getElementById('courtModalTitle').textContent = 'إضافة محكمة';
                courtForm.action = "{{ route('courts.store') }}";
                document.getElementById('courtFormMethod').value = 'POST';

                const nameInput = document.getElementById('courtNameInput');
                nameInput.value = '';
                nameInput.required = true;

                const countrySelect = document.getElementById('courtCountryInput');
                countrySelect.value = '';
                countrySelect.required = true;

                document.getElementById('courtGovernorateInput').value = '';
                document.getElementById('courtPoliceStationInput').value = '';

                const categorySelect = document.getElementById('courtCategoryInput');
                categorySelect.value = '';
                categorySelect.required = true;

                addCourtModal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }

            function openEditCourtModal(row) {
                if (!row || !addCourtModal || !courtForm) return;
                activeEditCourtRow = row;
                document.getElementById('courtModalTitle').textContent = 'تعديل محكمة';

                const updateUrl = row.getAttribute('data-update-url') || '';
                if (updateUrl) {
                    courtForm.action = updateUrl;
                }
                document.getElementById('courtFormMethod').value = 'PUT';

                const val = (attr, cls) => row.getAttribute('data-' + attr) ?? row.querySelector('.col-' + cls)?.textContent.trim() ?? '';

                const nameVal = val('name', 'name');
                const countryVal = val('country', 'country');
                const govVal = val('governorate', 'governorate');
                const stationVal = val('police-station', 'police-station');
                const catVal = val('category', 'category');

                const nameInput = document.getElementById('courtNameInput');
                nameInput.value = nameVal;
                nameInput.required = nameVal !== '';

                syncOptionalSelect(document.getElementById('courtCountryInput'), countryVal);
                document.getElementById('courtGovernorateInput').value = govVal === 'N/A' ? '' : govVal;
                document.getElementById('courtPoliceStationInput').value = stationVal === 'N/A' ? '' : stationVal;
                syncOptionalSelect(document.getElementById('courtCategoryInput'), catVal === 'N/A' ? '' : catVal);

                addCourtModal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }

            function closeAddCourtModal() {
                if (!addCourtModal) return;
                addCourtModal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }

            if (openAddCourtBtn) {
                openAddCourtBtn.addEventListener('click', openAddCourtModal);
            }

            if (editSelectedCourtBtn) {
                editSelectedCourtBtn.addEventListener('click', function () {
                    const checked = document.querySelector('#courts-table .court-row-checkbox:checked');
                    const targetRow = checked ? checked.closest('tr') : document.querySelector('#courts-table tbody tr');
                    openEditCourtModal(targetRow);
                });
            }

            document.querySelectorAll('.edit-single-court-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    openEditCourtModal(btn.closest('tr'));
                });
            });

            if (closeAddCourtBtn) {
                closeAddCourtBtn.addEventListener('click', closeAddCourtModal);
            }

            if (addCourtModal) {
                addCourtModal.addEventListener('click', function (e) {
                    if (e.target === addCourtModal) {
                        closeAddCourtModal();
                    }
                });
            }

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && addCourtModal && !addCourtModal.classList.contains('hidden')) {
                    closeAddCourtModal();
                }
            });

            // Paginated Table + Dynamic 10-Row Scroll Rule on Courts Table
            const table = document.getElementById('courts-table');
            const wrapper = document.getElementById('courts-table-wrapper');
            const searchInput = document.getElementById('courtsSearchInput');
            const entriesSelect = document.getElementById('courtsEntriesSelect');
            const paginationEl = document.getElementById('courtsPagination');
            const resultsCountEl = document.getElementById('courtsResultsCount');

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

                refreshCourtsTable = updateTable;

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

                const selectAllCourts = document.getElementById('selectAllCourts');
                if (selectAllCourts) {
                    selectAllCourts.addEventListener('change', function () {
                        table.querySelectorAll('.court-row-checkbox').forEach(function (cb) {
                            if (cb.closest('tr').style.display !== 'none') {
                                cb.checked = selectAllCourts.checked;
                            }
                        });
                    });
                }

                async function deleteCourtRow(row) {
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
                            console.error('Delete court error:', err);
                        }
                    }
                    row.remove();
                    updateTable();
                }

                document.querySelectorAll('.delete-single-court-btn').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        deleteCourtRow(btn.closest('tr'));
                    });
                });

                document.getElementById('deleteSelectedCourtsBtn')?.addEventListener('click', async function () {
                    const checkedRows = Array.from(table.querySelectorAll('.court-row-checkbox:checked')).map(cb => cb.closest('tr'));
                    for (const row of checkedRows) {
                        await deleteCourtRow(row);
                    }
                });

                courtForm?.addEventListener('submit', async function (e) {
                    if (!activeEditCourtRow) return;
                    e.preventDefault();

                    const updated = {
                        name: document.getElementById('courtNameInput').value.trim(),
                        country: document.getElementById('courtCountryInput').value,
                        governorate: document.getElementById('courtGovernorateInput').value.trim(),
                        policeStation: document.getElementById('courtPoliceStationInput').value.trim(),
                        category: document.getElementById('courtCategoryInput').value,
                    };

                    activeEditCourtRow.setAttribute('data-name', updated.name);
                    activeEditCourtRow.setAttribute('data-country', updated.country);
                    activeEditCourtRow.setAttribute('data-governorate', updated.governorate);
                    activeEditCourtRow.setAttribute('data-police-station', updated.policeStation);
                    activeEditCourtRow.setAttribute('data-category', updated.category);

                    if (activeEditCourtRow.querySelector('.col-name')) activeEditCourtRow.querySelector('.col-name').textContent = updated.name;
                    if (activeEditCourtRow.querySelector('.col-country')) activeEditCourtRow.querySelector('.col-country').textContent = updated.country;
                    if (activeEditCourtRow.querySelector('.col-governorate')) activeEditCourtRow.querySelector('.col-governorate').textContent = updated.governorate || 'N/A';
                    if (activeEditCourtRow.querySelector('.col-police-station')) activeEditCourtRow.querySelector('.col-police-station').textContent = updated.policeStation || 'N/A';
                    if (activeEditCourtRow.querySelector('.col-category')) activeEditCourtRow.querySelector('.col-category').textContent = updated.category || 'N/A';

                    updateTable();

                    const targetUrl = activeEditCourtRow.getAttribute('data-update-url') || this.getAttribute('action');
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
                            console.error('Update court error:', err);
                        }
                    }

                    closeAddCourtModal();
                });

                updateTable();
            }
        });
    </script>
@endpush