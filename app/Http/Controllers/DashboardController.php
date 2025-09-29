<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Game;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->role === 'admin') {
            $totalUsers = \App\Models\User::count();
            $totalTransactions = Transaction::count();
            $games = Game::count();

            return view('admin.dashboard', compact('totalUsers', 'totalTransactions', 'games'));
        }

        $myTransactions = Transaction::where('user_id', auth()->id())->count();
        return view('user.dashboard', compact('myTransactions'));
    }
}
