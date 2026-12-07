
@extends('layouts.admin')

@section('content')

    <div class="mb-4">
        <a href="{{ route('admin.questionnaires.questions.index', $questionnaire) }}"
           class="text-decoration-none small">
            <i class="bi bi-arrow-right"></i>
            بازگشت به سؤال‌ها
        </a>

        <h4 class="fw-bold mt-2 mb-1">ویرایش سؤال</h4>
        <p class="text-muted mb-0">{{ $questionnaire->title }}</p>
    </div>

    <div class="panel-card">

        <form method="POST"
              action="{{ route('admin.questionnaires.questions.update', [$questionnaire, $question]) }}">

            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="form-label fw-bold">متن سؤال</label>

                <textarea name="question_text"
                          class="form-control"
                          rows="4"
                          required>{{ old('question_text', $question->question_text) }}</textarea>

                @error('question_text')
                <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">ترتیب نمایش سؤال</label>

                <input type="number"
                       name="sort_order"
                       class="form-control"
                       min="1"
                       value="{{ old('sort_order', $question->sort_order) }}"
                       required>

                @error('sort_order')
                <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">گزینه‌های پاسخ</label>

                @foreach($question->options as $option)
                    <div class="border rounded-3 p-3 mb-2 bg-light">
                        <i class="bi bi-circle-fill text-success me-2"></i>
                        {{ $option->option_text }}
                    </div>
                @endforeach
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary-custom">
                    <i class="bi bi-check-lg me-1"></i>
                    ذخیره تغییرات
                </button>

                <a href="{{ route('admin.questionnaires.questions.index', $questionnaire) }}"
                   class="btn btn-light">
                    انصراف
                </a>
            </div>

        </form>

    </div>

@endsection
