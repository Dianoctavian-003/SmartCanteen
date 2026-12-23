<!DOCTYPE html>
<html lang="id" class="antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#E11C2A">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SmartKantin')</title>

    <script src="https://cdn.tailwindcss.com/3.4.5"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#FFF1F2', 100: '#FFE1E3', 200: '#FFC7CB',
                            light: '#FFF4F6', soft: '#FDECEE',
                            DEFAULT: '#E11C2A', 500: '#E11C2A', 600: '#D81A27', 700: '#B91520',
                        },
                        ink: '#16171B',
                        muted: '#8A8D93',
                        line: '#ECECEF',
                        appbg: '#F5F5F7',
                        success: { DEFAULT: '#1FA362', bg: '#E7F5EC' },
                        warn: '#E1860C',
                    },
                    borderRadius: { 'xl2': '1.25rem', '2.5xl': '1.5rem' },
                    boxShadow: {
                        card: '0 1px 2px rgba(16,17,27,0.04), 0 8px 24px rgba(16,17,27,0.06)',
                        soft: '0 2px 10px rgba(16,17,27,0.05)',
                        nav: '0 -2px 16px rgba(16,17,27,0.06)',
                        cta: '0 8px 20px rgba(225,28,42,0.30)',
                    },
                    maxWidth: { 'app': '440px' },
                },
            },
        };
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@7.4.47/css/materialdesignicons.min.css">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        html, body { -webkit-tap-highlight-color: transparent; }
        html, body { overflow-x: hidden; max-width: 100%; }
        body { background:#1c1c1f; }
        .no-scrollbar::-webkit-scrollbar { display:none; }
        .no-scrollbar { -ms-overflow-style:none; scrollbar-width:none; }
        .app-backdrop {
            min-height:100vh;
            background:
                radial-gradient(120% 80% at 50% -10%, rgba(225,28,42,0.20), transparent 60%),
                linear-gradient(180deg,#101013,#16171b 60%,#0d0d0f);
        }
        .app-shell { box-shadow: 0 30px 80px rgba(0,0,0,0.45); }
        @media (max-width: 480px) {
            .app-backdrop { background:#fff; }
            .app-shell { box-shadow:none; }
        }
        @media (min-width: 1024px) {
            .app-backdrop { background:#F5F5F7; }
            .app-shell { box-shadow:none; }
        }
        input::-webkit-outer-spin-button, input::-webkit-inner-spin-button { -webkit-appearance:none; margin:0; }
        input[type=number] { -moz-appearance:textfield; }
    </style>
    @stack('head')
</head>
<body class="font-sans text-ink">
    @php
        $nav    = trim($__env->yieldContent('nav'));
        $active = trim($__env->yieldContent('nav-active'));
        $panel  = in_array($nav, ['tenant', 'kasir']);
        $wide   = $panel || in_array($nav, ['buyer', 'full']);
    @endphp
    <div class="app-backdrop w-full">
        <div class="w-full mx-auto flex justify-center lg:items-stretch lg:min-h-screen
                    {{ $panel ? 'lg:max-w-[1240px]' : ($nav === 'buyer' ? 'lg:max-w-[1120px]' : '') }}">
            @if ($panel)
                <x-desktop-sidebar :role="$nav" :active="$active" />
            @endif
            <div class="app-shell relative w-full max-w-app min-h-screen overflow-x-hidden
                        {{ $wide ? 'lg:max-w-none lg:flex-1' : '' }} @yield('shell-class', 'bg-appbg')">
                @if ($nav === 'buyer')
                    <x-desktop-header />
                @endif
                @yield('content')
            </div>
        </div>
    </div>

    <script>
        const SK = {
            toast: (icon, title) => Swal.fire({
                toast:true, position:'top', timer:2200, showConfirmButton:false,
                icon, title, customClass:{popup:'!rounded-2xl !text-sm'}
            }),
            confirm: (opts) => Swal.fire(Object.assign({
                icon:'question', showCancelButton:true, reverseButtons:true,
                confirmButtonColor:'#E11C2A', cancelButtonColor:'#9CA3AF',
                confirmButtonText:'Ya', cancelButtonText:'Batal',
                customClass:{popup:'!rounded-3xl'}
            }, opts)),
        };

        document.addEventListener('submit', function (e) {
            const form = e.target;
            if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-confirm')) return;
            if (form.classList.contains('confirm-form') || form.dataset.skConfirmed === '1') return;
            e.preventDefault();
            SK.confirm({
                title: form.getAttribute('data-confirm') || 'Lanjutkan?',
                text: form.getAttribute('data-confirm-text') || '',
                icon: form.getAttribute('data-confirm-icon') || 'question',
                confirmButtonText: form.getAttribute('data-confirm-ok') || 'Ya',
            }).then(function (r) {
                if (r.isConfirmed) { form.dataset.skConfirmed = '1'; form.submit(); }
            });
        }, true);
        @if (session('swal'))
            @php $s = session('swal'); @endphp
            Swal.fire({
                icon: @json($s['icon'] ?? 'success'),
                title: @json($s['title'] ?? ''),
                text: @json($s['text'] ?? ''),
                confirmButtonColor: '#E11C2A',
                confirmButtonText: 'Oke',
                customClass:{popup:'!rounded-3xl'}
            });
        @endif
        @if (session('toast'))
            @php $t = session('toast'); @endphp
            SK.toast(@json($t['icon'] ?? 'success'), @json($t['title'] ?? ''));
        @endif
        @if ($errors->any())
            SK.toast('error', @json($errors->first()));
        @endif
    </script>
    @stack('scripts')
</body>
</html>
