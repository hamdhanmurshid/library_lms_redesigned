<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My LMS</title>

    
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">

    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-blue: #2563eb;
            --soft-blue: #f0f7ff;
            --deep-blue: #1e3a8a;
            --bg-color: #f8fafc;
            --white: #ffffff;
            --text-main: #334155;
            --text-muted: #64748b;
        }

        ::-webkit-scrollbar { width: 12px; }
        ::-webkit-scrollbar-track { background: var(--bg-color); }
        ::-webkit-scrollbar-thumb { 
            background-color: var(--primary-blue); 
            border-radius: 20px; 
            border: 3px solid var(--bg-color); 
        }
        ::-webkit-scrollbar-thumb:hover { background-color: var(--deep-blue); }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-main);
            line-height: 1.6;
        }

   header {
    background: var(--white);
    padding: 15px 5%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: sticky;
    top: 0;
    z-index: 1000;
    border-bottom: 1px solid #e2e8f0; 
}

        header h1 {
            font-size: 20px;
            color: var(--deep-blue);
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logout-btn {
            background: #fee2e2;
            color: #b91c1c;
            padding: 8px 18px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: 0.3s;
        }

        .logout-btn:hover { background: #fecaca; }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .welcome-msg { margin-bottom: 30px; }
        .welcome-msg h2 { font-size: 24px; color: var(--deep-blue); }
        .welcome-msg p { color: var(--text-muted); }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: var(--white);
            padding: 20px;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .icon-blue { background: #e0e7ff; color: #4338ca; }
        .icon-green { background: #dcfce7; color: #15803d; }
        .icon-orange { background: #ffedd5; color: #9a3412; }

        .stat-info h4 { font-size: 14px; color: var(--text-muted); font-weight: 500; }
        .stat-info span { font-size: 22px; font-weight: 700; color: var(--deep-blue); }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }

        .menu-card {
            background: var(--white);
            padding: 30px;
            border-radius: 20px;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid #e2e8f0;
            text-decoration: none;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .menu-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
            border-color: var(--primary-blue);
        }

        .menu-card i {
            font-size: 40px;
            color: var(--primary-blue);
            margin-bottom: 20px;
            background: var(--soft-blue);
            width: 80px;
            height: 80px;
            line-height: 80px;
            border-radius: 50%;
        }

        .menu-card h3 { color: var(--deep-blue); font-size: 18px; margin-bottom: 10px; }
        .menu-card p { color: var(--text-muted); font-size: 14px; margin-bottom: 20px; }

        .btn-action {
            padding: 8px 25px;
            background: var(--primary-blue);
            border-radius: 8px;
            font-weight: 600;
            color: white;
            font-size: 14px;
        }
    </style>

    @stack('styles')
</head>

<body>
    

<header>


    <h1><i class="fas fa-book-reader"></i>  Member Portal</h1>

    <a href="#" class="logout-btn"
   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
    <i class="fas fa-sign-out-alt"></i> Logout
</a>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
        @csrf
    </form>
</header>



{{-- PAGE CONTENT --}}
@yield('content')

@stack('scripts')

</body>
</html>