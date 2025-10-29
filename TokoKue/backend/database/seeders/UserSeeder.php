<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;
use App\Models\User;
use App\Models\Kategori;
use App\Models\BahanBaku;
use App\Models\Produk;
use App\Models\Resep;
use App\Models\Invoice;
use App\Models\Penjualan;
use App\Models\TargetPenjualan;

class UserSeeder extends Seeder
{
    public function run()
    {
        // 1. User
        $admin = User::create([
            'name'   => 'Admin Roti',
            'email'  => 'admin@gmail.com',
            'no_hp'  => '081234567890',
            'level'  => '1',
            'status' => '1',
            'password' => Hash::make('tokokue123'),
        ]);

        // 2. Kategori (ambil ID setelah insert)
        $kategoriIds = collect([
            'Roti Manis', 'Roti Tawar', 'Pastry', 'Donat', 'Croissant'
        ])->map(fn($nama) => Kategori::create(['nama_kategori' => $nama])->id);

        // 3. Bahan Baku
        $bahanIds = collect([
            ['Tepung Terigu', 'kg', 12000],
            ['Gula Pasir', 'kg', 15000],
            ['Mentega', 'kg', 25000],
            ['Telur', 'kg', 24000],
            ['Susu Bubuk', 'kg', 35000],
            ['Ragi', 'gram', 5000],
            ['Coklat Bubuk', 'kg', 45000],
            ['Vanila', 'gram', 8000],
        ])->map(fn($arr) => BahanBaku::create([
            'nama_bahan'  => $arr[0],
            'stok'        => rand(50, 200),
            'satuan'      => $arr[1],
            'harga_bahan' => $arr[2],
        ])->id);

        // 4. Produk (pakai ID kategori yg sudah ada)
        $produkIds = collect([
            ['Roti Sobek Coklat', 15000, 'Roti lembut dengan isian coklat'],
            ['Roti Tawar Gandum', 20000, 'Roti gandum tanpa gula'],
            ['Croissant Butter', 18000, 'Croissant berlapis butter'],
            ['Donat Strawberry', 8000, 'Donat dengan topping strawberry'],
            ['Baguette Original', 12000, 'Roti Prancis klasik'],
        ])->map(fn($arr, $idx) => Produk::create([
            'nama_produk'    => $arr[0],
            'harga_produk'   => $arr[1],
            'deskripsi_produk' => $arr[2],
            'gambar_produk'  => 'https://source.unsplash.com/400x300/?bread',
            'status_produk'  => '1',
            'kategori_id'    => $kategoriIds->random(), // ✅ ID valid
        ])->id);

        // 5. Resep (pakai ID produk & bahan yg sudah ada)
        $resepData = [
            ['product_id' => $produkIds[0], 'bahan_baku_id' => $bahanIds[0], 'takaran' => 300, 'jumlah_bijian' => 10],
            ['product_id' => $produkIds[0], 'bahan_baku_id' => $bahanIds[1], 'takaran' => 100, 'jumlah_bijian' => 5],
            ['product_id' => $produkIds[0], 'bahan_baku_id' => $bahanIds[2], 'takaran' => 50, 'jumlah_bijian' => 2],
            ['product_id' => $produkIds[1], 'bahan_baku_id' => $bahanIds[0], 'takaran' => 250, 'jumlah_bijian' => 8],
            ['product_id' => $produkIds[2], 'bahan_baku_id' => $bahanIds[2], 'takaran' => 80, 'jumlah_bijian' => 4],
        ];
        foreach ($resepData as $d) {
            Resep::create($d);
        }

        // 6. Target Penjualan (pakai ID produk yg sudah ada)
        $bulan = ['2025-06', '2025-07', '2025-08'];
        foreach ($bulan as $b) {
            foreach ($produkIds as $pid) {
                TargetPenjualan::create([
                    'bulan_tahun'    => $b,
                    'jumlah_target'  => rand(100, 500),
                    'product_id'     => $pid, // ✅ ID valid
                ]);
            }
        }

        // 7. Invoice & Penjualan (pakai ID produk yg sudah ada)
        $faker = Faker::create('id_ID');
        foreach (range(1, 30) as $i) {
            $tanggal = now()->subDays($i)->toDateString();
            $jumlahInvoice = rand(1, 5);

            for ($j = 0; $j < $jumlahInvoice; $j++) {
                $invoice = Invoice::create([
                    'no_invoice'    => 'INV-' . now()->format('Ymd') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT),
                    'tanggal'       => $tanggal,
                    'total_tagihan' => 0,
                    'status'        => $faker->randomElement(['0', '1']),
                ]);

                $totalTagihan = 0;
                $jumlahItem   = rand(1, 4);

                for ($k = 0; $k < $jumlahItem; $k++) {
                    $prod     = $produkIds->random(); // ✅ ID valid
                    $qty      = rand(1, 10);
                    $harga    = Produk::find($prod)->harga_produk;
                    $subtotal = $qty * $harga;

                    Penjualan::create([
                        'jumlah'       => $qty,
                        'total_harga'  => $subtotal,
                        'product_id'   => $prod,
                        'invoice_id'   => $invoice->id,
                    ]);

                    $totalTagihan += $subtotal;
                }

                $invoice->update(['total_tagihan' => $totalTagihan]);
            }
        }
    }
}