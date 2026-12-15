@extends('seced.layout')
@section('title', $quiz->title)
@section('content')
<div class="mb-5 flex items-center justify-between">
    <div>
        <h1 class="text-xl font-bold text-slate-900">{{ $quiz->title }}</h1>
        <div class="text-xs text-slate-400 mt-0.5">Materi Belajar / {{ $quiz->lesson->module->title ?? '' }} / Kuis</div>
    </div>
    <a href="{{ route('materials') }}" class="text-xs text-blue-600 hover:underline">Kembali ke Materi</a>
</div>

<form id="quizForm" method="POST" action="{{ route('quiz.submit', $quiz->id) }}" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    @csrf
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 p-7">
        @foreach($quiz->questions as $idx => $q)
        <div class="question-slide {{ $idx === 0 ? '' : 'hidden' }}" data-index="{{ $idx }}">
            <div class="flex justify-between text-xs font-semibold mb-2">
                <span class="text-slate-700">Soal {{ $idx + 1 }} dari {{ $quiz->questions->count() }}</span>
                <span class="text-blue-600 answered-counter">0 dari {{ $quiz->questions->count() }} terjawab</span>
            </div>
            <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden mb-5">
                <div class="h-full bg-blue-600 rounded-full" style="width: {{ (($idx + 1) / max(1, $quiz->questions->count())) * 100 }}%"></div>
            </div>

            <div class="text-lg font-bold text-slate-900 mb-1">{{ $q->question }}</div>
            <p class="text-xs text-slate-400 mb-5">Pilih satu jawaban yang paling tepat.</p>

            <div class="space-y-3">
                @foreach(['A' => $q->option_a, 'B' => $q->option_b, 'C' => $q->option_c, 'D' => $q->option_d] as $opt => $text)
                <label class="flex items-center gap-3.5 p-4 rounded-xl border border-slate-200 hover:border-blue-500 cursor-pointer transition">
                    <input type="radio" name="answers[{{ $q->id }}]" value="{{ $opt }}" data-qindex="{{ $idx }}" class="quiz-radio text-blue-600">
                    <span class="font-semibold text-xs text-slate-500">{{ $opt }}</span>
                    <span class="text-slate-800 text-xs">{{ $text }}</span>
                </label>
                @endforeach
            </div>

            <div class="mt-7 flex justify-between">
                <button type="button" onclick="goSlide({{ $idx - 1 }})" {{ $idx === 0 ? 'disabled' : '' }}
                        class="px-4 py-2 rounded-lg border border-slate-200 text-xs font-medium disabled:opacity-40">
                    Soal Sebelumnya
                </button>
                @if($idx + 1 < $quiz->questions->count())
                <button type="button" onclick="goSlide({{ $idx + 1 }})"
                        class="px-4 py-2 rounded-lg bg-blue-600 text-white text-xs font-medium">
                    Soal Berikutnya →
                </button>
                @else
                <button type="submit" class="px-5 py-2 rounded-lg bg-blue-600 text-white text-xs font-medium">
                    Kumpulkan Kuis
                </button>
                @endif
            </div>
        </div>
        @endforeach
    </div>

    <div class="space-y-4">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5">
            <div class="text-sm font-bold text-slate-900 mb-3">Navigasi Soal</div>
            <div class="flex flex-wrap gap-2 mb-4">
                @foreach($quiz->questions as $idx => $q)
                <button type="button" onclick="goSlide({{ $idx }})" id="nav-btn-{{ $idx }}"
                        class="w-9 h-9 rounded-lg border text-xs font-semibold {{ $idx === 0 ? 'bg-blue-600 text-white border-blue-600' : 'border-slate-200 text-slate-600' }}">
                    {{ $idx + 1 }}
                </button>
                @endforeach
            </div>
            <button type="submit" class="w-full py-2.5 rounded-lg border border-slate-200 hover:border-blue-600 text-xs font-semibold text-slate-800">
                Kumpulkan Kuis
            </button>
        </div>

        <div class="p-4 rounded-2xl bg-blue-50/70 border border-blue-100 text-xs text-slate-600">
            <div class="font-bold text-slate-900 mb-1">Tidak perlu terburu-buru</div>
            <p>Kamu dapat meninjau setiap nomor soal sebelum mengumpulkan kuis.</p>
        </div>
    </div>
</form>

<script>
const totalSlides = {{ $quiz->questions->count() }};
let currentSlide = 0;

function goSlide(index) {
    if (index < 0 || index >= totalSlides) return;
    document.querySelectorAll('.question-slide').forEach(el => el.classList.add('hidden'));
    document.querySelector(`.question-slide[data-index="${index}"]`).classList.remove('hidden');
    currentSlide = index;
    refreshNav();
}

function refreshNav() {
    let answered = 0;
    for (let i = 0; i < totalSlides; i++) {
        const checked = document.querySelector(`input.quiz-radio[data-qindex="${i}"]:checked`);
        const btn = document.getElementById(`nav-btn-${i}`);
        if (checked) answered++;
        if (i === currentSlide) {
            btn.className = 'w-9 h-9 rounded-lg border text-xs font-semibold bg-blue-600 text-white border-blue-600';
        } else if (checked) {
            btn.className = 'w-9 h-9 rounded-lg border text-xs font-semibold bg-blue-50 text-blue-600 border-blue-200';
        } else {
            btn.className = 'w-9 h-9 rounded-lg border text-xs font-semibold border-slate-200 text-slate-600';
        }
    }
    document.querySelectorAll('.answered-counter').forEach(el => {
        el.textContent = `${answered} dari ${totalSlides} terjawab`;
    });
}

document.querySelectorAll('.quiz-radio').forEach(r => r.addEventListener('change', refreshNav));
</script>
@endsection