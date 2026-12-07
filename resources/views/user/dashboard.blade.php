
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>پنل کاربری | روان‌سنج</title>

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

        .welcome {
            background: linear-gradient(120deg, #123f36, #0b9276);
            color: white;
            border-radius: 22px;
            padding: 35px;
            position: relative;
            overflow: hidden;
        }

        .welcome::after {
            content: '';
            position: absolute;
            width: 220px;
            height: 220px;
            border: 35px solid rgba(255,255,255,.07);
            border-radius: 50%;
            left: -55px;
            top: -90px;
        }

        .content-card {
            background: white;
            border: 1px solid #edf0ef;
            border-radius: 18px;
            padding: 25px;
            height: 100%;
        }

        .test-card {
            background: white;
            border: 1px solid #e9efed;
            border-radius: 18px;
            padding: 23px;
            height: 100%;
            transition: .25s;
        }

        .test-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(20, 70, 55, .08);
            border-color: #b7ddd2;
        }

        .test-icon {
            width: 50px;
            height: 50px;
            border-radius: 15px;
            background: #e7f5f0;
            color: #07866c;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
        }

        .btn-start {
            background: #07866c;
            color: white;
            border-radius: 11px;
            padding: 10px 18px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            border: none;
        }

        .btn-start:hover {
            background: #056b57;
            color: white;
        }

        .status {
            font-size: 12px;
            border-radius: 30px;
            padding: 6px 12px;
            font-weight: 600;
        }

        .status-new {
            color: #087e69;
            background: #e6f5ef;
        }

        .status-progress {
            color: #a56a00;
            background: #fff3d8;
        }

        .status-done {
            color: #64736e;
            background: #edf0ef;
        }

        .muted {
            color: #899690;
            font-size: 13px;
        }

        .empty-state {
            text-align: center;
            padding: 55px 15px;
        }

        .empty-icon {
            width: 75px;
            height: 75px;
            border-radius: 24px;
            background: #e7f5f0;
            color: #07866c;
            font-size: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px;
        }

        @media(max-width: 576px) {
            .topbar {
                padding: 15px;
            }

            .welcome {
                padding: 25px;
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

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="btn btn-outline-secondary btn-sm rounded-pill px-3">
            <i class="bi bi-box-arrow-left ms-1"></i>
            خروج
        </button>
    </form>
</nav>

<div class="container py-5">

    <div class="welcome mb-4">
        <div class="position-relative" style="z-index:1">
            <div class="small opacity-75 mb-2">پنل اختصاصی شما</div>

            <h3 class="fw-bold mb-2">
                سلام، {{ auth()->user()->name }} 👋
            </h3>

            <p class="mb-0 opacity-75">
                به روان‌سنج خوش آمدید. آزمون موردنظر خود را انتخاب کنید.
            </p>
        </div>
    </div>

    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="content-card">
                <div class="d-flex align-items-center gap-3">
                    <div class="test-icon">
                        <i class="bi bi-clipboard2-check"></i>
                    </div>
                    <div>
                        <div class="muted">تعداد آزمون‌ها</div>
                        <h4 class="fw-bold mb-0">{{ $questionnaires->count() }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="content-card">
                <div class="d-flex align-items-center gap-3">
                    <div class="test-icon">
                        <i class="bi bi-check2-circle"></i>
                    </div>
                    <div>
                        <div class="muted">آزمون‌های تکمیل‌شده</div>
                        <h4 class="fw-bold mb-0">
                            {{ $questionnaires->filter(fn($q) => $q->attempts->first()?->status === 'submitted')->count() }}
                        </h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="content-card">
                <div class="d-flex align-items-center gap-3">
                    <div class="test-icon">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <div>
                        <div class="muted">آزمون‌های در انتظار</div>
                        <h4 class="fw-bold mb-0">
                            {{ $questionnaires->filter(fn($q) => !$q->attempts->first() || $q->attempts->first()->status === 'in_progress')->count() }}
                        </h4>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="fw-bold mb-1">آزمون‌های من</h5>
            <div class="muted">آزمون‌های فعال و قابل شرکت</div>
        </div>
    </div>

    <div class="row g-3">

        @forelse($questionnaires as $questionnaire)

            @php
                $attempt = $questionnaire->attempts->first();
            @endphp

            <div class="col-md-6 col-lg-4">
                <div class="test-card">

                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="test-icon">
                            <i class="bi bi-journal-text"></i>
                        </div>

                        @if(!$attempt)
                            <span class="status status-new">آماده شروع</span>
                        @elseif($attempt->status === 'in_progress')
                            <span class="status status-progress">نیمه‌تمام</span>
                        @else
                            <span class="status status-done">تکمیل‌شده</span>
                        @endif
                    </div>

                    <h6 class="fw-bold mb-2">
                        {{ $questionnaire->title }}
                    </h6>

                    <p class="muted mb-3">
                        {{ $questionnaire->description ?: 'برای مشاهده و شرکت در این آزمون، روی دکمه زیر کلیک کنید.' }}
                    </p>

                    <div class="d-flex gap-3 muted mb-4">
                        <span>
                            <i class="bi bi-list-check ms-1"></i>
                            {{ $questionnaire->questions_count }} سؤال
                        </span>

                        @if($questionnaire->duration_minutes)
                            <span>
                                <i class="bi bi-clock ms-1"></i>
                                {{ $questionnaire->duration_minutes }} دقیقه
                            </span>
                        @endif
                    </div>

                    @if(!$attempt)
                        <form action="{{ route('user.questionnaires.start', $questionnaire) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-start w-100">
                                شروع آزمون
                                <i class="bi bi-arrow-left me-1"></i>
                            </button>
                        </form>
                    @elseif($attempt->status === 'in_progress')
                        <a href="{{ route('user.attempts.show', $attempt) }}"
                           class="btn-start w-100 text-center">
                            ادامه آزمون
                            <i class="bi bi-arrow-left me-1"></i>
                        </a>
                    @else
                        <button class="btn btn-light w-100 rounded-3 text-secondary" disabled>
                            <i class="bi bi-check-circle ms-1"></i>
                            آزمون انجام شده است
                        </button>
                    @endif

                </div>
            </div>

        @empty

            <div class="col-12">
                <div class="content-card empty-state">
                    <div class="empty-icon">
                        <i class="bi bi-clipboard2-x"></i>
                    </div>

                    <h5 class="fw-bold">هنوز آزمونی در دسترس نیست!</h5>

                    <p class="muted mb-0">
                        در حال حاضر آزمون فعالی برای شما تعریف نشده است.
                    </p>
                </div>
            </div>

        @endforelse

    </div>

    <div class="text-center muted mt-5">
        روان‌سنج | سامانه ارزیابی و سنجش روان‌شناختی
    </div>

</div>

</body>
</html>
