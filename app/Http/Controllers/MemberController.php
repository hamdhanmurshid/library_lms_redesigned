<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MemberController extends Controller
{
public function dashboard()
    {
        return view('member.dashboard');
    }

    public function index()
    {
        $members = User::where('role', 'member')->latest()->get();

        return view('admin.members.index', compact('members'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'member'
        ]);

        return redirect()->route('members.index')->with('success', 'Member added successfully!');
    }

    public function edit($id)
    {
        $member = User::where('role', 'member')->findOrFail($id);

        return view('admin.members.edit', compact('member'));
    }

    public function update(Request $request, $id)
    {
        $member = User::where('role', 'member')->findOrFail($id);

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
        ]);

        $member->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return redirect()->route('members.index')->with('success', 'Member updated successfully!');
    }

    public function destroy($id)
    {
        $member = User::where('role', 'member')->findOrFail($id);
        $member->delete();

        return redirect()->route('members.index')->with('success', 'Member deleted successfully!');
    }
public function borrowed()
{
    $books = DB::table('borrowed_books as b')
        ->join('books as bk', 'b.book_id', '=', 'bk.id')
        ->where('b.user_id', Auth::id())
        ->whereNull('b.return_date')
        ->select(
            'bk.title',
            'bk.author',
            'b.borrow_date',
            'b.due_date'
        )
        ->orderBy('b.borrow_date', 'desc')
        ->get();

    return view('member.borrowed_books.index', compact('books'));
}


}