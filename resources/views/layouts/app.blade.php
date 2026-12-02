<!DOCTYPE html>
<html lang="en" id="htmlRoot">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Tonybede Destiny Builders Venture')</title>
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#1a3c6e">
    @stack('head')
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        #sidebar::-webkit-scrollbar {
            width: 4px;
        }
        #sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 999px;
        }
        #sidebar::-webkit-scrollbar-track {
            background: transparent;
        }

        @media (max-width: 767.98px) {
            .app-shell {
                position: relative;
            }

            #sidebar {
                position: fixed !important;
                top: 56px;
                left: 0;
                bottom: 0;
                z-index: 1035;
                width: 280px !important;
                min-width: 280px !important;
                transform: translateX(-100%);
                transition: transform 0.25s ease;
                overflow-y: auto;
                scrollbar-width: thin;
                box-shadow: 0 12px 30px rgba(0, 0, 0, 0.22);
                flex-shrink: 0;
            }

            #sidebar::-webkit-scrollbar {
                width: 8px;
            }

            #sidebar::-webkit-scrollbar-thumb {
                background: rgba(255, 255, 255, 0.22);
                border-radius: 999px;
            }

            #sidebar.is-open {
                transform: translateX(0);
            }

            #sidebar.sidebar-collapsed {
                width: 280px !important;
                min-width: 280px !important;
            }

            .sidebar-backdrop {
                position: fixed;
                inset: 56px 0 0 0;
                background: rgba(0, 0, 0, 0.38);
                z-index: 1030;
                display: none;
            }

            .sidebar-backdrop.show {
                display: block;
            }

            .sidebar-mobile-hide {
                display: none !important;
            }

            .content-shell {
                width: 100% !important;
                min-width: 0 !important;
                padding: 1.25rem 1rem !important;
                margin-left: 0 !important;
            }
        }
    </style>
</head>
<body class="bg-light">

@auth
{{-- ===== AUTHENTICATED LAYOUT (Topbar + Sidebar) ===== --}}

{{-- Topbar --}}
<nav class="navbar navbar-dark px-3 py-2 fixed-top" style="background:#1a3c6e; z-index:1040;">
    <div class="d-flex align-items-center gap-3">
        <button class="btn btn-sm btn-outline-light" id="sidebarToggle" title="Toggle Sidebar">
            <svg width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5z"/>
            </svg>
        </button>
        <a class="navbar-brand fw-bold mb-0 fs-6" href="{{ route('home') }}">🎓 Tonybede DBV</a>
    </div>
    <div class="d-flex align-items-center gap-2 ms-auto">
        <span class="badge bg-warning text-dark">{{ ucfirst(auth()->user()->role) }}</span>
        @php $unreadCount = auth()->user()->unreadNotificationsCount(); @endphp
        <a href="{{ route('notifications') }}" class="btn btn-sm btn-outline-light position-relative">
            🔔
            @if($unreadCount > 0)
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:9px;">{{ $unreadCount }}</span>
            @endif
        </a>
        <button class="btn btn-sm btn-outline-light" id="darkModeToggle" title="Toggle dark mode">🌙</button>
        <div class="dropdown">
            <button class="btn btn-sm btn-outline-light dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                @if(auth()->user()->avatar)
                    <img src="{{ Storage::url(auth()->user()->avatar) }}" class="rounded-circle" style="width:24px;height:24px;object-fit:cover;">
                @else
                    <div class="rounded-circle bg-warning text-dark d-flex align-items-center justify-content-center fw-bold"
                         style="width:24px;height:24px;font-size:11px;">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                @endif
                <span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ route('profile.show') }}">👤 My Profile</a></li>
                <li><a class="dropdown-item" href="{{ route('profile.edit') }}">✏️ Edit Profile</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="dropdown-item text-danger">🚪 Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>

