<?php

namespace App\Http\Controllers;

use App\Http\Requests\TransactionRequest;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->user()->transactions();
        if ($request->filled('bulan') && preg_match('/^\d{4}-\d{2}$/', $request->bulan)) $query->whereYear('tanggal', substr($request->bulan,0,4))->whereMonth('tanggal', substr($request->bulan,5,2));
        if ($request->filled('jenis') && in_array($request->jenis,['pemasukan','pengeluaran'],true)) $query->where('jenis',$request->jenis);
        if ($request->filled('cari')) $query->where('keterangan','like','%'.str_replace(['%','_'],['\\%','\\_'],$request->cari).'%');
        $transactions = $query->latest('tanggal')->latest('id')->paginate(10)->withQueryString();
        return view('transactions.index', compact('transactions'));
    }
    public function create() { return view('transactions.create', ['transaction'=>new Transaction()]); }
    public function store(TransactionRequest $request)
    {
        $request->user()->transactions()->create($request->validated());
        return redirect()->route('transactions.index')->with('success','Transaksi berhasil ditambahkan.');
    }
    public function edit(Request $request, Transaction $transaction) { $this->authorizeOwner($request,$transaction); return view('transactions.edit',compact('transaction')); }
    public function update(TransactionRequest $request, Transaction $transaction)
    {
        $this->authorizeOwner($request,$transaction); $transaction->update($request->validated());
        return redirect()->route('transactions.index')->with('success','Transaksi berhasil diperbarui.');
    }
    public function destroy(Request $request, Transaction $transaction)
    {
        $this->authorizeOwner($request,$transaction); $transaction->delete();
        return redirect()->route('transactions.index')->with('success','Transaksi berhasil dihapus.');
    }
    private function authorizeOwner(Request $request, Transaction $transaction): void
    {
        abort_unless($transaction->user_id === $request->user()->id, 403, 'Anda tidak memiliki akses ke transaksi ini.');
    }
}
