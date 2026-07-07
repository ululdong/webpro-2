<?php

namespace App\Http\Controllers;

class BantuanController extends Controller
{
    public function index()
    {
        $faq = [
            [
                'pertanyaan' => 'Apakah laporan anonim tetap bisa saya pantau?',
                'jawaban' => 'Ya. Laporan anonim tetap muncul di menu Laporan Saya milik pembuatnya, tetapi identitas pelapor dan nama korban dirahasiakan dari BK dan siswa lain.',
            ],
            [
                'pertanyaan' => 'Apakah laporan siswa lain terlihat di dashboard saya?',
                'jawaban' => 'Ya. Dashboard siswa menampilkan aktivitas laporan bersama. Namun detail pelacakan dan histori pesan hanya tersedia untuk laporan yang Anda buat.',
            ],
            [
                'pertanyaan' => 'Bagaimana cara mengirim pesan terkait laporan?',
                'jawaban' => 'Buka Laporan Saya, pilih laporan, lalu gunakan bagian Pesan Kasus. Jika laporan anonim, pesan Anda akan tampil sebagai Pelapor Anonim.',
            ],
            [
                'pertanyaan' => 'Kapan saya bisa mengirim pesan ke konselor BK?',
                'jawaban' => 'Pesan kasus dapat dikirim setelah laporan ditugaskan kepada konselor BK oleh Admin BK.',
            ],
            [
                'pertanyaan' => 'Apa arti status Tidak Valid?',
                'jawaban' => 'Status Tidak Valid digunakan saat laporan tidak cukup relevan, tidak lengkap, atau tidak dapat ditindaklanjuti sebagai kasus perundungan.',
            ],
            [
                'pertanyaan' => 'Bisakah saya melaporkan atas nama orang lain?',
                'jawaban' => 'Bisa. Pilih jenis korban Siswa lain atau Beberapa korban saat membuat laporan dengan identitas.',
            ],
        ];

        $kontak = [
            ['nama' => 'Keamanan Kampus', 'nomor' => '+62 21-911-0001', 'jam' => '24/7'],
            ['nama' => 'Hotline Konseling BK', 'nomor' => '+62 21-482-0002', 'jam' => 'Sen-Jum 08:00-20:00'],
            ['nama' => 'Layanan Krisis Teks', 'nomor' => 'Kirim BANTU ke 1500454', 'jam' => '24/7'],
            ['nama' => 'Helpline Anti-Perundungan', 'nomor' => '+62 21-255-0003', 'jam' => '24/7'],
        ];

        return view('siswa.bantuan', compact('faq', 'kontak'));
    }
}
