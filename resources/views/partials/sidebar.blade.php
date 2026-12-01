<aside dir="rtl"
    class="w-60 shrink-0 sticky top-0 min-h-screen bg-[#10192e] border-l border-[#1e2d4a]/60 flex flex-col justify-between py-4 select-none">
    <div>
        <!-- Brand Logo: TCMG + Balance Scale -->
        <!-- Brand Logo -->
        <div class="flex items-center justify-center px-5 pt-3 pb-4">
            <a href="{{ route('dashboard') }}" class="block">
                <img src="{{ asset('images/tcmg-logo.png') }}" alt="TCMG" class="w-[158px] h-[55px] object-contain">
            </a>
        </div>

        @php
            $navItems = [
                ['label' => 'الصفحة الرئيسية', 'route' => 'dashboard', 'icon' => 'home'],
                ['label' => 'الاتصال', 'route' => 'contacts.index', 'icon' => 'phone'],
                ['label' => 'العملاء', 'route' => 'clients.index', 'icon' => 'users'],
                ['label' => 'القضايا', 'route' => 'cases.index', 'icon' => 'file-text'],
                ['label' => 'المحكمة', 'route' => 'courts.index', 'icon' => 'scale'],
                ['label' => 'المهام و الأعمال', 'route' => 'tasks.index', 'icon' => 'check'],
                ['label' => 'الموارد البشرية', 'route' => 'hr.index', 'icon' => 'users-round'],
                ['label' => 'الإجازات', 'route' => 'leaves.index', 'icon' => 'clock'],
                ['label' => 'صلاحيات الدخول', 'route' => 'permissions.index', 'icon' => 'lock'],
                ['label' => 'الاستشارات القانونية', 'route' => 'consultations.index', 'icon' => 'gavel'],
                ['label' => 'النظام', 'route' => 'system.index', 'icon' => 'settings'],
            ];
        @endphp

        <!-- Navigation Links (Icon on the Right of Label in RTL) -->
        <nav dir="rtl" class="px-3 space-y-1">
            @foreach ($navItems as $item)
                @php
                    $isActive = $item['route'] && request()->routeIs($item['route']);
                    $href = $item['route'] ? route($item['route']) : '#';
                @endphp

                <a href="{{ $href }}" @class([
                    'flex items-center justify-start gap-3 px-3.5 py-2 rounded-lg text-[13px] font-medium transition-all duration-150',
                    'bg-white text-[#0f172a] font-bold shadow-sm' => $isActive,
                    'text-slate-200 hover:bg-[#172440] hover:text-white' => !$isActive,
                ])>
                    <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4 shrink-0" stroke-width="1.7"></i>
                    <span class="truncate text-right">{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>
    </div>
</aside>