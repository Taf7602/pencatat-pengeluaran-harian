<?php

namespace Database\Seeders;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::updateOrCreate(['email'=>'demo@pengeluaran.test'], ['name'=>'Pengguna Demo','password'=>Hash::make('password123')]);
        $data = [
            ['Gaji bulanan','pemasukan','Gaji',7500000],['Belanja bahan makanan','pengeluaran','Kebutuhan',425000],['Transportasi kerja','pengeluaran','Transportasi',180000],['Proyek freelance','pemasukan','Freelance',1250000],['Makan siang','pengeluaran','Makanan',65000],['Tagihan listrik','pengeluaran','Tagihan',320000],['Penjualan barang bekas','pemasukan','Lainnya',350000],['Belanja bulanan','pengeluaran','Kebutuhan',680000],['Pulsa dan internet','pengeluaran','Tagihan',150000],['Bonus pekerjaan','pemasukan','Bonus',500000],['Kopi bersama teman','pengeluaran','Makanan',85000],['Bensin','pengeluaran','Transportasi',120000],['Obat dan vitamin','pengeluaran','Kesehatan',95000],['Hadiah ulang tahun','pengeluaran','Hiburan',200000],['Jasa desain','pemasukan','Freelance',700000],['Air minum','pengeluaran','Kebutuhan',45000],['Tiket bioskop','pengeluaran','Hiburan',110000],['Cuci pakaian','pengeluaran','Kebutuhan',60000],['Sarapan','pengeluaran','Makanan',40000],['Transfer keluarga','pengeluaran','Keluarga',300000],
        ];
        foreach ($data as $i=>$row) Transaction::updateOrCreate(['user_id'=>$user->id,'keterangan'=>$row[0]], ['jenis'=>$row[1],'kategori'=>$row[2],'jumlah'=>$row[3],'tanggal'=>now()->subDays($i)->toDateString()]);
    }
}
