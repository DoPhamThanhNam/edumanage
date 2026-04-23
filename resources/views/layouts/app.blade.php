<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'EduManage')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #2563EB;
            --sidebar-bg: #1E293B;
            --body-bg: #F8FAFC;
            --text-dark: #1E293B;
            --text-muted: #64748B;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--body-bg);
            color: var(--text-dark);
            overflow-x: hidden;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100vh;
            background-color: var(--sidebar-bg);
            color: #fff;
            display: flex;
            flex-direction: column;
            z-index: 1040;
            transition: transform 0.3s ease;
        }

        .sidebar-logo {
            padding: 1.5rem;
            font-size: 1.5rem;
            font-weight: bold;
            color: #fff;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-menu {
            flex: 1;
            overflow-y: auto;
            padding: 1rem 0.75rem;
        }

        .sidebar-menu .menu-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-muted);
            padding: 0.75rem 0.75rem 0.25rem;
            margin-top: 0.5rem;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.65rem 0.75rem;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 2px;
            font-size: 0.9rem;
            transition: all 0.2s ease;
        }

        .sidebar-menu a:hover {
            background-color: rgba(255,255,255,0.1);
            color: #fff;
        }

        .sidebar-menu a.active {
            background-color: var(--primary);
            color: #fff;
        }

        .sidebar-menu a i {
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
        }

        .sidebar-footer {
            padding: 1rem 1.25rem;
            border-top: 1px solid rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .sidebar-footer .user-info {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: rgba(255,255,255,0.8);
            font-size: 0.85rem;
        }

        .sidebar-footer .user-info i {
            font-size: 1.3rem;
        }

        .sidebar-footer .btn-logout {
            background: none;
            border: none;
            color: rgba(255,255,255,0.5);
            cursor: pointer;
            font-size: 1.1rem;
            padding: 0.25rem;
            transition: color 0.2s;
        }

        .sidebar-footer .btn-logout:hover {
            color: #ef4444;
        }

        /* Main content */
        .main-content {
            margin-left: 250px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Top bar */
        .topbar {
            background: #fff;
            padding: 0.75rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        .topbar .breadcrumb {
            margin-bottom: 0;
            font-size: 0.875rem;
        }

        .topbar .breadcrumb-item a {
            color: var(--text-muted);
            text-decoration: none;
        }

        .topbar .breadcrumb-item.active {
            color: var(--text-dark);
        }

        .topbar .user-section {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .topbar .user-section .user-name {
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--text-dark);
        }

        .role-badge {
            font-size: 0.7rem;
            padding: 0.2rem 0.6rem;
            border-radius: 20px;
            font-weight: 600;
        }

        .role-badge.admin { background: #fee2e2; color: #dc2626; }
        .role-badge.teacher { background: #dbeafe; color: #2563eb; }
        .role-badge.student { background: #d1fae5; color: #059669; }

        /* Content area */
        .content-wrapper {
            flex: 1;
            padding: 1.5rem;
        }

        /* Toggle button for mobile */
        .sidebar-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.3rem;
            color: var(--text-dark);
            cursor: pointer;
            padding: 0.25rem;
        }

        /* Overlay */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1035;
        }

        /* Responsive */
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .sidebar-overlay.show {
                display: block;
            }

            .main-content {
                margin-left: 0;
            }

            .sidebar-toggle {
                display: block;
            }
        }

        /* Flash messages */
        .flash-message {
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
    @stack('styles')
</head>
<body>
    {{-- Sidebar Overlay --}}
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    {{-- Sidebar --}}
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-logo">
            <i class="bi bi-mortarboard-fill"></i> EduManage
        </div>

        <nav class="sidebar-menu">
            <div class="menu-label">Menu chính</div>

            <a href="{{ url('/dashboard') }}" class="{{ request()->is('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            @if(auth()->check() && auth()->user()->role === 'admin')
                <a href="{{ url('/departments') }}" class="{{ request()->is('departments*') ? 'active' : '' }}">
                    <i class="bi bi-building"></i> Quản lý Khoa
                </a>
                <a href="{{ url('/classes') }}" class="{{ request()->is('classes*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Quản lý Lớp
                </a>
            @endif

            @if(auth()->check() && in_array(auth()->user()->role, ['admin', 'teacher']))
                <a href="{{ url('/students') }}" class="{{ request()->is('students*') ? 'active' : '' }}">
                    <i class="bi bi-person-badge"></i> Quản lý Sinh viên
                </a>
            @endif

            @if(auth()->check() && auth()->user()->role === 'admin')
                <a href="{{ url('/subjects') }}" class="{{ request()->is('subjects*') ? 'active' : '' }}">
                    <i class="bi bi-book"></i> Quản lý Môn học
                </a>
            @endif

            @if(auth()->check() && in_array(auth()->user()->role, ['admin', 'teacher']))
                <a href="{{ url('/grades') }}" class="{{ request()->is('grades*') ? 'active' : '' }}">
                    <i class="bi bi-clipboard-data"></i> Quản lý Điểm
                </a>
            @endif

            @if(auth()->check() && auth()->user()->role === 'student')
                @php
                    $studentRecord = \App\Models\Student::where('user_id', auth()->id())->first();
                @endphp
                @if($studentRecord)
                    <a href="{{ route('grades.transcript', $studentRecord->id) }}" class="{{ request()->is('transcript*') ? 'active' : '' }}">
                        <i class="bi bi-clipboard-data"></i> Bảng điểm
                    </a>
                @endif
            @endif

            <a href="{{ url('/schedules') }}" class="{{ request()->is('schedules*') ? 'active' : '' }}">
                <i class="bi bi-calendar3"></i> Lịch học
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="user-info">
                <i class="bi bi-person-circle"></i>
                <span>{{ auth()->check() ? auth()->user()->name : 'Guest' }}</span>
            </div>
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn-logout" title="Đăng xuất">
                    <i class="bi bi-box-arrow-right"></i>
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Content --}}
    <div class="main-content">
        {{-- Top Bar --}}
        <header class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="sidebar-toggle" onclick="toggleSidebar()">
                    <i class="bi bi-list"></i>
                </button>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        @yield('breadcrumb')
                    </ol>
                </nav>
            </div>
            <div class="user-section">
                <span class="user-name">{{ auth()->check() ? auth()->user()->name : '' }}</span>
                @if(auth()->check())
                    @php $role = auth()->user()->role; @endphp
                    @if($role === 'admin')
                        <span class="role-badge admin">Admin</span>
                    @elseif($role === 'teacher')
                        <span class="role-badge teacher">Giảng viên</span>
                    @elseif($role === 'student')
                        <span class="role-badge student">Sinh viên</span>
                    @endif
                @endif
            </div>
        </header>

        {{-- Content --}}
        <div class="content-wrapper">
            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show flash-message" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show flash-message" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sidebar toggle
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
            document.getElementById('sidebarOverlay').classList.toggle('show');
        }

        // Auto dismiss flash messages after 3 seconds
        document.addEventListener('DOMContentLoaded', function() {
            var flashMessages = document.querySelectorAll('.flash-message');
            flashMessages.forEach(function(msg) {
                setTimeout(function() {
                    var bsAlert = bootstrap.Alert.getOrCreateInstance(msg);
                    bsAlert.close();
                }, 3000);
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
