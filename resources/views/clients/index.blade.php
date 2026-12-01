@extends('layouts.dashboard')

@section('title', 'العملاء - TCMG')

@section('content')
    @php
        $clientsList = $clients ?? [];
        $countriesList = $countries ?? ['مصر', 'السعودية', 'الإمارات', 'الكويت', 'قطر', 'الأردن'];
        $categoriesList = ['عميل', 'محامي'];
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

        <!-- Row 1: Clients Bar Chart (8 cols Left) + Client Nationalities Pie Chart (4 cols Right) -->
        <div dir="ltr" class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            <!-- Clients Bar Chart (Left in LTR) -->
            <div class="lg:col-span-8 bg-[#121d33] rounded-xl p-5 border border-[#1e2d4a]/50 flex flex-col justify-between">
                <div class="flex items-start justify-between gap-4 mb-3">
                    <div dir="ltr" class="space-y-1.5 text-xs text-slate-200 pt-1">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-[#9a6b2f] inline-block"></span>
                            <span dir="rtl">شركات و مؤسسات</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-white inline-block"></span>
                            <span dir="rtl">أفراد</span>
                        </div>
                    </div>

                    <div dir="rtl" class="text-right">
                        <h2 class="text-lg font-bold text-white leading-snug">العملاء</h2>
                        <p class="text-xs text-slate-300 mt-0.5">من ١ مارس إلى ١١ مارس</p>
                    </div>
                </div>

                <div class="relative h-52 w-full">
                    <canvas id="clientsSectionBarChart"></canvas>
                </div>
            </div>

            <!-- Client Nationalities Pie Chart: square card only -->
            <div
                class="lg:col-span-4 aspect-square bg-[#121d33] rounded-xl p-5 border border-[#1e2d4a]/50 flex flex-col overflow-visible">

                <!-- Header: Legend on the left, title on the right -->
                <div dir="ltr" class="flex items-start justify-between gap-2 shrink-0">
                    <div dir="ltr" class="space-y-1.5 text-[11px] text-slate-200 shrink-0">
                        @foreach ($nationalitiesChart['labels'] as $index => $natLabel)
                            <div class="flex items-center justify-start gap-2">
                                <span class="w-3 h-3 rounded-full inline-block shrink-0"
                                    style="background-color: {{ $nationalitiesChart['colors'][$index] }}"></span>
                                <span dir="rtl">{{ $natLabel }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div dir="rtl" class="text-right z-10">
                        <h2 class="text-lg font-bold text-white leading-snug">جنسيات العملاء</h2>
                        <p class="text-xs text-slate-300 mt-0.5">من ١ مارس إلى ١١ مارس</p>
                    </div>
                </div>

                <!-- Chart area fills the remaining space inside the square card -->
                <div class="relative flex-1 min-h-[145px] w-full mt-1 overflow-visible">
                    <canvas id="nationalitiesPieChart" class="block w-full h-full"></canvas>
                </div>
            </div>
        </div>

        <!-- Row 2: قائمة العملاء -->
        <section class="bg-[#121d33] rounded-xl border border-[#1e2d4a]/50 overflow-hidden w-full max-w-full min-w-0">
            <div class="px-6 py-4 border-b border-[#1e2d4a]/60 flex items-center justify-between gap-4">
                <h2 class="text-lg font-bold text-white text-right">قائمة العملاء</h2>
            </div>

            <div class="p-6 space-y-4 min-w-0">
                <!-- Toolbar: Left (Entries + Search) | Right (+ Add, Edit, Delete) -->
                <div dir="ltr" class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <div class="relative">
                            <select id="clientsEntriesSelect" dir="rtl" aria-label="المدخلات"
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
                            <input type="text" id="clientsSearchInput" placeholder="Search..." dir="ltr"
                                class="w-full h-9 bg-[#172440] border border-[#283b61] text-white placeholder:text-slate-400 text-xs rounded-md pl-8 pr-3 focus:outline-none focus:border-[#9a6b2f]">
                            <svg class="w-3.5 h-3.5 text-slate-400 pointer-events-none absolute left-2.5 top-1/2 -translate-y-1/2"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button" id="openAddClientBtn" onclick="openAddClientModal()" title="إضافة عميل"
                            class="w-9 h-9 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-200 hover:text-white flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                            </svg>
                        </button>

                        <button type="button" id="editSelectedClientBtn" title="تعديل"
                            class="w-9 h-9 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-200 hover:text-white flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </button>

                        <button type="button" id="deleteSelectedClientsBtn" title="حذف المحدد"
                            class="w-9 h-9 rounded-md bg-[#172440] hover:bg-[#8b2635]/40 border border-[#283b61] text-slate-200 hover:text-white flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Clients Table -->
                <div id="clients-table-wrapper" dir="rtl"
                    class="w-full overflow-x-auto no-scrollbar border border-[#1e2d4a]/50 rounded-lg">
                    <table id="clients-table" class="w-full text-xs border-collapse whitespace-nowrap">
                        <thead class="sticky top-0 z-10 bg-[#121d33]">
                            <tr class="border-b border-[#283b61] text-slate-200 font-semibold">
                                <th class="py-3 px-2.5 text-right w-28 min-w-[112px]">
                                    <div class="flex items-center justify-start gap-2">
                                        <input type="checkbox" class="tcmg-checkbox" id="selectAllClients">
                                        <span>الاسم</span>
                                    </div>
                                </th>
                                <th class="py-3 px-2.5 text-center w-24 min-w-[96px]">البلد</th>
                                <th class="py-3 px-2.5 text-center w-28 min-w-[112px]">الفئة</th>
                                <th class="py-3 px-2.5 text-center w-28 min-w-[112px]">رقم التواصل</th>
                                <th class="py-3 px-2.5 text-center w-40 min-w-[160px]">البريد الالكتروني</th>
                                <th class="py-3 px-1 w-full"></th>
                                <th class="py-3 px-1.5 text-center w-12 min-w-[48px]">تعديل</th>
                                <th class="py-3 px-1.5 text-center w-12 min-w-[48px]">حذف</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#1e2d4a]/60 text-slate-200 font-semibold">
                            @foreach ($clientsList as $client)
                                @php
                                    $clientId = $client['id'] ?? $loop->index;
                                    $clientDeleteUrl = isset($client['id']) && \Illuminate\Support\Facades\Route::has('clients.destroy')
                                        ? route('clients.destroy', $client['id'])
                                        : '';
                                    $clientUpdateUrl = isset($client['id']) && \Illuminate\Support\Facades\Route::has('clients.update')
                                        ? route('clients.update', $client['id'])
                                        : '';
                                @endphp
                                <tr class="hover:bg-[#172440]/50 transition" data-id="{{ $clientId }}"
                                    data-name="{{ $client['name'] ?? '' }}" data-country="{{ $client['country'] ?? '' }}"
                                    data-category="{{ $client['category'] ?? '' }}" data-phone="{{ $client['phone'] ?? '' }}"
                                    data-email="{{ $client['email'] ?? '' }}" data-delete-url="{{ $clientDeleteUrl }}"
                                    data-update-url="{{ $clientUpdateUrl }}">
                                    <td class="py-3 px-2.5 text-right w-28 min-w-[112px]">
                                        <div class="flex items-center justify-start gap-2">
                                            <input type="checkbox" class="tcmg-checkbox client-row-checkbox"
                                                value="{{ $clientId }}">
                                            <span class="col-name">{{ $client['name'] ?? '' }}</span>
                                        </div>
                                    </td>
                                    <td class="py-3 px-2.5 text-center w-24 min-w-[96px] col-country">
                                        {{ $client['country'] ?? '' }}</td>
                                    <td class="py-3 px-2.5 text-center font-mono text-[11px] w-28 min-w-[112px] col-category">
                                        {{ $client['category'] ?? '' }}
                                    </td>
                                    <td class="py-3 px-2.5 text-center font-mono text-[11px] w-28 min-w-[112px] col-phone">
                                        {{ $client['phone'] ?? '' }}
                                    </td>
                                    <td class="py-3 px-2.5 text-center font-mono text-[11px] w-40 min-w-[160px] col-email">
                                        {{ $client['email'] ?? '' }}
                                    </td>
                                    <td class="py-3 px-1 w-full"></td>
                                    <td class="py-3 px-1.5 text-center w-12 min-w-[48px]">
                                        <button type="button" title="تعديل"
                                            class="edit-single-client-btn inline-flex items-center justify-center p-1 text-slate-300 hover:text-white transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                    </td>
                                    <td class="py-3 px-1.5 text-center w-12 min-w-[48px]">
                                        <button type="button" title="حذف"
                                            class="delete-single-client-btn inline-flex items-center justify-center p-1 text-slate-300 hover:text-red-400 transition">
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
                    <div id="clientsPagination" class="flex items-center gap-1.5"></div>
                    <div dir="rtl"><span id="clientsResultsCount">{{ count($clientsList) }}</span> من النتائج</div>
                </div>
            </div>
        </section>
    </div>

    <!-- Modal: إضافة / تعديل عميل (بدون بلور) -->
    <div id="addClientModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#050914]/80 p-4">
        <div class="w-full max-w-4xl bg-[#121d33] border border-[#283b61] rounded-xl overflow-hidden shadow-2xl">
            <div class="px-8 py-5 border-b border-[#283b61]/70 flex items-center justify-between">
                <h3 id="clientModalTitle" class="text-xl font-bold text-white">إضافة عميل</h3>
                <button type="button" onclick="closeAddClientModal()"
                    class="text-slate-400 hover:text-white text-lg leading-none">&times;</button>
            </div>

            <form id="clientForm" action="{{ route('clients.store') }}" method="POST" class="p-8 space-y-6">
                @csrf
                <input type="hidden" name="_method" id="clientFormMethod" value="POST">

                <div dir="ltr" class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-6">
                    <!-- Left Col in LTR (البلد، البريد الالكتروني) -->
                    <div dir="rtl" class="space-y-6">
                        <div>
                            <label class="block text-xs font-semibold text-white mb-2 text-right">البلد</label>
                            <div class="relative">
                                <select name="country" id="clientCountry" required
                                    class="w-full h-11 appearance-none bg-white text-slate-900 text-xs rounded-md pr-4 pl-10 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                    <option value="" class="text-slate-400">البلد</option>
                                    @foreach ($countriesList as $country)
                                        <option value="{{ $country }}">{{ $country }}</option>
                                    @endforeach
                                </select>
                                <svg class="w-4 h-4 text-slate-600 pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2"
                                    fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-white mb-2 text-right">البريد الالكتروني</label>
                            <div class="relative">
                                <input type="email" name="email" id="clientEmail" placeholder="البريد الالكتروني"
                                    class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md pr-4 pl-10 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                <svg class="w-4 h-4 text-slate-600 pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2"
                                    fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Right Col in LTR (الاسم، رقم التواصل، الفئة) -->
                    <div dir="rtl" class="space-y-6">
                        <div>
                            <label class="block text-xs font-semibold text-white mb-2 text-right">الاسم</label>
                            <div class="relative">
                                <input type="text" name="name" id="clientName" required placeholder="الاسم"
                                    class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md pr-4 pl-10 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                <svg class="w-4 h-4 text-slate-600 pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2"
                                    fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-white mb-2 text-right">رقم التواصل</label>
                            <div class="relative">
                                <input type="text" name="phone" id="clientPhone" placeholder="الرقم"
                                    class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md pr-4 pl-10 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                <svg class="w-4 h-4 text-slate-600 pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2"
                                    fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-white mb-2 text-right">الفئة</label>
                            <div class="relative">
                                <select name="category" id="clientCategory" required
                                    class="w-full h-11 appearance-none bg-white text-slate-900 text-xs rounded-md pr-4 pl-10 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                    <option value="" class="text-slate-400">الفئة</option>
                                    @foreach ($categoriesList as $cat)
                                        <option value="{{ $cat }}">{{ $cat }}</option>
                                    @endforeach
                                </select>
                                <svg class="w-4 h-4 text-slate-600 pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2"
                                    fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-white text-sm font-semibold transition">
                        <span>حفظ</span>
                        <span>&larr;</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        let activeEditClientRow = null;
        let refreshClientsTable = null;

        function openAddClientModal() {
            activeEditClientRow = null;
            const modal = document.getElementById('addClientModal');
            const form = document.getElementById('clientForm');
            if (!modal || !form) return;

            document.getElementById('clientModalTitle').textContent = 'إضافة عميل';
            form.action = "{{ route('clients.store') }}";
            document.getElementById('clientFormMethod').value = 'POST';

            const nameInput = document.getElementById('clientName');
            nameInput.value = '';
            nameInput.required = true;

            const countrySelect = document.getElementById('clientCountry');
            countrySelect.value = '';
            countrySelect.required = true;

            const categorySelect = document.getElementById('clientCategory');
            categorySelect.value = '';
            categorySelect.required = true;

            document.getElementById('clientPhone').value = '';
            document.getElementById('clientEmail').value = '';

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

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

        function openEditClientModal(row) {
            if (!row) return;
            activeEditClientRow = row;
            const modal = document.getElementById('addClientModal');
            const form = document.getElementById('clientForm');
            if (!modal || !form) return;

            const name = row.getAttribute('data-name') ?? row.querySelector('.col-name')?.textContent.trim() ?? '';
            const country = row.getAttribute('data-country') ?? row.querySelector('.col-country')?.textContent.trim() ?? '';
            const category = row.getAttribute('data-category') ?? row.querySelector('.col-category')?.textContent.trim() ?? '';
            const phone = row.getAttribute('data-phone') ?? row.querySelector('.col-phone')?.textContent.trim() ?? '';
            const email = row.getAttribute('data-email') ?? row.querySelector('.col-email')?.textContent.trim() ?? '';
            const updateUrl = row.getAttribute('data-update-url') || '';

            document.getElementById('clientModalTitle').textContent = 'تعديل عميل';
            if (updateUrl) {
                form.action = updateUrl;
            }
            document.getElementById('clientFormMethod').value = 'PUT';

            const nameInput = document.getElementById('clientName');
            nameInput.value = name;
            nameInput.required = name !== '';

            syncOptionalSelect(document.getElementById('clientCountry'), country);
            syncOptionalSelect(document.getElementById('clientCategory'), category);

            document.getElementById('clientPhone').value = phone;
            document.getElementById('clientEmail').value = email;

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeAddClientModal() {
            const modal = document.getElementById('addClientModal');
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.addEventListener('DOMContentLoaded', function () {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
            const gridColor = 'rgba(148, 163, 184, 0.22)';
            const tickColor = '#cbd5e1';

            // Clients Bar Chart
            const clientsBarData = @json($clientsBarChart);
            new Chart(document.getElementById('clientsSectionBarChart'), {
                type: 'bar',
                data: {
                    labels: clientsBarData.labels,
                    datasets: [
                        {
                            label: 'شركات و مؤسسات',
                            data: clientsBarData.companies,
                            backgroundColor: '#9a6b2f',
                            barPercentage: 0.78,
                            categoryPercentage: 0.52,
                        },
                        {
                            label: 'أفراد',
                            data: clientsBarData.individuals,
                            backgroundColor: '#ffffff',
                            barPercentage: 0.78,
                            categoryPercentage: 0.52,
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
                            max: 60,
                            grid: { color: gridColor },
                            ticks: {
                                stepSize: 15,
                                color: tickColor,
                                font: { family: 'Cairo', size: 11 },
                            },
                        },
                    },
                },
            });

            // Nationalities Pie Chart
            const natData = @json($nationalitiesChart);
            const natCanvas = document.getElementById('nationalitiesPieChart');

            if (natCanvas) {
                const natCalloutPlugin = {
                    id: 'natCalloutLinesAndLabels',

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
                    }
                };

                new Chart(natCanvas, {
                    type: 'pie',

                    data: {
                        labels: [
                            'مصر', 'السعودية', 'البحرين', 'قطر', 'عُمان', 'الإمارات', 'الكويت'
                        ],
                        datasets: [{
                            data: natData.values,
                            backgroundColor: natData.pieColors,
                            borderColor: '#ffffff',
                            borderWidth: 1.2,
                            hoverOffset: 0
                        }]
                    },

                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        animation: false,
                        layout: {
                            padding: {
                                top: 20,
                                right: 34,
                                bottom: 18,
                                left: 34
                            }
                        },
                        radius: '100%',
                        plugins: {
                            legend: { display: false },
                            tooltip: { enabled: true }
                        }
                    },

                    plugins: [natCalloutPlugin]
                });
            }

            // Paginated Table + Dynamic 10-Row Scroll Rule on Clients Table
            const table = document.getElementById('clients-table');
            const wrapper = document.getElementById('clients-table-wrapper');
            const searchInput = document.getElementById('clientsSearchInput');
            const entriesSelect = document.getElementById('clientsEntriesSelect');
            const paginationEl = document.getElementById('clientsPagination');
            const resultsCountEl = document.getElementById('clientsResultsCount');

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

                refreshClientsTable = updateTable;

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

                const selectAllClients = document.getElementById('selectAllClients');
                if (selectAllClients) {
                    selectAllClients.addEventListener('change', function () {
                        table.querySelectorAll('.client-row-checkbox').forEach(function (cb) {
                            if (cb.closest('tr').style.display !== 'none') {
                                cb.checked = selectAllClients.checked;
                            }
                        });
                    });
                }

                async function deleteClientRow(row) {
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
                            console.error('Delete client error:', err);
                        }
                    }
                    row.remove();
                    updateTable();
                }

                document.querySelectorAll('.edit-single-client-btn').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        openEditClientModal(btn.closest('tr'));
                    });
                });

                document.getElementById('editSelectedClientBtn')?.addEventListener('click', function () {
                    const checked = table.querySelector('.client-row-checkbox:checked');
                    const targetRow = checked ? checked.closest('tr') : table.querySelector('tbody tr');
                    openEditClientModal(targetRow);
                });

                document.querySelectorAll('.delete-single-client-btn').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        deleteClientRow(btn.closest('tr'));
                    });
                });

                document.getElementById('deleteSelectedClientsBtn')?.addEventListener('click', async function () {
                    const checkedRows = Array.from(table.querySelectorAll('.client-row-checkbox:checked')).map(cb => cb.closest('tr'));
                    for (const row of checkedRows) {
                        await deleteClientRow(row);
                    }
                });

                document.getElementById('clientForm')?.addEventListener('submit', async function (e) {
                    if (!activeEditClientRow) return;
                    e.preventDefault();

                    const updatedValues = {
                        name: document.getElementById('clientName').value.trim(),
                        country: document.getElementById('clientCountry').value,
                        category: document.getElementById('clientCategory').value,
                        phone: document.getElementById('clientPhone').value.trim(),
                        email: document.getElementById('clientEmail').value.trim()
                    };

                    activeEditClientRow.setAttribute('data-name', updatedValues.name);
                    activeEditClientRow.setAttribute('data-country', updatedValues.country);
                    activeEditClientRow.setAttribute('data-category', updatedValues.category);
                    activeEditClientRow.setAttribute('data-phone', updatedValues.phone);
                    activeEditClientRow.setAttribute('data-email', updatedValues.email);

                    if (activeEditClientRow.querySelector('.col-name')) activeEditClientRow.querySelector('.col-name').textContent = updatedValues.name;
                    if (activeEditClientRow.querySelector('.col-country')) activeEditClientRow.querySelector('.col-country').textContent = updatedValues.country;
                    if (activeEditClientRow.querySelector('.col-category')) activeEditClientRow.querySelector('.col-category').textContent = updatedValues.category;
                    if (activeEditClientRow.querySelector('.col-phone')) activeEditClientRow.querySelector('.col-phone').textContent = updatedValues.phone;
                    if (activeEditClientRow.querySelector('.col-email')) activeEditClientRow.querySelector('.col-email').textContent = updatedValues.email;

                    updateTable();

                    const targetUrl = activeEditClientRow.getAttribute('data-update-url') || this.getAttribute('action');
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
                            console.error('Update client error:', err);
                        }
                    }

                    closeAddClientModal();
                });

                updateTable();
            }

            const modal = document.getElementById('addClientModal');
            if (modal) {
                modal.addEventListener('click', function (e) {
                    if (e.target === modal) {
                        closeAddClientModal();
                    }
                });
            }
        });
    </script>
@endpush