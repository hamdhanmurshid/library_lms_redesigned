@extends('layouts.main')

@section('title', 'Search & Borrow | My LMS')

@section('content')

@php
    $search_term = request('search');

    $books = collect();

    if (!empty($search_term)) {
        $books = \DB::table('books')
            ->where(function ($query) use ($search_term) {
                $query->where('title', 'like', '%' . $search_term . '%')
                      ->orWhere('author', 'like', '%' . $search_term . '%');
            })
            ->orderBy('title', 'asc')
            ->get();
    }
@endphp

<link rel="icon" href="logo.png" type="image/x-icon">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    :root {
        --primary-blue: #2563eb;
        --soft-blue: #f0f7ff;
        --deep-blue: #1e3a8a;
        --bg-color: #f8fafc;
        --border-color: #e2e8f0;
        --success-green: #16a34a;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
        font-family: 'Inter', sans-serif;
        background-color: var(--bg-color);
        color: #334155;
        line-height: 1.6;
    }

    .container {
        max-width: 1100px;
        margin: 30px auto;
        padding: 0 20px;
    }

    form.search-form {
        background: #fff;
        padding: 20px;
        border-radius: 16px;
        display: flex;
        gap: 10px;
        border: 1px solid var(--border-color);
        margin-bottom: 20px;
    }

    .search-form input {
        flex: 1;
        padding: 12px;
        border-radius: 10px;
        border: 1px solid var(--border-color);
        outline: none;
    }

    .search-form button {
        padding: 12px 25px;
        border: none;
        border-radius: 10px;
        background: var(--primary-blue);
        color: #fff;
        cursor: pointer;
        font-weight: 600;
    }

    .table-card {
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid var(--border-color);
    }

    table { width: 100%; border-collapse: collapse; }

    th {
        background: var(--soft-blue);
        color: var(--deep-blue);
        padding: 15px;
        text-align: left;
        font-size: 12px;
        text-transform: uppercase;
    }

    td {
        padding: 15px;
        border-bottom: 1px solid var(--border-color);
        font-size: 14px;
    }

    .status-available {
        color: #16a34a;
        font-weight: 700;
        background: #dcfce7;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11px;
    }

    .status-out {
        color: #dc2626;
        font-weight: 700;
        background: #fee2e2;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11px;
    }

    .borrow-btn {
        background: var(--primary-blue);
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.2s;
        width: 100%;
    }

    .borrow-btn:hover { background: var(--deep-blue); }

    .borrow-btn:disabled {
        background: #cbd5e1;
        cursor: not-allowed;
    }

    .alert {
        padding: 15px;
        border-radius: 10px;
        margin-bottom: 20px;
        font-weight: 500;
        text-align: center;
    }

    .alert-success {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    @media (max-width: 768px) {
        .search-form { flex-direction: column; }

        table, thead, tbody, th, td, tr {
            display: block;
        }

        thead { display: none; }

        tr {
            border-bottom: 8px solid var(--bg-color);
            padding: 15px;
        }

        td {
            border: none;
            padding: 8px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        td:before {
            content: attr(data-label);
            font-weight: 700;
            color: var(--deep-blue);
            font-size: 12px;
        }

        .borrow-btn {
            margin-top: 10px;
            padding: 12px;
        }
    }

    .dash-btn {
        background: var(--soft-blue);
        color: var(--primary-blue);
        padding: 10px 20px;
        border-radius: 12px;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
        border: 1px solid rgba(37,99,235,0.1);
        transition: 0.3s;
    }

    .dash-btn:hover {
        background: var(--primary-blue);
        color: #fff;
        transform: translateY(-1px);
    }
</style>

<header>
    <h1><i class="fas fa-search"></i> Search Library</h1>
    <a href="{{ url('member/dashboard') }}" class="dash-btn">
        <i class="fas fa-th-large"></i> Back to Dashboard
    </a>
</header>

<div class="container">

@if(session('msg'))
    <div class="alert alert-success">
        {{ session('msg') }}
    </div>
@endif

@if(session('error'))
    <div class="alert" style="background:#fee2e2;color:#991b1b;">
        {{ session('error') }}
    </div>
@endif

<form method="GET" action="{{ url('search_books') }}" class="search-form">
    <input type="text"
           name="search"
           placeholder="Search title or author..."
           value="{{ request('search') }}">

    <button type="submit">
        <i class="fas fa-search"></i> Find
    </button>
</form>

@if(!empty($search_term))

    @if($books->count() > 0)

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Book Info</th>
                        <th>Category</th>
                        <th>ISBN</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($books as $book)
                        <tr>
                            <td>
                                <strong>{{ $book->title }}</strong><br>
                                <small>{{ $book->author }}</small>
                            </td>

                            <td>{{ $book->category }}</td>
                            <td>{{ $book->isbn }}</td>

                            <td>
                                @if($book->quantity > 0)
                                    <span class="status-available">
                                        Available ({{ $book->quantity }})
                                    </span>
                                @else
                                    <span class="status-out">Out of Stock</span>
                                @endif
                            </td>

                            <td>
                                <form method="POST" action="{{ route('borrow_book') }}">
    @csrf
    <input type="hidden" name="borrow_book_id" value="{{ $book->id }}">

    <button class="borrow-btn" @if($book->quantity <= 0) disabled @endif>
        Borrow
    </button>
</form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    @else
        <p style="text-align:center;margin-top:20px;">
            No books found
        </p>
    @endif

@else
    <p style="text-align:center;margin-top:20px;">
       No Books Found
    </p>
@endif

</div>

@endsection