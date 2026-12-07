
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>جزئیات پاسخ‌ها | روان‌سنج</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * { font-family: 'Vazirmatn', sans-serif; }

        body {
            background: #f4f7f6;
            color: #243b35;
        }

        .topbar {
            background: white;
            padding: 18px 30px;
            border-bottom: 1px solid #edf0ef;
        }

        .brand {
            color: #087e69;
            font-size: 22px;
            font-weight: 800;
        }

        .main-container {
            max-width: 900px;
        }

        .info-card, .question-card {
            background: white;
            border: 1px solid #e9efed;
            border-radius: 18px;
            padding: 25px;
        }

        .question-number {
            width: 40px;
            height: 40px;
            border-radius: 13px;
            background: #e7f5f0;
            color: #087e69;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            flex-shrink: 0;
        }

        .answer-box {
            background: #eaf6f1;
            border: 1px solid #cce8dc;
            border-radius: 12px;
            padding: 14px 16px;
            color: #087e69;
            margin-top: 15px;
        }

        .muted {
            color: #899690;
            font-size: 13px;
        }

        .status {
            font-size: 12px;
            border-radius: 30px;
            padding: 6px 12px;
            font-weight: 600;
        }

        .status-done {
            background: #e6f5ef;
            color: #087e69;
        }

        .status-progress {
            background: #fff3d8;
            color: #a56a00;
        }
    </style>
</head>

<body>

<nav class="topbar d-flex justify-content-between align-items-center">
    <div class="brand">
        <i class="bi bi-stars"></i>
        روان‌سنج
    </div>

    <a href="{{ route('admin.results.index') }}"
       class="btn btn-outline-secondary btn-sm rounded-pill px-3">
        <i class="bi bi-arrow-right ms-1"></i>
        بازگشت به نتایج
    </a>
</nav>

<div class="container main-container py-5">

    <div class="mb-4">
        <h4 class="fw-bold mb-2">جزئیات شرکت در آزمون</h4>
        <p class="muted mb-0">
            مشاهده پاسخ‌های ثبت‌شده توسط شرکت‌کننده
        </p>
    </div>

    <div class="info-card mb-4">

        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
            <div>
                <div class="muted mb-2">شرکت‌کننده</div>
                <h5 class="fw-bold mb-3">
                    {{ $attempt->user->name ?? 'کاربر حذف‌شده' }}
                </h5>

                <div class="muted mb-2">عنوان آزمون</div>
                <div class="fw-semibold">
                    {{ $attempt->questionnaire->title ?? 'آزمون حذف‌شده' }}
                </div>
            </div>

            <div>
                @if($attempt->status === 'submitted')
                    <span class="status status-done">تکمیل‌شده</span>
                @else
                    <span class="status status-progress">نیمه‌تمام</span>
                @endif
            </div>
        </div>

        <hr class="my-4">

        <div class="row g-3">
            <div class="col-md-4">
                <div class="muted mb-1">تاریخ شروع</div>
                <strong>
                    {{ $attempt->started_at?->format('Y/m/d H:i') ?? '---' }}
                </strong>
            </div>

            <div class="col-md-4">
                <div class="muted mb-1">تاریخ ثبت نهایی</div>
                <strong>
                    {{ $attempt->submitted_at?->format('Y/m/d H:i') ?? '---' }}
                </strong>
            </div>

            <div class="col-md-4">
                <div class="muted mb-1">تعداد پاسخ‌ها</div>
                <strong>{{ $attempt->answers->count() }}</strong>
            </div>
        </div>

    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">پاسخ‌های شرکت‌کننده</h5>
        <span class="muted">
            {{ $attempt->answers->count() }} پاسخ ثبت‌شده
        </span>
    </div>

    @php
        $answers = $attempt->answers->keyBy('question_id');
    @endphp

    @foreach($attempt->questionnaire->questions as $index => $question)

        @php
            $answer = $answers->get($question->id);
        @endphp

        <div class="question-card mb-3">

            <div class="d-flex align-items-start gap-3">
                <div class="question-number">
                    {{ $index + 1 }}
                </div>

                <div class="flex-grow-1">
                    <div class="muted mb-2">
                        سؤال {{ $index + 1 }}
                    </div>

                    <div class="fw-bold">
                        {{ $question->question_text }}
                    </div>

                    @if($answer && $answer->option)
                        <div class="answer-box">
                            <div class="small mb-1">
                                <i class="bi bi-check-circle ms-1"></i>
                                پاسخ انتخاب‌شده
                            </div>
                            <strong>{{ $answer->option->option_text }}</strong>
                        </div>
                    @else
                        <div class="alert alert-warning mt-3 mb-0 py-2">
                            این سؤال هنوز پاسخ داده نشده است.
                        </div>
                    @endif
                </div>
            </div>

        </div>

    @endforeach

</div>

</body>
</html>
