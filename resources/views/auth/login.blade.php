<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | My LMS</title>

      <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-blue: #2563eb;
            --soft-blue: #f0f7ff;
            --deep-blue: #1e3a8a;
            --text-gray: #4b5563;
            --border-color: #e5e7eb;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #eef2ff 0%, #dae5ff 100%);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: var(--text-gray);
        }

        .login-container { width: 100%; max-width: 420px; padding: 20px; }

        .login-card {
            background: #fff;
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        .header { text-align: center; margin-bottom: 32px; }

        .logo-icon {
            background: var(--soft-blue);
            color: var(--primary-blue);
            width: 60px;
            height: 60px;
            line-height: 60px;
            border-radius: 16px;
            font-size: 24px;
            margin: 0 auto 16px;
        }

        h2 { color: var(--deep-blue); }

        .form-group { margin-bottom: 20px; position: relative; }

        .form-group i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
        }

        input {
            width: 100%;
            padding: 14px 16px 14px 48px;
            border: 1.5px solid var(--border-color);
            border-radius: 12px;
            background: #f9fafb;
        }

        button {
            width: 100%;
            padding: 14px;
            border-radius: 12px;
            background: var(--primary-blue);
            color: white;
            border: none;
            margin-top: 10px;
        }

        .btn-home {
            display: block;
            text-align: center;
            margin-top: 10px;
            padding: 14px;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            text-decoration: none;
            color: var(--text-gray);
        }

        .error-msg {
            margin-top: 20px;
            padding: 12px;
            background: #fef2f2;
            color: #b91c1c;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="login-card">
        <div class="header">
            <div class="logo-icon">
                <i class="fas fa-book-open"></i>
            </div>
            <h2>Welcome Back</h2>
            <p style="font-size:14px;">Library Management System</p>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" placeholder="Email Address" required>
            </div>

            <div class="form-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="Password" required>
            </div>

            <button type="submit">Sign In</button>

            <a href="/" class="btn-home">
                <i class="fas fa-arrow-left"></i> Back to Home
            </a>
        </form>

        @if(session('error'))
            <div class="error-msg">
                <i class="fas fa-exclamation-circle"></i>
                {{ session('error') }}
            </div>
        @endif

    </div>
</div>

</body>
</html>