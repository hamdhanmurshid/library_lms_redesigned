@extends('layouts.main')

@section('content')

<style>
:root {
    --primary-blue: #2563eb;
    --light-blue: #eff6ff;
    --bg-page: #f8fafc;
    --text-dark: #1e293b;
    --text-muted: #64748b;
    --danger: #dc2626;
    --success: #16a34a;
    --white: #ffffff;
    --border: #e2e8f0;
}

* { box-sizing: border-box; margin: 0; padding: 0; }

body {
    font-family: 'Inter', sans-serif;
    background-color: var(--bg-page);
    color: var(--text-dark);
}


header {
    background: var(--white);
    padding: 1rem 5%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 1px 2px rgba(0,0,0,0.05);
}

header h1 {
    font-size: 1.2rem;
    font-weight: 700;
}

header h1 i {
    color: var(--primary-blue);
    margin-right: 8px;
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

.container {
    max-width: 1000px;
    margin: 40px auto;
    padding: 0 20px;
}

.table-wrapper {
    background: var(--white);
    border-radius: 16px;
    border: 1px solid var(--border);
    overflow: hidden;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    background: #f1f5f9;
    color: var(--text-muted);
    padding: 16px;
    font-size: 12px;
    text-transform: uppercase;
}

td {
    padding: 18px 16px;
    border-bottom: 1px solid var(--border);
}

.status-badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

.active {
    background: #dcfce7;
    color: var(--success);
}

.overdue {
    background: #fee2e2;
    color: var(--danger);
}

.time-meta {
    font-size: 11px;
    color: var(--text-muted);
}

 .no-data {
            padding: 80px 20px;
            text-align: center;
            color: var(--text-muted);
        }
        .no-data i { font-size: 40px; margin-bottom: 15px; display: block; opacity: 0.3; }

.return-btn {
    background: var(--primary-blue);
    color: #fff;
    border: none;
    padding: 8px 16px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    font-size: 12px;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: 0.3s;
}

.return-btn:hover {
    background: #1d4ed8;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
}

</style>
  
<header>
    <h1><i class="fas fa-layer-group"></i> Borrowed Books</h1>
    <a href="{{ route('member.dashboard') }}" class="dash-btn"><i class="fas fa-th-large"></i> Back to Dashboard</a>
</header>

<div class="container">
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Book Info</th>
                    <th>Date Borrowed</th>
                    <th>Return Deadline</th>
                    <th>Current Status</th>
                </tr>
            </thead>

            <tbody>

            @forelse($books as $row)

                @php
                    $today = \Carbon\Carbon::today();
                    $due = \Carbon\Carbon::parse($row->due_date);
                    $days = $today->diffInDays($due, false);

                    if($days < 0){
                        $statusText = abs($days) . ' days overdue';
                    } elseif($days == 0){
                        $statusText = 'Due today';
                    } else {
                        $statusText = $days . ' days left';
                    }

                    $is_overdue = $today->gt($due);
                @endphp

                <tr>
                    <td data-label="Book">
                        <div style="font-weight:700;">{{ $row->title }}</div>
                        <div style="font-size:12px; color:#64748b;">{{ $row->author }}</div>
                    </td>

                    <td data-label="Borrowed">
                        {{ \Carbon\Carbon::parse($row->borrow_date)->format('M d, Y') }}
                    </td>

                    <td data-label="Deadline">
                        <span style="{{ $is_overdue ? 'color:#dc2626; font-weight:700;' : '' }}">
                            {{ \Carbon\Carbon::parse($row->due_date)->format('M d, Y') }}
                        </span>
                        <br>
                        <small class="time-meta">{{ $statusText }}</small>
                    </td>

                    <td data-label="Status">
                        @if($is_overdue)
                            <span class="status-badge overdue">
                                <i class="fas fa-exclamation-triangle"></i> Overdue
                            </span>
                        @else
                            <span class="status-badge active">
                                <i class="fas fa-check-circle"></i> Active
                            </span>
                        @endif
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="4">
                       <div class="no-data">
                                <i class="fas fa-inbox"></i>
                                <p>You haven't borrowed any books yet.</p>
                            </div>
                    </td>
                </tr>
            @endforelse

            </tbody>
        </table>
    </div>
</div>

@endsection