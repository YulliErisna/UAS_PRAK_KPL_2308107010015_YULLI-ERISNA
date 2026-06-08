<?php

namespace Database\Seeders;

use App\Models\Inventory;
use Illuminate\Database\Seeder;

class InventorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Mengisi tabel inventories dengan data dummy laboratorium.
     */
    public function run(): void
    {
        // Data inventaris tetap (hardcoded) yang representatif
        $inventories = [
            [
                'item_name'     => 'Laptop Lenovo ThinkPad E15',
                'quantity'      => 15,
                'category'      => 'Komputer',
                'location'      => 'Lab Komputer A',
                'condition'     => 'Baik',
                'serial_number' => 'INV-2021-LTP001',
                'purchase_date' => '2021-03-15',
                'description'   => 'Laptop untuk praktikum pemrograman. Spesifikasi: Intel Core i5, RAM 8GB, SSD 256GB.',
            ],
            [
                'item_name'     => 'Monitor Dell 24 Inch Full HD',
                'quantity'      => 20,
                'category'      => 'Elektronik',
                'location'      => 'Lab Komputer A',
                'condition'     => 'Baik',
                'serial_number' => 'INV-2021-MON002',
                'purchase_date' => '2021-03-15',
                'description'   => 'Monitor 24 inch resolusi 1920x1080 untuk workstation laboratorium.',
            ],
            [
                'item_name'     => 'Proyektor Epson EB-X41',
                'quantity'      => 3,
                'category'      => 'Elektronik',
                'location'      => 'Ruang Kelas 101',
                'condition'     => 'Baik',
                'serial_number' => 'INV-2022-PRJ003',
                'purchase_date' => '2022-01-10',
                'description'   => 'Proyektor XGA 3600 lumens untuk presentasi dan perkuliahan.',
            ],
            [
                'item_name'     => 'Switch Cisco Catalyst 2960 24 Port',
                'quantity'      => 5,
                'category'      => 'Perangkat Jaringan',
                'location'      => 'Lab Jaringan',
                'condition'     => 'Baik',
                'serial_number' => 'INV-2020-SWT004',
                'purchase_date' => '2020-08-20',
                'description'   => 'Switch managed 24 port untuk praktikum jaringan komputer.',
            ],
            [
                'item_name'     => 'Router MikroTik RB450G',
                'quantity'      => 4,
                'category'      => 'Perangkat Jaringan',
                'location'      => 'Lab Jaringan',
                'condition'     => 'Rusak Ringan',
                'serial_number' => 'INV-2020-RTR005',
                'purchase_date' => '2020-08-20',
                'description'   => 'Router untuk praktikum konfigurasi jaringan. Satu unit mengalami kerusakan pada port WAN.',
            ],
            [
                'item_name'     => 'Osiloskop Digital Rigol DS1054Z',
                'quantity'      => 6,
                'category'      => 'Alat Ukur',
                'location'      => 'Lab Elektronika',
                'condition'     => 'Baik',
                'serial_number' => 'INV-2019-OSC006',
                'purchase_date' => '2019-11-05',
                'description'   => 'Osiloskop digital 4 channel 50MHz untuk praktikum elektronika analog.',
            ],
            [
                'item_name'     => 'Multimeter Digital Fluke 87V',
                'quantity'      => 12,
                'category'      => 'Alat Ukur',
                'location'      => 'Lab Elektronika',
                'condition'     => 'Baik',
                'serial_number' => 'INV-2021-MTR007',
                'purchase_date' => '2021-05-12',
                'description'   => 'Multimeter digital presisi tinggi untuk pengukuran tegangan, arus, dan resistansi.',
            ],
            [
                'item_name'     => 'Server HP ProLiant DL360 Gen10',
                'quantity'      => 2,
                'category'      => 'Komputer',
                'location'      => 'Ruang Server',
                'condition'     => 'Baik',
                'serial_number' => 'INV-2022-SRV008',
                'purchase_date' => '2022-06-30',
                'description'   => 'Server untuk hosting aplikasi dan database laboratorium. RAM 64GB, Storage 2TB SSD.',
            ],
            [
                'item_name'     => 'UPS APC Smart-UPS 1500VA',
                'quantity'      => 8,
                'category'      => 'Elektronik',
                'location'      => 'Lab Komputer B',
                'condition'     => 'Baik',
                'serial_number' => 'INV-2021-UPS009',
                'purchase_date' => '2021-09-01',
                'description'   => 'Uninterruptible Power Supply untuk proteksi perangkat dari gangguan listrik.',
            ],
            [
                'item_name'     => 'Printer HP LaserJet Pro M404n',
                'quantity'      => 2,
                'category'      => 'Elektronik',
                'location'      => 'Ruang Administrasi Lab',
                'condition'     => 'Baik',
                'serial_number' => 'INV-2022-PRT010',
                'purchase_date' => '2022-02-14',
                'description'   => 'Printer laser monokrom untuk mencetak laporan praktikum dan administrasi.',
            ],
            [
                'item_name'     => 'Access Point TP-Link EAP225',
                'quantity'      => 6,
                'category'      => 'Perangkat Jaringan',
                'location'      => 'Lab Komputer B',
                'condition'     => 'Baik',
                'serial_number' => 'INV-2023-WAP011',
                'purchase_date' => '2023-01-17',
                'description'   => 'Access point dual-band AC1350 untuk konektivitas wireless laboratorium.',
            ],
            [
                'item_name'     => 'Meja Laboratorium Stainless',
                'quantity'      => 25,
                'category'      => 'Furniture',
                'location'      => 'Lab Fisika',
                'condition'     => 'Baik',
                'serial_number' => null,
                'purchase_date' => '2018-07-01',
                'description'   => 'Meja laboratorium berbahan stainless steel tahan karat untuk kegiatan praktikum.',
            ],
            [
                'item_name'     => 'Kamera Mikroskop USB Olympus',
                'quantity'      => 4,
                'category'      => 'Alat Optik',
                'location'      => 'Lab Biologi',
                'condition'     => 'Rusak Ringan',
                'serial_number' => 'INV-2019-MKR013',
                'purchase_date' => '2019-03-22',
                'description'   => 'Kamera digital untuk mikroskop, menampilkan gambar ke layar komputer. Satu unit kabelnya putus.',
            ],
            [
                'item_name'     => 'Kursi Ergonomis Laboratorium',
                'quantity'      => 40,
                'category'      => 'Furniture',
                'location'      => 'Lab Komputer A',
                'condition'     => 'Baik',
                'serial_number' => null,
                'purchase_date' => '2020-12-10',
                'description'   => 'Kursi ergonomis adjustable dengan sandaran punggung untuk kenyamanan mahasiswa.',
            ],
            [
                'item_name'     => 'Arduino Uno R3 Kit',
                'quantity'      => 30,
                'category'      => 'Elektronik',
                'location'      => 'Lab IoT',
                'condition'     => 'Baik',
                'serial_number' => 'INV-2023-ARD015',
                'purchase_date' => '2023-03-08',
                'description'   => 'Kit Arduino Uno R3 lengkap dengan breadboard, kabel jumper, dan komponen dasar untuk praktikum IoT.',
            ],
        ];

        foreach ($inventories as $inventory) {
            Inventory::create($inventory);
        }

        $this->command->info('✅ Seeder InventorySeeder berhasil! ' . count($inventories) . ' data inventaris telah ditambahkan.');
    }
}
