@extends('layouts.main')

@section('content')

<style>
    :root {
        --primary-blue: #2563eb;
        --soft-blue: #e0e7ff; 
        --deep-blue: #1e3a8a;
        --bg-color: #f8fafc;
        --border-color: #e2e8f0;
        --danger-red: #dc2626;
        --text-muted: #64748b;
    }

    header {
        background: #fff;
        padding: 15px 5%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid var(--border-color);
        position: sticky;
        top: 0;
        z-index: 100;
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

    .container { max-width: 1100px; margin: 30px auto; padding: 0 20px; }

    .table-card {
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid var(--border-color);
    }

    table { width: 100%; border-collapse: collapse; }

    th {
        background: #f1f5f9;
        padding: 18px 15px;
        font-size: 12px;
        text-transform: uppercase;
    }

    td {
        padding: 18px 15px;
        border-bottom: 1px solid var(--border-color);
    }

    .fine-amount {
        color: var(--danger-red);
        font-weight: 800;
    }

    .days-tag {
        background: #f1f5f9;
        padding: 5px 12px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
    }

     .no-data { text-align: center; padding: 80px 20px; }
        .no-data i { font-size: 64px; color: #cbd5e1; margin-bottom: 20px; display: inline-block; }
        .no-data h3 { color: var(--deep-blue); font-size: 22px; margin-bottom: 8px; font-weight: 700; }
        .no-data p { color: var(--text-muted); font-size: 15px; max-width: 400px; margin: 0 auto; }
</style>


<header>
    <h1><i class="fas fa-coins"></i> <span>My Fines</span></h1>
    <a href="{{ route('member.dashboard') }}" class="dash-btn">
        <i class="fas fa-th-large"></i> Back to Dashboard
    </a>
</header>

<div class="container">
    @if(session('success'))
        <div style="background: #dcfce7; color: #166534; padding: 12px 15px; border-radius: 10px; margin-bottom: 20px; display: flex; gap: 10px; align-items: center;">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background: #fee2e2; color: #b91c1c; padding: 12px 15px; border-radius: 10px; margin-bottom: 20px; display: flex; gap: 10px; align-items: center;">
            <i class="fas fa-exclamation-circle"></i>
            {{ session('error') }}
        </div>
    @endif

    <div class="table-card">
        <table>
            @if($fines->count() > 0)
                <thead>
                    <tr>
                        <th>Book Title</th>
                        <th>Borrowed</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th>Fine</th>
                        <th>Payment Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($fines as $row)
                    @php
                        $dueDate = \Carbon\Carbon::parse($row->due_date);
                        $isOverdue = $dueDate->isPast();
                        $fineStatus = $row->status === 'paid' ? 'Paid' : 'Unpaid';
                    @endphp
                    <tr>
                        <td><strong>{{ $row->title }}</strong></td>
                        <td>{{ \Carbon\Carbon::parse($row->borrow_date)->format('d M, Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($row->due_date)->format('d M, Y') }}</td>
                        <td>
                            <span class="days-tag" style="{{ $isOverdue ? 'background: #fee2e2; color: #b91c1c;' : 'background: #dcfce7; color: #166534;' }}">
                                {{ $isOverdue ? 'Overdue' : 'Active' }}
                            </span>
                        </td>
                        <td>
                            <span class="fine-amount">
                                LKR {{ number_format($row->fine_amount, 2) }}
                            </span>
                        </td>
                        <td>
                            <span class="days-tag" style="{{ $row->status === 'paid' ? 'background: #dcfce7; color: #166534;' : 'background: #fee2e2; color: #b91c1c;' }}">
                                {{ $fineStatus }}
                            </span>
                        </td>
                        <td>
                            @if($row->status === 'unpaid')
                                <a href="{{ route('member.fine.pay', $row->fine_id) }}" class="fine-pay-btn" onclick="return confirm('Pay this fine now?')" style="padding: 6px 12px; background: var(--primary-blue); color: white; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: 600; display: inline-block;">
                                    <i class="fas fa-money-bill-wave"></i> Pay
                                </a>
                            @else
                                <span style="color: var(--success-green); font-weight: 600; font-size: 12px;">
                                    <i class="fas fa-check-circle"></i> Paid
                                </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            @else
                <tbody>
                    <tr>
                        <td class="no-data">
                            <i class="fas fa-shield-halved"></i>
                            <p>No fines recorded on your account.</p>
                        </td>
                    </tr>
                </tbody>
            @endif
        </table>
    </div>
</div>

@endsection