@extends('layouts.admin')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">مدیریت آزمون‌ها</h4>
            <p class="text-muted mb-0">ایجاد و مدیریت آزمون‌های سامانه</p>
        </div>

        <a href="{{ route('admin.questionnaires.create') }}" class="btn btn-primary-custom">
            <i class="bi bi-plus-lg me-1"></i>
            ایجاد آزمون جدید
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="panel-card">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">فهرست آزمون‌ها</h5>
            <span class="badge bg-light text-dark">
            {{ $questionnaires->total() }} آزمون
        </span>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                <tr class="text-muted">
                    <th>ردیف</th>
                    <th>عنوان آزمون</th>
                    <th>مدت زمان</th>
                    <th>وضعیت</th>
                    <th>تاریخ ایجاد</th>
                    <th>عملیات</th>
                </tr>
                </thead>

                <tbody>
                @forelse($questionnaires as $index => $questionnaire)
                    <tr>
                        <td>{{ $questionnaires->firstItem() + $index }}</td>

                        <td>
                            <div class="fw-bold">
                                {{ $questionnaire->title }}
                            </div>
                            <small class="text-muted">
                                {{ Str::limit($questionnaire->description, 55) }}
                            </small>
                        </td>

                        <td>
                            @if($questionnaire->duration_minutes)
                                {{ $questionnaire->duration_minutes }} دقیقه
                            @else
                                <span class="text-muted">بدون محدودیت</span>
                            @endif
                        </td>

                        <td>
                            @if($questionnaire->is_active)
                                <span class="badge bg-success-subtle text-success">
                                    فعال
                                </span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary">
                                    غیرفعال
                                </span>
                            @endif
                        </td>

                        <td>
                            {{ $questionnaire->created_at->format('Y/m/d') }}
                        </td>

                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.questionnaires.questions.index', $questionnaire) }}"
                                   class="btn btn-sm btn-outline-success"
                                   title="مدیریت سؤال‌ها">
                                    <i class="bi bi-list-check"></i>
                                </a>

                                <a href="{{ route('admin.questionnaires.edit', $questionnaire) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('admin.questionnaires.destroy', $questionnaire) }}"
                                      method="POST"
                                      onsubmit="return confirm('از حذف این آزمون مطمئن هستید؟')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-clipboard2-x fs-1 d-block mb-2"></i>
                            هنوز هیچ آزمونی ایجاد نشده است.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $questionnaires->links('pagination::bootstrap-5') }}
        </div>

    </div>

@endsection
