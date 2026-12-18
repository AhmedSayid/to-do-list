<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#d1f267">
    <title>@yield('title', 'مساحة عملك') · {{ config('app.name', 'توتو كوتي') }}</title>
    <script>try{document.documentElement.dataset.theme=localStorage.getItem('momayaz-theme')||(matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light')}catch(e){document.documentElement.dataset.theme='light'}</script>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/workspace.css') }}?v={{ filemtime(public_path('css/workspace.css')) }}">
    <script defer src="{{ asset('js/workspace.js') }}?v={{ filemtime(public_path('js/workspace.js')) }}"></script>
</head>
<body>
<svg xmlns="http://www.w3.org/2000/svg" class="svg-defs" aria-hidden="true"><defs>
<symbol id="i-grid" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/></symbol>
<symbol id="i-check" viewBox="0 0 24 24"><path d="m5 12 4 4L19 6"/></symbol>
<symbol id="i-plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></symbol>
<symbol id="i-search" viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/></symbol>
<symbol id="i-arrow" viewBox="0 0 24 24"><path d="M19 12H5m6-6-6 6 6 6"/></symbol>
<symbol id="i-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M2 12h2m16 0h2M5 5l1.5 1.5m11 11L19 19M5 19l1.5-1.5m11-11L19 5"/></symbol>
<symbol id="i-moon" viewBox="0 0 24 24"><path d="M21 13A9 9 0 0 1 11 3a9 9 0 1 0 10 10Z"/></symbol>
<symbol id="i-folder" viewBox="0 0 24 24"><path d="M3 7V5a2 2 0 0 1 2-2h5l2 3h7a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Z"/></symbol>
<symbol id="i-board" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="3"/><path d="M9 4v16m6-16v16"/></symbol>
<symbol id="i-list" viewBox="0 0 24 24"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></symbol>
<symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></symbol>
<symbol id="i-trash" viewBox="0 0 24 24"><path d="M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7m4-7v7"/></symbol>
<symbol id="i-edit" viewBox="0 0 24 24"><path d="m15 4 5 5M4 20l5-1L21 7l-4-4L5 15Z"/></symbol>
<symbol id="i-menu" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></symbol>
<symbol id="i-logout" viewBox="0 0 24 24"><path d="M9 4H4v16h5m5-13 5 5-5 5m-6-5h11"/></symbol>
<symbol id="i-spark" viewBox="0 0 24 24"><path d="m12 2 3 7 7 3-7 3-3 7-3-7-7-3 7-3Z"/></symbol>
<symbol id="i-close" viewBox="0 0 24 24"><path d="m6 6 12 12M6 18 18 6"/></symbol>
</defs></svg>
<a href="#main" class="skip-link">تخطَّ إلى المحتوى</a>
@auth
<div class="app-shell">
    <aside class="app-sidebar" id="sidebar" aria-label="التنقل الرئيسي">
        <a class="brand" href="{{ route('projects.index') }}"><span class="brand-mark"><x-workspace-icon name="check" /></span><span>{{ config('app.name', 'توتو كوتي') }}<span class="brand-sub">مساحة لأفكارك الكبيرة</span></span></a>
        <div class="workspace-label"><span class="workspace-avatar">{{ mb_substr(Auth::user()->name, 0, 1) }}</span><span>مساحة العمل الشخصية<small>كل شيء في مكان واحد</small></span><span class="tiny-dot"></span></div>
        <span class="nav-caption">مساحتك</span>
        <nav><a class="nav-link {{ request()->routeIs('projects.index') ? 'active' : '' }}" href="{{ route('projects.index') }}"><x-workspace-icon name="grid" />نظرة عامة <span class="nav-key">⌘ 1</span></a></nav>
        <div class="sidebar-heading"><span class="nav-caption">المشاريع</span><button class="icon-button" data-open="project-dialog" aria-label="إنشاء مشروع"><x-workspace-icon name="plus" /></button></div>
        <nav class="project-nav" data-project-sort="sidebar" data-reorder-url="{{ route('projects.reorder') }}">
            @foreach(($projects ?? collect()) as $navProject)
            <div class="project-nav-item" data-project-id="{{ $navProject->id }}" draggable="true"><a draggable="false" class="nav-link {{ request()->route('project')?->id === $navProject->id ? 'active' : '' }}" href="{{ route('projects.show', $navProject) }}"><span class="project-dot" style="--project-color:{{ $navProject->color }}"></span><span class="ellipsis">{{ $navProject->name }}</span><span class="nav-count">{{ $navProject->tasks_count ?? 0 }}</span></a>@include('partials.project-order-controls')</div>
            @endforeach
        </nav>
        @if(Auth::user()->is_admin)<a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}"><x-workspace-icon name="grid" />إدارة المستخدمين</a>@endif
        <div class="sidebar-bottom"><div class="small-note"><x-workspace-icon name="spark" /><strong>خطوة صغيرة، فرق كبير.</strong><p>ركّز على مهمة واحدة.<br>والباقي هييجي خطوة بخطوة.</p><div class="mini-path"><span></span><span></span><span></span><x-workspace-icon name="check" /></div></div>
        <button class="theme-toggle" data-theme-toggle><x-workspace-icon name="moon" /><span>الوضع الداكن</span><span class="toggle-track"></span></button>
        <div class="user-profile"><a class="profile-link" href="{{ route('profile.edit') }}" title="تعديل الملف الشخصي"><span class="avatar">{{ mb_substr(Auth::user()->name, 0, 1) }}</span><span class="ellipsis"><strong>{{ Auth::user()->name }}</strong><small>تعديل الملف الشخصي</small></span></a><form method="POST" action="{{ route('logout') }}" data-refresh-csrf="{{ route('session.csrf') }}">@csrf<button class="icon-button" title="تسجيل الخروج" aria-label="تسجيل الخروج"><x-workspace-icon name="logout" /></button></form></div></div>
    </aside>
    <div class="sidebar-scrim" data-close-sidebar></div>
    <div class="app-content"><header class="topbar"><div class="breadcrumb"><button class="icon-button mobile-menu" data-sidebar-toggle aria-controls="sidebar" aria-expanded="false" aria-label="القائمة"><x-workspace-icon name="menu" /></button><span>مساحة العمل</span><span class="breadcrumb-slash">/</span><strong>@yield('breadcrumb', 'نظرة عامة')</strong></div><div class="topbar-end"><span class="today-date">{{ now()->format('d / m / Y') }}</span><span class="topbar-divider"></span><span class="online-dot"></span><span>يوم جديد، إنجاز جديد</span></div></header>
    <main id="main" class="main-content">@include('partials.feedback') @yield('content')</main><footer class="app-footer"><span>صُنع للمزيد من الوضوح، والقليل من الزحام.</span><span>{{ config('app.name', 'توتو كوتي') }} <span class="accent-star">✳</span></span></footer></div>
</div>
@include('partials.project-dialog')
@else
<main id="main" class="auth-page"><div class="auth-theme"><button class="theme-toggle" data-theme-toggle><x-workspace-icon name="moon" /><span>الوضع الداكن</span><span class="toggle-track"></span></button></div>@include('partials.feedback')@yield('content')</main>
@endauth
<div class="toast" id="toast" role="status" aria-live="polite"></div>
<dialog id="confirm-dialog" class="dialog confirm-dialog"><div class="dialog-top"><span class="dialog-kicker">لحظة واحدة</span><button class="icon-button" data-close-dialog aria-label="إغلاق"><x-workspace-icon name="close" /></button></div><h2 id="confirm-title">تأكيد الحذف</h2><p id="confirm-message"></p><div class="dialog-actions"><button class="button danger" id="confirm-yes">حذف</button><button class="button secondary" data-close-dialog>إلغاء</button></div></dialog>
@stack('scripts')
</body>
</html>
