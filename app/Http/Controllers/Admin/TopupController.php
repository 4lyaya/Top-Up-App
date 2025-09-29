<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\Topup;
use Illuminate\Http\Request;

class TopupController extends Controller
{
    public function index()
    {
        $topups = Topup::with('game')->get();
        return view('admin.topups.index', compact('topups'));
    }

    public function create()
    {
        $games = Game::all();
        return view('admin.topups.create', compact('games'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'game_id' => 'required|exists:games,id',
            'package_name' => 'required|string',
            'price' => 'required|numeric',
        ]);

        Topup::create($request->all());
        return redirect()->route('topups.index')->with('success', 'Paket top-up berhasil ditambahkan.');
    }

    public function edit(Topup $topup)
    {
        $games = Game::all();
        return view('admin.topups.edit', compact('topup', 'games'));
    }

    public function update(Request $request, Topup $topup)
    {
        $request->validate([
            'game_id' => 'required|exists:games,id',
            'package_name' => 'required|string',
            'price' => 'required|numeric',
        ]);

        $topup->update($request->all());
        return redirect()->route('topups.index')->with('success', 'Paket top-up berhasil diupdate.');
    }

    public function destroy(Topup $topup)
    {
        $topup->delete();
        return redirect()->route('topups.index')->with('success', 'Paket top-up berhasil dihapus.');
    }
}