{{-- Sidebar + Content wrapper --}}
<div class="d-flex app-shell" style="padding-top:56px;">
    <div id="sidebarBackdrop" class="sidebar-backdrop"></div>

    {{-- Sidebar --}}
    <div id="sidebar" class="sidebar d-flex flex-column p-3" style="width:240px; min-width:240px; height:calc(100vh - 56px); position:sticky; top:56px; overflow-y:auto; overflow-x:hidden; scrollbar-width:thin; scrollbar-color:rgba(255,255,255,0.2) transparent; transition:all 0.25s; align-self:flex-start;">

        {{-- User info --}}
        <div class="text-center mb-3 mt-0">
            <div class="sidebar-mobile-hide">
            @if(auth()->user()->avatar)
                <img src="{{ Storage::url(auth()->user()->avatar) }}" class="rounded-circle mb-2" style="width:56px;height:56px;object-fit:cover;">
            @else
                <div class="rounded-circle bg-warning text-dark d-flex align-items-center justify-content-center fw-bold mx-auto mb-2"
                     style="width:56px;height:56px;font-size:20px;">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            @endif
            <div class="text-white fw-semibold small sidebar-text">{{ auth()->user()->name }}</div>
            <div class="text-white-50 small sidebar-text" style="font-size:11px;">{{ auth()->user()->email }}</div>
            </div>
        </div>

        <hr class="border-secondary my-2">

        {{-- Navigation --}}
        <ul class="nav flex-column gap-1">

            {{-- Common --}}
            @if(!auth()->user()->isStudent())
            <li class="nav-item">
                <a href="{{ route('dashboard') }}"
                   class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <span>🏠</span><span class="sidebar-text">Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('profile.show') }}"
                   class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                    <span>👤</span><span class="sidebar-text">My Profile</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('ai.index') }}"
                   class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('ai.*') ? 'active' : '' }}">
                    <span>🤖</span><span class="sidebar-text">AI Assistant</span>
                </a>
            </li>
            @if(!auth()->user()->isAdmin() && !auth()->user()->isStudent())
            <li class="nav-item">
                <a href="{{ route('contract.show') }}"
                   class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('contract.*') ? 'active' : '' }}">
                    <span>📄</span>
                    <span class="sidebar-text">My Contract
                        @if(auth()->user()->hasAcceptedContract())
                            <span class="badge bg-success ms-1" style="font-size:9px;">Signed</span>
                        @else
                            <span class="badge bg-danger ms-1" style="font-size:9px;">Pending</span>
                        @endif
                    </span>
                </a>
            </li>
            @endif
            @endif

            @if(auth()->user()->isStudent())
            <li class="mt-3 mb-1 sidebar-text" style="color:rgba(255,255,255,0.4);font-size:10px;text-transform:uppercase;letter-spacing:1px;">Student</li>
            <li class="nav-item">
                <a href="{{ route('student.learning.index') }}" class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('student.*') ? 'active' : '' }}">
                    <span>📚</span><span class="sidebar-text">My Learning</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('ai.index') }}" class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('ai.*') ? 'active' : '' }}">
                    <span>🤖</span><span class="sidebar-text">Research Assistant</span>
                </a>
            </li>
            @endif
            @if(!auth()->user()->isAdmin() && !auth()->user()->isStudent() && !auth()->user()->isTeacher())
            <li class="nav-item">
                <a href="{{ route('messages') }}"
                   class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('messages*') ? 'active' : '' }}">
                    <span>💬</span><span class="sidebar-text">Contact Admin</span>
                    @php
                        $unreadMessages = auth()->user()->conversations()
                            ->whereHas('messages', fn($q) => $q->where('sender_id', '!=', auth()->id())->whereNull('read_at'))
                            ->count();
                    @endphp
                    <span class="badge bg-danger ms-auto {{ $unreadMessages > 0 ? '' : 'd-none' }}" id="sidebarUnreadBadge" style="font-size:10px;">{{ $unreadMessages ?: 0 }}</span>
                </a>
            </li>
            @endif

            {{-- Admin links --}}
            @if(auth()->user()->isAdmin())
            <li class="mt-3 mb-1 sidebar-text" style="color:rgba(255,255,255,0.4);font-size:10px;text-transform:uppercase;letter-spacing:1px;">Admin</li>
            <li class="nav-item">
                <a href="{{ route('admin.users.index') }}"
                   class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <span>👥</span>
                    <span class="sidebar-text d-flex align-items-center gap-2">Manage Users
                        @php $pendingTeachers = \App\Models\User::where('role', 'teacher')->where('status', 'pending')->count(); @endphp
                        @if($pendingTeachers > 0)
                        <span class="badge bg-danger" style="font-size:10px;">{{ $pendingTeachers }}</span>
                        @endif
                    </span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.sessions.index') }}"
                   class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('admin.sessions.*') ? 'active' : '' }}">
                    <span>🗓️</span><span class="sidebar-text">Sessions</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.tutor-requests.index') }}"
                   class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('admin.tutor-requests.*') ? 'active' : '' }}">
                    <span>📋</span>
                    <span class="sidebar-text d-flex align-items-center gap-2">Tutor Requests
                        @php $pendingTutorRequests = \App\Models\TutorRequest::where('status', 'pending')->count(); @endphp
                        @if($pendingTutorRequests > 0)
                        <span class="badge bg-danger" style="font-size:10px;">{{ $pendingTutorRequests }}</span>
                        @endif
                    </span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.payments.index') }}"
                   class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                    <span>💰</span><span class="sidebar-text">Payments</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.subjects.index') }}"
                   class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('admin.subjects.*') ? 'active' : '' }}">
                    <span>📚</span><span class="sidebar-text">Subjects</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.family-packages.index') }}"
                   class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('admin.family-packages.*') ? 'active' : '' }}">
                    <span>👨‍👩‍👧‍👦</span><span class="sidebar-text">Family Packages</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('messages') }}"
                   class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('messages*') ? 'active' : '' }}">
                    <span>💬</span><span class="sidebar-text">Messages</span>
                    @php
                        $unreadMessages = auth()->user()->conversations()
                            ->whereHas('messages', fn($q) => $q->where('sender_id', '!=', auth()->id())->whereNull('read_at'))
                            ->count();
                    @endphp
                    <span class="badge bg-danger ms-auto {{ $unreadMessages > 0 ? '' : 'd-none' }}" id="sidebarUnreadBadge" style="font-size:10px;">{{ $unreadMessages ?: 0 }}</span>
                </a>
            </li>
            @endif

            {{-- Parent links --}}
            @if(auth()->user()->isParent())
            <li class="mt-3 mb-1 sidebar-text" style="color:rgba(255,255,255,0.4);font-size:10px;text-transform:uppercase;letter-spacing:1px;">Parent</li>
            <li class="nav-item">
                <a href="{{ route('parent.sessions.index') }}"
                   class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('parent.sessions.*') ? 'active' : '' }}">
                    <span>🗓️</span><span class="sidebar-text">Sessions</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('parent.tutor-requests.index') }}"
                   class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('parent.tutor-requests.*') ? 'active' : '' }}">
                    <span>📋</span><span class="sidebar-text">Tutor Requests</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('parent.children.index') }}"
                   class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('parent.children.*') ? 'active' : '' }}">
                    <span>🎒</span><span class="sidebar-text">My Children</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('parent.assignments.index') }}"
                   class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('parent.assignments.*') ? 'active' : '' }}">
                    <span>👨‍🏫</span><span class="sidebar-text">My Children's Tutors</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('parent.progress.index') }}"
                   class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('parent.progress.*') ? 'active' : '' }}">
                    <span>📊</span><span class="sidebar-text">Progress</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('parent.payments.index') }}"
                   class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('parent.payments.*') ? 'active' : '' }}">
                    <span>💳</span><span class="sidebar-text">Payments</span>
                </a>
            </li>
            @endif

            {{-- Teacher links --}}
            @if(auth()->user()->isTeacher())
            <li class="mt-3 mb-1 sidebar-text" style="color:rgba(255,255,255,0.4);font-size:10px;text-transform:uppercase;letter-spacing:1px;">Teacher</li>
            <li class="nav-item">
                <a href="{{ route('teacher.sessions.index') }}"
                   class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('teacher.sessions.*') ? 'active' : '' }}">
                    <span>🗓️</span><span class="sidebar-text">Sessions</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('teacher.students.index') }}"
                   class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('teacher.students.*') ? 'active' : '' }}">
                    <span>📚</span><span class="sidebar-text">My Students</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('teacher.earnings.index') }}"
                   class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('teacher.earnings.*') ? 'active' : '' }}">
                    <span>💰</span><span class="sidebar-text">Earnings</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('messages') }}"
                   class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('messages*') ? 'active' : '' }}">
                    <span>💬</span><span class="sidebar-text">Contact Admin</span>
                    @php
                        $unreadMessages = auth()->user()->conversations()
                            ->whereHas('messages', fn($q) => $q->where('sender_id', '!=', auth()->id())->whereNull('read_at'))
                            ->count();
                    @endphp
                    <span class="badge bg-danger ms-auto {{ $unreadMessages > 0 ? '' : 'd-none' }}" id="sidebarUnreadBadge" style="font-size:10px;">{{ $unreadMessages ?: 0 }}</span>
                </a>
            </li>
            @endif

        </ul>

        {{-- Logout at bottom --}}
        <div class="mt-auto pt-3 border-top border-secondary">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-sm btn-outline-danger w-100 d-flex align-items-center justify-content-center gap-2">
                    <span>🚪</span><span class="sidebar-text">Logout</span>
                </button>
            </form>
        </div>
    </div>

    {{-- Page content --}}
    <div class="flex-grow-1 content-shell p-4" style="min-width:0;">

        {{-- Flash messages --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

@else
{{-- ===== GUEST LAYOUT (simple navbar) ===== --}}
<nav class="navbar navbar-expand-lg navbar-dark" style="background:#1a3c6e;">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">🎓 Tonybede DBV</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navGuest">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navGuest">
            <ul class="navbar-nav ms-auto gap-2">
                <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Sign In</a></li>
                <li class="nav-item"><a class="btn btn-warning btn-sm" href="{{ route('register') }}">Sign Up</a></li>
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @yield('content')
</main>

<footer class="text-center text-muted py-3 mt-4 border-top small">
    &copy; {{ date('Y') }} Tonybede Destiny Builders Venture. All rights reserved.
</footer>
@endauth

{{-- Form submit spinner --}}
<script>
document.addEventListener('submit', function(e) {
    const form = e.target;
    const btn = form.querySelector('button[type="submit"], button:not([type])') ;
    if (!btn || btn.disabled) return;
    const original = btn.innerHTML;
    const label = btn.textContent.trim() || 'Please wait';
    btn.disabled = true;
    btn.innerHTML = `<span class="spinner-border spinner-border-sm me-2" role="status"></span>${label}…`;
    // Re-enable if server returns validation errors (page reloads)
    window.addEventListener('pageshow', () => { btn.disabled = false; btn.innerHTML = original; });
});
</script>

{{-- Dark mode script --}}
<script>
(function () {
    const btn = document.getElementById('darkModeToggle');
    if (!btn) return;
    const apply = (dark) => {
        document.body.classList.toggle('dark-mode', dark);
        btn.textContent = dark ? '☀️' : '🌙';
    };
    apply(localStorage.getItem('darkMode') === 'true');
    btn.addEventListener('click', () => {
        const dark = !document.body.classList.contains('dark-mode');
        apply(dark);
        localStorage.setItem('darkMode', dark);
    });
})();
</script>

{{-- Sidebar toggle script --}}
<script>
(function () {
    const sidebar = document.getElementById('sidebar');
    const toggle  = document.getElementById('sidebarToggle');
    const backdrop = document.getElementById('sidebarBackdrop');
    if (!sidebar || !toggle) return;

    const isMobile = () => window.innerWidth < 768;
    const setBackdrop = (show) => {
        if (!backdrop) return;
        backdrop.classList.toggle('show', show);
    };

    const collapseSidebar = () => {
        sidebar.classList.add('sidebar-collapsed');
        sidebar.classList.remove('is-open');
        sidebar.style.width = '64px';
        sidebar.style.minWidth = '64px';
        sidebar.querySelectorAll('.sidebar-text').forEach(el => el.style.display = 'none');
        setBackdrop(false);
        localStorage.setItem('sidebarCollapsed', 'true');
    };

    const expandSidebar = () => {
        sidebar.classList.remove('sidebar-collapsed');
        sidebar.style.width = '240px';
        sidebar.style.minWidth = '240px';
        sidebar.querySelectorAll('.sidebar-text').forEach(el => el.style.display = '');
        localStorage.setItem('sidebarCollapsed', 'false');
    };

    toggle.addEventListener('click', () => {
        if (isMobile()) {
            const open = sidebar.classList.toggle('is-open');
            setBackdrop(open);
            return;
        }
        if (sidebar.classList.contains('sidebar-collapsed')) {
            expandSidebar();
        } else {
            collapseSidebar();
        }
    });

    if (backdrop) {
        backdrop.addEventListener('click', () => {
            sidebar.classList.remove('is-open');
            setBackdrop(false);
        });
    }

    const savedCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
    if (isMobile()) {
        // On mobile: clear any inline styles so CSS media query takes full control
        sidebar.style.removeProperty('width');
        sidebar.style.removeProperty('min-width');
        sidebar.style.removeProperty('position');
        sidebar.classList.remove('sidebar-collapsed');
        sidebar.querySelectorAll('.sidebar-text').forEach(el => el.style.removeProperty('display'));
    } else if (savedCollapsed) {
        collapseSidebar();
    }

    const unreadBadge = document.getElementById('sidebarUnreadBadge');
    const unreadRoute = '{{ route('messages.unread-count') }}';

    const updateUnread = async () => {
        if (!unreadBadge) return;
        try {
            const response = await fetch(unreadRoute, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
            });
            if (!response.ok) return;
            const data = await response.json();
            const count = Number(data.count || 0);
            unreadBadge.textContent = count;
            unreadBadge.classList.toggle('d-none', count === 0);
        } catch (error) {
            // Ignore polling errors quietly.
        }
    };

    updateUnread();
    setInterval(updateUnread, 10000);
})();
</script>

@stack('scripts')
</body>
</html>
