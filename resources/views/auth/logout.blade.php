<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logging Out | My LMS</title>
    
    <link rel="icon" href="logo.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-blue: #2563eb;
            --soft-blue: #f0f7ff;
            --deep-blue: #1e3a8a;
            --text-gray: #4b5563;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #eef2ff 0%, #dae5ff 100%);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: var(--text-gray);
            text-align: center;
        }

        .logout-card {
            background: #ffffff;
            padding: 50px 40px;
            border-radius: 24px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 400px;
        }

        .icon-container {
            position: relative;
            width: 80px;
            height: 80px;
            margin: 0 auto 24px;
        }

        .icon-bg {
            background: var(--soft-blue);
            color: var(--primary-blue);
            width: 80px;
            height: 80px;
            line-height: 80px;
            border-radius: 50%;
            font-size: 32px;
        }

        .spinner {
            position: absolute;
            top: 0;
            left: 0;
            width: 80px;
            height: 80px;
            border: 3px solid transparent;
            border-top-color: var(--primary-blue);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        h2 {
            color: var(--deep-blue);
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        p {
            color: #6b7280;
            font-size: 15px;
        }

        #timer {
            font-weight: 700;
            color: var(--primary-blue);
        }

        .manual-link {
            display: inline-block;
            margin-top: 24px;
            color: var(--primary-blue);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }
    </style>
</head>
<body>

    <div class="logout-card">
        <div class="icon-container">
            <div class="spinner"></div>
            <div class="icon-bg">
                <i class="fas fa-sign-out-alt"></i>
            </div>
        </div>
        
        <h2>Logging Out</h2>
        <p>Returning to login screen in <span id="timer">3</span> seconds...</p>

    </div>

    <script>
    let count = 3;
    const timer = document.getElementById('timer');

    const interval = setInterval(() => {
        count--;
        if (timer) {
            timer.textContent = count;
        }

        if (count <= 0) {
            clearInterval(interval);
            window.location.href = "{{ url('/login') }}";
        }
    }, 1000);
</script>
</body>
</html>