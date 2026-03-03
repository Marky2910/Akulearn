<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\MataKuliah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Smalot\PdfParser\Parser;
use PhpOffice\PhpWord\IOFactory as WordIO;
use PhpOffice\PhpPresentation\IOFactory as PptIO;




class QuizController extends Controller
{
    /**
     * ===============================
     * LIST QUIZ
     * ===============================
     */
    public function index()
    {
        $quiz = Quiz::with('mataKuliah')->latest()->get();
        return view('admin.quiz.index', compact('quiz'));
    }

    /**
     * ===============================
     * FORM CREATE
     * ===============================
     */
    public function create()
    {
        $mataKuliah = MataKuliah::all();
        return view('admin.quiz.create', compact('mataKuliah'));
    }

    /**
     * ===============================
     * STORE QUIZ
     * ===============================
     */
    public function store(Request $request)
    {
        $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliah,id',
            'judul'          => 'required|string|max:255',
            'kategori'       => 'required|in:pre,post',
        ]);

        $questions = $request->questions ?? [];
        $maxSoal = $request->kategori === 'pre' ? 10 : 20;

        if (count($questions) > $maxSoal) {
            return back()->with('error', 'Jumlah soal melebihi batas maksimal!');
        }

        $quiz = Quiz::create([
            'mata_kuliah_id' => $request->mata_kuliah_id,
            'judul'          => $request->judul,
            'kategori'       => $request->kategori,
        ]);

        $this->saveQuestions($quiz, $questions);

        return redirect()->route('admin.quiz.index')
            ->with('success', 'Quiz berhasil dibuat');
    }

    /**
     * ===============================
     * DETAIL QUIZ (FIX ERROR)
     * ===============================
     */
    public function show(Quiz $quiz)
    {
        $quiz->load('mataKuliah', 'questions.options');
        return view('admin.quiz.show', compact('quiz'));
    }

    /**
     * ===============================
     * FORM EDIT
     * ===============================
     */
    public function edit(Quiz $quiz)
    {
        $mataKuliah = MataKuliah::all();
        $quiz->load('questions.options');

        return view('admin.quiz.edit', compact('quiz', 'mataKuliah'));
    }

    /**
     * ===============================
     * UPDATE QUIZ
     * ===============================
     */
    public function update(Request $request, Quiz $quiz)
    {
        $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliah,id',
            'judul'          => 'required|string|max:255',
            'kategori'       => 'required|in:pre,post',
        ]);

        $questions = $request->questions ?? [];
        $maxSoal = $request->kategori === 'pre' ? 10 : 20;

        if (count($questions) > $maxSoal) {
            return back()->with('error', 'Jumlah soal melebihi batas maksimal!');
        }

        $quiz->update([
            'mata_kuliah_id' => $request->mata_kuliah_id,
            'judul'          => $request->judul,
            'kategori'       => $request->kategori,
        ]);

        // Hapus soal lama
        $quiz->questions()->each(function ($question) {
            $question->options()->delete();
            $question->delete();
        });

        // Simpan ulang
        $this->saveQuestions($quiz, $questions);

        return redirect()->route('admin.quiz.edit', $quiz->id)
            ->with('success', 'Quiz berhasil diperbarui!');
    }

    /**
     * ===============================
     * DELETE QUIZ
     * ===============================
     */
    public function destroy(Quiz $quiz)
    {
        $quiz->questions()->each(function ($question) {
            $question->options()->delete();
            $question->delete();
        });

        $quiz->delete();

        return redirect()->route('admin.quiz.index')
            ->with('success', 'Quiz berhasil dihapus');
    }

    /**
     * ===============================
     * GENERATE QUIZ DENGAN GEMINI
     * ===============================
     */

    public function generateWithGemini(Request $request) 
    {
        set_time_limit(300); // Izinkan proses berjalan selama 5 menit (300 detik)
        
        $request->validate([
            'file' => 'required|file|max:70360', // Max 70MB
            'kategori' => 'required|in:pre,post'
        ]);

        try {
            $file = $request->file('file');
            $extension = strtolower($file->getClientOriginalExtension());
            $content = "";

            // --- 1. EXTRAKSI TEKS ---
            if ($extension === 'pdf') {
                $parser = new Parser();
                $pdf = $parser->parseFile($file->getRealPath());
                $content = $pdf->getText();
            } elseif (in_array($extension, ['docx', 'doc'])) {
                $phpWord = WordIO::load($file->getRealPath());
                foreach ($phpWord->getSections() as $section) {
                    foreach ($section->getElements() as $element) {
                        if (method_exists($element, 'getText')) { $content .= $element->getText() . " "; }
                    }
                }
            } elseif (in_array($extension, ['pptx', 'ppt'])) {
                $phpPpt = PptIO::load($file->getRealPath());
                foreach ($phpPpt->getAllSlides() as $slide) {
                    foreach ($slide->getShapeCollection() as $shape) {
                        if (method_exists($shape, 'getText')) { $content .= $shape->getText()->getPlainText() . " "; }
                    }
                }
            } else {
                $content = file_get_contents($file->getRealPath());
            }

            if (empty(trim($content))) {
                return response()->json(['success' => false, 'message' => 'Gagal membaca teks dari file.']);
            }

            // Sanitasi & Limitasi Teks
            $content = mb_convert_encoding($content, 'UTF-8', 'UTF-8');
            $content = substr(strip_tags($content), 0, 10000); 
            $maxSoal = $request->kategori === 'pre' ? 10 : 20;

            // --- 2. HIT API GROQ ---
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . config('services.groq.key'),
                'Content-Type' => 'application/json',
            ])->timeout(90)->post(config('services.groq.url'), [
                'model' => 'llama-3.3-70b-versatile',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'Anda adalah pakar akademis. Buat soal pilihan ganda dalam Bahasa Indonesia. Balas HANYA dengan format JSON murni tanpa penjelasan.'
                    ],
                    [
                        'role' => 'user',
                        'content' => "Buat $maxSoal soal pilihan ganda dari materi ini: $content. 
                        Format output: [{\"pertanyaan\":\"...\",\"options\":[{\"teks\":\"...\",\"is_correct\":true},{\"teks\":\"...\",\"is_correct\":false}]}]"
                    ]
                ],
                'response_format' => ['type' => 'json_object']
            ]);

            if (!$response->successful()) {
                throw new \Exception("Gagal menghubungi AI: " . $response->status());
            }

            $data = $response->json();
            $rawJson = $data['choices'][0]['message']['content'];
            $decoded = json_decode($rawJson, true);

            // Menangani kemungkinan wrapper 'questions' dari AI
            $questions = $decoded['questions'] ?? ($decoded['soal'] ?? $decoded);

            return response()->json([
                'success' => true,
                'questions' => $questions
            ]);

        } catch (\Exception $e) {
            Log::error("Generate Error: " . $e->getMessage());
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * ===============================
     * SAVE QUESTIONS
     * ===============================
     */
    private function saveQuestions($quiz, $questions)
    {
        foreach ($questions as $q) {

            if (empty($q['pertanyaan'])) continue;

            $question = $quiz->questions()->create([
                'pertanyaan' => $q['pertanyaan'],
                'tipe'       => $q['tipe'] ?? 'mcq',
            ]);

            if (isset($q['options'])) {
                foreach ($q['options'] as $opt) {

                    if (empty($opt['teks'])) continue;

                    $question->options()->create([
                        'teks'       => $opt['teks'],
                        'is_correct' => !empty($opt['is_correct']),
                    ]);
                }
            }
        }
    }
}  