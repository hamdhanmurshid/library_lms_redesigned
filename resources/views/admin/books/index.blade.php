@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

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

.btn-add {
    grid-column: span 2;
    padding: 12px;
    border: none;
    background: #2563eb;
    color: white;
    border-radius: 10px;
    font-weight: 600;
}

.filter-thread {
    display: flex;
    gap: 10px;
    margin: 25px 0;
    flex-wrap: wrap;
}

.filter-pill {
    padding: 8px 16px;
    border-radius: 20px;
    border: 1px solid #e2e8f0;
    text-decoration: none;
    color: #64748b;
    font-size: 13px;
}

.filter-pill.active {
    background: #2563eb;
    color: white;
}

.table-wrapper {
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    border: 1px solid #e2e8f0;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    text-align: left;
    font-size: 12px;
    padding: 15px;
    background: #f8fafc;
    color: #64748b;
}

td {
    padding: 15px;
    border-top: 1px solid #e2e8f0;
}

.badge {
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 600;
}

.avail {
    background: #dcfce7;
    color: #166534;
}

.none {
    background: #fee2e2;
    color: #991b1b;
}

.btn-delete {
    background: none;
    border: none;
    color: #ef4444;
    cursor: pointer;
    font-weight: 600;
}

.btn-update {
    background: none;
    border: none;
    color: #2563eb;
    cursor: pointer;
    font-weight: 600;
    margin-right: 15px;
    text-decoration: none;
}

.btn-update:hover {
    color: #1d4ed8;
}

.action-buttons {
    display: flex;
    align-items: center;
    gap: 5px;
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
    <h1><i class="fas fa-users-cog"></i> Book Management</h1>
    <a href="{{ url('admin/dashboard') }}" class="dash-btn">
    <i class="fas fa-th-large"></i> Back to Dashboard
</a>
</header>

<div class="container">

    {{-- ADD BOOK --}}
    <div class="card">
        <h3 style="margin-bottom:15px;"><i class="fas fa-plus-circle"></i>  Add New Book</h3>

        <form method="POST" action="{{ route('books.store') }}" class="form-grid">
            @csrf

            <div class="full-width">
                <input type="text" name="title" placeholder="Book Title" required>
            </div>

            <input type="text" name="author" placeholder="Author Name" required>

            <select name="category" required>
                <option disabled selected>Select Category</option>
                @foreach($categories_list as $cat)
                    <option value="{{ $cat }}">{{ $cat }}</option>
                @endforeach
            </select>

            <input type="text" name="isbn" placeholder="ISBN Number" required>
            <input type="number" name="quantity" placeholder="Quantity" required>

            <button class="btn-add">Confirm & Add Book</button>
        </form>
    </div>

    {{-- FILTER --}}
    <div class="filter-thread">
        <a href="{{ route('books.index') }}"
           class="filter-pill {{ $filter == 'All' ? 'active' : '' }}">
           All Books
        </a>

        @foreach($categories_list as $cat)
            <a href="{{ route('books.index', ['filter' => $cat]) }}"
               class="filter-pill {{ $filter == $cat ? 'active' : '' }}">
               {{ $cat }}
            </a>
        @endforeach
    </div>

    {{-- TABLE --}}
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>BOOK DETAILS</th>
                    <th>CATEGORY</th>
                    <th>ISBN</th>
                    <th>QTY</th>
                    <th>STATUS</th>
                    <th>ACTION</th>
                </tr>
            </thead>

            <tbody>
                @forelse($books as $book)
                    <tr>
                        <td>
                            <strong>{{ $book->title }}</strong><br>
                            <small style="color:#64748b;">{{ $book->author }}</small>
                        </td>

                        <td style="color:#2563eb;font-weight:600;">
                            {{ $book->category }}
                        </td>

                        <td>{{ $book->isbn }}</td>

                        <td>{{ $book->quantity }}</td>

                        <td>
                            @if($book->quantity > 0)
                                <span class="badge avail">IN STOCK</span>
                            @else
                                <span class="badge none">OUT</span>
                            @endif
                        </td>

                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('books.edit', $book->id) }}" class="btn-update">
                                    <i class="fas fa-edit"></i> Update
                                </a>
                                <form action="{{ route('books.destroy', $book->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn-delete"
                                        onclick="return confirm('Delete this book?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center;padding:40px;">
                        No books found in this category.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection