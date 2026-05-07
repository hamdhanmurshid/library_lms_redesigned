@extends('layouts.app')

@section('content')

<style>
:root {
    --primary-blue: #2563eb;
    --soft-blue: #f0f7ff;
    --deep-blue: #1e3a8a;
    --bg-color: #f8fafc;
    --border-color: #e2e8f0;
    --success-green: #10b981;
    --danger-red: #ef4444;
}

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: 'Inter', sans-serif;
    background-color: var(--bg-color);
    color: #334155;
}

header.top-nav {
    background: #fff;
    padding: 15px 5%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: sticky;
    top: 0;
    z-index: 10;
}

header.top-nav h1 {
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
    box-shadow: 0 6px 14px rgba(37,99,235,0.25);
}

.page-wrapper {
    padding-top: 0;
}

.page-header {
    background: #f1f5f9; 
    padding: 15px 5%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #e2e8f0;
}

.page-header h1 {
    font-size: 20px;
    color: var(--deep-blue);
    display: flex;
    align-items: center;
    gap: 10px;
}

.container {
    max-width: 1000px;
    margin: 30px auto 50px;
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

.stats-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: #fff;
    padding: 20px;
    border-radius: 16px;
    border: 1px solid var(--border-color);
    display: flex;
    align-items: center;
    gap: 15px;
}

.stat-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
}

.icon-red { background: #fee2e2; color: var(--danger-red); }
.icon-green { background: #dcfce7; color: var(--success-green); }

.stat-info p {
    font-size: 12px;
    color: #64748b;
    font-weight: 600;
    text-transform: uppercase;
}

.stat-info h3 {
    font-size: 20px;
    color: var(--deep-blue);
}

.table-card {
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 6px rgba(0,0,0,0.05);
    border: 1px solid var(--border-color);
}

table {
    width: 100%;
    border-collapse: collapse;
}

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

.badge {
    padding: 4px 8px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
}

.badge-unpaid {
    background: #fee2e2;
    color: #b91c1c;
}

.badge-paid {
    background: #dcfce7;
    color: #166534;
}

.pay-btn {
    background: var(--primary-blue);
    color: white;
    padding: 6px 12px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 12px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

@media (max-width: 768px) {
    table, thead, tbody, th, td, tr {
        display: block;
    }

    thead tr {
        position: absolute;
        top: -9999px;
        left: -9999px;
    }

    tr {
        border-bottom: 8px solid var(--bg-color);
        padding: 10px;
    }

    td {
        border: none;
        position: relative;
        padding-left: 45%;
        text-align: right;
    }

    td:before {
        position: absolute;
        left: 15px;
        width: 40%;
        text-align: left;
        font-weight: 700;
        color: var(--deep-blue);
        content: attr(data-label);
    }
}
</style>

<header class="top-nav">
    <h1><i class="fas fa-coins"></i> Fines Management</h1>

    <a href="{{ url('admin/dashboard') }}" class="dash-btn">
        <i class="fas fa-th-large"></i> Back to Dashboard
    </a>
</header>

<div class="page-wrapper">

    @if(session('success'))
        <div class="alert">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

 

    <div class="container">

        <div class="stats-row">

            <div class="stat-card">
                <div class="stat-icon icon-red">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
                <div class="stat-info">
                    <p>Pending Fines</p>
                    <h3>LKR {{ $pending_revenue > 0 ? number_format($pending_revenue, 2) : '0.00' }}</h3>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon icon-green">
                    <i class="fas fa-check-double"></i>
                </div>
                <div class="stat-info">
                    <p>Total Collected</p>
                    <h3>LKR {{ number_format($total_revenue, 2) }}</h3>
                </div>
            </div>

        </div>

        <div class="table-card">
            <h3 style="padding: 20px 20px 0; color: var(--deep-blue); font-size: 16px; margin-bottom: 0;">
                <i class="fas fa-hourglass-half"></i> Pending Fines
            </h3>
            <table>
                <thead>
                    <tr>
                        <th>Member Details</th>
                        <th>Book Title</th>
                        <th>Penalty</th>
                        <th>Amount</th>
                        <th>Fine Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($unpaid as $row)

                    <tr>
                        <td data-label="Member">
                            <strong>{{ $row->member_name ?? 'N/A' }}</strong><br>
                            <small style="color:#64748b;">
                                <i class="fas fa-envelope"></i> {{ $row->member_email ?? 'No email' }}
                            </small>
                        </td>

                        <td data-label="Book">
                            {{ $row->book_title ?? 'N/A' }}
                        </td>

                        <td data-label="Penalty">
                            {{ $row->days_late ?? 0 }} Days Overdue
                        </td>

                        <td data-label="Amount" style="font-weight:600; color: #b91c1c;">
                            LKR {{ number_format($row->fine_amount, 2) }}
                        </td>

                        <td data-label="Date">
                            {{ \Carbon\Carbon::parse($row->fine_date)->format('M d, Y') }}
                        </td>

                        <td data-label="Action">
                            <a href="{{ route('admin.fines.pay', $row->id) }}" class="pay-btn" onclick="return confirm('Mark this fine as paid?')">
                                <i class="fas fa-check"></i> Collect
                            </a>
                        </td>
                    </tr>
                    
                    @empty
                    <tr>
                        <td colspan="6" style="text-align:center; padding:40px; color: var(--success-green);">
                            <i class="fas fa-check-circle"></i> No pending fines!
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($paid->count() > 0)
        <div class="table-card" style="margin-top: 30px;">
            <h3 style="padding: 20px 20px 0; color: var(--deep-blue); font-size: 16px; margin-bottom: 0;">
                <i class="fas fa-check-circle"></i> Payment History
            </h3>
            <table>
                <thead>
                    <tr>
                        <th>Member Details</th>
                        <th>Book Title</th>
                        <th>Amount</th>
                        <th>Fine Date</th>
                        <th>Paid On</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($paid as $row)

                    <tr style="opacity: 0.8;">
                        <td data-label="Member">
                            <strong>{{ $row->member_name ?? 'N/A' }}</strong><br>
                            <small style="color:#64748b;">
                                <i class="fas fa-envelope"></i> {{ $row->member_email ?? 'No email' }}
                            </small>
                        </td>

                        <td data-label="Book">
                            {{ $row->book_title ?? 'N/A' }}
                        </td>

                        <td data-label="Amount" style="font-weight:600; color: var(--success-green);">
                            LKR {{ number_format($row->fine_amount, 2) }}
                        </td>

                        <td data-label="Date">
                            {{ \Carbon\Carbon::parse($row->fine_date)->format('M d, Y') }}
                        </td>

                        <td data-label="Paid Date">
                            <span class="badge badge-paid">
                                {{ \Carbon\Carbon::parse($row->paid_date)->format('M d, Y') }}
                            </span>
                        </td>
                    </tr>
                    
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

    </div>
</div>

@endsection