<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class LibraryController extends Controller
{
    public function index()
    {
        $isLoggedIn = Session::has('role');
        $role = Session::get('role');
        
        $dashboardLink = $isLoggedIn 
            ? ($role == 'admin' ? url("admin/dashboard.php") : url("member/dashboard.php")) 
            : url("login.php");

        $books = [
            ['title' => 'The Alchemist', 'author' => 'Paulo Coelho', 'category' => 'Novel', 'isbn' => '978-0061122415', 'stock' => 5],
            ['title' => 'Clean Code', 'author' => 'Robert C. Martin', 'category' => 'Technology', 'isbn' => '978-0132350884', 'stock' => 0],
            ['title' => 'Atomic Habits', 'author' => 'James Clear', 'category' => 'Self Help', 'isbn' => '978-0735211292', 'stock' => 12],
            ['title' => 'Introduction to Algorithms', 'author' => 'Thomas H. Cormen', 'category' => 'Computer Science', 'isbn' => '978-0262033848', 'stock' => 3],
            ['title' => 'JavaScript: The Good Parts', 'author' => 'Douglas Crockford', 'category' => 'Technology', 'isbn' => '978-0596517748', 'stock' => 8],
        ];

        return view('library', compact('books', 'isLoggedIn', 'dashboardLink'));
    }
}