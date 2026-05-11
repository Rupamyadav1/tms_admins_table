<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index()
    {
       $transactions= Transaction::where('user_id',Auth::id())->get();
        return view('transaction.index',compact('transactions'));
    }

    public function create()
    {
        return view('transaction.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'type' => 'required',
            'amount' => 'required',
        ]);

        $transaction = new  Transaction;
        $user = Auth::user();

        $transaction->title = $request->title;
        $transaction->description = $request->description;
        $transaction->type = $request->type;
        $transaction->amount = $request->amount;
        $transaction->balance_before = $user->current_balance;

        if ($request->type == 'credit') {
            $user->increment('current_balance', $request->amount);
        } else {
            $user->decrement('current_balance', $request->amount);
        }

        $transaction->balance_after=$user->fresh()->current_balance;
        $transaction->status="completed";
        $transaction->user_id=$user->id;
        $transaction->save();

        return redirect()->route('transaction.index');
    }
}
