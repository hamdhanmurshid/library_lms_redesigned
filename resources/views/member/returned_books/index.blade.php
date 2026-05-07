@extends('layouts.main')

@section('content')

<style>
    :root {
        --primary-blue: #2563eb;
        --light-pill-bg: #eff6ff;
        --bg-page: #f8fafc;
        --text-dark: #1e293b;
        --text-muted: #64748b;
        --success-green: #16a34a;
        --white: #ffffff;
        --border-color: #e2e8f0;
    }

    header {
        background: var(--white);
        padding: 1rem 5%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid var(--border-color);
        position: sticky;
        top: 0;
        z-index: 100;
    }

    header h1 {
        font-size: 1.2rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 10px;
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

    .container { max-width: 1000px; margin: 30px auto; padding: 0 20px; }

    .history-card {
        background: var(--white);
        border-radius: 16px;
        border: 1px solid var(--border-color);
        overflow: hidden;
    }

    table { width: 100%; border-collapse: collapse; }

    th {
        background: #f8fafc;
        color: var(--text-muted);
        padding: 16px;
        font-size: 11px;
        text-transform: uppercase;
    }

    td {
        padding: 18px 16px;
        border-bottom: 1px solid var(--border-color);
    }

    .status-badge {
        padding: 5px 12px;
        border-radius: 20px;
        background: #dcfce7;
        color: var(--success-green);
        font-size: 12px;
        font-weight: 600;
    }
    
</style>


<header>
    <h1><i class="fas fa-history"></i>  Returned Books</h1>
    <a href="{{ url('member/dashboard') }}" class="dash-btn"><i class="fas fa-th-large"></i> Back to Dashboard</a>
</header>

<div class="container">
    <div class="history-card">
        <table>
            <thead>
                <tr>
                    <th>Book Info</th>
                    <th>Date Borrowed</th>
                    <th>Date Returned</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
               @if($returned_books->count() > 0)
    @foreach($returned_books as $row)
                    <tr>
                        <td>
                            <div style="font-weight:700;">{{ $row->title }}</div>
                            <div style="font-size:12px;color:#64748b;">{{ $row->author }}</div>
                        </td>
                        <td>
                            {{ \Carbon\Carbon::parse($row->borrow_date)->format('M d, Y') }}
                        </td>
                        <td style="color:#16a34a;font-weight:600;">
                            {{ \Carbon\Carbon::parse($row->return_date)->format('M d, Y') }}
                        </td>
                        <td>
                            <span class="status-badge">
                                <i class="fas fa-check-circle"></i> Returned
                            </span>
                        </td>
                    </tr>
                    @endforeach
                @else
                    <tr>
                       <td colspan="4" style="text-align:center; padding: 80px 20px; color: var(--text-muted);">
                            <i class="fas fa-folder-open" style="font-size: 40px; margin-bottom: 15px; display: block; opacity: 0.2;"></i>
                            Your return history is currently empty.
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>

@endsection