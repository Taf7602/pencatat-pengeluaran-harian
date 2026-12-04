<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Transaction;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user(); $month = now()->startOfMonth();
        $current = $user->transactions()->whereBetween('tanggal', [$month->toDateString(), now()->toDateString()]);
        $income = (clone $current)->where('jenis','pemasukan')->sum('jumlah');
        $expense = (clone $current)->where('jenis','pengeluaran')->sum('jumlah');
        $latest = $user->transactions()->latest('tanggal')->latest('id')->take(5)->get();
        $categories = $user->transactions()->where('jenis','pengeluaran')->whereBetween('tanggal',[$month->toDateString(),now()->toDateString()])->select('kategori', DB::raw('SUM(jumlah) as total'))->groupBy('kategori')->orderByDesc('total')->get();
        return view('dashboard', [
            'income'=>$income, 'expense'=>$expense, 'balance'=>$income-$expense,
            'monthlyCount'=>(clone $current)->count(), 'latest'=>$latest, 'categories'=>$categories,
        ]);
    }
}
