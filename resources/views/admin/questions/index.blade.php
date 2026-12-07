
@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <a href="{{ route('admin.questionnaires.index') }}"
               class="text-decoration-none small">
                <i class="bi bi-arrow-right"></i>
                بازگشت به آزمون‌ها
            </a>

            <h4 class="fw-bold mt-2 mb-1">مدیریت سؤال‌ها</h4>

            <p class="text-muted mb-0">
                آزمون: {{ $questionnaire->title }}
            </p>
        </div>

        <a href="{{ route('admin.questionnaires.questions.create', $questionnaire) }}"
           class="btn btn-primary-custom">
            <i class="bi bi-plus-lg me-1"></i>
            افزودن سؤال جدید
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif


    @if($isLocked)
        <div class="alert alert-warning border-0 rounded-4">
            <i class="bi bi-lock-fill ms-2"></i>
            این پرسشنامه قفل شده است؛ زیرا حداقل یک کاربر آزمون را شروع کرده است.
            امکان افزودن، ویرایش یا حذف سؤالات وجود ندارد.
        </div>
    @else
        <div class="alert alert-success border-0 rounded-4">
            <i class="bi bi-unlock-fill ms-2"></i>
            امکان مدیریت سؤالات این پرسشنامه فعال است.
        </div>
    @endif


    <div class="panel-card">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">فهرست سؤال‌ها</h5>

            <span class="badge bg-light text-dark">
            {{ $questionnaire->questions()->count() }} سؤال
        </span>
        </div>

        @forelse($questions as $question)
            <div class="border rounded-3 p-3 mb-3">

                <div class="d-flex justify-content-between align-items-start gap-3">

                    <div class="flex-grow-1">
                        <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge bg-success-subtle text-success">
                            سؤال {{ $question->sort_order }}
                        </span>
                        </div>

                        <div class="fw-bold mb-3">
                            {{ $question->question_text }}
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            @foreach($question->options as $option)
                                <span class="badge bg-light text-dark border p-2">
                                {{ $option->option_text }}
                            </span>
                            @endforeach
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.questionnaires.questions.edit', [$questionnaire, $question]) }}"
                           class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i>
                        </a>

                        <form method="POST"
                              action="{{ route('admin.questionnaires.questions.destroy', [$questionnaire, $question]) }}"
                              onsubmit="return confirm('از حذف این سؤال مطمئن هستید؟')">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>

                </div>

            </div>
        @empty
            <div class="text-center py-5 text-muted">
                <i class="bi bi-journal-plus fs-1 d-block mb-3"></i>
                هنوز سؤالی برای این آزمون ثبت نشده است.
            </div>
        @endforelse

        <div class="mt-3">
            {{ $questions->links('pagination::bootstrap-5') }}
        </div>

    </div>

@endsection
