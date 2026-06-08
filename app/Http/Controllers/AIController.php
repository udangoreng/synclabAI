<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Models\Modul;
use App\Models\Pretest;
use App\Models\Question;
use App\Models\Flashcard;
use App\Models\FlashcardProgress;

class AiController extends Controller
{
    // Masukkan URL service Python FastAPI kamu
    private $baseUrl = 'http://127.0.0.1:8000';

    /**
     * 1. TRIGGER GENERATE AI (Flashcard & Soal) dari PDF Modul
     */
    public function generateFromModul(int $id_modul)
    {
        $modul = Modul::findOrFail($id_modul);
        
        // Sesuaikan dengan letak penyimpanan PDF di project kamu (misal di folder public storage)
        $filePath = storage_path('app/public/' . $modul->filepath);

        if (!file_exists($filePath)) {
            return redirect()->back()->with('error', 'File PDF Modul tidak ditemukan di server.');
        }

        $fileContent = file_get_contents($filePath);
        $fileName = basename($filePath);

        // --- PROSES A: Ambil Flashcard dari FastAPI ---
        $responseFlashcard = Http::attach('file', $fileContent, $fileName)
                                 ->post($this->baseUrl . '/generate-flashcards');

        if ($responseFlashcard->successful()) {
            $flashcards = $responseFlashcard->json();
            foreach ($flashcards as $card) {
                Flashcard::create([
                    'id_modul' => $modul->id,
                    'front'    => $card['front'],
                    'back'     => $card['back'],
                ]);
            }
        }

        // --- PROSES B: Ambil Soal Kuis dari FastAPI ---
        $responseQuiz = Http::attach('file', $fileContent, $fileName)
                             ->post($this->baseUrl . '/generate-quiz');

        if ($responseQuiz->successful()) {
            $quizzesFromAi = $responseQuiz->json();

            // Buat rangkuman Kuis Utama di Pertemuan ini
            $pretest = Pretest::create([
                'id_pertemuan' => $modul->id_pertemuan, // Mengambil relasi id_pertemuan dari modul
                'judul_kuis'   => 'Pretest Otomatis - ' . $modul->judul_modul,
            ]);

            foreach ($quizzesFromAi as $q) {
                Question::create([
                    'id_quiz'        => $pretest->id,
                    'question_text'  => $q['question_text'],
                    'option_a'       => $q['option_a'],
                    'option_b'       => $q['option_b'],
                    'option_c'       => $q['option_c'],
                    'option_d'       => $q['option_d'],
                    'correct_option' => $q['correct_option'],
                ]);
            }
        }

        return redirect()->back()->with('success', 'Fitur AI Flashcard dan Kuis berhasil dibuat!');
    }

    /**
     * 2. LOGIKA SPACED REPETITION SYSTEM (SM-2 ALGORITMA)
     * Dipanggil ketika Siswa mengklik rating ingatan mereka (skor 0-5)
     */
    public function reviewFlashcard(Request $request, int $id_flashcard)
    {
        $request->validate([
            'score' => 'required|integer|between:0|5' // 0 = Lupa total, 5 = Sangat ingat
        ]);

        $userId = Auth::id();
        $score = $request->score;

        // Ambil data progress atau buat baru jika siswa pertama kali melihat kartu ini
        $progress = FlashcardProgress::firstOrCreate(
            ['id_user' => $userId, 'id_flashcard' => $id_flashcard],
            ['interval' => 1, 'ease_factor' => 2.5, 'repetitions' => 0]
        );

        $ef = $progress->ease_factor;
        $rep = $progress->repetitions;
        $interval = $progress->interval;

        // Implementasi Aturan Matematika Algoritma SM-2
        if ($score >= 3) { // Jika siswa menjawab benar/ingat (skor 3, 4, 5)
            if ($rep == 0) {
                $interval = 1;
            } elseif ($rep == 1) {
                $interval = 6;
            } else {
                $interval = round($interval * $ef);
            }
            $rep++;
        } else { // Jika siswa menjawab salah/lupa (skor 0, 1, 2)
            $rep = 0;
            $interval = 1;
        }

        // Koreksi Rumus Ease Factor (Faktor Kemudahan Kartu)
        $ef = $ef + (0.1 - (5 - $score) * (0.08 + (5 - $score) * 0.02));
        if ($ef < 1.3) {
            $ef = 1.3; // Batas minimal ease factor agar tidak stuck berkali-kali
        }

        // Simpan pembaruan jadwal ke database
        $progress->update([
            'interval'         => $interval,
            'ease_factor'      => $ef,
            'repetitions'      => $rep,
            'next_review_date' => now()->addDays($interval)->toDateString(),
        ]);

        return response()->json([
            'message' => 'Progress review kartu berhasil diperbarui!',
            'next_review' => $interval . ' hari lagi'
        ]);
    }
}