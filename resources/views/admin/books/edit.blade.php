@extends('layouts.app')

@section('content')

<style>
.container {
    max-width: 1100px; 
    margin: 30px auto;
}

.card {
    background: #fff;
    padding: 25px;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px; 
}

.full-width {
    grid-column: 1 / -1;
}

input, select {
    padding: 12px;
    border-radius: 10px;
    border: 1px solid #e2e8f0;
    outline: none;
    width: 100%;
}

input:focus, select:focus {
    border-color: #2563eb;
}

.btn-update {
    grid-column: span 2;
    padding: 12px;
    border: none;
    background: #2563eb;
    color: white;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
}

.btn-update:hover {
    background: #1d4ed8;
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
    width: fit-content;
}

.dash-btn:hover {
    background: var(--primary-blue);
    color: #fff;
    transform: translateY(-1px);
}
</style>

<header>
    <h1><i class="fas fa-edit"></i> Edit Book</h1>
    <a href="{{ route('books.index') }}" class="dash-btn">
        <i class="fas fa-arrow-left"></i> Back to Books
    </a>
</header>

<div class="container">
    <div class="card">
        <h3 style="margin-bottom:15px;"><i class="fas fa-book"></i> Update Book Details</h3>

        <form method="POST" action="{{ route('books.update', $book->id) }}" class="form-grid">
            @csrf
            @method('PUT')

            <div class="full-width">
                <input type="text" name="title" placeholder="Book Title" value="{{ $book->title }}" required>
            </div>

            <input type="text" name="author" placeholder="Author Name" value="{{ $book->author }}" required>

            <select name="category" required>
                <option disabled>Select Category</option>
                @foreach($categories_list as $cat)
                    <option value="{{ $cat }}" {{ $book->category == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>

            <input type="text" name="isbn" placeholder="ISBN Number" value="{{ $book->isbn }}" required>
            <input type="number" name="quantity" placeholder="Quantity" value="{{ $book->quantity }}" required>

            <button type="submit" class="btn-update"><i class="fas fa-save"></i> Update Book</button>
        </form>
    </div>
</div>

@endsection
