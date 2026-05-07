@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
:root {
    --primary-blue: #2563eb;
    --soft-blue: #f0f7ff;
    --deep-blue: #1e3a8a;
    --bg-color: #f8fafc;
    --border-color: #e2e8f0;
    --danger: #ef4444;
}

::-webkit-scrollbar { width: 10px; }
::-webkit-scrollbar-track { background: var(--bg-color); }
::-webkit-scrollbar-thumb {
    background: var(--primary-blue);
    border-radius: 10px;
    border: 2px solid var(--bg-color);
}
::-webkit-scrollbar-thumb:hover { background: var(--deep-blue); }

* { box-sizing: border-box; margin: 0; padding: 0; }

body {
    font-family: 'Inter', sans-serif;
    background: var(--bg-color);
    color: #334155;
    line-height: 1.6;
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
    z-index: 1000;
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

.container {
    max-width: 900px;
    margin: 30px auto;
    padding: 0 20px;
}

.msg {
    padding: 15px;
    border-radius: 12px;
    margin-bottom: 25px;
    display: flex;
    gap: 10px;
    font-weight: 500;
}

.msg-success {
    background: #dcfce7;
    color: #166534;
    border: 1px solid #bbf7d0;
}

.msg-error {
    background: #fee2e2;
    color: #991b1b;
    border: 1px solid #fecaca;
}


.card {
    background: #fff;
    padding: 30px;
    border-radius: 20px;
    border: 1px solid var(--border-color);
    box-shadow: 0 4px 20px rgba(0,0,0,0.03);
    margin-bottom: 40px;
}

.card h2 {
    font-size: 18px;
    margin-bottom: 20px;
    color: var(--deep-blue);
}


.form-group { margin-bottom: 15px; }

label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #64748b;
    margin-bottom: 5px;
}

input {
    width: 100%;
    padding: 12px 15px;
    border: 1.5px solid var(--border-color);
    border-radius: 10px;
    font-size: 14px;
    background: #f9fafb;
}

input:focus {
    outline: none;
    border-color: var(--primary-blue);
    background: #fff;
}


.btn-add {
    width: 100%;
    background: var(--primary-blue);
    color: #fff;
    padding: 14px;
    border: none;
    border-radius: 12px;
    font-weight: 600;
    cursor: pointer;
    margin-top: 10px;
}

.btn-add:hover {
    background: var(--deep-blue);
}


.table-wrapper {
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    border: 1px solid var(--border-color);
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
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


.member-profile {
    display: flex;
    align-items: center;
    gap: 12px;
}

.avatar {
    width: 35px;
    height: 35px;
    background: var(--primary-blue);
    color: #fff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
}

.btn-delete {
    background: none;
    border: none;
    color: #ef4444;
    cursor: pointer;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 5px;
}

.btn-delete:hover {
    color: #dc2626;
}

.btn-update {
    background: none;
    border: none;
    color: #2563eb;
    cursor: pointer;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 5px;
    text-decoration: none;
}

.btn-update:hover {
    color: #1d4ed8;
}


@media(max-width:768px){
    table,thead,tbody,th,td,tr{display:block;}
    thead{display:none;}

    tr {
        border-bottom: 2px solid var(--border-color);
        margin-bottom: 10px;
    }

    td {
        position: relative;
        padding-left: 50%;
        text-align: right;
    }

    td:before {
        position: absolute;
        left: 15px;
        width: 45%;
        font-weight: 700;
        color: var(--deep-blue);
        content: attr(data-label);
        text-align: left;
    }
}
</style>

<header>
    <h1><i class="fas fa-users-cog"></i> Member Management</h1>
    <a href="{{ url('admin/dashboard') }}" class="dash-btn">
    <i class="fas fa-th-large"></i> Back to Dashboard
</a>
</header>

<div class="container">

    {{-- MESSAGE --}}
    @if(session('success'))
        <div class="msg msg-success">
            <i class="fas fa-info-circle"></i> {{ session('success') }}
        </div>
    @endif

    {{-- ADD MEMBER --}}
    <div class="card">
        <h2><i class="fas fa-user-plus"></i> Register New Member</h2>

        <form method="POST" action="{{ route('members.store') }}">
    @csrf

    <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="name" placeholder="Enter member's name" required>
    </div>

    <div class="form-group">
        <label>Email Address</label>
        <input type="email" name="email" placeholder="email@library.com" required>
    </div>

    <div class="form-group">
        <label>Temporary Password</label>
        <input type="password" name="password" placeholder="Min. 8 characters" required>
    </div>

    <input type="hidden" name="role" value="member">

    <button class="btn-add">Create Account</button>
</form>
    </div>

    <h2 style="margin-bottom:15px; color:var(--deep-blue);">Existing Members</h2>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Member Details</th>
                    <th>Email</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($members as $m)
                <tr>
                    <td data-label="ID">#{{ $m->id }}</td>

                    <td data-label="Member Details">
                        <div class="member-profile">
                            <div class="avatar">
                                {{ strtoupper(substr($m->name,0,1)) }}
                            </div>
                            <span style="font-weight:600;">{{ $m->name }}</span>
                        </div>
                    </td>

                    <td data-label="Email">{{ $m->email }}</td>

                    <td data-label="Action">
                    <div style="display:flex; gap:10px; align-items:center;">
                        <a href="{{ route('members.edit', $m->id) }}" class="btn-update" style="margin:0;">
                            <i class="fas fa-edit"></i> Update
                        </a>
                        <form action="{{ route('members.destroy', $m->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn-delete"
                                onclick="return confirm('Permanently delete this member?');">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align:center; padding:30px; color:#94a3b8;">
                        No members registered yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection