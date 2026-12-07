
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>نتایج آزمون‌ها | روان‌سنج</title>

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

        .main-card {
            background: white;
            border: 1px solid #e9efed;
            border-radius: 18px;
            padding: 25px;
        }

        .table th {
            color: #75857e;
            font-size: 13px;
            font-weight: 600;
            background: #f7faf8;
            white-space: nowrap;
            padding: 15px;
        }

        .table td {
            padding: 16px 15px;
            vertical-align: middle;
            font-size: 13px;
        }

        .table tbody tr:hover {
            background: #f9fcfa;
        }

        .muted {
            color: #899690;
            font-size: 13px;
        }

        .status {
            font-size: 12px;
            border-radius: 30px;
            padding: 6px 11px;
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

        .btn-view {
            background: #e7f5f0;
            color: #087e69;
            border-radius: 9px;
            padding: 7px 13px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
        }

        .btn-view:hover {
            background: #087e69;
            color: white;
        }

        .pagination {
            margin-bottom: 0;
        }

        @media(max-width: 576px) {
            .topbar { padding: 15px; }
            .main-card { padding: 15px; }
        }
    </style>
</head>

<body>

<nav class="topbar d-flex justify-content-between align-items-center">
    <div class="brand">
        <i class="bi bi-stars"></i>
        روان‌سنج
    </div>

    <a href="{{ route('admin.dashboard') }}"
       class="btn btn-outline-secondary btn-sm rounded-pill px-3">
        <i class="bi bi-arrow-right ms-1"></i>
        پنل مدیریت
    </a>
</nav>

<div class="container py-5">

    <div class="mb-4">
        <h4 class="fw-bold mb-2">نتایج آزمون‌ها</h4>
        <p class="muted mb-0">
            فهرست شرکت‌کنندگان و وضعیت آزمون‌های آن‌ها
        </p>
    </div>


    <form method="GET" action="{{ route('admin.results.index') }}" class="card border-0 shadow-sm rounded-4 p-3 mb-4">
        <div class="row g-3 align-items-end">

            <div class="col-md-4">
                <label class="form-label fw-bold">جست‌وجوی کاربر</label>
                <input type="text" name="search" class="form-control"
                       value="{{ request('search') }}"
                       placeholder="نام یا نام کاربری...">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">پرسشنامه</label>
                <select name="questionnaire" class="form-select">
                    <option value="">همه پرسشنامه‌ها</option>
                    @foreach($questionnaires as $questionnaire)
                        <option value="{{ $questionnaire->id }}"
                            @selected(request('questionnaire') == $questionnaire->id)>
                            {{ $questionnaire->title }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label fw-bold">وضعیت</label>
                <select name="status" class="form-select">
                    <option value="">همه</option>
                    <option value="submitted" @selected(request('status') === 'submitted')>
                        تکمیل‌شده
                    </option>
                    <option value="in_progress" @selected(request('status') === 'in_progress')>
                        در حال انجام
                    </option>
                </select>
            </div>

            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-success flex-fill">
                    <i class="bi bi-search"></i>
                    جست‌وجو
                </button>
                <a href="{{ route('admin.results.index') }}" class="btn btn-light border">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>

        </div>
    </form>



    <div class="main-card">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h6 class="fw-bold mb-1">فهرست شرکت‌کنندگان</h6>
                <span class="muted">
                    مجموع {{ $attempts->total() }} مورد
                </span>
            </div>

            <div class="rounded-3 px-3 py-2"
                 style="background:#e7f5f0;color:#087e69">
                <i class="bi bi-people fs-5"></i>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0">

                <thead>
                <tr>
                    <th>ردیف</th>
                    <th>نام شرکت‌کننده</th>
                    <th>عنوان آزمون</th>
                    <th>تعداد پاسخ</th>
                    <th>تاریخ شروع</th>
                    <th>وضعیت</th>
                    <th>جزئیات</th>
                </tr>
                </thead>

                <tbody>

                @forelse($attempts as $index => $attempt)

                    <tr>
                        <td>{{ $attempts->firstItem() + $index }}</td>

                        <td class="fw-semibold">
                            {{ $attempt->user->name ?? 'کاربر حذف‌شده' }}
                        </td>

                        <td>
                            {{ $attempt->questionnaire->title ?? 'آزمون حذف‌شده' }}
                        </td>

                        <td>{{ $attempt->answers_count }}</td>

                        <td>
                            {{ $attempt->started_at?->format('Y/m/d') ?? '---' }}
                        </td>

                        <td>
                            @if($attempt->status === 'submitted')
                                <span class="status status-done">
                                        تکمیل‌شده
                                    </span>
                            @else
                                <span class="status status-progress">
                                        نیمه‌تمام
                                    </span>
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('admin.results.show', $attempt) }}"
                               class="btn-view">
                                مشاهده
                                <i class="bi bi-arrow-left me-1"></i>
                            </a>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="bi bi-inbox fs-1 text-secondary"></i>
                            <p class="muted mt-3 mb-0">
                                هنوز کسی در آزمون‌ها شرکت نکرده است.
                            </p>
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>
        </div>

        <div class="mt-4">
            {{ $attempts->links('pagination::bootstrap-5') }}
        </div>

    </div>

</div>

</body>
</html>
