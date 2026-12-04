@extends('layouts.app')
@section('title','Tambah transaksi')
@section('content')<div class="page-heading"><div><p class="eyebrow">CATATAN KEUANGAN</p><h1>Tambah transaksi</h1><p>Isi detail pemasukan atau pengeluaran Anda.</p></div><a class="button button-light" href="{{ route('transactions.index') }}">← Kembali</a></div>@include('transactions.form',['transaction'=>$transaction,'action'=>route('transactions.store'),'method'=>'POST','submit'=>'Simpan transaksi'])@endsection
