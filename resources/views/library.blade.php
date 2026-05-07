<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
    <title>Library Explorer | My LMS</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #2563eb;
            --primary-soft: #eff6ff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --bg-body: #f8fafc;
            --white: #ffffff;
            --success: #10b981;
            --danger: #ef4444;
            --border: #e2e8f0;
            --footer-dark: #0f172a;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; scroll-behavior: smooth; }
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: var(--bg-body); 
            color: var(--text-main);
            line-height: 1.6;
        }

        .nav-container {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            width: 90%;
            max-width: 1200px;
            z-index: 2000;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .nav-container.scrolled {
            top: 0;
            width: 100%;
            max-width: 100%;
        }

        nav {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(15px);
            padding: 10px 30px;
            border-radius: 20px;
            border: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transition: all 0.4s ease;
        }

        .nav-container.scrolled nav {
            border-radius: 0;
            border-left: none;
            border-right: none;
            border-top: none;
            padding: 15px 6%;
        }

        .nav-links { display: flex; gap: 25px; align-items: center; }
        .nav-links a { text-decoration: none; color: var(--text-main); font-weight: 600; font-size: 14px; transition: 0.3s; }
        .nav-links a:hover { color: var(--primary); }
        .nav-logo img { height: 35px; width: auto; display: block; }
        .nav-btn { background: var(--primary); color: white !important; padding: 10px 24px; border-radius: 12px; text-decoration: none; font-weight: 800; font-size: 14px; transition: 0.3s; font-family: 'Plus Jakarta Sans', sans-serif; }
        .nav-btn:hover { background: #1d4ed8; transform: translateY(-1px); }

        .hero-section { padding: 140px 6% 60px; }
        .hero-card {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            border-radius: 35px;
            padding: 80px 60px;
            position: relative;
            overflow: hidden;
            color: white;
            display: flex;
            align-items: center;
            min-height: 480px;
        }
        .hero-content { position: relative; z-index: 2; max-width: 550px; }
        .hero-card h1 { font-size: clamp(32px, 5vw, 52px); font-weight: 800; line-height: 1.1; margin-bottom: 20px; }
        .hero-card p { font-size: 18px; opacity: 0.85; margin-bottom: 35px; }
        .hero-btns { display: flex; gap: 15px; }
        .btn-main { background: var(--white); color: var(--primary); padding: 14px 28px; border-radius: 12px; font-weight: 700; text-decoration: none; display: flex; align-items: center; gap: 10px; }
        .btn-sec { border: 1px solid rgba(255,255,255,0.3); color: white; padding: 14px 28px; border-radius: 12px; font-weight: 700; text-decoration: none; }
        
        .hero-bg-container {
            position: absolute; right: 0; top: 0; width: 50%; height: 100%;
            mask-image: linear-gradient(to left, black 50%, transparent 100%);
            -webkit-mask-image: linear-gradient(to left, black 50%, transparent 100%);
            z-index: 1;
        }

        .hero-bg-img {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background-size: cover; background-position: center;
            opacity: 0;
            transition: opacity 1s ease-in-out;
        }

        .hero-bg-img.active {
            opacity: 1;
        }
        .section-p { padding: 80px 6%; }
        .about-wrap { 
            display: grid; 
            grid-template-columns: 0.9fr 1.1fr; 
            gap: 60px; 
            align-items: stretch;
        }
        .about-img-container { width: 100%; min-height: 100%; }
        .about-img { 
            width: 100%; height: 100%; object-fit: cover; 
            border-radius: 30px; box-shadow: 0 20px 40px rgba(0,0,0,0.05); 
        }
        .vision-mission-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 30px; }
        .vm-card { background: var(--white); padding: 25px; border-radius: 20px; border: 1px solid var(--border); transition: 0.3s; }
        .vm-card:hover { border-color: var(--primary); transform: translateY(-5px); }
        .vm-card i { color: var(--primary); font-size: 24px; margin-bottom: 15px; display: block; }
        .vm-card h3 { font-size: 18px; font-weight: 800; margin-bottom: 10px; }
        .vm-card p { font-size: 14px; color: var(--text-muted); line-height: 1.5; }

        #testimonial { overflow: hidden; position: relative; padding: 100px 0; }
        #testimonial::before, #testimonial::after { content: ""; position: absolute; top: 0; width: 250px; height: 100%; z-index: 2; }
        #testimonial::before { left: 0; background: linear-gradient(to right, var(--bg-body), transparent); }
        #testimonial::after { right: 0; background: linear-gradient(to left, var(--bg-body), transparent); }
        .review-track { display: flex; width: max-content; gap: 30px; padding: 20px 0; }
        .track-left { animation: scrollLeft 40s linear infinite; }
        .track-right { animation: scrollRight 40s linear infinite; }
        @keyframes scrollLeft { 0% { transform: translateX(0); } 100% { transform: translateX(calc(-50% - 15px)); } }
        @keyframes scrollRight { 0% { transform: translateX(calc(-50% - 15px)); } 100% { transform: translateX(0); } }
        .testi-card { background: white; padding: 35px; border-radius: 25px; width: 400px; border: 1px solid var(--border); box-shadow: 0 10px 30px rgba(0,0,0,0.02); flex-shrink: 0; }

        .contact-container {
            background: var(--white);
            border-radius: 35px;
            border: 1px solid var(--border);
            padding: 60px;
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 60px;
            align-items: start;
        }
        .contact-info h2 { font-size: 42px; font-weight: 800; line-height: 1.2; margin-bottom: 20px; }
        .contact-info p { color: var(--text-muted); margin-bottom: 40px; font-size: 16px; }
        .contact-item { display: flex; align-items: center; gap: 20px; margin-bottom: 25px; }
        .contact-icon { width: 54px; height: 54px; background: var(--primary-soft); color: var(--primary); border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 20px; }
        .contact-text label { display: block; font-size: 12px; color: var(--text-muted); font-weight: 600; text-transform: uppercase; }
        .contact-text span { font-weight: 700; color: var(--text-main); }
        .contact-form { background: var(--bg-body); padding: 40px; border-radius: 25px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 700; font-size: 14px; margin-bottom: 8px; color: var(--text-main); }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%; padding: 14px 18px; border-radius: 12px; border: 1px solid var(--border);
            background: var(--white); font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; outline: none; transition: 0.3s;
        }
        .form-group input:focus, .form-group textarea:focus { border-color: var(--primary); box-shadow: 0 0 0 4px var(--primary-soft); }
        
        .btn-submit { 
            background: var(--primary); color: white; width: 100%; padding: 16px; 
            border-radius: 12px; border: none; font-weight: 800; font-size: 14px; 
            cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 10px; transition: 0.3s;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .btn-submit:hover { background: #1d4ed8; transform: translateY(-2px); }

        .center-title { text-align: center; margin-bottom: 50px; }
        .search-area { padding: 40px 6% 30px; text-align: center; }
        .filter-container { max-width: 1000px; margin: 30px auto; display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px; background: var(--white); padding: 15px; border-radius: 24px; box-shadow: 0 15px 35px rgba(0,0,0,0.05); border: 1px solid var(--border); }
        .input-group { position: relative; display: flex; align-items: center; width: 100%; }
        .input-group i { position: absolute; left: 18px; color: var(--primary); font-size: 14px; z-index: 5; pointer-events: none; }
        .input-group input, .input-group select { 
            width: 100%; 
            padding: 14px 18px 14px 45px; 
            border: 1px solid var(--border); 
            border-radius: 14px; 
            background: var(--bg-body); 
            font-family: inherit; 
            font-size: 14px; 
            outline: none; 
            color: var(--primary);
            font-weight: 600;
            appearance: none;
            -webkit-appearance: none;
        }
        .input-group select {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%232563eb' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m7 15 5 5 5-5'/%3E%3Cpath d='m7 9 5-5 5 5'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 14px;
        }

        .library-main { padding: 20px 6% 100px; }
        .book-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 25px; }
        .book-card { background: var(--white); border-radius: 24px; padding: 26px; border: 1px solid var(--border); transition: 0.3s; display: flex; flex-direction: column; }
        .cat-tag { background: var(--primary-soft); color: var(--primary); padding: 4px 12px; border-radius: 8px; font-size: 11px; font-weight: 800; text-transform: uppercase; width: fit-content; margin-bottom: 15px; }
        .card-footer { display: flex; justify-content: space-between; align-items: center; margin-top: auto; padding-top: 18px; border-top: 1px solid #f1f5f9; margin-bottom: 15px; }
        
      .btn-borrow, .btn-login-to-borrow, .btn-out-of-stock { 
            display: block; 
            width: 100%; 
            padding: 12px; 
            text-align: center; 
            background: var(--primary); 
            color: white !important; 
            border-radius: 12px; 
            text-decoration: none; 
            font-weight: 700; 
            border: none; 
            cursor: pointer; 
            transition: 0.3s;
            font-size: 14px;
        }
        
        .btn-borrow:hover, .btn-login-to-borrow:hover { background: #1d4ed8; transform: translateY(-1px); }
        
        .btn-borrow:disabled, .btn-out-of-stock { 
            background: #cbd5e1 !important; 
            color: #64748b !important;
            cursor: not-allowed; 
            transform: none !important; 
        }
        

        .super-footer {
            background: var(--white);
            padding: 80px 6% 0;
            border-top: 1px solid var(--border);
            margin-top: 100px;
        }
        .footer-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr 1.2fr;
            gap: 40px;
            margin-bottom: 60px;
        }
        .footer-col h3 { font-size: 18px; font-weight: 800; margin-bottom: 25px; color: var(--text-main); }
        .footer-col ul { list-style: none; }
        .footer-col ul li { margin-bottom: 12px; }
        .footer-col ul li a { text-decoration: none; color: var(--text-muted); font-size: 14px; transition: 0.3s; font-weight: 500; }
        .footer-col ul li a:hover { color: var(--primary); padding-left: 5px; }
        
        .footer-brand h2 { font-size: 24px; font-weight: 800; color: var(--text-main); margin-bottom: 10px; }
        .footer-brand p { font-size: 14px; color: var(--text-muted); margin-bottom: 20px; line-height: 1.6; }
        
        .newsletter-box { position: relative; display: flex; gap: 8px; margin-bottom: 25px; }
        .newsletter-box input { 
            flex: 1; padding: 12px 15px; border-radius: 10px; border: 1px solid var(--border); 
            background: var(--bg-body); font-family: inherit; font-size: 13px; outline: none; 
        }
        .btn-news { background: var(--primary); color: white; border: none; padding: 12px 18px; border-radius: 10px; cursor: pointer; transition: 0.3s; }
        .btn-news:hover { background: #1d4ed8; }

        .social-links { display: flex; gap: 12px; align-items: center; margin-top: 20px; }
        .social-btn { 
            width: 38px; height: 38px; border-radius: 50%; background: var(--primary-soft); 
            color: var(--primary); display: flex; align-items: center; justify-content: center; 
            text-decoration: none; font-size: 14px; transition: 0.3s; 
        }
        .social-btn:hover { background: var(--primary); color: white; transform: translateY(-3px); }

        .footer-bottom {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 24px;
            padding: 24px 40px;
            margin: 20px auto;
            max-width: 1200px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap; 
            gap: 20px;
        }
        .footer-bottom p { color: #1e293b; font-weight: 500; margin: 0; }
        .footer-bottom-links { display: flex; gap: 25px; }
        .footer-bottom-links a { text-decoration: none; color: #334155; font-size: 0.95rem; font-weight: 600; transition: all 0.3s ease; }
        .footer-bottom-links a:hover { color: #2563eb; text-decoration: underline; }

        .logo { height: 35px; width: auto; display: block; }
        
        @media (max-width: 991px) {
            .about-wrap { grid-template-columns: 1fr; }
            .about-img-container { height: 400px; }
            .vision-mission-grid { grid-template-columns: 1fr; }
            .nav-links { display: none; }
            .hero-card { padding: 60px 30px; flex-direction: column; text-align: center; min-height: auto; }
            .hero-content { max-width: 100%; margin-bottom: 0; }
            .hero-btns { justify-content: center; }
            .hero-bg-container { position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0.3; mask-image: none; -webkit-mask-image: none; }
            .filter-container { grid-template-columns: 1fr; }
            .contact-container { grid-template-columns: 1fr; padding: 40px 25px; }
            .footer-grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 768px) {
            .footer-bottom { flex-direction: column; text-align: center; padding: 30px 20px; margin: 10px; border-radius: 20px; }
            .footer-bottom-links { flex-direction: column; gap: 12px; }
        }
        @media (max-width: 600px) { .logo { height: 30px; } }
        @media (max-width: 580px) { .footer-grid { grid-template-columns: 1fr; gap: 30px; } }
    </style>
</head>
<body>

    <div class="nav-container" id="mainNav">
        <nav>
            <a href="{{ route('home') }}" class="nav-logo">
             <img src="{{ asset('images/logo.png') }}" alt="Logo">
            </a>
            <div class="nav-links">
                <a href="#home">Home</a>
                <a href="#about">About</a>
                <a href="#books">Books</a>
                <a href="#testimonial">Reviews</a>
                <a href="#contact">Contact</a>
            </div>
            <div class="nav-actions">
                <a href="{{ url('login') }}" class="nav-btn">Login</a>
            </div>
        </nav>
    </div>

    <section class="hero-section" id="home">
        <div class="hero-card">
            <div class="hero-content">
                <span class="hero-tag">My LMS</span>
                <h1>Transform Your Library with Our Smart IT Solution</h1>
                <p>An advanced lms to explore knowledge and manage your academic library with ease and precision at any scale.</p>
                <div class="hero-btns">
                    <a href="#books" class="btn-main">Explore Library</a>
                    <a href="#about" class="btn-sec">Learn More</a>
                </div>
            </div>
            <div class="hero-bg-container">
                <div class="hero-bg-img active" style="background-image: url('https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&fit=crop&q=80&w=1000');"></div>
                <div class="hero-bg-img" style="background-image: url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&q=80&w=1000');"></div>
                <div class="hero-bg-img" style="background-image: url('https://images.unsplash.com/photo-1521587760476-6c12a4b040da?auto=format&fit=crop&q=80&w=1000');"></div>
            </div>
        </div>
    </section>

    <section class="section-p" id="about">
        <div class="about-wrap">
            <div class="about-img-container">
                <img src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&q=80&w=1000" class="about-img" alt="Library Full View">
            </div>
            <div class="about-content">
                <span class="cat-tag">Our Story</span>
                <h2 style="font-size: 32px; font-weight: 800; margin-bottom: 15px;">Smarter Knowledge Management</h2>
                <p>We provide integrated IT solutions for modern educational environments. Our Library Management System is designed to bridge the gap between physical resources and digital accessibility ensuring every student finds what they need instantly.</p>
                
                <div class="vision-mission-grid">
                    <div class="vm-card">
                        <i class="fas fa-eye"></i>
                        <h3>Our Vision</h3>
                        <p>To be the leading global platform for digital academic resource management and literacy.</p>
                    </div>
                    <div class="vm-card">
                        <i class="fas fa-bullseye"></i>
                        <h3>Our Mission</h3>
                        <p>Providing seamless, high speed access to information through innovative software design.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <header class="search-area" id="books">
        <h1>Discover Your <span>Next Read.</span></h1>
        <p style="color:var(--text-muted)">Browse our collection with real time availability tracking.</p>

        <div class="filter-container">
            <div class="input-group">
                <i class="fas fa-search"></i>
                <input type="text" id="searchTitle" placeholder="Search by Title">
            </div>
            <div class="input-group">
                <i class="fas fa-user-edit"></i>
                <input type="text" id="searchAuthor" placeholder="Search by Author">
            </div>
            <div class="input-group">
                <i class="fas fa-filter"></i>
                <select id="filterCategory">
                    <option value="all">All Categories</option>
                    <option value="Novel">Novel</option>
                    <option value="Technology">Technology</option>
                    <option value="Self Help">Self Help</option>
                    <option value="Computer Science">Computer Science</option>
                </select>
            </div>
        </div>
    </header>

    <main class="library-main">
        <div class="book-grid" id="bookGrid">
            @foreach ($books as $book)
                <div class="book-card" 
                     data-title="{{ strtolower($book['title']) }}" 
                     data-author="{{ strtolower($book['author']) }}" 
                     data-category="{{ $book['category'] }}">
                    
                    <span class="cat-tag">{{ $book['category'] }}</span>
                    <h3 class="book-title" style="font-size: 20px; font-weight: 800;">{{ $book['title'] }}</h3>
                    <p class="book-author" style="font-size: 14px; color: var(--text-muted); margin-bottom: 20px;">by {{ $book['author'] }}</p>
                    
                    <div style="font-size: 13px; color: var(--text-muted); margin-bottom: 20px;">
                        <i class="fas fa-barcode"></i> ISBN: {{ $book['isbn'] }}
                    </div>
                    
                    <div class="card-footer">
                        @if ($book['stock'] > 0)
                            <span class="status-badge available" style="color: var(--success); font-weight: 700; display: flex; align-items: center; gap: 6px;">
                                <i class="fas fa-check-circle"></i> Available
                            </span>
                            <span style="background: var(--text-main); color: white; padding: 2px 10px; border-radius: 8px; font-size: 12px; font-weight: 700;">{{ $book['stock'] }}</span>
                        @else
                            <span class="status-badge out" style="color: var(--danger); font-weight: 700; display: flex; align-items: center; gap: 6px;">
                                <i class="fas fa-times-circle"></i> Out of Stock
                            </span>
                            <span style="background: var(--text-main); color: white; padding: 2px 10px; border-radius: 8px; font-size: 12px; font-weight: 700; opacity:0.2">0</span>
                        @endif
                    </div>

                    <div class="borrow-action">
                        @if ($book['stock'] <= 0)
                            <span class="btn-out-of-stock">Login to Borrow</span>
                        @elseif ($isLoggedIn)
                            <button class="btn-borrow">Borrow Book</button>
                        @else
                            <a href="{{ url('login') }}" class="btn-login-to-borrow">Login to Borrow</a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </main>

    <section id="testimonial">
        <div class="center-title">
            <span class="cat-tag">Feedback</span>
            <h2 style="font-size: 36px; font-weight: 800;">What Our Readers Say</h2>
        </div>
        <div class="review-track track-left">
            <div class="testi-card">
                <p>"The best LMS I have ever used. Searching for books is incredibly fast."</p>
                <div style="display: flex; align-items: center; gap: 15px; margin-top: 25px;">
                    <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Sarah" style="width: 45px; border-radius: 50%;">
                    <div><strong>Sarah Jenkins</strong><br><small>Student</small></div>
                </div>
            </div>
            <div class="testi-card">
                <p>"Managing my borrowed books has become so simple."</p>
                <div style="display: flex; align-items: center; gap: 15px; margin-top: 25px;">
                    <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=David" style="width: 45px; border-radius: 50%;">
                    <div><strong>David Miller</strong><br><small>Researcher</small></div>
                </div>
            </div>
            <div class="testi-card">
                <p>"The UI is so clean! I love how I can filter books easily."</p>
                <div style="display: flex; align-items: center; gap: 15px; margin-top: 25px;">
                    <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Emily" style="width: 45px; border-radius: 50%;">
                    <div><strong>Emily Chen</strong><br><small>Developer</small></div>
                </div>
            </div>
            <div class="testi-card">
                <p>"The best LMS I have ever used. Searching for books is incredibly fast."</p>
                <div style="display: flex; align-items: center; gap: 15px; margin-top: 25px;">
                    <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Sarah" style="width: 45px; border-radius: 50%;">
                    <div><strong>Sarah Jenkins</strong><br><small>Student</small></div>
                </div>
            </div>
        </div>
        <div class="review-track track-right">
            <div class="testi-card">
                <p>"The performance is amazing. Even with many books, the search is instantaneous."</p>
                <div style="display: flex; align-items: center; gap: 15px; margin-top: 25px;">
                    <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=John" style="width: 45px; border-radius: 50%;">
                    <div><strong>John Doe</strong><br><small>Professor</small></div>
                </div>
            </div>
            <div class="testi-card">
                <p>"I highly recommend this system for any modern educational institution."</p>
                <div style="display: flex; align-items: center; gap: 15px; margin-top: 25px;">
                    <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Anna" style="width: 45px; border-radius: 50%;">
                    <div><strong>Anna White</strong><br><small>Librarian</small></div>
                </div>
            </div>
            <div class="testi-card">
                <p>"The mobile responsiveness is top tier. I can browse on the go!"</p>
                <div style="display: flex; align-items: center; gap: 15px; margin-top: 25px;">
                    <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Mark" style="width: 45px; border-radius: 50%;">
                    <div><strong>Mark Smith</strong><br><small>Graduate</small></div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-p" id="contact">
        <div class="contact-container">
            <div class="contact-info">
                <span class="cat-tag">Get In Touch</span>
                <h2>Discuss Your Needs</h2>
                <p>Looking for a personalized solution? Reach out to us today for more information.</p>
                
                <div class="contact-item">
                    <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                    <div class="contact-text">
                        <label>Email</label>
                        <span>classicbeatz1111@gmail.com</span>
                    </div>
                </div>
                
                <div class="contact-item">
                    <div class="contact-icon"><i class="fas fa-phone-alt"></i></div>
                    <div class="contact-text">
                        <label>Phone</label>
                        <span>+947 4119 7336</span>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="contact-text">
                        <label>Location</label>
                        <span>Mawanella, Sri Lanka</span>
                    </div>
                </div>
            </div>

            <div class="contact-form">
                <form action="#">
                    @csrf
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" placeholder="Your Name" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" placeholder="email@example.com" required>
                    </div>
                    <div class="form-group">
                        <label>Message</label>
                        <textarea rows="4" placeholder="How can we help?"></textarea>
                    </div>
                    <button type="submit" class="btn-submit">
                        Send Message
                    </button>
                </form>
            </div>
        </div>
    </section>

    <footer class="super-footer">
        <div class="footer-grid">
            <div class="footer-col footer-brand">
                <a href="{{ route('home') }}" class="nav-logo">
             <img src="{{ asset('images/logo.png') }}" alt="Logo">
            </a>
                <br>
                <p>Smart Library Smarter Learning.</p>
                <div class="social-links">
                    <a href="#" class="social-btn"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-btn"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-btn"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" class="social-btn"><i class="fab fa-instagram"></i></a>
                </div>
            </div>

            <div class="footer-col">
                <h3>Services</h3>
                <ul>
                    <li><a href="#">Digital Archive</a></li>
                    <li><a href="#">Book Lending</a></li>
                    <li><a href="#">Study Spaces</a></li>
                    <li><a href="#">Online Tutorials</a></li>
                    <li><a href="#">Research Help</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h3>Company</h3>
                <ul>
                    <li><a href="#about">About Us</a></li>
                    <li><a href="#">Our Solutions</a></li>
                    <li><a href="#">Partner Program</a></li>
                    <li><a href="#">Pricing Plan</a></li>
                    <li><a href="#contact">Contact Us</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h3>Newsletter</h3>
                <p style="font-size: 14px; color: var(--text-muted); margin-bottom: 15px;">Subscribe to get our latest updates and new arrivals directly to your inbox.</p>
                <div class="newsletter-box">
                    <input type="email" placeholder="Enter Email Address">
                    <button class="btn-news"><i class="fas fa-paper-plane"></i></button>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; 2026 My LMS. All rights reserved.</p>
            <div class="footer-bottom-links">
                <a href="#">Privacy Policy</a>
                <a href="#">Our History</a>
                <a href="#">What We Do</a>
            </div>
        </div>
    </footer>

    <script>
        const slides = document.querySelectorAll('.hero-bg-img');
        let currentSlide = 0;

        function nextSlide() {
            slides[currentSlide].classList.remove('active');
            currentSlide = (currentSlide + 1) % slides.length;
            slides[currentSlide].classList.add('active');
        }
        setInterval(nextSlide, 3000);

        window.addEventListener('scroll', function() {
            const nav = document.getElementById('mainNav');
            if (window.scrollY > 50) nav.classList.add('scrolled');
            else nav.classList.remove('scrolled');
        });

        const titleInput = document.getElementById('searchTitle');
        const authorInput = document.getElementById('searchAuthor');
        const categorySelect = document.getElementById('filterCategory');
        const bookCards = document.querySelectorAll('.book-card');

        function filterLibrary() {
            const titleVal = titleInput.value.toLowerCase();
            const authorVal = authorInput.value.toLowerCase();
            const categoryVal = categorySelect.value;
            bookCards.forEach(card => {
                const title = card.getAttribute('data-title');
                const author = card.getAttribute('data-author');
                const category = card.getAttribute('data-category');
                const matchesTitle = title.includes(titleVal);
                const matchesAuthor = author.includes(authorVal);
                const matchesCategory = (categoryVal === 'all' || category === categoryVal);
                card.style.display = (matchesTitle && matchesAuthor && matchesCategory) ? 'flex' : 'none';
            });
        }

        titleInput.addEventListener('input', filterLibrary);
        authorInput.addEventListener('input', filterLibrary);
        categorySelect.addEventListener('change', filterLibrary);

       document.addEventListener('click', function(e) {
    if (e.target.closest('.btn-borrow, .btn-login-to-borrow')) {
        window.location.href = "/login";
    }
});
    </script>
</body>
</html>