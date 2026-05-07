@extends('layouts.app')

@section('content')
<style>
:root {
    --primary-blue: #2563eb;
    --soft-blue: #f0f7ff;
    --deep-blue: #1e3a8a;
    --bg-color: #f8fafc;
    --border-color: #e2e8f0;
    --text-gray: #64748b;
    --danger: #ef4444;
}

* { box-sizing: border-box; margin: 0; padding: 0; }

body {
    font-family: 'Inter', sans-serif;
    background: var(--bg-color);
}

header {
    background: #fff;
    padding: 15px 5%;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

header h1 {
    font-size: 20px;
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
    box-shadow: 0 6px 14px rgba(37,99,235,0.25);
}

.container {
    max-width: 900px;
    margin: 30px auto;
    padding: 0 20px;
}

.msg {
    padding: 15px;
    border-radius: 12px;
    margin-bottom: 20px;
    font-weight: 500;
}

.msg-success {
    background: #dcfce7;
    color: #166534;
}

.msg-error {
    background: #fee2e2;
    color: #991b1b;
}

.card {
    background: #fff;
    padding: 30px;
    border-radius: 20px;
    border: 1px solid var(--border-color);
    margin-bottom: 30px;
}

.card h2 {
    font-size: 18px;
    margin-bottom: 20px;
    color: var(--deep-blue);
}

label {
    font-size: 13px;
    font-weight: 600;
    color: var(--text-gray);
    display: block;
    margin-bottom: 8px;
}

select, input {
    width: 100%;
    padding: 12px;
    border: 1px solid var(--border-color);
    border-radius: 10px;
    margin-bottom: 20px;
}

.btn {
    width: 100%;
    padding: 14px;
    background: var(--primary-blue);
    color: white;
    border: none;
    border-radius: 12px;
    font-weight: 600;
}

.table-wrapper {
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    border: 1px solid var(--border-color);
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    background: var(--soft-blue);
    padding: 15px;
    text-align: left;
    color: var(--deep-blue);
    font-size: 13px;
}

td {
    padding: 15px;
    border-bottom: 1px solid var(--border-color);
}
</style>

<header>
    <h1><i class="fas fa-book-reader"></i> Borrow Books</h1>
    <a href="{{ url('admin/dashboard') }}" class="dash-btn">
        <i class="fas fa-th-large"></i> Back to Dashboard
    </a>
</header>

<div class="container">

{{-- SUCCESS / ERROR --}}
@if(session('success'))
    <div class="msg msg-success">
        <i class="fas fa-check-circle"></i>
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="msg msg-error">
        <i class="fas fa-exclamation-circle"></i>
        {{ session('error') }}
    </div>
@endif

{{-- FORM --}}
<div class="card">
    <h2><i class="fas fa-plus-circle"></i> Borrow Book</h2>

    <form method="POST" action="{{ url('admin/borrow') }}">
        @csrf

        <label>Member</label>
        <select name="user_id" required>
            <option value="">Select member</option>
            @foreach($members as $m)
                <option value="{{ $m->id }}">{{ $m->name }}</option>
            @endforeach
        </select>

        <label>Book</label>
        <select name="book_id" required>
            <option value="">Select book</option>
            @foreach($books as $b)
                <option value="{{ $b->id }}">
                    {{ $b->title }} ({{ $b->quantity }})
                </option>
            @endforeach
        </select>

        <label>Due Date</label>
        <input type="date" name="due_date" required min="{{ date('Y-m-d') }}">

        <button class="btn" type="submit">
            Borrow Book
        </button>
    </form>
</div>

<div class="table-wrapper">
<table>
    <thead>
        <tr>
            <th>Member</th>
            <th>Book</th>
            <th>Borrow Date</th>
            <th>Due Date</th>
        </tr>
    </thead>

    <tbody>
        @forelse($borrowed as $r)
            <tr>
                <td>{{ $r->member_name }}</td>
                <td>{{ $r->book_title }}</td>
                <td>{{ $r->borrow_date }}</td>
                <td style="color: var(--danger);">{{ $r->due_date }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4" style="text-align:center;">No records found</td>
            </tr>
        @endforelse
    </tbody>
</table>
</div>

</div>

@endsection