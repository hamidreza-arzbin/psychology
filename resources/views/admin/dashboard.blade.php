@extends('layouts.admin')

@section('title', 'داشبورد مدیریت')
@section('page-title', 'داشبورد')

@section('content')

    <div class="mb-4">
        <h4 class="fw-bold">نمای کلی سامانه 👋</h4>
        <p class="text-secondary">خلاصه‌ای از وضعیت سامانه روان‌سنج در یک نگاه.</p>
    </div>

    <div class="row g-3 mb-4">

        <div class="col-xl-3 col-md-6">
            <div class="panel-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-secondary mb-2">کاربران عادی</div>
                        <h3 class="fw-bold mb-0">{{ $stats['users'] }}</h3>
                    </div>
                    <div class="stat-icon bg-success-subtle text-success">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
                <small class="text-secondary mt-3 d-block">تعداد حساب‌های کاربری</small>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="panel-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-secondary mb-2">مدیران</div>
                        <h3 class="fw-bold mb-0">{{ $stats['admins'] }}</h3>
                    </div>
                    <div class="stat-icon bg-primary-subtle text-primary">
                        <i class="bi bi-person-badge"></i>
                    </div>
                </div>
                <small class="text-secondary mt-3 d-block">مدیران سامانه</small>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="panel-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-secondary mb-2">پرسش‌نامه‌ها</div>
                        <h3 class="fw-bold mb-0">{{ $stats['questionnaires'] }}</h3>
                    </div>
                    <div class="stat-icon bg-warning-subtle text-warning">
                        <i class="bi bi-clipboard2-check"></i>
                    </div>
                </div>
                <small class="text-secondary mt-3 d-block">آزمون‌های تعریف‌شده</small>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="panel-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-secondary mb-2">سؤالات</div>
                        <h3 class="fw-bold mb-0">{{ $stats['questions'] }}</h3>
                    </div>
                    <div class="stat-icon bg-info-subtle text-info">
                        <i class="bi bi-question-circle"></i>
                    </div>
                </div>
                <small class="text-secondary mt-3 d-block">سؤالات بانک اطلاعاتی</small>
            </div>
        </div>

    </div>

    <div class="row g-3">

        <div class="col-lg-7">

            <div class="panel-card">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h6 class="fw-bold mb-1">آخرین کاربران ثبت‌شده</h6>
                        <small class="text-secondary">پنج حساب کاربری جدید</small>
                    </div>

                    <a href="{{ route('admin.users.index') }}"
                       class="btn btn-sm btn-outline-success rounded-3">
                        مشاهده همه
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table mb-0">

                        <thead>
                        <tr>
                            <th>کاربر</th>
                            <th>کد ملی</th>
                            <th>نوع حساب</th>
                        </tr>
                        </thead>

                        <tbody>
                        @forelse($recentUsers as $user)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar">
                                            {{ mb_substr($user->name, 0, 1) }}
                                        </div>
                                        <span class="fw-medium">{{ $user->name }}</span>
                                    </div>
                                </td>

                                <td>{{ $user->national_code }}</td>

                                <td>
                                    @if($user->role === 'admin')
                                        <span class="badge bg-primary-subtle text-primary">مدیر</span>
                                    @else
                                        <span class="badge bg-success-subtle text-success">کاربر</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-secondary py-4">
                                    هنوز کاربری ثبت نشده است.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>

                    </table>
                </div>

            </div>

        </div>

        <div class="col-lg-5">

            <div class="panel-card">

                <h6 class="fw-bold mb-4">وضعیت آزمون‌ها</h6>

                <div class="d-flex justify-content-between mb-2">
                    <span class="text-secondary">آزمون‌های فعال</span>
                    <strong>{{ $stats['active_questionnaires'] }}</strong>
                </div>

                <div class="d-flex justify-content-between mb-4">
                    <span class="text-secondary">کل دفعات شرکت</span>
                    <strong>{{ $stats['attempts'] }}</strong>
                </div>

                <div class="d-flex justify-content-between mb-2">
                    <span class="text-secondary">آزمون‌های تکمیل‌شده</span>
                    <strong class="text-success">{{ $stats['submitted'] }}</strong>
                </div>

                <div class="d-flex justify-content-between mb-4">
                    <span class="text-secondary">آزمون‌های ناتمام</span>
                    <strong class="text-warning">
                        {{ $stats['attempts'] - $stats['submitted'] }}
                    </strong>
                </div>

                <div class="alert alert-success border-0 mb-0 small">
                    <i class="bi bi-shield-check ms-1"></i>
                    اطلاعات آمار از دیتابیس سامانه دریافت می‌شوند.
                </div>

            </div>

        </div>

    </div>

@endsection
