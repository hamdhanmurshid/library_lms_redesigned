@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')


<div class="container">
    
    <div class="welcome-msg">
        <h2>Welcome back, Administrator</h2>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon icon-blue"><i class="fas fa-book"></i></div>
            <div class="stat-info">
                <h4>Total Books</h4>
                <span>{{ $books ?? 5 }}</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-green"><i class="fas fa-users"></i></div>
            <div class="stat-info">
                <h4>Active Members</h4>
                <span>{{ $members ?? 2 }}</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-orange"><i class="fas fa-hand-holding"></i></div>
            <div class="stat-info">
                <h4>Books Issued</h4>
                <span>{{ $borrowed ?? 0 }}</span>
            </div>
        </div>
    </div>

    <div class="menu-grid">

    <a href="/admin/books" class="menu-card">
            <i class="fas fa-book-open"></i>
            <h3>Manage Books</h3>
            <p>Add, edit, or remove books from the digital library collection.</p>
            <span class="btn-action">Go to Books</span>
        </a>

        <a href="/admin/members" class="menu-card">
            <i class="fas fa-user-graduate"></i>
            <h3>Manage Members</h3>
            <p>View member details and manage library registrations.</p>
            <span class="btn-action">Go to Members</span>
        </a>

        <a href="/admin/borrow" class="menu-card">
            <i class="fas fa-exchange-alt"></i>
            <h3>Borrow Book</h3>
            <p>Assign a book to a member and set return deadlines.</p>
            <span class="btn-action">Borrow Now</span>
        </a>

        <a href="/admin/borrowed" class="menu-card">
            <i class="fas fa-history"></i>
            <h3>Borrowed Books</h3>
            <p>Track all live borrowings and manage return dates.</p>
            <span class="btn-action">View List</span>
        </a>

        <a href="/admin/fines" class="menu-card">
            <i class="fas fa-file-invoice-dollar"></i>
            <h3>Fine Management</h3>
            <p>Monitor overdue penalties and record fine payments.</p>
            <span class="btn-action">Check Fines</span>
        </a>

    </div>

</div>

@endsection