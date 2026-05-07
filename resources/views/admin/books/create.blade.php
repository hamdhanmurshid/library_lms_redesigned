<form action="{{ route('books.store') }}" method="POST">
    @csrf
    <input type="text" name="title">
    <button type="submit">Save</button>
</form>