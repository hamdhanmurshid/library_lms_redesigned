<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BorrowController extends Controller
{
    

   public function index()
{
    $this->generateOverdueFines(); 

    $members = DB::table('users')
        ->where('role', 'member')
        ->orderBy('name')
        ->get();

    $books = DB::table('books')
        ->where('quantity', '>', 0)
        ->orderBy('title')
        ->get();

    $borrowed = DB::table('borrowed_books as b')
        ->join('users as u', 'b.user_id', '=', 'u.id')
        ->join('books as bk', 'b.book_id', '=', 'bk.id')
        ->whereNull('b.return_date')
        ->select(
            'b.id as borrow_id',
            'u.name as member_name',
            'bk.title as book_title',
            'b.borrow_date',
            'b.due_date'
        )
        ->get();

    return view('admin.borrow.index', compact('members', 'books', 'borrowed'));
}

  
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
            'due_date' => 'required|date|after_or_equal:today',
        ]);

        $book = DB::table('books')->where('id', $request->book_id)->first();

        if (!$book || $book->quantity <= 0) {
            return back()->with('error', 'Book not available');
        }

        DB::beginTransaction();

        try {
            DB::table('books')
                ->where('id', $request->book_id)
                ->decrement('quantity');

            DB::table('borrowed_books')->insert([
                'user_id' => $request->user_id,
                'book_id' => $request->book_id,
                'borrow_date' => now(),
                'due_date' => $request->due_date,
                'return_date' => null,
                'status' => 'borrowed'
            ]);

            DB::commit();

            return back()->with('success', 'Book borrowed successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

  
    public function searchBooks(Request $request)
    {
        $search = $request->search;
        $books = collect();

        if ($search) {
            $books = DB::table('books')
                ->where('title', 'like', "%{$search}%")
                ->orWhere('author', 'like', "%{$search}%")
                ->orderBy('title')
                ->get();
        }

        return view('member.search_books.index', compact('books', 'search'));
    }

 
public function borrowed()
{
    $issued_books = DB::table('borrowed_books as b')
        ->join('users as u', 'b.user_id', '=', 'u.id')
        ->join('books as bk', 'b.book_id', '=', 'bk.id')
        ->whereNull('b.return_date')
        ->select(
            'b.id as borrow_id',
            'u.name as member_name',
            'u.email',
            'bk.title as book_title',
            'b.borrow_date',
            'b.due_date'
        )
        ->orderBy('b.borrow_date', 'desc')
        ->get();

    return view('admin.borrowed.index', compact('issued_books'));
}

public function borrowedBooks()
{
    $userId = Auth::id();

    $books = DB::table('borrowed_books as b')
        ->join('books as bk', 'b.book_id', '=', 'bk.id')
        ->where('b.user_id', $userId)
        ->whereNull('b.return_date')
        ->select(
            'b.id',
            'b.borrow_date',
            'b.due_date',
            'b.return_date',
            'bk.title',
            'bk.author'
        )
        ->orderBy('b.borrow_date', 'desc')
        ->get();

    return view('member.borrowed_books.index', compact('books'));
}


private function generateOverdueFines()
{
    $borrowed = DB::table('borrowed_books')
        ->whereNull('return_date') 
        ->get();

    foreach ($borrowed as $borrow) {

        $dueDate = Carbon::parse($borrow->due_date);

        if (now()->startOfDay()->gt($dueDate->startOfDay())) {

            $daysLate = $dueDate->diffInDays(now());
            $fineAmount = 500; 

            $exists = DB::table('fines')
                ->where('borrow_id', $borrow->id)
                ->first();

            if (!$exists) {
                DB::table('fines')->insert([
                    'borrow_id' => $borrow->id,
                    'fine_amount' => $fineAmount,
                    'days_late' => $daysLate,
                    'fine_date' => now(),
                    'status' => 'unpaid'
                ]);
            } else {
                DB::table('fines')
                    ->where('borrow_id', $borrow->id)
                    ->update([
                        'fine_amount' => $fineAmount,
                        'days_late' => $daysLate,
                        'status' => 'unpaid'
                    ]);
            }
        }
    }
    }

    public function memberBorrowed()
    {
        $books = DB::table('borrowed_books as b')
            ->join('books as bk', 'b.book_id', '=', 'bk.id')
            ->where('b.user_id', Auth::id())
            ->whereNull('b.return_date')
            ->select(
                'b.id',
                'b.user_id',
                'b.book_id',
                'b.borrow_date',
                'b.due_date',
                'b.return_date',
                'b.status',
                'b.created_at',
                'b.updated_at',
                'bk.title',
                'bk.author'
            )
            ->orderBy('b.borrow_date', 'desc')
            ->get();

        return view('member.borrowed_books.index', compact('books'));
    }

 
    public function memberReturnBook($id)
    {
        DB::beginTransaction();

        try {
            $borrow = DB::table('borrowed_books')->where('id', $id)->first();

            if (!$borrow) {
                return back()->with('error', 'Record not found');
            }

            if ($borrow->user_id != Auth::id()) {
                return back()->with('error', 'Unauthorized');
            }

            $returnDate = now();
            $dueDate = Carbon::parse($borrow->due_date);

            $daysLate = 0;
            $fine = 0;

            if ($returnDate->startOfDay()->gt($dueDate->startOfDay())) {
                $daysLate = $dueDate->diffInDays($returnDate);
                $fine = 500; 
            }

            DB::table('books')
                ->where('id', $borrow->book_id)
                ->increment('quantity');

            DB::table('borrowed_books')
                ->where('id', $borrow->id)
                ->update([
                    'status' => 'returned',
                    'return_date' => now()
                ]);

            if ($fine > 0) {
                DB::table('fines')->insert([
                    'borrow_id' => $borrow->id,
                    'fine_amount' => $fine,
                    'days_late' => $daysLate,
                    'fine_date' => now(),
                    'status' => 'unpaid'
                ]);
            }

            DB::commit();

            return back()->with('success', 'Book returned successfully' . ($fine > 0 ? '. Fine of LKR ' . $fine . ' has been applied.' : ''));

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }


    public function returnBook($id)
    {
        DB::beginTransaction();

        try {
            $borrow = DB::table('borrowed_books')->where('id', $id)->first();

            if (!$borrow) {
                return back()->with('error', 'Record not found');
            }

            $returnDate = now();
            $dueDate = Carbon::parse($borrow->due_date);

            $daysLate = 0;
            $fine = 0;

            if ($returnDate->startOfDay()->gt($dueDate->startOfDay())) {
                $daysLate = $dueDate->diffInDays($returnDate);
                $fine = 500; 
            }

            DB::table('books')
                ->where('id', $borrow->book_id)
                ->increment('quantity');

            DB::table('borrowed_books')
                ->where('id', $borrow->id)
                ->update([
                    'status' => 'returned',
                    'return_date' => now()
                ]);

            if ($fine > 0) {
                DB::table('fines')->insert([
                    'borrow_id' => $borrow->id,
                    'fine_amount' => $fine,
                    'days_late' => $daysLate,
                    'fine_date' => now(),
                    'status' => 'unpaid'
                ]);
            }

            DB::commit();

            return back()->with('msg', 'Book returned successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

  
    public function returned_books()
    {
       $returned_books = DB::table('borrowed_books as b')
    ->join('books as bk', 'b.book_id', '=', 'bk.id')
    ->where('b.user_id', Auth::id())
    ->whereNotNull('b.return_date')
    ->select(
        'bk.title',
        'bk.author',
        'b.borrow_date',
        'b.return_date'
    )
    ->orderBy('b.return_date', 'desc')
    ->get();

return view('member.returned_books.index', [
    'returned_books' => $returned_books
]);
    }


    public function fines()
    {
        $fines = DB::table('fines as f')
            ->join('borrowed_books as b', 'f.borrow_id', '=', 'b.id')
            ->join('books as bk', 'b.book_id', '=', 'bk.id')
            ->where('b.user_id', Auth::id())
            ->orderBy('f.fine_date', 'desc')
            ->select(
                'f.id as fine_id',
                'bk.title',
                'b.borrow_date',
                'b.due_date',
                'b.return_date',
                'f.days_late',
                'f.fine_amount',
                'f.status'
            )
            ->get();

        return view('member.fines.index', compact('fines'));
    }

    /**
     * Allow members to borrow books directly
     */
    public function borrowBook(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
        ]);

        $book = DB::table('books')->where('id', $request->book_id)->first();

        if (!$book || $book->quantity <= 0) {
            return back()->with('error', 'Book not available');
        }

        DB::beginTransaction();

        try {
            $dueDate = Carbon::now()->addDays(14);

            DB::table('books')
                ->where('id', $request->book_id)
                ->decrement('quantity');

            DB::table('borrowed_books')->insert([
                'user_id' => Auth::id(),
                'book_id' => $request->book_id,
                'borrow_date' => now(),
                'due_date' => $dueDate,
                'return_date' => null,
                'status' => 'borrowed'
            ]);

            DB::commit();

            return back()->with('success', 'Book borrowed successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
}