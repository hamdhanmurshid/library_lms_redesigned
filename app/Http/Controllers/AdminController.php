<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalbooks = DB::table('books')->sum('quantity');

        $members = DB::table('users')
            ->where('role', 'member')
            ->count();

        $borrowed = DB::table('borrowed_books')
            ->where('status', 'borrowed')
            ->count();

        return view('admin.dashboard', compact('totalbooks', 'members', 'borrowed'));
    }
}
