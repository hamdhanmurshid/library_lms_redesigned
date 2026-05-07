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
}

* { box-sizing: border-box; margin: 0; padding: 0; }

body {
    font-family: 'Inter', sans-serif;
    background: var(--bg-color);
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
    max-width: 600px;
    margin: 30px auto;
    padding: 0 20px;
}

.card {
    background: #fff;
    padding: 30px;
    border-radius: 20px;
    border: 1px solid var(--border-color);
    box-shadow: 0 4px 20px rgba(0,0,0,0.03);
}

.card h2 {
    font-size: 18px;
    margin-bottom: 20px;
    color: var(--deep-blue);
}

.form-group {
    margin-bottom: 15px;
}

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

.btn-update {
    width: 100%;
    background: var(--primary-blue);
    color: #fff;
    padding: 14px;
    border: none;
    border-radius: 12px;
    font-weight: 600;
    cursor: pointer;
    margin-top: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.btn-update:hover {
    background: var(--deep-blue);
}
</style>

<header>
    <h1><i class="fas fa-user-edit"></i> Edit Member</h1>
    <a href="{{ route('members.index') }}" class="dash-btn">
        <i class="fas fa-arrow-left"></i> Back to Members
    </a>
</header>

<div class="container">
    <div class="card">
        <h2><i class="fas fa-user"></i> Update Member Details</h2>

        <form method="POST" action="{{ route('members.update', $member->id) }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" placeholder="Enter member's name" value="{{ $member->name }}" required>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="email@library.com" value="{{ $member->email }}" required>
            </div>

            <button type="submit" class="btn-update">
                <i class="fas fa-save"></i> Update Member
            </button>
        </form>
    </div>
</div>

@endsection
