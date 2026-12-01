@extends('layouts.dashboard')

@section('title', 'الصفحة الرئيسية - TCMG')

@section('content')
<div class="space-y-5">
    <!-- Row 1: Cases Line Chart (8 cols) + Calendar Widget (4 cols) -->
    <div dir="ltr" class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <!-- Cases Line Chart Card (Left in LTR / Left in Screenshot) -->
        <div class="lg:col-span-8 bg-[#121d33] rounded-xl p-5 border border-[#1e2d4a]/40 flex flex-col justify-between">
            <div class="flex items-start justify-between gap-4 mb-3">
                <!-- Legend (Left inside card: dot on left, aligned from dot) -->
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

                <!-- Title & Date Range (Right inside card) -->
                <div dir="rtl" class="text-right">
                    <h2 class="text-lg font-bold text-white leading-snug">القضايا</h2>
                    <p class="text-xs text-slate-300 mt-0.5">من ١ مارس إلى ١١ مارس</p>
                </div>
            </div>

            <div class="relative h-56 w-full">
                <canvas id="casesLineChart"></canvas>
            </div>
        </div>

        <!-- Calendar Card (Right in LTR / Right next to Sidebar in Screenshot) -->
        <div class="lg:col-span-4 bg-[#121d33] rounded-xl p-5 border border-[#1e2d4a]/40 flex flex-col justify-between select-none">
            <div class="flex items-center justify-between px-1 mb-4">
                <button type="button" id="prevMonthBtn" class="text-slate-300 hover:text-white p-1 transition" aria-label="الشهر السابق">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>

                <span id="calendarMonthLabel" class="text-sm font-bold text-white tracking-wide">
                    Mar 2024
                </span>

                <button type="button" id="nextMonthBtn" class="text-slate-300 hover:text-white p-1 transition" aria-label="الشهر التالي">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>

            <div class="grid grid-cols-7 text-center text-[11px] font-medium text-slate-300 mb-2">
                <div>Sun</div>
                <div>Mon</div>
                <div>Tue</div>
                <div>Wed</div>
                <div>Thu</div>
                <div>Fri</div>
                <div>Sat</div>
            </div>

            <div id="calendarDaysGrid" class="grid grid-cols-7 gap-y-1.5 text-center text-xs"></div>
        </div>
    </div>

    <!-- Row 2: 4 KPI Stat Cards (Ordered Left-to-Right matching Screenshot: حالات الانتظار -> جهات الاتصال -> الوحدات التابعة -> المحامين) -->
    <div dir="ltr" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        @foreach (array_reverse($kpis) as $kpi)
            <div dir="rtl" class="bg-[#121d33] rounded-xl p-5 border border-[#1e2d4a]/40 flex flex-col justify-between min-h-[145px]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-sm font-bold text-white">{{ $kpi['title'] }}</span>
                    <span class="text-slate-200 shrink-0">
                        @switch($kpi['icon'])
                            @case('lawyer')
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                @break
                            @case('branch')
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                @break
                            @case('contact')
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                @break
                            @case('pending')
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                @break
                        @endswitch
                    </span>
                </div>

                <div class="my-2">
                    <span class="text-3xl font-extrabold text-white tracking-tight">{{ $kpi['value'] }}</span>
                </div>

                <!-- Bottom row: Right text can wrap up to 2 lines, Left link stays single-line, with clear gap between them -->
                <div dir="ltr" class="flex items-center justify-between gap-4 text-[11px]">
                    <a dir="rtl" href="{{ $kpi['link_url'] }}" class="inline-flex items-center gap-1 text-slate-300 hover:text-white transition font-medium whitespace-nowrap shrink-0 leading-none">
                        <span>{{ $kpi['link_label'] }}</span>
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                    </a>

                    <div dir="rtl" class="inline-flex items-start gap-1 text-slate-300 text-right leading-snug min-w-0">
                        @if ($kpi['trend_type'] === 'up')
                            <svg class="w-3.5 h-3.5 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18" />
                            </svg>
                        @elseif ($kpi['trend_type'] === 'down')
                            <svg class="w-3.5 h-3.5 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                            </svg>
                        @else
                            <svg class="w-3.5 h-3.5 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14" />
                            </svg>
                        @endif
                        <span>{{ $kpi['trend'] }}</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Row 3: Case Categories Pie Chart (4 cols) + Clients Bar Chart (8 cols) -->
    <div dir="ltr" class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <!-- Case Categories Pie Card (Left) -->
        <div class="lg:col-span-4 bg-[#121d33] rounded-xl p-5 border border-[#1e2d4a]/40 flex flex-col justify-between overflow-visible">
            <div class="flex items-start justify-between gap-2 mb-2">
                <!-- Legend (dot on left, aligned from dot) -->
                <div dir="ltr" class="space-y-1 text-[11px] text-slate-200 shrink-0">
                    <div dir="ltr" class="flex items-center justify-start gap-2">
                        <span class="w-3 h-3 rounded-full bg-[#9a6b2f] inline-block shrink-0"></span>
                        <span dir="rtl" class="text-right">أحوال شخصية</span>
                    </div>
                    <div dir="ltr" class="flex items-center justify-start gap-2">
                        <span class="w-3 h-3 rounded-full bg-white inline-block shrink-0"></span>
                        <span dir="rtl" class="text-right">قضايا عقارية</span>
                    </div>
                    <div dir="ltr" class="flex items-center justify-start gap-2">
                        <span class="w-3 h-3 rounded-full bg-[#0b1221] border border-slate-600 inline-block shrink-0"></span>
                        <span dir="rtl" class="text-right">قضايا إدارية</span>
                    </div>
                    <div dir="ltr" class="flex items-center justify-start gap-2">
                        <span class="w-3 h-3 rounded-full bg-[#8b2635] inline-block shrink-0"></span>
                        <span dir="rtl" class="text-right">قضايا جنائية</span>
                    </div>
                </div>

                <div dir="rtl" class="text-right z-10">
                    <h2 class="text-lg font-bold text-white leading-snug">فئات القضايا</h2>
                    <p class="text-xs text-slate-300 mt-0.5">من ١ مارس إلى ١١ مارس</p>
                </div>
            </div>

            <div class="relative h-52 w-full flex items-center justify-center overflow-visible">
                <canvas id="caseCategoriesChart" class="block w-full h-full"></canvas>
            </div>
        </div>

        <!-- Clients Bar Chart Card (Right) -->
        <div class="lg:col-span-8 bg-[#121d33] rounded-xl p-5 border border-[#1e2d4a]/40 flex flex-col justify-between">
            <div class="flex items-start justify-between gap-4 mb-3">
                <!-- Legend (dot on left, aligned from dot) -->
                <div dir="ltr" class="space-y-1.5 text-xs text-slate-200 pt-1">
                    <div dir="ltr" class="flex items-center justify-start gap-2">
                        <span class="w-3 h-3 rounded-full bg-[#9a6b2f] inline-block shrink-0"></span>
                        <span dir="rtl" class="text-right">شركات و مؤسسات</span>
                    </div>
                    <div dir="ltr" class="flex items-center justify-start gap-2">
                        <span class="w-3 h-3 rounded-full bg-white inline-block shrink-0"></span>
                        <span dir="rtl" class="text-right">أفراد</span>
                    </div>
                </div>

                <div dir="rtl" class="text-right">
                    <h2 class="text-lg font-bold text-white leading-snug">العملاء</h2>
                    <p class="text-xs text-slate-300 mt-0.5">من ١ مارس إلى ١١ مارس</p>
                </div>
            </div>

            <div class="relative h-52 w-full">
                <canvas id="clientsBarChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Row 4: Legal Consultations Bar Chart (Full Width) -->
    <div dir="ltr" class="bg-[#121d33] rounded-xl p-5 border border-[#1e2d4a]/40">
        <div class="flex items-start justify-between gap-4 mb-4">
            <!-- Legend (dot on left, aligned from dot) -->
            <div dir="ltr" class="space-y-1 text-xs text-slate-200">
                <div dir="ltr" class="flex items-center justify-start gap-2">
                    <span class="w-3 h-3 rounded-full bg-[#9a6b2f] inline-block shrink-0"></span>
                    <span dir="rtl" class="text-right">مكتبية</span>
                </div>
                <div dir="ltr" class="flex items-center justify-start gap-2">
                    <span class="w-3 h-3 rounded-full bg-white inline-block shrink-0"></span>
                    <span dir="rtl" class="text-right">هاتفية</span>
                </div>
                <div dir="ltr" class="flex items-center justify-start gap-2">
                    <span class="w-3 h-3 rounded-full bg-[#5b8fb9] inline-block shrink-0"></span>
                    <span dir="rtl" class="text-right">عبر واتس آب</span>
                </div>
                <div dir="ltr" class="flex items-center justify-start gap-2">
                    <span class="w-3 h-3 rounded-full bg-[#8b2635] inline-block shrink-0"></span>
                    <span dir="rtl" class="text-right">شركات</span>
                </div>
            </div>

            <div dir="rtl" class="text-right">
                <h2 class="text-lg font-bold text-white leading-snug">الاستشارات القانونية</h2>
                <p class="text-xs text-slate-300 mt-0.5">من ١ مارس إلى ١١ مارس</p>
            </div>
        </div>

        <div class="relative h-60 w-full">
            <canvas id="consultationsBarChart"></canvas>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    let currentYear = 2024;
    let currentMonth = 2;
    let selectedDay = 11;

    const monthLabelEl = document.getElementById('calendarMonthLabel');
    const daysGridEl = document.getElementById('calendarDaysGrid');

    function renderCalendar(year, month, highlightDay) {
        monthLabelEl.textContent = `${monthNames[month]} ${year}`;
        daysGridEl.innerHTML = '';

        const firstDayOfMonth = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        const daysInPrevMonth = new Date(year, month, 0).getDate();

        for (let i = firstDayOfMonth - 1; i >= 0; i--) {
            const d = daysInPrevMonth - i;
            const cell = document.createElement('div');
            cell.className = 'h-7 flex items-center justify-center text-slate-500 text-xs';
            cell.textContent = String(d).padStart(2, '0');
            daysGridEl.appendChild(cell);
        }

        for (let day = 1; day <= daysInMonth; day++) {
            const isSelected = day === highlightDay;
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.textContent = String(day).padStart(2, '0');
            btn.className = isSelected
                ? 'h-7 w-7 mx-auto rounded-md bg-white text-[#0b1221] font-bold text-xs flex items-center justify-center shadow'
                : 'h-7 w-7 mx-auto rounded-md text-slate-200 hover:bg-[#1e2d4a] text-xs flex items-center justify-center transition';

            btn.addEventListener('click', function () {
                selectedDay = day;
                renderCalendar(currentYear, currentMonth, selectedDay);
            });

            daysGridEl.appendChild(btn);
        }

        const totalCells = daysGridEl.children.length;
        const remaining = totalCells % 7 === 0 ? 0 : 7 - (totalCells % 7);
        for (let nextDay = 1; nextDay <= remaining; nextDay++) {
            const cell = document.createElement('div');
            cell.className = 'h-7 flex items-center justify-center text-slate-500 text-xs';
            cell.textContent = String(nextDay).padStart(2, '0');
            daysGridEl.appendChild(cell);
        }
    }

    document.getElementById('prevMonthBtn').addEventListener('click', function () {
        currentMonth--;
        if (currentMonth < 0) {
            currentMonth = 11;
            currentYear--;
        }
        renderCalendar(currentYear, currentMonth, selectedDay);
    });

    document.getElementById('nextMonthBtn').addEventListener('click', function () {
        currentMonth++;
        if (currentMonth > 11) {
            currentMonth = 0;
            currentYear++;
        }
        renderCalendar(currentYear, currentMonth, selectedDay);
    });

    renderCalendar(currentYear, currentMonth, selectedDay);

    const gridColor = 'rgba(148, 163, 184, 0.22)';
    const tickColor = '#cbd5e1';

    const casesLineData = @json($casesLineChart);
    new Chart(document.getElementById('casesLineChart'), {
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

    const categoriesData = @json($caseCategoriesChart);
    const categoriesCanvas = document.getElementById('caseCategoriesChart');

    if (categoriesCanvas) {
        const categoriesCalloutPlugin = {
            id: 'categoriesCalloutLinesAndLabels',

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

        new Chart(categoriesCanvas, {
            type: 'pie',

            data: {
                labels: categoriesData.labels,
                datasets: [{
                    data: categoriesData.values,
                    backgroundColor: categoriesData.colors,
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
                        top: 18,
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

            plugins: [categoriesCalloutPlugin]
        });
    }

    const clientsData = @json($clientsBarChart);
    new Chart(document.getElementById('clientsBarChart'), {
        type: 'bar',
        data: {
            labels: clientsData.labels,
            datasets: [
                {
                    label: 'شركات و مؤسسات',
                    data: clientsData.companies,
                    backgroundColor: '#9a6b2f',
                    barPercentage: 0.78,
                    categoryPercentage: 0.52,
                },
                {
                    label: 'أفراد',
                    data: clientsData.individuals,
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

    const consultationsData = @json($consultationsBarChart);
    new Chart(document.getElementById('consultationsBarChart'), {
        type: 'bar',
        data: {
            labels: consultationsData.labels,
            datasets: [
                {
                    label: 'مكتبية',
                    data: consultationsData.office,
                    backgroundColor: '#9a6b2f',
                    barPercentage: 0.9,
                    categoryPercentage: 0.62,
                },
                {
                    label: 'شركات',
                    data: consultationsData.companies,
                    backgroundColor: '#8b2635',
                    barPercentage: 0.9,
                    categoryPercentage: 0.62,
                },
                {
                    label: 'هاتفية',
                    data: consultationsData.phone,
                    backgroundColor: '#ffffff',
                    barPercentage: 0.9,
                    categoryPercentage: 0.62,
                },
                {
                    label: 'عبر واتس آب',
                    data: consultationsData.whatsapp,
                    backgroundColor: '#5b8fb9',
                    barPercentage: 0.9,
                    categoryPercentage: 0.62,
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
});
</script>
@endpush