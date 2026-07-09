<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FocusFlow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        body {
            background: radial-gradient(circle at center, #1a233d 0%, #0f1322 100%);
            color: #ffffff;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            margin: 0;
            padding-bottom: 50px;
        }
        .ff-header {
            padding: 25px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .ff-logo {
            font-weight: 800;
            font-size: 1.5rem;
            color: #ffffff;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .ff-logo-icon {
            background: linear-gradient(135deg, #ff8c6b, #ff6b6b);
            padding: 6px 10px;
            border-radius: 8px;
        }
        .ff-motivation {
            color: #ffb09c;
            font-size: 0.9rem;
            font-weight: 600;
        }
        /* Top Navigation Capsule Menu Bar */
        .ff-nav-capsule {
            background-color: rgba(30, 39, 65, 0.6);
            backdrop-filter: blur(10px);
            border-radius: 12px;
            padding: 6px;
            display: inline-flex;
            gap: 5px;
            border: 1px solid rgba(255,255,255,0.05);
        }
        .ff-nav-link {
            color: #a0aec0;
            text-decoration: none;
            padding: 8px 24px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .ff-nav-link:hover { color: #ffffff; }
        .ff-nav-link.active {
            background: linear-gradient(135deg, #ff8c6b, #ff6b6b);
            color: #ffffff;
        }
        /* Dashboard Blocks and Input Fields Styling presets */
        .ff-card {
            background-color: rgba(28, 37, 61, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            padding: 24px;
        }
    </style>
</head>
<body>

    <header class="ff-header">
        <a href="{{ route('focus.timer') }}" class="ff-logo">
            <span class="ff-logo-icon"><i class="bi bi-lightning-fill"></i></span> FocusFlow
        </a>
        <div class="ff-motivation">You've got this! 🧠 ✨</div>
    </header>

    <div class="text-center my-3">
        <div class="ff-nav-capsule">
            <a href="{{ route('focus.timer') }}" class="ff-nav-link {{ Route::is('focus.timer') ? 'active' : '' }}">
                <i class="bi bi-stopwatch-fill"></i> Timer
            </a>
            <a href="{{ route('focus.tasks') }}" class="ff-nav-link {{ Route::is('focus.tasks') ? 'active' : '' }}">
                <i class="bi bi-list-task"></i> Tasks
            </a>
            <a href="{{ route('focus.stats') }}" class="ff-nav-link {{ Route::is('focus.stats') ? 'active' : '' }}">
                <i class="bi bi-bar-chart-line-fill"></i> Stats
            </a>
            
            <!-- NEW: Dynamic Logout Link added cleanly inside the capsule -->
            <a href="#" class="ff-nav-link text-danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </div>

    <!-- HIDDEN SECURITY HANDLER: Keep this form safe right here below your navigation element -->
    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>

    <main class="container mt-4">
        @yield('content')
    </main>

</body>
</html>