<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\Collection;
use App\Models\Destination;
use App\Models\Interest;
use App\Models\Review;
use App\Models\Thread;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['slug' => 'kuliner', 'name' => 'Kuliner', 'icon' => 'restaurant', 'position' => 1],
            ['slug' => 'sejarah', 'name' => 'Sejarah & Budaya', 'icon' => 'account_balance', 'position' => 2],
            ['slug' => 'nongkrong', 'name' => 'Nongkrong & Santai', 'icon' => 'storefront', 'position' => 3],
            ['slug' => 'kafe', 'name' => 'Kafe & Kedai', 'icon' => 'local_cafe', 'position' => 4],
            ['slug' => 'alam', 'name' => 'Alam & Bukit', 'icon' => 'landscape', 'position' => 5],
            ['slug' => 'belanja', 'name' => 'Belanja & Pasar', 'icon' => 'shopping_bag', 'position' => 6],
            ['slug' => 'keluarga', 'name' => 'Keluarga', 'icon' => 'family_restroom', 'position' => 7],
            ['slug' => 'seni', 'name' => 'Seni & Fotogenik', 'icon' => 'palette', 'position' => 8],
            ['slug' => 'religi', 'name' => 'Religi', 'icon' => 'mosque', 'position' => 9],
            ['slug' => 'air', 'name' => 'Air & Wahana', 'icon' => 'pool', 'position' => 10],
        ];
        foreach ($categories as $c) {
            Category::updateOrCreate(['slug' => $c['slug']], $c);
        }

        $users = [
            ['name' => 'Dina Rahma', 'username' => 'dina-rahma', 'email' => 'dina@dolan-smg.id',
             'bio' => 'Suka jajan dan jalan sore di Semarang.',
             'avatar_initials' => 'DR', 'provinces_visited' => 0, 'password' => 'password'],
            ['name' => 'Andi Saputra', 'username' => 'andi-saputra', 'email' => 'andi@dolan-smg.id',
             'bio' => 'Hobi ngopi dan keliling tempat lama.',
             'avatar_initials' => 'AS', 'provinces_visited' => 0, 'password' => 'password'],
            ['name' => 'Putri Puspita', 'username' => 'putri-puspita', 'email' => 'putri@dolan-smg.id',
             'bio' => 'Sering cari tempat nongkrong baru di Semarang.',
             'avatar_initials' => 'PP', 'provinces_visited' => 0, 'password' => 'password'],
            ['name' => 'Bima Jaya', 'username' => 'bima-jaya', 'email' => 'bima@dolan-smg.id',
             'bio' => 'Weekend biasanya main ke arah Bandungan atau Ungaran.',
             'avatar_initials' => 'BJ', 'provinces_visited' => 0, 'password' => 'password'],
            ['name' => 'Rani Wijaya', 'username' => 'rani-wijaya', 'email' => 'rani@dolan-smg.id',
             'bio' => 'Suka nulis catatan jalan-jalan sekitar Jawa Tengah.',
             'avatar_initials' => 'RW', 'provinces_visited' => 0, 'password' => 'password'],
        ];
        foreach ($users as $u) {
            User::updateOrCreate(['email' => $u['email']], $u);
        }

        User::updateOrCreate(
            ['email' => 'admin@dolan-smg.id'],
            [
                'name' => 'Admin Dolan',
                'username' => 'admin-dolan',
                'bio' => 'Admin Dolan Semarang.',
                'avatar_initials' => 'AD',
                'provinces_visited' => 0,
                'password' => 'password',
                'is_admin' => true,
            ],
        );

        $dina = User::where('email', 'dina@dolan-smg.id')->first();
        $andi = User::where('email', 'andi@dolan-smg.id')->first();
        $putri = User::where('email', 'putri@dolan-smg.id')->first();
        $bima = User::where('email', 'bima@dolan-smg.id')->first();
        $rani = User::where('email', 'rani@dolan-smg.id')->first();

        Destination::whereIn('slug', [
            'bundaran-bronjong',
            'hutan-kota-srigunting',
            'kopi-street-sampangan',
            'taman-ampel-salatiga',
            'taman-bunga-cepu',
            'taman-kota-salatiga',
            'taman-tabanas',
        ])->delete();

        $destinations = [
            ['slug' => 'kota-lama', 'name' => 'Kota Lama', 'category' => 'sejarah',
             'location' => 'Semarang Tengah, Kota Semarang',
             'description' => 'Kawasan bangunan tua peninggalan kolonial di pusat Semarang. Enak buat jalan kaki sore sambil foto atau mampir kafe sekitar.',
             'hero_image' => 'images/kota-lama.jpg', 'lat' => -6.9663, 'lng' => 110.4259,
             'htm' => 0, 'opening_hours' => '24 jam', 'best_time' => 'Sore',
             'access_info' => '15 menit dari Tugu Muda, parkir tersedia di sekitar Gereja Blenduk.',
             'is_featured' => true],
            ['slug' => 'lawang-sewu', 'name' => 'Lawang Sewu', 'category' => 'sejarah',
             'location' => 'Semarang Tengah, Kota Semarang',
             'description' => 'Gedung bersejarah peninggalan tahun 1907 dekat Tugu Muda. Terkenal dengan arsitektur pintu dan jendelanya yang banyak.',
             'hero_image' => 'images/lawang-sewu.jpg', 'lat' => -6.9840, 'lng' => 110.4085,
             'htm' => 25000, 'opening_hours' => '07.00–21.00', 'best_time' => 'Pagi atau sore',
             'access_info' => 'Dekat Tugu Muda, dilewati Trans Semarang.',
             'is_featured' => true],
            ['slug' => 'sam-poo-kong', 'name' => 'Kelenteng Sam Poo Kong', 'category' => 'religi',
             'location' => 'Simolawang, Kota Semarang',
             'description' => 'Kompleks kelenteng besar berwarna merah yang jadi tempat persinggahan Laksamana Cheng Ho. Area parkir dan halamannya luas.',
             'hero_image' => 'images/sam-poo-kong.jpg', 'lat' => -6.9890, 'lng' => 110.4470,
             'htm' => 25000, 'opening_hours' => '08.00–20.00', 'best_time' => 'Sore',
             'access_info' => 'Sekitar 15 menit dari Kota Lama.',
             'is_featured' => true],
            ['slug' => 'simpang-lima', 'name' => 'Simpang Lima', 'category' => 'nongkrong',
             'location' => 'Semarang Selatan, Kota Semarang',
             'description' => 'Lapangan pusat kota yang ramai tiap malam. Banyak jajanan kaki lima, penyewaan sepeda hias, dan tempat duduk santai.',
             'hero_image' => 'images/simpang-lima.jpg', 'lat' => -6.9930, 'lng' => 110.4170,
             'htm' => 0, 'opening_hours' => '24 jam', 'best_time' => 'Malam',
             'access_info' => 'Di tengah kota, akses mudah dari mana saja.',
             'is_featured' => true],
            ['slug' => 'lumpia-gang-lombok', 'name' => 'Lumpia Gang Lombok', 'category' => 'kuliner',
             'location' => 'Pecinan, Kota Semarang',
             'description' => 'Kedai lumpia legendaris di kawasan Pecinan. Tersedia lumpia basah dan goreng, cocok buat dimakan langsung atau oleh-oleh.',
             'hero_image' => 'images/lumpia.jpg', 'lat' => -6.9730, 'lng' => 110.4270,
             'htm' => 0, 'opening_hours' => '08.00–21.00', 'best_time' => 'Pagi atau sore',
             'access_info' => 'Masuk lewat Jl. Gang Lombok, lebih praktis bawa motor.',
             'is_featured' => true],
            ['slug' => 'toko-oen', 'name' => 'Toko Oen', 'category' => 'kuliner',
             'location' => 'Semarang Tengah, Kota Semarang',
             'description' => 'Restoran es krim dan makanan klasik yang sudah buka sejak 1936. Interiornya masih mempertahankan gaya lama.',
             'hero_image' => 'images/toko-oen.jpg', 'lat' => -6.9710, 'lng' => 110.4230,
             'htm' => 0, 'opening_hours' => '11.00–21.00', 'best_time' => 'Sore',
             'access_info' => 'Di Jl. Pemuda, dekat Pasar Johar.',
             'is_featured' => true],
            ['slug' => 'pasar-johar', 'name' => 'Pasar Johar', 'category' => 'belanja',
             'location' => 'Semarang Tengah, Kota Semarang',
             'description' => 'Pasar tradisional bersejarah di Semarang Tengah. Ramai di pagi hari untuk belanja kebutuhan harian dan jajanan pasar.',
             'hero_image' => 'images/pasar-johar.jpg', 'lat' => -6.9705, 'lng' => 110.4255,
             'htm' => 0, 'opening_hours' => '05.00–17.00', 'best_time' => 'Pagi',
             'access_info' => 'Dekat Toko Oen dan halte Trans Semarang.',
             'is_featured' => false],
            ['slug' => 'kampung-pelangi', 'name' => 'Kampung Pelangi', 'category' => 'seni',
             'location' => 'Randusari, Kota Semarang',
             'description' => 'Perkampungan di lereng yang rumah dan tangganya dicat warna-warni. Sering dikunjungi buat foto-foto.',
             'hero_image' => 'images/kampung-pelangi.jpg', 'lat' => -6.9940, 'lng' => 110.4290,
             'htm' => 0, 'opening_hours' => '24 jam', 'best_time' => 'Pagi',
             'access_info' => '10 menit dari Simpang Lima, jalan gang agak sempit.',
             'is_featured' => true],
            ['slug' => 'masjid-agung-jawa-tengah', 'name' => 'Masjid Agung Jawa Tengah', 'category' => 'religi',
             'location' => 'Sambirejo, Kota Semarang',
             'description' => 'Masjid besar dengan payung hidrolik di halamannya dan menara pandang setinggi 99 meter.',
             'hero_image' => 'images/masjid-agung.jpg', 'lat' => -6.9950, 'lng' => 110.4440,
             'htm' => 0, 'opening_hours' => '04.00–21.00', 'best_time' => 'Sore',
             'access_info' => 'Sekitar 20 menit dari Kota Lama, parkir sangat luas.',
             'is_featured' => false],
            ['slug' => 'pantai-marina', 'name' => 'Pantai Marina', 'category' => 'air',
             'location' => 'Tugu, Kota Semarang',
             'description' => 'Pantai di sisi utara Semarang dengan deretan warung seafood. Cocok buat duduk sore lihat matahari terbenam.',
             'hero_image' => 'images/pantai-marina.jpg', 'lat' => -6.9250, 'lng' => 110.4110,
             'htm' => 15000, 'opening_hours' => '07.00–22.00', 'best_time' => 'Sore',
             'access_info' => '25 menit dari pusat kota ke arah utara.',
             'is_featured' => false],
            ['slug' => 'pecinan-semarang', 'name' => 'Kawasan Pecinan', 'category' => 'kuliner',
             'location' => 'Semarang Tengah, Kota Semarang',
             'description' => 'Area Pecinan yang terkenal dengan jajanan malam di Pasar Semawis setiap akhir pekan dan deretan toko kue tradisional.',
             'hero_image' => 'images/pecinan.jpg', 'lat' => -6.9720, 'lng' => 110.4260,
             'htm' => 0, 'opening_hours' => '07.00–22.00', 'best_time' => 'Malam',
             'access_info' => 'Bisa jalan kaki sekitar 10 menit dari Pasar Johar.',
             'is_featured' => true],
            ['slug' => 'kelenteng-tay-kak-sie', 'name' => 'Kelenteng Tay Kak Sie', 'category' => 'religi',
             'location' => 'Pecinan, Kota Semarang',
             'description' => 'Kelenteng tua di tengah kawasan Pecinan dengan ornamen khas Tiongkok. Suasananya cukup tenang di pagi hari.',
             'hero_image' => 'images/tay-kak-sie.jpg', 'lat' => -6.9740, 'lng' => 110.4270,
             'htm' => 0, 'opening_hours' => '06.00–20.00', 'best_time' => 'Pagi',
             'access_info' => 'Di dalam kawasan Pecinan, dekat Gang Lombok.',
             'is_featured' => false],
            ['slug' => 'spiegel-cafe', 'name' => 'Spiegel Bar & Bistro', 'category' => 'kafe',
             'location' => 'Kota Lama, Kota Semarang',
             'description' => 'Kafe dan bistro yang menempati gedung tua di seberang Gereja Blenduk. Menu utamanya kopi dan makanan barat.',
             'hero_image' => 'images/spiegel.jpg', 'lat' => -6.9655, 'lng' => 110.4250,
             'htm' => 0, 'opening_hours' => '11.00–24.00', 'best_time' => 'Sore atau malam',
             'access_info' => 'Tepat di kawasan Kota Lama, seberang Gereja Blenduk.',
             'is_featured' => true],
            ['slug' => 'umbul-sidomukti', 'name' => 'Umbul Sidomukti', 'category' => 'alam',
             'location' => 'Bandungan, Kab. Semarang',
             'description' => 'Wisata alam di daerah Bandungan dengan kolam renang mata air di ketinggian dan pemandangan perbukitan.',
             'hero_image' => 'images/umbul-sidomukti.jpg', 'lat' => -7.2830, 'lng' => 110.3520,
             'htm' => 30000, 'opening_hours' => '08.00–16.00', 'best_time' => 'Pagi',
             'access_info' => 'Sekitar 45 menit dari Semarang lewat Ungaran.',
             'is_featured' => true],
            ['slug' => 'candi-gedong-songo', 'name' => 'Candi Gedong Songo', 'category' => 'sejarah',
             'location' => 'Bandungan, Kab. Semarang',
             'description' => 'Kompleks candi Hindu di lereng Gunung Ungaran. Udaranya sejuk, bisa keliling jalan kaki atau sewa kuda.',
             'hero_image' => 'images/gedong-songo.jpg', 'lat' => -7.2100, 'lng' => 110.3430,
             'htm' => 20000, 'opening_hours' => '06.30–17.00', 'best_time' => 'Pagi',
             'access_info' => 'Sekitar 50 menit dari Semarang, jalan menanjak.',
             'is_featured' => true],
            ['slug' => 'rawa-pening', 'name' => 'Rawa Pening', 'category' => 'alam',
             'location' => 'Ambarawa, Kab. Semarang',
             'description' => 'Danau luas di Ambarawa dengan latar pegunungan. Pengunjung bisa naik perahu keliling danau.',
             'hero_image' => 'images/rawa-pening.jpg', 'lat' => -7.2620, 'lng' => 110.4470,
             'htm' => 10000, 'opening_hours' => '07.00–17.00', 'best_time' => 'Pagi',
             'access_info' => 'Sekitar 1 jam dari Semarang ke arah Salatiga.',
             'is_featured' => true],
            ['slug' => 'museum-kereta-ambarawa', 'name' => 'Museum Kereta Api Ambarawa', 'category' => 'sejarah',
             'location' => 'Ambarawa, Kab. Semarang',
             'description' => 'Bekas stasiun yang sekarang jadi museum lokomotif uap. Di hari tertentu ada wisata naik kereta tua.',
             'hero_image' => 'images/museum-kereta.jpg', 'lat' => -7.2640, 'lng' => 110.3960,
             'htm' => 20000, 'opening_hours' => '08.00–16.00', 'best_time' => 'Pagi',
             'access_info' => 'Sekitar 1 jam dari Semarang, di pusat Ambarawa.',
             'is_featured' => false],
            ['slug' => 'curug-kali-pancur', 'name' => 'Curug Kali Pancur', 'category' => 'alam',
             'location' => 'Limangan, Kendal',
             'description' => 'Air terjun alami dengan air dingin di kaki Gunung Ungaran. Perlu jalan kaki sebentar dari parkiran.',
             'hero_image' => 'images/kali-pancur.jpg', 'lat' => -7.1050, 'lng' => 110.3230,
             'htm' => 10000, 'opening_hours' => '07.00–17.00', 'best_time' => 'Pagi',
             'access_info' => 'Sekitar 1 jam dari Semarang arah Boja.',
             'is_featured' => true],
            ['slug' => 'masjid-agung-demak', 'name' => 'Masjid Agung Demak', 'category' => 'religi',
             'location' => 'Demak',
             'description' => 'Masjid bersejarah peninggalan Wali Songo dengan tiang kayu jati. Ramai dikunjungi peziarah dari luar kota.',
             'hero_image' => 'images/masjid-demak.jpg', 'lat' => -6.8910, 'lng' => 110.6380,
             'htm' => 0, 'opening_hours' => '04.00–21.00', 'best_time' => 'Pagi',
             'access_info' => 'Sekitar 45 menit dari Semarang arah timur.',
             'is_featured' => false],
            ['slug' => 'alun-alun-demak', 'name' => 'Alun-Alun Demak', 'category' => 'keluarga',
             'location' => 'Demak',
             'description' => 'Alun-alun di depan Masjid Agung Demak. Sore hari banyak penjual jajanan dan permainan anak.',
             'hero_image' => 'images/alun-alun-demak.jpg', 'lat' => -6.8930, 'lng' => 110.6390,
             'htm' => 0, 'opening_hours' => '24 jam', 'best_time' => 'Sore',
             'access_info' => 'Di pusat kota Demak, persis di sebelah Masjid Agung.',
             'is_featured' => false],
        ];

        foreach ($destinations as $d) {
            $cat = $d['category'];
            unset($d['category']);
            Destination::updateOrCreate(
                ['slug' => $d['slug']],
                $d + ['category_id' => Category::where('slug', $cat)->first()->id]
            );
        }
        $bySlug = Destination::pluck('id', 'slug');

        Review::whereIn('user_id', [$dina->id, $andi->id, $putri->id, $bima->id])->delete();

        $reviews = [
            ['user' => $dina, 'dest' => 'kota-lama', 'v' => 5, 'a' => 5, 'c' => 4, 'f' => 4,
             'body' => 'Enak ke sini sore-sore biar nggak terlalu panas. Parkir motor 3rb, banyak spot foto gedung tua.',
             'helpful' => 14, 'visited' => '2026-08-15'],
            ['user' => $andi, 'dest' => 'kota-lama', 'v' => 5, 'a' => 4, 'c' => 4, 'f' => 4,
             'body' => 'Minggu pagi masih sepi dan adem buat jalan kaki. Kalau malam lampunya bagus tapi agak rame.',
             'helpful' => 9, 'visited' => '2026-07-20'],
            ['user' => $putri, 'dest' => 'lawang-sewu', 'v' => 5, 'a' => 5, 'c' => 4, 'f' => 4,
             'body' => 'Tiket masuk 25rb. Gedungnya terawat dan bersih, lumayan luas kalau mau keliling semua ruangan.',
             'helpful' => 11, 'visited' => '2026-09-05'],
            ['user' => $bima, 'dest' => 'lawang-sewu', 'v' => 4, 'a' => 5, 'c' => 4, 'f' => 4,
             'body' => 'Lokasinya strategis dekat Tugu Muda. Mending datang pagi atau sore biar nggak gerah.',
             'helpful' => 5, 'visited' => '2026-08-10'],
            ['user' => $bima, 'dest' => 'sam-poo-kong', 'v' => 5, 'a' => 4, 'c' => 5, 'f' => 4,
             'body' => 'Halamannya luas dan rapi. Sore menjelang maghrib pemandangannya bagus pas lampu mulai nyala.',
             'helpful' => 8, 'visited' => '2026-06-18'],
            ['user' => $bima, 'dest' => 'simpang-lima', 'v' => 4, 'a' => 5, 'c' => 3, 'f' => 4,
             'body' => 'Kalau malam minggu rame banget. Jajanan banyak, cuma kadang agak susah cari tempat duduk.',
             'helpful' => 6, 'visited' => '2026-10-04'],
            ['user' => $dina, 'dest' => 'lumpia-gang-lombok', 'v' => 5, 'a' => 3, 'c' => 4, 'f' => 3,
             'body' => 'Antre tapi jalannya cepat. Lumpia goreng sama basahnya enak semua, sering beli buat oleh-oleh.',
             'helpful' => 12, 'visited' => '2026-10-19'],
            ['user' => $andi, 'dest' => 'toko-oen', 'v' => 4, 'a' => 4, 'c' => 4, 'f' => 4,
             'body' => 'Es krimnya jadul, tempatnya nyaman buat duduk santai. Harga memang agak lumayan.',
             'helpful' => 7, 'visited' => '2026-05-08'],
            ['user' => $dina, 'dest' => 'pasar-johar', 'v' => 4, 'a' => 4, 'c' => 3, 'f' => 3,
             'body' => 'Datang pagi biar barangnya masih lengkap. Sekarang bangunannya lebih rapi dari dulu.',
             'helpful' => 4, 'visited' => '2026-06-02'],
            ['user' => $putri, 'dest' => 'kampung-pelangi', 'v' => 4, 'a' => 4, 'c' => 3, 'f' => 3,
             'body' => 'Bagus buat foto-foto, warganya juga ramah. Bawa motor lebih gampang karena jalannya kecil.',
             'helpful' => 6, 'visited' => '2026-03-02'],
            ['user' => $andi, 'dest' => 'masjid-agung-jawa-tengah', 'v' => 5, 'a' => 5, 'c' => 5, 'f' => 5,
             'body' => 'Masjidnya luas, bersih, parkir gampang. Sore enak buat duduk di pelataran.',
             'helpful' => 9, 'visited' => '2026-07-11'],
            ['user' => $bima, 'dest' => 'pantai-marina', 'v' => 4, 'a' => 4, 'c' => 3, 'f' => 3,
             'body' => 'Lumayan buat santai sore tanpa harus keluar kota. Banyak warung makan di pinggirannya.',
             'helpful' => 5, 'visited' => '2026-08-22'],
            ['user' => $dina, 'dest' => 'pecinan-semarang', 'v' => 4, 'a' => 4, 'c' => 4, 'f' => 3,
             'body' => 'Paling seru kalau pas akhir pekan ada Pasar Semawis, pilihan jajanannya banyak banget.',
             'helpful' => 8, 'visited' => '2026-09-14'],
            ['user' => $andi, 'dest' => 'kelenteng-tay-kak-sie', 'v' => 5, 'a' => 4, 'c' => 4, 'f' => 4,
             'body' => 'Bangunannya tua dan detailnya bagus. Pagi hari suasananya tenang.',
             'helpful' => 4, 'visited' => '2026-05-19'],
            ['user' => $putri, 'dest' => 'spiegel-cafe', 'v' => 5, 'a' => 5, 'c' => 5, 'f' => 4,
             'body' => 'Tempatnya nyaman, kopinya enak. Kalau weekend malam biasanya penuh jadi mending datang agak awal.',
             'helpful' => 10, 'visited' => '2026-09-20'],
            ['user' => $dina, 'dest' => 'umbul-sidomukti', 'v' => 5, 'a' => 4, 'c' => 4, 'f' => 5,
             'body' => 'Udaranya dingin, pemandangannya bagus. Jalan ke atas agak nanjak tapi motor matic masih kuat.',
             'helpful' => 11, 'visited' => '2026-07-12'],
            ['user' => $bima, 'dest' => 'umbul-sidomukti', 'v' => 5, 'a' => 4, 'c' => 4, 'f' => 4,
             'body' => 'Cocok buat bawa keluarga. Mending datang pagi sebelum kabut turun dan belum terlalu ramai.',
             'helpful' => 6, 'visited' => '2026-08-03'],
            ['user' => $andi, 'dest' => 'candi-gedong-songo', 'v' => 5, 'a' => 3, 'c' => 4, 'f' => 4,
             'body' => 'Jalan kakinya lumayan bikin capek karena nanjak, tapi pemandangannya sebanding. Bawa jaket soalnya dingin.',
             'helpful' => 10, 'visited' => '2026-08-30'],
            ['user' => $putri, 'dest' => 'rawa-pening', 'v' => 4, 'a' => 4, 'c' => 4, 'f' => 3,
             'body' => 'Sewa perahu keliling danau sekitar 20-30rb. Pagi hari udaranya masih sejuk dan enak buat foto.',
             'helpful' => 7, 'visited' => '2026-09-27'],
            ['user' => $andi, 'dest' => 'museum-kereta-ambarawa', 'v' => 5, 'a' => 4, 'c' => 4, 'f' => 4,
             'body' => 'Koleksi kereta tuanya masih terawat. Anak-anak biasanya senang diajak ke sini.',
             'helpful' => 6, 'visited' => '2026-06-25'],
            ['user' => $bima, 'dest' => 'curug-kali-pancur', 'v' => 5, 'a' => 3, 'c' => 4, 'f' => 3,
             'body' => 'Jalan kaki sekitar 30 menitan dari parkiran. Airnya dingin dan segar, pakai sandal gunung lebih aman.',
             'helpful' => 13, 'visited' => '2026-04-21'],
            ['user' => $dina, 'dest' => 'masjid-agung-demak', 'v' => 5, 'a' => 4, 'c' => 4, 'f' => 4,
             'body' => 'Masjid bersejarah yang masih terjaga. Area sekitar banyak penjual oleh-oleh.',
             'helpful' => 5, 'visited' => '2026-07-08'],
            ['user' => $putri, 'dest' => 'alun-alun-demak', 'v' => 4, 'a' => 5, 'c' => 4, 'f' => 4,
             'body' => 'Sore hari ramai keluarga yang bawa anak main. Banyak jajanan murah di pinggir alun-alun.',
             'helpful' => 4, 'visited' => '2026-08-19'],
        ];

        foreach ($reviews as$r) {
            Review::create([
                'user_id' => $r['user']->id,
                'destination_id' => $bySlug[$r['dest']],
                'score_view' => $r['v'],
                'score_access' => $r['a'],
                'score_cleanliness' => $r['c'],
                'score_facility' => $r['f'],
                'body' => $r['body'],
                'helpful_count' => $r['helpful'],
                'photo_count' => 0,
                'visited_at' => $r['visited'],
            ]);
        }

        $articles = [
            ['slug' => 'weekend-1-hari-semarang', 'title' => 'Rute 1 Hari di Semarang: Kota Lama, Pecinan, dan Marina',
             'tag' => 'ITINERARY', 'cover' => 'images/kota-lama.jpg',
             'excerpt' => 'Rekomendasi urutan jalan-jalan sehari di Semarang biar nggak bolak-balik.',
             'author' => $rani, 'minutes' => 8, 'likes' => 42, 'featured' => true],
            ['slug' => 'kuliner-wajib-semarang', 'title' => 'Kuliner Khas Semarang yang Layak Dicoba',
             'tag' => 'KULINER', 'cover' => 'images/lumpia.jpg',
             'excerpt' => 'Daftar lumpia, tahu pong, wingko babat, dan bandeng presto beserta lokasinya.',
             'author' => $rani, 'minutes' => 9, 'likes' => 65, 'featured' => false],
            ['slug' => 'semarang-atas-vs-bawah', 'title' => 'Beda Semarang Atas dan Semarang Bawah',
             'tag' => 'TIPS', 'cover' => 'images/simpang-lima.jpg',
             'excerpt' => 'Gambaran singkat soal cuaca, macet, dan pilihan tempat di dua area ini.',
             'author' => $rani, 'minutes' => 6, 'likes' => 31, 'featured' => false],
            ['slug' => 'trip-bandungan-2-hari', 'title' => 'Jalan-Jalan 2 Hari ke Bandungan dan Ambarawa',
             'tag' => 'KELUARGA', 'cover' => 'images/gedong-songo.jpg',
             'excerpt' => 'Rute santai ke Umbul Sidomukti, Candi Gedong Songo, dan Rawa Pening.',
             'author' => $rani, 'minutes' => 10, 'likes' => 38, 'featured' => false],
            ['slug' => 'cafe-hopping-semarang', 'title' => 'Rekomendasi Kafe dan Tempat Nongkrong di Semarang',
             'tag' => 'NONGKRONG', 'cover' => 'images/spiegel.jpg',
             'excerpt' => 'Pilihan tempat ngopi dari Kota Lama sampai pusat kota.',
             'author' => $rani, 'minutes' => 7, 'likes' => 54, 'featured' => false],
        ];
        foreach ($articles as$a) {
            Article::updateOrCreate(
                ['slug' => $a['slug']],
                ['title' => $a['title'], 'tag' => $a['tag'], 'cover_image' =>$a['cover'],
                 'excerpt' => $a['excerpt'], 'author_id' =>$a['author']->id,
                 'read_minutes' => $a['minutes'], 'likes' => $a['likes'], 'is_featured' =>$a['featured']]
            );
        }

        Thread::whereIn('title', [
            'Rekomendasi tempat foto estetik di Semarang buat prewedding?',
            'Gedong Songo naik kuda atau jalan kaki?',
            'Lumpia Gang Lombok sold out — dan saya balik lagi besok paginya',
        ])->delete();

        $threads = [
            ['user' => $dina, 'type' => 'tanya', 'title' => 'Tempat foto outdoor yang murah di Semarang di mana ya?',
             'body' => 'Lagi cari spot foto outdoor buat tugas kampus, kalau bisa yang gratis atau tiketnya murah.', 'replies' => 12, 'last' => 2],
            ['user' => $bima, 'type' => 'tanya', 'title' => 'Di Gedong Songo mending jalan kaki atau naik kuda?',
             'body' => 'Rencana mau ke sana bawa ponakan umur 6 tahun, kira-kira kuat jalan kaki nggak ya?', 'replies' => 8, 'last' => 5],
            ['user' => $putri, 'type' => 'cerita', 'title' => 'Datang ke Lumpia Gang Lombok kesorean, akhirnya balik lagi besok paginya',
             'body' => 'Kemarin sampai sana jam 5 sore udah mau habis, untung besok paginya sempat mampir lagi.', 'replies' => 14, 'last' => 1],
        ];
        foreach ($threads as$t) {
            Thread::updateOrCreate(
                ['user_id' => $t['user']->id, 'title' =>$t['title']],
                ['type' => $t['type'], 'body' => $t['body'], 'reply_count' =>$t['replies'],
                 'last_activity_at' => now()->subHours($t['last'])]
            );
        }

        $interests = [
            ['slug' => 'kuliner', 'name' => 'Kuliner', 'icon' => 'restaurant'],
            ['slug' => 'sejarah', 'name' => 'Sejarah & Budaya', 'icon' => 'account_balance'],
            ['slug' => 'nongkrong', 'name' => 'Nongkrong & Santai', 'icon' => 'storefront'],
            ['slug' => 'kafe', 'name' => 'Kafe & Kedai', 'icon' => 'local_cafe'],
            ['slug' => 'alam', 'name' => 'Alam & Bukit', 'icon' => 'landscape'],
            ['slug' => 'seni', 'name' => 'Seni & Fotogenik', 'icon' => 'palette'],
        ];
        foreach ($interests as$it) {
            Interest::updateOrCreate(['slug' => $it['slug']],$it);
        }

        User::where('email', 'admin@dolan-smg.id')->first()
            ->interests()->syncWithoutDetaching(
                Interest::whereIn('slug', ['kuliner', 'sejarah'])->pluck('id')
            );

        $wishlist = Collection::updateOrCreate(
            ['user_id' => $dina->id, 'name' => 'Wishlist Akhir Pekan'],
            ['icon' => 'bookmark']
        );
        $wishlist->destinations()->syncWithoutDetaching([$bySlug['candi-gedong-songo'], $bySlug['curug-kali-pancur'],$bySlug['museum-kereta-ambarawa']]);

        $visited = Collection::updateOrCreate(
            ['user_id' => $dina->id, 'name' => 'Sudah Dikunjungi'],
            ['icon' => 'check_circle']
        );
        $visited->destinations()->syncWithoutDetaching([$bySlug['kota-lama'], $bySlug['lawang-sewu'],$bySlug['lumpia-gang-lombok']]);

        $trip = Collection::updateOrCreate(
            ['user_id' => $dina->id, 'name' => 'Rute Bandungan'],
            ['icon' => 'route']
        );
        $trip->destinations()->syncWithoutDetaching([$bySlug['umbul-sidomukti'],$bySlug['candi-gedong-songo']]);
    }
}