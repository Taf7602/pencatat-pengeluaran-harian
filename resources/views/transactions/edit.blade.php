@extends('layouts.app')
@section('title','Ubah transaksi')
@section('content')<div class="page-heading"><div><p class="eyebrow">CATATAN KEUANGAN</p><h1>Ubah transaksi</h1><p>Perbarui detail transaksi Anda.</p></div><a class="button button-light" href="{{ route('transactions.index') }}">← Kembali</a></div>@include('transactions.form',['transaction'=>$transaction,'action'=>route('transactions.update',$transaction),'method'=>'PUT','submit'=>'Simpan perubahan'])@endsection
