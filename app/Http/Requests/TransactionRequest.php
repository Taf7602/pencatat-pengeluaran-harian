<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TransactionRequest extends FormRequest
{
    public function authorize(): bool { return $this->user() !== null; }
    public function rules(): array
    {
        return ['keterangan'=>['required','string','max:255'],'jenis'=>['required','in:pemasukan,pengeluaran'],'kategori'=>['required','string','max:100'],'jumlah'=>['required','numeric','min:1','max:999999999999.99'],'tanggal'=>['required','date','before_or_equal:today']];
    }
    public function messages(): array
    {
        return ['keterangan.required'=>'Keterangan wajib diisi.','keterangan.max'=>'Keterangan maksimal 255 karakter.','jenis.required'=>'Jenis transaksi wajib dipilih.','jenis.in'=>'Jenis transaksi tidak valid.','kategori.required'=>'Kategori wajib diisi.','kategori.max'=>'Kategori maksimal 100 karakter.','jumlah.required'=>'Jumlah wajib diisi.','jumlah.numeric'=>'Jumlah harus berupa angka.','jumlah.min'=>'Jumlah minimal Rp 1.','jumlah.max'=>'Jumlah terlalu besar.','tanggal.required'=>'Tanggal wajib diisi.','tanggal.date'=>'Format tanggal tidak valid.','tanggal.before_or_equal'=>'Tanggal tidak boleh melebihi hari ini.'];
    }
}
