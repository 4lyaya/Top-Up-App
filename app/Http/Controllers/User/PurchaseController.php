<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\Topup;
use App\Models\PurchaseHistory;
use App\Models\Transaction;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PurchaseController extends Controller
{
    public function showForm(Game $game)
    {
        $topups = $game->topups;
        $methods = PaymentMethod::where('is_active', true)->get();
        return view('user.purchase.form', compact('game', 'topups', 'methods'));
    }

    public function process(Request $request, Game $game)
    {
        $request->validate([
            'topup_id' => 'required|exists:topups,id',
            'payment_method_id' => 'required|exists:payment_methods,id',
        ]);

        $history = PurchaseHistory::create([
            'user_id' => auth()->id(),
            'topup_id' => $request->topup_id,
            'game_user_id' => $request->game_user_id,
            'game_server_id' => $request->game_server_id,
            'status' => 'pending',
            'amount' => Topup::find($request->topup_id)->price,
        ]);

        $transaction = Transaction::create([
            'user_id' => auth()->id(),
            'purchase_history_id' => $history->id,
            'payment_method_id' => $request->payment_method_id,
            'transaction_code' => strtoupper(Str::random(10)),
            'status' => 'pending',
            'amount' => $history->amount,
        ]);

        return redirect()->route('user.history')->with('success', 'Top-up sedang diproses. Kode transaksi: ' . $transaction->transaction_code);
    }

    public function history()
    {
        $histories = PurchaseHistory::with(['topup.game', 'transaction'])
            ->where('user_id', auth()->id())
            ->latest()->get();

        return view('user.purchase.history', compact('histories'));
    }
}
