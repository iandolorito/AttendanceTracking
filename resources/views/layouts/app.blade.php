<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>@yield('title','') — Attendance Tracking</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/applayout.css') }}">

  <style>
    body.dark-mode {
      background-color: #0f0f0f !important;
      color: #f1f1f1 !important;
    }
    body.dark-mode .card,
    body.dark-mode .modal-content {
      background-color: #1a1a1a !important;
      color: #ffffff !important;
      border-color: #2c2c2c !important;
    }
    body.dark-mode label, body.dark-mode h1, body.dark-mode h2, body.dark-mode h3,
    body.dark-mode h4, body.dark-mode h5, body.dark-mode h6 {
      color: #f1f1f1 !important;
    }
    body.dark-mode .text-muted, body.dark-mode small { color: #bbbbbb !important; }
    body.dark-mode .form-control, body.dark-mode .form-select {
      background-color: #2a2a2a !important;
      color: #ffffff !important;
      border-color: #444 !important;
    }
    body.dark-mode .form-control::placeholder { color: #aaaaaa !important; }
    body.dark-mode .btn-primary {
      background-color: #0d6efd !important;
      border-color: #0d6efd !important;
      color: #fff !important;
    }
    body.dark-mode .btn-success {
      background-color: #198754 !important;
      border-color: #198754 !important;
      color: #fff !important;
    }
    body.dark-mode .form-check-input:checked {
      background-color: #0d6efd !important;
      border-color: #0d6efd !important;
    }
    body.dark-mode option {
      background-color: #1a1a1a;
      color: #f1f1f1;
    }
    body.dark-mode .form-control:focus {
      border-color: #0d6efd !important;
      box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25) !important;
    }
    body.dark-mode .card h5, body.dark-mode .card-title { color: #ffffff !important; }

    .layout {
      display: flex;
      height: 100vh;
      overflow: hidden;
    }
    
    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      width: 250px;
      height: 100vh;
      overflow-y: auto;
      background: linear-gradient(135deg, #1d7345 0%, #1a3a52 100%);
      z-index: 1000;
      transition: transform 0.3s ease-in-out;
      display: flex;
      flex-direction: column;
      box-shadow: 2px 0 8px rgba(0, 0, 0, 0.15);
    }
    
    .brand {
      padding: 20px;
      text-align: center;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      margin-bottom: 20px;
    }
    
    .logo {
      font-size: 36px;
      font-weight: bold;
      color: #fff;
      line-height: 1;
      margin-bottom: 8px;
      background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    
    .name {
      font-size: 14px;
      color: #b0c4de;
      letter-spacing: 1px;
      text-transform: uppercase;
    }
    
    .sidebar nav {
      flex: 1;
      padding: 0 10px;
    }
    
    .nav-link {
      display: flex;
      align-items: center;
      padding: 12px 15px;
      color: #b0c4de;
      text-decoration: none;
      border-radius: 6px;
      margin-bottom: 8px;
      transition: all 0.3s ease;
      font-size: 14px;
    }
    
    .nav-link:hover {
      background-color: rgba(76, 175, 80, 0.2);
      color: #fff;
      padding-left: 20px;
    }
    
    .nav-link.active {
      background-color: #4CAF50;
      color: #fff;
      box-shadow: 0 2px 8px rgba(76, 175, 80, 0.3);
    }
    
    .nav-link .icon {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 24px;
      margin-right: 12px;
      font-size: 18px;
    }
    
    .sidebar-footer {
      margin-top: auto;
      padding: 20px;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
      text-align: center;
      font-size: 12px;
      color: #7a8fa3;
    }
    
    main {
      margin-left: 250px;
      flex-grow: 1;
      height: 100vh;
      overflow-y: auto;
      background-color: #f8f9fa;
      transition: margin-left 0.3s ease-in-out;
      display: flex;
      flex-direction: column;
    }
    
    main header {
      background-color: #fff;
      padding: 20px 30px;
      border-bottom: 1px solid #e9ecef;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
      flex-shrink: 0;
    }
    
    main header h1 {
      margin: 0;
      color: #0b1d39;
    }
    
    .sidebar::-webkit-scrollbar { width: 6px; }
    .sidebar::-webkit-scrollbar-thumb {
      background-color: rgba(255, 255, 255, 0.3);
      border-radius: 4px;
    }
    .sidebar::-webkit-scrollbar-thumb:hover { background-color: rgba(255, 255, 255, 0.5); }

    /* Hamburger menu button */
    .menu-btn {
      display: none;
      position: fixed;
      top: 10px;
      left: 10px;
      z-index: 1100;
      font-size: 24px;
      color: #fff;
      background-color: #0b3927;
      border: none;
      padding: 8px 12px;
      border-radius: 4px;
      cursor: pointer;
      transition: all 0.3s ease;
    }
    
    .menu-btn:hover {
      background-color: #4CAF50;
    }

    /* Responsive for small screens */
    @media (max-width: 768px) {
      .sidebar {
        transform: translateX(-100%);
      }
      .sidebar.active {
        transform: translateX(0);
      }
      main {
        margin-left: 0;
      }
      .menu-btn {
        display: block;
      }
    }

    body.dark-mode .sidebar {
      background: linear-gradient(135deg, #0a0f1a 0%, #0d1a2f 100%);
    }
    
    body.dark-mode main {
      background-color: #0d0d0d;
    }
    
    body.dark-mode main header {
      background-color: #1a1a1a;
      border-bottom-color: #2c2c2c;
    }

  </style>
</head>
<body>
  <button class="menu-btn" id="menuBtn"><i class="bi bi-list"></i></button>

  <div class="layout">
    <aside class="sidebar" role="navigation" aria-label="Main sidebar" id="sidebar">
      <div class="brand">
        <div class="logo">AT</div>
        <div class="name">Attendance Tracking</div>
      </div>

      <nav>
        <a href="{{ route('students.studentlist') }}" class="nav-link {{ request()->routeIs('students.studentlist') ? 'active' : '' }}">
          <span class="icon"><i class="bi bi-people-fill"></i></span><span>Students</span>
        </a>
        <a href="{{ route('students.attendance') }}" class="nav-link {{ request()->routeIs('students.attendance') ? 'active' : '' }}">
          <span class="icon"><i class="bi bi-calendar-check-fill"></i></span><span>Attendance</span>
        </a>
        <a href="{{ route('students.gradeandsection') }}" class="nav-link {{ request()->routeIs('students.gradeandsection') ? 'active' : '' }}">
          <span class="icon"><i class="bi bi-people-fill"></i></span><span>Grade & Section</span>
        </a>
        <a href="{{ route('students.summary') }}" class="nav-link {{ request()->routeIs('students.summary') ? 'active' : '' }}">
          <span class="icon"><i class="bi bi-bar-chart-fill"></i></span><span>Perfect Attendance</span>
        </a>
        
      </nav>
        <div class="sidebar-footer">
          @auth
          <div class="text-center mb-2">
            <form method="POST" action="{{ route('logout') }}" style="display: inline-block;">
              @csrf
              <button type="submit" class="nav-link" style="border: none; background: none; padding: 5px 5px; color: #b0c4de; text-decoration: none; border-radius: 6px; transition: all 0.3s ease; font-size: 14px;">
                <span class="icon"><i class="bi bi-box-arrow-right"></i></span><span>Logout</span>
              </button>
            </form>
          </div>
          @endauth
            <div class="text-center mt-3">
                © {{ date('Y') }} Attendance Tracking. All rights reserved.
            </div>
        </div>
    </aside>

    <main>
      <div class="p-4">
        @yield('content')
      </div>
    </main>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Sidebar toggle for small screens
    const menuBtn = document.getElementById('menuBtn');
    const sidebar = document.getElementById('sidebar');

    menuBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      sidebar.classList.add('active');
      menuBtn.style.display = 'none';
    });

    // Click outside sidebar to close it
    document.addEventListener('click', function(e) {
      if (window.innerWidth <= 768 && sidebar.classList.contains('active')) {
        if (!sidebar.contains(e.target) && !menuBtn.contains(e.target)) {
          sidebar.classList.remove('active');
          menuBtn.style.display = 'block';
        }
      }
    });
  </script>
</body>
</html>
