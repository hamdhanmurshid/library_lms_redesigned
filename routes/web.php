<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\BorrowController;
use App\Http\Controllers\FineController;
use App\Http\Controllers\LibraryController;
use Illuminate\Support\Facades\Route;


Route::get('/', [LibraryController::class, 'index'])->name('home');



Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');

    Route::get('/admin/dashboard/stats', function () {

        return response()->json([
            'books' => DB::table('books')->sum('quantity'),
            'members' => DB::table('users')->where('role', 'member')->count(),
            'borrowed' => DB::table('borrowed_books')
                ->where('status', 'borrowed')
                ->count(),
        ]);

    });


    Route::prefix('admin')->group(function () {

        Route::resource('books', BookController::class);
        Route::resource('members', MemberController::class);

    });


    Route::prefix('admin')->group(function () {

      
        Route::get('/borrow', [BorrowController::class, 'index'])->name('borrow.index');
        Route::post('/borrow', [BorrowController::class, 'store'])->name('borrow.store');

       
        Route::get('/borrowed', [BorrowController::class, 'borrowed'])->name('borrowed.index');

      
        Route::post('/borrowed/return/{id}', [BorrowController::class, 'returnBook'])
            ->name('borrowed.return');

    });



    Route::prefix('admin')->name('admin.')->group(function () {

        Route::get('/fines', [FineController::class, 'index'])->name('fines.index');
        Route::get('/fines/pay/{id}', [FineController::class, 'pay'])->name('fines.pay');

    });
});



Route::middleware('auth')->group(function () {
    Route::get('/member/dashboard', [MemberController::class, 'dashboard'])
        ->name('member.dashboard');

        
    Route::get('/member/search_books', [BookController::class, 'search'])
        ->name('member.search_books');

    Route::get('/member/borrowed', [BorrowController::class, 'memberBorrowed'])
        ->name('member.borrowed');

    Route::post('/member/borrowed/return/{id}', [BorrowController::class, 'memberReturnBook'])
        ->name('member.return');

    Route::get('/member/returned_books', [BorrowController::class, 'returned_books'])
        ->name('member.returned_books');

    Route::get('/member/fines', [BorrowController::class, 'fines'])
        ->name('member.fines');

    Route::get('/member/fine/pay/{id}', [FineController::class, 'memberPayFine'])
        ->name('member.fine.pay');

    Route::post('/borrow_book', [BorrowController::class, 'borrowBook'])
        ->name('borrow_book');
});