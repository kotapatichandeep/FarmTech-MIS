<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'FarmTech MIS') }}</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Styles -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-green: #198754;
            --dark-green: #146c43;
            --accent-orange: #ff9800;
            --accent-blue: #0d6efd;
            --light-bg: #f4f7fa;
            --glass-bg: rgba(255, 255, 255, 0.9);
            --sidebar-width: 260px;
            --sidebar-collapsed-width: 70px;
            --transition-speed: 0.3s;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light-bg);
            color: #333;
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        #sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: linear-gradient(180deg, var(--dark-green) 0%, #0a3d25 100%);
            color: white;
            transition: all var(--transition-speed);
            z-index: 1000;
            box-shadow: 4px 0 10px rgba(0,0,0,0.1);
        }

        #sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
        }

        #sidebar .sidebar-header {
            padding: 20px;
            text-align: center;
            background: rgba(0,0,0,0.1);
        }

        #sidebar .nav-link {
            color: rgba(255,255,255,0.7);
            padding: 12px 20px;
            margin: 4px 15px;
            border-radius: 10px;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            font-weight: 500;
        }

        #sidebar .nav-link i {
            width: 30px;
            font-size: 1.1rem;
        }

        #sidebar .nav-link:hover, #sidebar .nav-link.active {
            background: rgba(255,255,255,0.15);
            color: white;
            transform: translateX(5px);
        }

        /* Main Content */
        #main-content {
            margin-left: var(--sidebar-width);
            transition: all var(--transition-speed);
            min-height: 100vh;
        }

        #main-content.expanded {
            margin-left: var(--sidebar-collapsed-width);
        }

        /* Navbar Styling */
        .top-navbar {
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0,0,0,0.05);
            padding: 15px 30px;
            position: sticky;
            top: 0;
            z-index: 999;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
        }

        /* Card Styling */
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s, box-shadow 0.3s;
            background: white;
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        /* Button Styling */
        .btn-primary {
            background: linear-gradient(45deg, var(--primary-green), var(--dark-green));
            border: none;
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(25, 135, 84, 0.4);
        }

        /* Table Styling */
        .table-container {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .table thead th {
            background: #f8f9fa;
            border: none;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            color: #666;
            padding: 15px;
        }

        .table tbody td {
            padding: 15px;
            vertical-align: middle;
            border-bottom: 1px solid #eee;
        }

        /* Badges */
        .badge {
            padding: 8px 12px;
            border-radius: 20px;
            font-weight: 500;
        }

        /* Animations */
        .fade-in { animation: fadeIn 0.5s ease-in; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

        /* Responsive */
        @media (max-width: 768px) {
            #sidebar { left: -100%; }
            #sidebar.active { left: 0; }
            #main-content { margin-left: 0 !important; }
        }
    </style>
</head>
<body>

    @guest
        @yield('content')
    @else
        <div class="d-flex">
            <!-- Sidebar -->
            <nav id="sidebar">
                <div class="sidebar-header">
                    <h4 class="mb-0 font-weight-bold">FarmTech <span class="text-success">MIS</span></h4>
                </div>
                
                <div class="user-profile p-3 text-center mb-3">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=198754&color=fff" class="rounded-circle mb-2" width="60" alt="Profile">
                    <div class="small fw-bold">{{ Auth::user()->name }}</div>
                    <div class="badge bg-success mt-1" style="font-size: 0.7rem;">{{ strtoupper(Auth::user()->role) }}</div>
                </div>

                @php
                    $role = Auth::user()->role;
                    $prefix = $role === 'admin' ? 'admin.' : 'staff.';
                @endphp

                <ul class="nav flex-column mt-3">
                    <li class="nav-item">
                        <a href="{{ route($prefix . 'dashboard') }}" class="nav-link {{ request()->routeIs('*.dashboard') ? 'active' : '' }}">
                            <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route($prefix . 'farmers.index') }}" class="nav-link {{ request()->routeIs('*.farmers.*') ? 'active' : '' }}">
                            <i class="fas fa-users"></i> <span>Farmers</span>
                        </a>
                    </li>
                    
                    @if($role === 'admin')
                    <li class="nav-item">
                        <a href="{{ route('admin.groups.index') }}" class="nav-link {{ request()->routeIs('admin.groups.*') ? 'active' : '' }}">
                            <i class="fas fa-user-friends"></i> <span>Groups (SHG/FPG)</span>
                        </a>
                    </li>
                    @endif

                    <li class="nav-item">
                        <a href="{{ route($prefix . 'schemes.index') }}" class="nav-link {{ request()->routeIs('*.schemes.*') ? 'active' : '' }}">
                            <i class="fas fa-layer-group"></i> <span>Schemes</span>
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a href="{{ route($prefix . 'beneficiaries.index') }}" class="nav-link {{ request()->routeIs('*.beneficiaries.*') ? 'active' : '' }}">
                            <i class="fas fa-hand-holding-heart"></i> <span>Beneficiaries</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route($prefix . 'products.index') }}" class="nav-link {{ request()->routeIs('*.products.*') ? 'active' : '' }}">
                            <i class="fas fa-box"></i> <span>Products</span>
                        </a>
                    </li>

                    @if($role === 'admin')
                    <li class="nav-item">
                        <a href="{{ route('admin.sales.index') }}" class="nav-link {{ request()->routeIs('admin.sales.*') ? 'active' : '' }}">
                            <i class="fas fa-shopping-cart"></i> <span>Sales Tracking</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.reports.index') }}" class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                            <i class="fas fa-chart-line"></i> <span>Reports</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                            <i class="fas fa-user-cog"></i> <span>User Mgmt</span>
                        </a>
                    </li>
                    @endif

                    <li class="nav-item mt-auto">
                        <a href="#" class="nav-link text-danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                    </li>
                </ul>
            </nav>

            <!-- Main Content Area -->
            <main id="main-content" class="w-100">
                <!-- Top Navbar -->
                <nav class="top-navbar d-flex justify-content-between align-items-center">
                    <button class="btn btn-sm btn-light d-md-none" id="sidebarCollapse">
                        <i class="fas fa-bars"></i>
                    </button>
                    
                    <div class="search-bar d-none d-md-block">
                        <div class="input-group">
                            <span class="input-group-text border-0 bg-transparent"><i class="fas fa-search text-muted"></i></span>
                            <input type="text" class="form-control border-0 bg-transparent" placeholder="Search data...">
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-3">
                        <!-- Notifications Dropdown -->
                        <div class="dropdown">
                            <div class="position-relative cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="far fa-bell fs-5 text-muted"></i>
                                @if(Auth::user()->unreadNotifications->count() > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.5rem;">
                                        {{ Auth::user()->unreadNotifications->count() }}
                                    </span>
                                @endif
                            </div>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-3 p-0" style="width: 320px; border-radius: 15px; overflow: hidden;">
                                <li class="px-3 py-3 border-bottom bg-light">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h6 class="mb-0 fw-bold">Notifications</h6>
                                        @if(Auth::user()->unreadNotifications->count() > 0)
                                            <a href="{{ route('notifications.markRead') }}" class="text-decoration-none small text-success fw-bold">Mark all as read</a>
                                        @endif
                                    </div>
                                </li>
                                <div class="notification-list" style="max-height: 350px; overflow-y: auto;">
                                    @forelse(Auth::user()->unreadNotifications as $notification)
                                        <li>
                                            <a class="dropdown-item px-3 py-3 border-bottom d-flex align-items-start gap-3" href="{{ $notification->data['action_url'] ?? '#' }}">
                                                <div class="bg-success bg-opacity-10 p-2 rounded-circle">
                                                    <i class="fas fa-info-circle text-success"></i>
                                                </div>
                                                <div style="white-space: normal;">
                                                    <div class="small fw-bold text-dark">{{ $notification->data['title'] ?? 'System Update' }}</div>
                                                    <div class="text-muted small mb-1">{{ $notification->data['message'] ?? '' }}</div>
                                                    <div class="text-muted" style="font-size: 0.65rem;">
                                                        <i class="far fa-clock me-1"></i>{{ $notification->created_at->diffForHumans() }}
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                    @empty
                                        <li class="px-3 py-5 text-center">
                                            <div class="bg-light rounded-circle d-inline-flex p-3 mb-3">
                                                <i class="far fa-bell-slash fs-3 text-muted"></i>
                                            </div>
                                            <p class="text-muted small mb-0">No new notifications</p>
                                        </li>
                                    @endforelse
                                </div>
                                <li class="text-center bg-light">
                                    <a href="#" class="dropdown-item py-2 small text-muted">View all notifications</a>
                                </li>
                            </ul>
                        </div>
                        <div class="vertical-divider mx-2" style="border-left: 1px solid #ddd; height: 30px;"></div>
                        <div class="d-flex align-items-center">
                            <div class="text-end me-2 d-none d-sm-block">
                                <div class="small fw-bold">{{ Auth::user()->name }}</div>
                                <div class="text-muted" style="font-size: 0.7rem;">Active Now</div>
                            </div>
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=198754&color=fff" class="rounded-circle" width="35" alt="Avatar">
                        </div>
                    </div>
                </nav>

                <div class="p-4 pt-4" data-aos="fade-up">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    @endguest

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
        AOS.init({
            duration: 800,
            once: true
        });

        document.getElementById('sidebarCollapse')?.addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });
    </script>
    @stack('scripts')
</body>
</html>
