<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Culture;
use App\Models\Event;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->places('Wisata', [
            ['nama' => 'Bukit Sikunir', 'deskripsi' => 'Bukit Sikunir berada di dataran tinggi Dieng dan dikenal sebagai tempat berburu matahari terbit. Dari ketinggian, pengunjung bisa menikmati pemandangan fajar dengan latar pegunungan.

Datanglah sebelum subuh, pakai jaket tebal dan alas kaki yang nyaman untuk mendaki.', 'kecamatan' => 'Kejajar', 'harga' => 'Rp 15.000', 'jam_buka' => '02.00 - 18.00 WIB', 'foto' => 'images/sikunir.jpg', 'is_highlight' => true, 'alamat' => 'Desa Sembungan, Kejajar, Wonosobo', 'fasilitas' => 'Area parkir, Toilet, Mushola, Warung makan'],
            ['nama' => 'Telaga Warna', 'deskripsi' => 'Telaga di dataran tinggi Dieng yang warna airnya bisa berubah karena kandungan belerang dan pantulan cahaya.', 'kecamatan' => 'Kejajar', 'harga' => 'Rp 15.000', 'jam_buka' => '07.00 - 17.00 WIB', 'foto' => 'images/telaga-warna.jpg', 'is_highlight' => true],
            ['nama' => 'Telaga Menjer', 'deskripsi' => 'Telaga alami yang tenang di Garung dengan latar perbukitan hijau, cocok untuk bersantai dan naik perahu.', 'kecamatan' => 'Garung', 'harga' => 'Rp 5.000', 'jam_buka' => '07.00 - 17.00 WIB', 'foto' => 'images/telaga-menjer.jpg', 'is_highlight' => true],
            ['nama' => 'Telaga Bedakah', 'deskripsi' => 'Surga Tersembunyi di Tengah Kebun Teh', 'kecamatan' => 'Kertek', 'harga' => 'Rp 10.000', 'jam_buka' => '07.00 - 17.00 WIB', 'foto' => 'images/telaga-bedakah.jpg', 'is_highlight' => false],
            ['nama' => 'Kebun Teh Bedakah', 'deskripsi' => 'Jalanan di antara Kebun Teh', 'kecamatan' => 'Kertek', 'harga' => 'Gratis', 'jam_buka' => '07.00 - 17.00 WIB', 'foto' => 'images/kebun-teh-bedakah.jpg', 'is_highlight' => false],
            ['nama' => 'Kebun Teh Tambi', 'deskripsi' => 'Hamparan kebun teh berudara sejuk', 'kecamatan' => 'Kejajar', 'harga' => 'Rp 10.000', 'jam_buka' => '07.00 - 17.00 WIB', 'foto' => 'images/kebun-teh-tambi.jpg', 'is_highlight' => false],
            ['nama' => 'Swiss Van Java', 'deskripsi' => 'Rute Perjalanan yang indah menuju Dieng', 'kecamatan' => 'Garung', 'harga' => 'Gratis', 'jam_buka' => '07.00 - 17.00 WIB', 'foto' => 'images/swiss-van-java.jpg', 'is_highlight' => false],
            ['nama' => 'Curug Sikarim', 'deskripsi' => 'Air Terjun yang Indah di Wonosobo', 'kecamatan' => 'Garung', 'harga' => 'Rp 15.000', 'jam_buka' => '07.00 - 17.00 WIB', 'foto' => 'images/curug-sikarim.jpg', 'is_highlight' => false],
            ['nama' => 'Gunung Cilik', 'deskripsi' => 'Puncak Keindahan Kecil yang Memikat Hati', 'kecamatan' => 'Kertek', 'harga' => 'Rp 15.000', 'jam_buka' => '07.00 - 17.00 WIB', 'foto' => 'images/gunung-cilik.jpg', 'is_highlight' => false],
            ['nama' => 'Gunung Kembang', 'deskripsi' => 'Gunung Terbersih di Indonesia', 'kecamatan' => 'Kertek', 'harga' => 'Rp 35.000', 'jam_buka' => '07.00 - 17.00 WIB', 'foto' => 'images/gunung-kembang.jpg', 'is_highlight' => false],
            ['nama' => 'Gunung Bismo', 'deskripsi' => 'Bekas Kaldera Tua yang Terpotong Membuka ke Arah Tenggara', 'kecamatan' => 'Mojotengah & Dieng', 'harga' => 'Rp 35.000', 'jam_buka' => '07.00 - 17.00 WIB', 'foto' => 'images/gunung-bismo.jpg', 'is_highlight' => false],
            ['nama' => 'Gunung Prau', 'deskripsi' => 'Panorama Alam dan Golden Sunrise', 'kecamatan' => 'Dieng', 'harga' => 'Rp 35.000', 'jam_buka' => '07.00 - 17.00 WIB', 'foto' => 'images/gunung-prau.jpg', 'is_highlight' => false],
            ['nama' => 'Gunung Sindoro', 'deskripsi' => 'Potret Keindahan Alam yang Menakjubkan di Jawa Tengah', 'kecamatan' => 'Kertek', 'harga' => 'Rp 35.000', 'jam_buka' => '07.00 - 17.00 WIB', 'foto' => 'images/gunung-sindoro.jpg', 'is_highlight' => false],
            ['nama' => 'Gunung Sumbing', 'deskripsi' => 'Pesona Gunung Api yang Penuh Jejak Masa Lalu', 'kecamatan' => 'Kalikajar', 'harga' => 'Rp 35.000', 'jam_buka' => '07.00 - 17.00 WIB', 'foto' => 'images/gunung-sumbing.jpg', 'is_highlight' => false],
            ['nama' => 'Lubang Sewu', 'deskripsi' => 'Keajaiban di Tepi Waduk Wadaslintang', 'kecamatan' => 'Wadaslintang', 'harga' => 'Rp 10.000', 'jam_buka' => '07.00 - 17.00 WIB', 'foto' => 'images/lubang-sewu.jpg', 'is_highlight' => false],
        ]);

        $this->places('Kuliner', [
            ['nama' => 'Mie Ongklok', 'deskripsi' => 'Mie Ongklok adalah mie khas Wonosobo yang direbus memakai saringan bambu bernama ongklok. Mie disajikan bersama kol dan daun kucai, lalu disiram kuah kental.

Paling nikmat disantap hangat bersama sate sapi dan tempe kemul.', 'jenis' => 'Makanan', 'nama_usaha' => 'Mie Ongklok Longkrang', 'harga' => 'Rp 12.000 - Rp 14.000', 'foto' => 'images/mie-ongklok.jpg', 'is_highlight' => true, 'fasilitas' => 'Sate sapi, Tempe kemul, Keripik tahu'],
            ['nama' => 'Tempe Kemul', 'deskripsi' => 'Tempe goreng berbalut tepung berbumbu kunyit dan irisan daun kucai, paling enak disantap selagi hangat.', 'jenis' => 'Camilan', 'nama_usaha' => 'Nasi Megono Bu Murni', 'harga' => 'Rp 1.000', 'foto' => 'images/tempe-kemul.jpg', 'is_highlight' => true],
            ['nama' => 'Nasi Megono Khas Wonosobo', 'deskripsi' => 'Lezatnya warisan kuliner Khas Wonosobo', 'jenis' => 'Makanan', 'nama_usaha' => 'Nasi Megono Bu Murni', 'harga' => 'Rp 5.000', 'foto' => 'images/nasi-megono-khas-wonosobo.jpg', 'is_highlight' => false],
            ['nama' => 'Lontong Tetel', 'deskripsi' => 'Nikmati kuliner Khas Wonosobo', 'jenis' => 'Makanan', 'nama_usaha' => 'Lontong Tetel Wonosobo', 'harga' => 'Rp 15.000 - Rp 45.000', 'foto' => 'images/lontong-tetel.jpg', 'is_highlight' => false],
            ['nama' => 'Opor Entok', 'deskripsi' => 'Nikmati kuliner Khas Wonosobo', 'jenis' => 'Makanan', 'nama_usaha' => 'Opor Entok Pak Zen', 'harga' => 'Rp 17.000', 'foto' => 'images/opor-entok.jpg', 'is_highlight' => false],
            ['nama' => 'Roti Bakar Jadoel', 'deskripsi' => 'Roti Bakar yang sempat viral di Wonosobo', 'jenis' => 'Camilan', 'nama_usaha' => 'Roti Bakar Jadoel', 'harga' => 'Rp 7.000', 'foto' => 'images/roti-bakar-jadoel.jpg', 'is_highlight' => false],
            ['nama' => 'Carica', 'deskripsi' => 'Manisan dari buah carica, sejenis pepaya gunung khas Dieng, yang segar dan pas dijadikan oleh-oleh.', 'jenis' => 'Oleh-oleh', 'nama_usaha' => 'Pusat Oleh-Oleh', 'harga' => 'Rp 15.000 - Rp 60.000', 'foto' => 'images/carica.jpg', 'is_highlight' => true],
        ]);

        // Pastikan jadwal sesuai pengumuman resmi
        $this->simpan(Event::class, [
            ['nama' => 'Festival Mudik Wonosobo 2027', 'deskripsi' => 'Tradisi tahunan pasca-Idulfitri berupa penerbangan balon udara warna-warni di berbagai titik di Wonosobo, lengkap dengan kesenian rakyat, kuliner khas (seperti tempe kemul), dan bazar UMKM', 'tanggal_mulai' => '2027-03-25', 'tanggal_selesai' => '2027-03-25', 'jam' => '05.00 - selesai', 'lokasi' => 'Alun-alun Wonosobo', 'penyelenggara' => 'Dinas Pariwisata dan Budaya Wonosobo', 'kegiatan' => 'Balon udara, Kesenian rakyat, Kuliner khas, Bazar UMKM', 'foto' => 'images/festival-mudik.jpg'],
            ['nama' => 'Dieng Culture Festival 2026', 'deskripsi' => 'Perayaan budaya di kawasan Dieng (berbatasan dengan Banjarnegara) yang terkenal dengan ritual pemotongan rambut gimbal anak-anak setempat, pertunjukan seni, dan tradisi lokal', 'tanggal_mulai' => '2026-08-28', 'tanggal_selesai' => '2026-08-30', 'lokasi' => 'Kawasan Candi Dieng, Banjarnegara', 'foto' => 'images/dieng-culture-festival.jpg'],
            ['nama' => 'Hari Jadi ke-201 Kabupaten Wonosobo tahun 2026', 'deskripsi' => 'Mengangkat tema "Nyawiji Makarti, Wonosobo Loh Jinawi" dan telah berlangsung terutama pada bulan Juli 2026, dengan beberapa agenda pendukung di bulan Juni dan Agustus 2026', 'tanggal_mulai' => '2026-06-01', 'tanggal_selesai' => '2026-08-31', 'jadwal' => 'Juni - Agustus 2026', 'lokasi' => 'Wonosobo', 'foto' => 'images/hari-jadi.jpg'],
        ]);

        $this->simpan(Culture::class, [
            ['nama' => 'Tari Topeng & Lengger', 'jenis' => 'Seni tari', 'deskripsi' => 'Tari Topeng dan Lengger merupakan kesenian tradisional Wonosobo. Penari tampil dengan iringan musik gamelan, dan sebagian penarinya mengenakan topeng.', 'foto' => 'images/tari-topeng-lengger.jpg'],
            ['nama' => 'Bundengan', 'jenis' => 'Alat musik', 'deskripsi' => 'Alat musik petik tradisional asal Wonosobo, Jawa Tengah, yang berawal dari kowangan (tudung pelindung hujan dan panas bagi penggembala bebek atau petani)', 'foto' => 'images/bundengan.jpg'],
            ['nama' => 'Ruwatan Rambut Gimbal', 'jenis' => 'Tradisi', 'deskripsi' => 'Tradisi pemotongan rambut gimbal di dataran tinggi Dieng', 'foto' => 'images/ruwatan-rambut-gimbal.jpg'],
        ]);
    }

    private function places(string $kategori, array $rows): void
    {
        $category = Category::updateOrCreate(['slug' => Str::slug($kategori)], ['nama' => $kategori]);

        foreach ($rows as $row) {
            $category->places()->updateOrCreate(['slug' => Str::slug($row['nama'])], $row);
        }
    }

    private function simpan(string $model, array $rows): void
    {
        foreach ($rows as $row) {
            $model::updateOrCreate(['slug' => Str::slug($row['nama'])], $row);
        }
    }
}
