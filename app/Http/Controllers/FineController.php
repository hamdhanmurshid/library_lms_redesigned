<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class FineController extends Controller
{
   public function index()
{
  
    DB::table('fines as f')
        ->leftJoin('borrowed_books as b', 'f.borrow_id', '=', 'b.id')
        ->leftJoin('books as bk', 'b.book_id', '=', 'bk.id')
        ->where('f.status', 'unpaid')
        ->whereNull('bk.id') 
        ->delete();
    
    $unpaid = DB::table('fines as f')
        ->join('borrowed_books as b', 'f.borrow_id', '=', 'b.id')
        ->join('users as u', 'b.user_id', '=', 'u.id')
        ->join('books as bk', 'b.book_id', '=', 'bk.id')
        ->where('f.status', 'unpaid')
        ->select(
            'f.id',
            'f.fine_amount',
            'f.days_late',
            'f.fine_date',
            'f.status',
            'u.id as user_id',
            'u.name as member_name',
            'u.email as member_email',
            'bk.title as book_title'
        )
        ->orderBy('f.fine_date', 'desc')
        ->get();


    $paid = DB::table('fines as f')
        ->join('borrowed_books as b', 'f.borrow_id', '=', 'b.id')
        ->join('users as u', 'b.user_id', '=', 'u.id')
        ->join('books as bk', 'b.book_id', '=', 'bk.id')
        ->where('f.status', 'paid')
        ->select(
            'f.id',
            'f.fine_amount',
            'f.days_late',
            'f.fine_date',
            'f.paid_date',
            'f.status',
            'u.id as user_id',
            'u.name as member_name',
            'u.email as member_email',
            'bk.title as book_title'
        )
        ->orderBy('f.paid_date', 'desc')
        ->get();

    $pending_revenue = $unpaid->sum('fine_amount');


    $total_revenue = $paid->sum('fine_amount');

    return view('admin.fines.index', compact(
        'unpaid',
        'paid',
        'pending_revenue',
        'total_revenue'
    ));
}

    public function pay($id)
    {
        $fine = DB::table('fines')
            ->where('id', $id)
            ->first();

        if (!$fine) {
            return redirect()->route('admin.fines.index')
                ->with('error', 'Fine not found ⚠️');
        }

        if ($fine->status === 'paid') {
            return redirect()->route('admin.fines.index')
                ->with('error', 'Already paid ⚠️');
        }

        DB::table('fines')
            ->where('id', $id)
            ->update([
                'status' => 'paid',
                'paid_date' => now()
            ]);

        return redirect()->route('admin.fines.index')
            ->with('success', 'Fine collected successfully 💸');
    }

    public function memberPayFine($id)
    {
        $fine = DB::table('fines')
            ->join('borrowed_books', 'fines.borrow_id', '=', 'borrowed_books.id')
            ->where('fines.id', $id)
            ->select('fines.*', 'borrowed_books.user_id')
            ->first();

        if (!$fine) {
            return redirect()->route('member.fines')
                ->with('error', 'Fine not found');
        }

        if ($fine->user_id !== auth()->id()) {
            return redirect()->route('member.fines')
                ->with('error', 'Unauthorized');
        }

        if ($fine->status === 'paid') {
            return redirect()->route('member.fines')
                ->with('error', 'This fine is already paid');
        }

        DB::table('fines')
            ->where('id', $id)
            ->update([
                'status' => 'paid',
                'paid_date' => now()
            ]);

        return redirect()->route('member.fines')
            ->with('success', 'Fine paid successfully');
    }
}