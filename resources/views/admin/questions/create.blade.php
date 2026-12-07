
@extends('layouts.admin')

@section('content')

    <div class="mb-4">
        <a href="{{ route('admin.questionnaires.questions.index', $questionnaire) }}"
           class="text-decoration-none small">
            <i class="bi bi-arrow-right"></i>
            بازگشت به سؤال‌ها
        </a>

        <h4 class="fw-bold mt-2 mb-1">افزودن سؤال جدید</h4>

        <p class="text-muted mb-0">
            آزمون: {{ $questionnaire->title }}
        </p>
    </div>

    <div class="panel-card">

        <form method="POST"
              action="{{ route('admin.questionnaires.questions.store', $questionnaire) }}">

            @csrf

            <div class="mb-4">
                <label class="form-label fw-bold">متن سؤال</label>

                <textarea name="question_text"
                          class="form-control"
                          rows="4"
                          placeholder="متن سؤال را اینجا وارد کنید..."
                          required>{{ old('question_text') }}</textarea>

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
                       value="{{ old('sort_order', $questionnaire->questions()->count() + 1) }}"
                       required>

                <small class="text-muted">
                    شماره‌ای که سؤال با آن در آزمون نمایش داده می‌شود.
                </small>

                @error('sort_order')
                <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">گزینه‌های پاسخ</label>

                @foreach($optionLabels as $label)
                    <div class="border rounded-3 p-3 mb-2 bg-light">
                        <i class="bi bi-circle-fill text-success me-2"></i>
                        {{ $label }}
                    </div>
                @endforeach

                <small class="text-muted">
                    این گزینه‌ها به‌صورت ثابت برای تمام سؤال‌ها ثبت می‌شوند.
                </small>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary-custom">
                    <i class="bi bi-check-lg me-1"></i>
                    ثبت سؤال
                </button>

                <a href="{{ route('admin.questionnaires.questions.index', $questionnaire) }}"
                   class="btn btn-light">
                    انصراف
                </a>
            </div>

        </form>

    </div>

@endsection
