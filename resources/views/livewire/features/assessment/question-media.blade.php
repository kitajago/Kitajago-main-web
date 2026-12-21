@if ($question->image_path)
    <img src="{{ route('lms.question.media', [$question, 'image']) }}" alt="Gambar untuk soal" class="my-3 max-h-72 max-w-full rounded-xl object-contain" loading="lazy">
@endif
@if ($question->audio_path)
    <audio class="my-3 max-w-full" controls preload="none" src="{{ route('lms.question.media', [$question, 'audio']) }}"></audio>
@endif
