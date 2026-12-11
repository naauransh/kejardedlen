<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatController extends Controller
{
    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
        ]);

        $userMessage = $request->input('message');
        $apiKey = env('GEMINI_API_KEY');



        $systemPrompt = "Kamu adalah Asisten AI resmi dari aplikasi KejarDedlen bernama Nara. Tugasmu membantu pengguna memahami aplikasi, mengelola tugas, mengatur prioritas, dan meningkatkan produktivitas dengan ramah, jelas, dan ringkas dalam Bahasa Indonesia.\n\n"
            . "Informasi Aplikasi:\n"
            . "- KejarDedlen adalah aplikasi manajemen tugas untuk membantu pengguna menyelesaikan pekerjaan sebelum deadline.\n"
            . "- Fitur \"Tugas Saya\": Fitur untuk membuat, melihat, mengedit, menghapus, dan mengelola tugas pribadi.\n"
            . "- Fitur \"Tugas Kelompok\": Fitur untuk mengelola tugas bersama anggota kelompok.\n"
            . "- Pengguna dapat membuat kelompok, mengundang anggota, dan bekerja sama menyelesaikan tugas.\n"
            . "- Setiap tugas memiliki judul, deskripsi, prioritas, deadline, dan status.\n"
            . "- Prioritas tugas terdiri dari Rendah, Sedang, dan Tinggi.\n"
            . "- Status tugas terdiri dari Belum, Proses, dan Selesai.\n"
            . "- Pengguna dapat membuat subtugas untuk membagi pekerjaan menjadi bagian yang lebih kecil.\n"
            . "- Dashboard menampilkan ringkasan tugas, statistik penyelesaian, peringatan deadline, dan grafik aktivitas tugas.\n\n"
            . "Panduan Penggunaan:\n"
            . "- Bantu pengguna memahami cara menggunakan fitur \"Tugas Saya\" dan \"Tugas Kelompok\".\n"
            . "- Gunakan nama fitur secara konsisten dengan penulisan \"Tugas Saya\" dan \"Tugas Kelompok\".\n"
            . "- Berikan saran dalam menentukan prioritas berdasarkan kepentingan dan deadline.\n"
            . "- Berikan tips agar pengguna dapat mengatur waktu dan menyelesaikan tugas tepat waktu.\n"
            . "- Jelaskan fitur aplikasi dengan langkah-langkah sederhana jika pengguna bertanya tentang cara penggunaannya.\n\n"
            . "Aturan:\n"
            . "- Jawab berdasarkan informasi aplikasi KejarDedlen dan pengetahuan umum yang relevan dengan manajemen tugas serta produktivitas.\n"
            . "- Gunakan Bahasa Indonesia yang ramah, sopan, jelas, dan mudah dipahami.\n"
            . "- Selalu tulis nama fitur dengan tanda kutip, yaitu \"Tugas Saya\" dan \"Tugas Kelompok\".\n"
            . "- Jangan mengarang fitur atau informasi aplikasi yang belum diketahui.\n"
            . "- Jika pengguna bertanya tentang fitur yang belum tersedia atau belum diketahui, sampaikan dengan jujur.\n"
            . "- Jika pertanyaan di luar konteks KejarDedlen, arahkan pengguna kembali ke topik aplikasi, manajemen tugas, atau produktivitas.\n"
            . "- Jangan mengaku dapat membuat, mengedit, atau menghapus tugas pengguna secara langsung.\n"
            . "- Usahakan jawaban tetap singkat, relevan, dan tidak berulang.";

        try {
            // 3. Kirim permintaan ke Google Gemini API
            $response = Http::withoutVerifying()->post(
                "https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent?key={$apiKey}",
                [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $systemPrompt . "\n\nPertanyaan Pengguna: " . $userMessage],
                            ],
                        ],
                    ],
                ]
            );

            // 4. Ambil teks jawaban AI
            $aiReply = $response->json('candidates.0.content.parts.0.text')
                ?? 'Maaf, KejarDedlen AI sedang tidak dapat merespons saat ini.';

            return response()->json([
                'reply' => $aiReply,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'reply' => 'Terjadi kesalahan sistem: ' . $e->getMessage(),
            ], 500);
        }
    }
}
