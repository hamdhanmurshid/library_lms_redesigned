@extends('layouts.main')

@section('title', 'Member Dashboard | My LMS')

@section('content')

@php
    $user = auth()->user();
    $user_id = $user ? $user->id : null;

    $user_name = "Member";

    if ($user_id) {
        $dbUser = \DB::table('users')->where('id', $user_id)->first();
        if ($dbUser) {
            $user_name = $dbUser->name;
        }
    }
@endphp

 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #2563eb;
            --deep-blue: #1e3a8a;
            --bg-color: #f8fafc;
            --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            /* Exact logout button match */
            --logout-bg: #ffe4e6; 
            --logout-text: #b91c1c; 
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-color);
            color: #334155;
            min-height: 100vh;
        }

        header {
            background: #fff;
            padding: 15px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: sticky; top: 0; z-index: 1000;
        }

        header h1 { font-size: 20px; color: var(--deep-blue); display: flex; align-items: center; gap: 10px; }

        .logout-btn {
            background-color: var(--logout-bg);
            color: var(--logout-text);
            padding: 10px 22px;
            border-radius: 14px;
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
        }

        .logout-btn:hover {
            background-color: #fecaca;
            transform: translateY(-1px);
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .welcome-section {
            margin-bottom: 30px;
        }

        .welcome-section h2 { font-size: 24px; color: var(--deep-blue); }
        .welcome-section p { color: #64748b; margin-top: 5px; }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 25px;
        }

        .card {
            background: #fff;
            padding: 30px;
            border-radius: 20px;
            text-align: center;
            text-decoration: none;
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 15px;
        }

        .card:hover {
            transform: translateY(-5px);
            border-color: var(--primary-blue);
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        }

        .icon-box {
            width: 60px;
            height: 60px;
            background: var(--soft-blue, #eff6ff);
            color: var(--primary-blue);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            font-size: 24px;
        }

        .card h3 {
            color: var(--deep-blue);
            font-size: 18px;
            font-weight: 600;
        }

        .card p {
            color: #64748b;
            font-size: 14px;
        }

        .card .btn-view {
            margin-top: 10px;
            padding: 8px 20px;
            background: var(--primary-blue);
            color: #fff;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            transition: 0.2s;
        }

        .card:hover .btn-view {
            background: var(--deep-blue);
        }

        @media (max-width: 768px) {
            header { padding: 15px 20px; }
            header h1 span { display: none; } 
            
            .logout-btn { padding: 8px 16px; font-size: 13px; }

            .container { margin: 20px auto; }
            .grid { gap: 15px; }
        }
    </style>
</head>
<body>


<div class="container">
    <div class="welcome-section">
        <h2>Welcome, <?php echo htmlspecialchars($user_name); ?>!</h2>
    </div>

    <div class="grid">
     

        <a href="/member/borrowed" class="card">
            <div class="icon-box"><i class="fas fa-book"></i></div>
            <h3>View Borrowed Books</h3>
            <p>Track your active loans and check due dates.</p>
            <span class="btn-view">View</span>
        </a>

        <a href="returned_books" class="card">
            <div class="icon-box"><i class="fas fa-history"></i></div>
            <h3>View Returned Books</h3>
            <p>See all the books you have successfully returned.</p>
            <span class="btn-view">History</span>
        </a>

        <a href="fines" class="card">
            <div class="icon-box"><i class="fas fa-wallet"></i></div>
            <h3> view Fine Details</h3>
            <p>Check any pending penalties or payment records.</p>
            <span class="btn-view">Check </span>
        </a>
    </div>
</div>

@endsection