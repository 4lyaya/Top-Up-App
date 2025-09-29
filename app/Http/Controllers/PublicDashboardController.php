<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Topup;
use Illuminate\Http\Request;

class PublicDashboardController extends Controller
{
    public function index()
    {
        $games = Game::all();
        return view('public.index', compact('games'));
    }

    public function showGame($slug)
    {
        $game = Game::where('slug', $slug)->firstOrFail();
        $topups = Topup::where('game_id', $game->id)->get();

        return view('public.game', compact('game', 'topups'));
    }

    public function buy($topupId)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('warning', 'Silakan login untuk melanjutkan pembelian.');
        }

        $topup = Topup::findOrFail($topupId);
        return redirect()->route('orders.create', ['topup' => $topup->id]);
    }
}
