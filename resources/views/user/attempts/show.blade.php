
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>شرکت در آزمون | روان‌سنج</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * {
            font-family: 'Vazirmatn', sans-serif;
        }

        body {
            background: #f4f7f6;
            color: #243b35;
        }

        .topbar {
            background: white;
            padding: 17px 30px;
            border-bottom: 1px solid #edf0ef;
        }

        .brand {
            color: #087e69;
            font-size: 22px;
            font-weight: 800;
        }

        .main-container {
            max-width: 950px;
        }

        .intro-card {
            background: linear-gradient(120deg, #123f36, #0b9276);
            color: white;
            border-radius: 22px;
            padding: 30px;
        }

        .timer-card {
            background: white;
            border: 1px solid #e9efed;
            border-radius: 18px;
            padding: 20px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }

        .timer-display {
            font-size: 30px;
            font-weight: 800;
            color: #07866c;
            direction: ltr;
            font-variant-numeric: tabular-nums;
        }

        .timer-card.warning {
            background: #fff8e9;
            border-color: #f5d28a;
        }

        .timer-card.warning .timer-display {
            color: #d58a00;
        }

        .timer-card.danger {
            background: #fff0f0;
            border-color: #f3b4b4;
        }

        .timer-card.danger .timer-display {
            color: #dc3545;
        }

        .timer-card.danger .timer-icon {
            color: #dc3545;
        }

        .timer-icon {
            font-size: 27px;
            color: #07866c;
        }

        .timer-blink {
            animation: timerBlink 1s infinite;
        }

        @keyframes timerBlink {
            50% {
                opacity: .35;
            }
        }

        .question-card {
            background: white;
            border: 1px solid #e9efed;
            border-radius: 18px;
            padding: 25px;
            scroll-margin-top: 25px;
        }

        .question-number {
            width: 40px;
            height: 40px;
            border-radius: 13px;
            background: #e7f5f0;
            color: #07866c;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
        }

        .answer-option {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            border: 1px solid #e8eeeb;
            border-radius: 12px;
            margin-top: 10px;
            cursor: pointer;
            transition: .2s;
        }

        .answer-option:hover {
            background: #f5faf8;
            border-color: #9acdbd;
        }

        .answer-option:has(input:checked) {
            background: #eaf6f1;
            border-color: #07866c;
        }

        .answer-option input {
            width: 18px;
            height: 18px;
            accent-color: #07866c;
            flex-shrink: 0;
        }

        .progress {
            height: 9px;
            background: #e8efec;
            border-radius: 20px;
        }

        .progress-bar {
            background: #07866c;
            border-radius: 20px;
        }

        .btn-main {
            background: #07866c;
            color: white;
            border: none;
            border-radius: 11px;
            padding: 11px 22px;
            font-weight: 600;
        }

        .btn-main:hover {
            background: #056b57;
            color: white;
        }

        .btn-main:disabled {
            background: #aabbb5;
            cursor: not-allowed;
        }

        .muted {
            color: #899690;
            font-size: 13px;
        }

        .save-hint {
            color: #07866c;
            font-size: 12px;
        }

        @media(max-width: 576px) {
            .topbar {
                padding: 15px;
            }

            .intro-card {
                padding: 23px;
            }

            .question-card {
                padding: 19px;
            }

            .timer-card {
                padding: 17px;
            }

            .timer-display {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

<nav class="topbar d-flex justify-content-between align-items-center">
    <div class="brand">
        <i class="bi bi-stars"></i>
        روان‌سنج
    </div>

    <a href="{{ route('user.dashboard') }}"
       class="btn btn-outline-secondary btn-sm rounded-pill px-3">
        <i class="bi bi-arrow-right ms-1"></i>
        بازگشت
    </a>
</nav>

@php
    $questions = $attempt->questionnaire->questions;
    $answers = $attempt->answers->keyBy('question_id');
    $totalQuestions = $questions->count();
    $answeredCount = $answers->count();

    $progress = $totalQuestions > 0
        ? round(($answeredCount / $totalQuestions) * 100)
        : 0;

    $duration = $attempt->questionnaire->duration_minutes;

    $remainingSeconds = null;

    if ($duration && $attempt->started_at) {
        $deadline = $attempt->started_at->copy()->addMinutes($duration);

        $remainingSeconds = max(
            0,
            $deadline->timestamp - now()->timestamp
        );
    }
@endphp

<div class="container main-container py-4 py-md-5">

    <div class="intro-card mb-4">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
            <div>
                <div class="small opacity-75 mb-2">آزمون روان‌شناختی</div>
                <h4 class="fw-bold mb-2">
                    {{ $attempt->questionnaire->title }}
                </h4>
                <p class="mb-0 opacity-75">
                    {{ $attempt->questionnaire->description }}
                </p>
            </div>

            <div class="text-center">
                <i class="bi bi-journal-check" style="font-size:45px"></i>
            </div>
        </div>
    </div>

    @if(session('error'))
        <div class="alert alert-danger rounded-4">
            {{ session('error') }}
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success rounded-4">
            {{ session('success') }}
        </div>
    @endif

    @if($remainingSeconds !== null)

        <div class="timer-card mb-4" id="timerCard"
             data-remaining-seconds="{{ $remainingSeconds }}">

            <div class="d-flex align-items-center gap-3">
                <i class="bi bi-clock-history timer-icon"></i>

                <div>
                    <div class="fw-bold">زمان باقی‌مانده</div>
                    <div class="muted" id="timerMessage">
                        لطفاً در زمان تعیین‌شده آزمون را تکمیل کنید.
                    </div>
                </div>
            </div>

            <div class="timer-display" id="timerDisplay">
                00:00
            </div>

        </div>

        <form id="expiredForm"
              action="{{ route('user.attempts.submit', $attempt) }}"
              method="POST"
              class="d-none">
            @csrf
        </form>

    @endif

    <div class="bg-white rounded-4 p-4 mb-4 border">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <strong>پیشرفت آزمون</strong>
                <div class="muted mt-1">
                    {{ $answeredCount }} پاسخ از {{ $totalQuestions }} سؤال
                </div>
            </div>

            <strong class="text-success">{{ $progress }}٪</strong>
        </div>

        <div class="progress">
            <div class="progress-bar"
                 role="progressbar"
                 style="width: {{ $progress }}%">
            </div>
        </div>
    </div>

    @if($totalQuestions === 0)

        <div class="question-card text-center py-5">
            <i class="bi bi-exclamation-circle text-warning fs-1"></i>
            <h5 class="fw-bold mt-3">این آزمون هنوز سؤالی ندارد.</h5>
            <p class="muted mb-0">
                لطفاً بعداً دوباره مراجعه کنید.
            </p>
        </div>

    @else

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">سؤالات آزمون</h5>
            <span class="muted">لطفاً به همه سؤالات پاسخ دهید.</span>
        </div>

        @foreach($questions as $index => $question)

            @php
                $selectedOption = $answers->get($question->id)?->option_id;
            @endphp

            <div class="question-card mb-3" id="question-{{ $question->id }}">

                <div class="d-flex align-items-center gap-3 mb-4">

                    <div class="question-number">
                        {{ $index + 1 }}
                    </div>

                    <div class="flex-grow-1">
                        <div class="muted mb-1">سؤال {{ $index + 1 }}</div>
                        <div class="fw-bold">
                            {{ $question->question_text }}
                        </div>
                    </div>

                    @if($selectedOption)
                        <span class="badge rounded-pill text-bg-success">
                            پاسخ داده شده
                        </span>
                    @else
                        <span class="badge rounded-pill text-bg-light text-secondary">
                            بدون پاسخ
                        </span>
                    @endif

                </div>

                <form action="{{ route('user.attempts.answer', $attempt) }}"
                      method="POST">
                    @csrf

                    <input type="hidden"
                           name="question_id"
                           value="{{ $question->id }}">

                    @forelse($question->options as $option)

                        <label class="answer-option">
                            <input
                                type="radio"
                                name="option_id"
                                value="{{ $option->id }}"
                                {{ (int)$selectedOption === $option->id ? 'checked' : '' }}
                                onchange="this.form.submit()"
                                required
                            >

                            <span>{{ $option->option_text }}</span>
                        </label>

                    @empty

                        <div class="alert alert-warning mt-3 mb-0">
                            برای این سؤال هنوز گزینه‌ای تعریف نشده است.
                        </div>

                    @endforelse

                    <div class="text-end mt-3">
                        <span class="save-hint">
                            <i class="bi bi-shield-check ms-1"></i>
                            با انتخاب گزینه، پاسخ ذخیره می‌شود.
                        </span>
                    </div>

                </form>

            </div>

        @endforeach

        <div class="question-card mt-4">

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">

                <div>
                    <h6 class="fw-bold mb-1">پایان آزمون</h6>
                    <p class="muted mb-0">
                        پس از ثبت نهایی، امکان تغییر پاسخ‌ها وجود نخواهد داشت.
                    </p>
                </div>

                <form action="{{ route('user.attempts.submit', $attempt) }}"
                      method="POST"
                      onsubmit="return confirm('آیا از ثبت نهایی پاسخ‌های خود مطمئن هستید؟ پس از ثبت، امکان تغییر آن‌ها وجود ندارد.');">
                    @csrf

                    <button type="submit"
                            class="btn-main"
                        {{ $answeredCount !== $totalQuestions ? 'disabled' : '' }}>
                        ثبت نهایی آزمون
                        <i class="bi bi-check2-circle me-1"></i>
                    </button>

                </form>

            </div>

            @if($answeredCount !== $totalQuestions)
                <div class="text-danger small mt-3">
                    هنوز به {{ $totalQuestions - $answeredCount }} سؤال پاسخ نداده‌اید.
                </div>
            @endif

        </div>

    @endif

    <div class="text-center muted mt-5">
        روان‌سنج | سامانه ارزیابی و سنجش روان‌شناختی
    </div>

</div>

@if($remainingSeconds !== null)
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const timerCard = document.getElementById('timerCard');
            const timerDisplay = document.getElementById('timerDisplay');
            const timerMessage = document.getElementById('timerMessage');
            const expiredForm = document.getElementById('expiredForm');

            let remaining = Number(timerCard.dataset.remainingSeconds);
            let expired = false;

            const deadline = Date.now() + remaining * 1000;

            function updateTimer() {

                remaining = Math.max(
                    0,
                    Math.ceil((deadline - Date.now()) / 1000)
                );

                const minutes = Math.floor(remaining / 60);
                const seconds = remaining % 60;

                timerDisplay.textContent =
                    String(minutes).padStart(2, '0') + ':' +
                    String(seconds).padStart(2, '0');

                timerCard.classList.remove('warning', 'danger');
                timerDisplay.classList.remove('timer-blink');

                if (remaining <= 60 && remaining > 0) {

                    timerCard.classList.add('danger');
                    timerDisplay.classList.add('timer-blink');

                    timerMessage.textContent = 'هشدار! کمتر از یک دقیقه باقی مانده است.';

                } else if (remaining <= 300 && remaining > 60) {

                    timerCard.classList.add('warning');

                    timerMessage.textContent = 'توجه! زمان آزمون رو به پایان است.';

                } else {

                    timerMessage.textContent = 'لطفاً در زمان تعیین‌شده آزمون را تکمیل کنید.';

                }

                if (remaining === 0 && !expired) {

                    expired = true;

                    timerMessage.textContent = 'زمان آزمون به پایان رسید. در حال ثبت پاسخ‌ها...';

                    timerDisplay.textContent = '00:00';

                    expiredForm.submit();
                }
            }

            updateTimer();

            const timerInterval = setInterval(function () {

                updateTimer();

                if (remaining === 0) {
                    clearInterval(timerInterval);
                }

            }, 1000);

        });
    </script>
@endif

</body>
</html>
