<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>نتیجه آزمون | روان‌سنج</title>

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

        .result-container {
            max-width: 760px;
        }

        .result-card {
            background: white;
            border: 1px solid #e9efed;
            border-radius: 22px;
            padding: 35px;
        }

        .success-icon {
            width: 90px;
            height: 90px;
            border-radius: 28px;
            background: #e4f5ed;
            color: #07866c;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 43px;
            margin: 0 auto 22px;
        }

        .stat-card {
            background: #f7faf8;
            border: 1px solid #edf1ef;
            border-radius: 15px;
            padding: 20px;
            height: 100%;
        }

        .stat-icon {
            color: #07866c;
            font-size: 22px;
            margin-bottom: 12px;
        }

        .muted {
            color: #899690;
            font-size: 13px;
        }

        .btn-main {
            background: #07866c;
            color: white;
            border: none;
            border-radius: 11px;
            padding: 12px 25px;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
        }

        .btn-main:hover {
            background: #056b57;
            color: white;
        }

        @media(max-width: 576px) {
            .topbar {
                padding: 15px;
            }

            .result-card {
                padding: 25px 18px;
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
        پنل کاربری
    </a>
</nav>

<div class="container result-container py-5">

    <div class="result-card text-center">

        <div class="success-icon">
            <i class="bi bi-check2-circle"></i>
        </div>

        <span class="badge rounded-pill text-bg-success px-3 py-2 mb-3">
            آزمون با موفقیت ثبت شد
        </span>

        <h3 class="fw-bold mb-3">
            خسته نباشید! 🌱
        </h3>

        <p class="text-secondary mb-4">
            پاسخ‌های شما با موفقیت ثبت شده‌اند.
            از اینکه در این آزمون شرکت کردید سپاسگزاریم.
        </p>

        <div class="rounded-4 p-3 mb-4" style="background:#f1f8f5">
            <div class="muted mb-2">عنوان آزمون</div>
            <h5 class="fw-bold mb-0">
                {{ $attempt->questionnaire->title }}
            </h5>
        </div>

        <div class="row g-3 text-start">

            <div class="col-6">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-question-circle"></i>
                    </div>
                    <div class="muted mb-1">تعداد سؤالات</div>
                    <h4 class="fw-bold mb-0">
                        {{ $totalQuestions }}
                    </h4>
                </div>
            </div>

            <div class="col-6">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-check2-square"></i>
                    </div>
                    <div class="muted mb-1">پاسخ‌های ثبت‌شده</div>
                    <h4 class="fw-bold mb-0">
                        {{ $answeredCount }}
                    </h4>
                </div>
            </div>

            <div class="col-6">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <div class="muted mb-1">تاریخ شروع</div>
                    <div class="fw-bold">
                        {{ $attempt->started_at?->format('Y/m/d') ?? '---' }}
                    </div>
                </div>
            </div>

            <div class="col-6">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div class="muted mb-1">تاریخ ثبت نهایی</div>
                    <div class="fw-bold">
                        {{ $attempt->submitted_at?->format('Y/m/d') ?? '---' }}
                    </div>
                </div>
            </div>

        </div>

        <div class="mt-4 p-3 rounded-4" style="background:#f7faf8">
            <i class="bi bi-info-circle text-success ms-1"></i>
            <span class="muted">
                این آزمون در حساب کاربری شما تکمیل شده است و امکان شرکت مجدد وجود ندارد.
            </span>
        </div>

        <a href="{{ route('user.dashboard') }}" class="btn-main mt-4">
            بازگشت به پنل کاربری
            <i class="bi bi-arrow-left me-1"></i>
        </a>

    </div>

    <div class="text-center muted mt-4">
        روان‌سنج | سامانه ارزیابی و سنجش روان‌شناختی
    </div>

</div>

</body>
</html>
