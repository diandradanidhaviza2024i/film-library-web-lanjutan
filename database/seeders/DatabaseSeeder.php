<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Genre;
use App\Models\Film;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun Admin
        User::create([
            'name' => 'Admin Vault',
            'email' => 'admin@filmvault.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ]);

        // 2. Buat Kategori Genre
        $genres = [
            'Action' => Genre::create(['name' => 'Action', 'slug' => 'action']),
            'Horror' => Genre::create(['name' => 'Horror', 'slug' => 'horror']),
            'Drama' => Genre::create(['name' => 'Drama', 'slug' => 'drama']),
            'Sci-Fi' => Genre::create(['name' => 'Sci-Fi', 'slug' => 'sci-fi']),
            'Comedy' => Genre::create(['name' => 'Comedy', 'slug' => 'comedy']),
            'Thriller' => Genre::create(['name' => 'Thriller', 'slug' => 'thriller']),
            'Animation' => Genre::create(['name' => 'Animation', 'slug' => 'animation']),
        ];

        // 3. Masukkan 15 Data Film (Luar Negeri & Indonesia)
        $filmsData = [
            [
                'title' => 'Inception',
                'description' => 'Seorang pencuri profesional yang mencuri informasi rahasia dengan memasuki alam bawah sadar targetnya, kini ditugaskan untuk menanamkan ide ke dalam pikiran seorang CEO.',
                'cast' => 'Leonardo DiCaprio, Joseph Gordon-Levitt, Elliot Page, Tom Hardy',
                'release_year' => 2010,
                'rating' => 8.8,
                'genre_id' => $genres['Sci-Fi']->id,
            ],
            [
                'title' => 'The Dark Knight',
                'description' => 'Ketika ancaman yang dikenal sebagai Joker muncul dari masa lalunya yang misterius dan menciptakan kekacauan di Gotham, Batman harus menerima salah satu ujian psikologis dan fisik terbesarnya.',
                'cast' => 'Christian Bale, Heath Ledger, Aaron Eckhart, Michael Caine',
                'release_year' => 2008,
                'rating' => 9.0,
                'genre_id' => $genres['Action']->id,
            ],
            [
                'title' => 'Pengabdi Setan',
                'description' => 'Setelah ibunya meninggal karena penyakit misterius, sebuah keluarga menemukan bahwa sang ibu membuat perjanjian dengan iblis demi mendapatkan keturunan.',
                'cast' => 'Tara Basro, Bront Palarae, Ayu Laksmi, Endy Arfian',
                'release_year' => 2017,
                'rating' => 7.6,
                'genre_id' => $genres['Horror']->id,
            ],
            [
                'title' => 'The Raid: Redemption',
                'description' => 'Pasukan elit S.W.A.T. terjebak di sebuah gedung apartemen kumuh di Jakarta yang dikuasai oleh gembong narkoba kejam dan pasukan pembunuhnya.',
                'cast' => 'Iko Uwais, Joe Taslim, Yayan Ruhian, Ray Sahetapy',
                'release_year' => 2011,
                'rating' => 8.2,
                'genre_id' => $genres['Action']->id,
            ],
            [
                'title' => 'Interstellar',
                'description' => 'Sekelompok penjelajah melakukan perjalanan melalui lubang cacing di luar angkasa dalam upaya putus asa untuk memastikan kelangsungan hidup umat manusia.',
                'cast' => 'Matthew McConaughey, Anne Hathaway, Jessica Chastain, Mackenzie Foy',
                'release_year' => 2014,
                'rating' => 8.7,
                'genre_id' => $genres['Sci-Fi']->id,
            ],
            [
                'title' => 'Agak Laen',
                'description' => 'Empat sekawan penjaga rumah hantu di pasar malam yang sepi pengunjung secara tak sengaja membunuh seorang politisi. Mereka lalu mengubur jenazahnya di dalam rumah hantu tersebut.',
                'cast' => 'Bene Dion, Oki Rengga, Indra Jegel, Boris Bokir',
                'release_year' => 2024,
                'rating' => 8.5,
                'genre_id' => $genres['Comedy']->id,
            ],
            [
                'title' => 'Parasite',
                'description' => 'Keserakahan dan diskriminasi kelas mengancam hubungan simbiosis yang baru terbentuk antara keluarga kaya Park dan keluarga miskin Kim.',
                'cast' => 'Song Kang-ho, Lee Sun-kyun, Cho Yeo-jeong, Choi Woo-shik',
                'release_year' => 2019,
                'rating' => 8.5,
                'genre_id' => $genres['Thriller']->id,
            ],
            [
                'title' => 'Miracle in Cell No. 7',
                'description' => 'Adaptasi film Korea: Seorang ayah dengan keterbelakangan mental dipenjara secara tidak adil atas tuduhan pembunuhan. Rekan satu selnya berusaha menyelundupkan putrinya ke dalam sel.',
                'cast' => 'Vino G. Bastian, Graciella Abigail, Indro Warkop, Tora Sudiro',
                'release_year' => 2022,
                'rating' => 8.1,
                'genre_id' => $genres['Drama']->id,
            ],
            [
                'title' => 'Spirited Away',
                'description' => 'Dalam perjalanan ke rumah baru mereka, Chihiro dan orang tuanya menemukan taman hiburan yang ditinggalkan. Setelah orang tuanya berubah menjadi babi raksasa, Chihiro harus bekerja di dunia roh.',
                'cast' => 'Rumi Hiiragi, Miyu Irino, Mari Natsuki, Takashi Naito (Suara)',
                'release_year' => 2001,
                'rating' => 8.6,
                'genre_id' => $genres['Animation']->id,
            ],
            [
                'title' => 'KKN di Desa Penari',
                'description' => 'Enam mahasiswa yang melakukan Kuliah Kerja Nyata (KKN) di sebuah desa terpencil mengalami kejadian mistis yang mengancam nyawa mereka karena melanggar pantangan desa.',
                'cast' => 'Tissa Biani, Adinda Thomas, Achmad Megantara, Aghniny Haque',
                'release_year' => 2022,
                'rating' => 7.0,
                'genre_id' => $genres['Horror']->id,
            ],
            [
                'title' => 'Spider-Man: No Way Home',
                'description' => 'Identitas Spider-Man terungkap, Peter Parker meminta bantuan Doctor Strange. Namun, mantra yang salah justru membuka multiverse dan mendatangkan musuh dari dimensi lain.',
                'cast' => 'Tom Holland, Zendaya, Benedict Cumberbatch, Jacob Batalon',
                'release_year' => 2021,
                'rating' => 8.2,
                'genre_id' => $genres['Action']->id,
            ],
            [
                'title' => 'Laskar Pelangi',
                'description' => 'Kisah nyata tentang perjuangan dua guru dan sepuluh murid di desa Gantong, Belitung, untuk mempertahankan sekolah mereka dari ancaman penutupan.',
                'cast' => 'Cut Mini, Ikranagara, Zulfanny, Ferdian',
                'release_year' => 2008,
                'rating' => 8.0,
                'genre_id' => $genres['Drama']->id,
            ],
            [
                'title' => 'Joker',
                'description' => 'Di Gotham City, seorang komedian yang bermasalah secara mental diabaikan dan dianiaya oleh masyarakat, yang akhirnya memicu spiral turun menjadi kriminalitas dan revolusi.',
                'cast' => 'Joaquin Phoenix, Robert De Niro, Zazie Beetz, Frances Conroy',
                'release_year' => 2019,
                'rating' => 8.4,
                'genre_id' => $genres['Drama']->id,
            ],
            [
                'title' => 'Dune: Part Two',
                'description' => 'Paul Atreides bersatu dengan Chani dan Fremen saat sedang merencanakan balas dendam terhadap para konspirator yang menghancurkan keluarganya.',
                'cast' => 'Timothée Chalamet, Zendaya, Rebecca Ferguson, Javier Bardem',
                'release_year' => 2024,
                'rating' => 8.8,
                'genre_id' => $genres['Sci-Fi']->id,
            ],
            [
                'title' => 'Cek Toko Sebelah',
                'description' => 'Erwin, seorang pemuda karir, diminta oleh ayahnya untuk mengelola toko kelontong keluarga, yang membuat kakaknya, Yohan, merasa tersisih dan cemburu.',
                'cast' => 'Ernest Prakasa, Dion Wiyoko, Chew Kin Wah, Adinia Wirasti',
                'release_year' => 2016,
                'rating' => 7.9,
                'genre_id' => $genres['Comedy']->id,
            ]
        ];

        foreach ($filmsData as $film) {
            Film::create([
                'title' => $film['title'],
                'slug' => Str::slug($film['title']) . '-' . rand(100, 999),
                'description' => $film['description'],
                'cast' => $film['cast'],
                'release_year' => $film['release_year'],
                'rating' => $film['rating'],
                'genre_id' => $film['genre_id'],
                'poster_path' => null, // Biarkan null, tampilan kita sudah memiliki fallback (placeholder) jika gambar kosong
            ]);
        }
    }
}