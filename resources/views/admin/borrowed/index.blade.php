@extends('layouts.app')

@section('content')

<style>
:root {
    --primary-blue: #2563eb;
    --soft-blue: #f0f7ff;
    --deep-blue: #1e3a8a;
    --border-color: #e2e8f0;
    --danger-red: #ef4444;
    --success-green: #10b981;
}

* { box-sizing: border-box; margin: 0; padding: 0; }

body {
    font-family: 'Inter', sans-serif;
    background: #f8fafc;
    color: #334155;
}

header {
    background: #fff;
    padding: 15px 5%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    position: sticky;
    top: 0;
}

header h1 {
    font-size: 18px;
    color: var(--deep-blue);
    display: flex;
    align-items: center;
    gap: 10px;
}

.dash-btn {
    background: var(--soft-blue);
    color: var(--primary-blue);
    padding: 10px 18px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 600;
    display: flex;
    gap: 8px;
    align-items: center;
    border: 1px solid rgba(37,99,235,0.1);
    transition: all 0.3s ease;
}

.dash-btn:hover {
    background: var(--primary-blue);
    color: #fff;
    transform: translateY(-2px);
}

.container {
    max-width: 1000px;
    margin: 40px auto;
    padding: 0 20px;
}

.alert {
    background: #dcfce7;
    color: #166534;
    padding: 12px 15px;
    border-radius: 10px;
    margin-bottom: 20px;
    display: flex;
    gap: 10px;
    align-items: center;
}

.table-box {
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    border: 1px solid var(--border-color);
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    background: var(--soft-blue);
    color: var(--deep-blue);
    padding: 14px;
    font-size: 12px;
    text-transform: uppercase;
    text-align: left;
}

td {
    padding: 14px;
    border-bottom: 1px solid var(--border-color);
    font-size: 14px;
}

.member {
    font-weight: 600;
    color: var(--deep-blue);
}

.email {
    font-size: 12px;
    color: #64748b;
}

.due-box {
    margin-top: 6px;
    padding: 4px 8px;
    background: #f1f5f9;
    border-radius: 4px;
    font-size: 12px;
    color: #475569;
    display: inline-block;
}

.due-red {
    color: var(--danger-red);
    font-weight: 500;
}

.return-btn {
    background: var(--success-green);
    color: white;
    padding: 7px 12px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    border: none;
    cursor: pointer;
}

@media(max-width:768px){
    table, thead, tbody, th, td, tr { display:block; }
    thead { display:none; }

    tr {
        margin-bottom: 10px;
        border-bottom: 2px solid #eee;
        padding: 10px;
    }

    td {
        text-align: right;
        padding-left: 50%;
        position: relative;
    }

    td::before {
        content: attr(data-label);
        position: absolute;
        left: 10px;
        font-weight: 600;
        color: var(--deep-blue);
        text-align: left;
    }
}
</style>

<header>
    <h1><i class="fas fa-undo-alt"></i> Borrowed Books</h1>

    <a href="{{ url('admin/dashboard') }}" class="dash-btn">
        <i class="fas fa-th-large"></i> Back to Dashboard
    </a>
</header>

<div class="container">

    @if(session('success'))
        <div class="alert">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="table-box">
        <table>
            <thead>
                <tr>
                    <th>Member Details</th>
                    <th>Book Title</th>
                    <th>Dates</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($issued_books as $row)

                @php
                    $is_overdue = now()->startOfDay()->gt(\Carbon\Carbon::parse($row->due_date)->startOfDay());
                @endphp

                <tr>
                    <td data-label="Member">
                        <div class="member">{{ $row->member_name }}</div>
                        <div class="email">{{ $row->email }}</div>
                    </td>

                    <td data-label="Book">
                        {{ $row->book_title }}
                    </td>

                    <td data-label="Dates">
                        <div style="font-size:12px;">
                            Issued: {{ \Carbon\Carbon::parse($row->borrow_date)->format('M d') }}
                        </div>

                        <div class="due-box {{ $is_overdue ? 'due-red' : '' }}">
                            Due: {{ \Carbon\Carbon::parse($row->due_date)->format('M d, Y') }}
                        </div>
                    </td>

                    <td data-label="Status">
                        @if($is_overdue)
                            <span style="color: var(--danger-red); font-size: 12px; font-weight: 700;">
                                OVERDUE
                            </span>
                        @else
                            <span style="color: var(--success-green); font-size: 12px; font-weight: 700;">
                                ACTIVE
                            </span>
                        @endif
                    </td>

                    <td data-label="Action">
                        <form action="{{ route('borrowed.return', $row->borrow_id) }}" method="POST">
                            @csrf
                            <button class="return-btn" onclick="return confirm('Return this book?')">
                                <i class="fas fa-undo-alt"></i> Return
                            </button>
                        </form>
                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="5" style="text-align:center; padding:30px;">
                        No borrowed books found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection