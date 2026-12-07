
@extends('layouts.admin')

@section('content')

    <div class="mb-4">
        <h4 class="fw-bold mb-1">ایجاد آزمون جدید</h4>
        <p class="text-muted mb-0">مشخصات اولیه آزمون را وارد کنید.</p>
    </div>

    <div class="panel-card">

        <form action="{{ route('admin.questionnaires.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-bold">عنوان آزمون</label>
                <input type="text"
                       name="title"
                       class="form-control"
                       value="{{ old('title') }}"
                       placeholder="مثلاً آزمون سلامت روان"
                       required>

                @error('title')
                <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">توضیحات آزمون</label>
                <textarea name="description"
                          class="form-control"
                          rows="4"
                          placeholder="توضیحات مربوط به آزمون را بنویسید...">{{ old('description') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">مدت زمان آزمون (دقیقه)</label>
                <input type="number"
                       name="duration_minutes"
                       class="form-control"
                       min="1"
                       max="600"
                       value="{{ old('duration_minutes') }}"
                       placeholder="مثلاً ۳۰">

                <small class="text-muted">
                    در صورت خالی گذاشتن، آزمون محدودیت زمانی نخواهد داشت.
                </small>
            </div>

            <div class="form-check form-switch mb-4">
                <input class="form-check-input"
                       type="checkbox"
                       name="is_active"
                       value="1"
                       id="is_active"
                    {{ old('is_active') ? 'checked' : '' }}>

                <label class="form-check-label fw-bold" for="is_active">
                    فعال بودن آزمون
                </label>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary-custom">
                    <i class="bi bi-check-lg me-1"></i>
                    ذخیره آزمون
                </button>

                <a href="{{ route('admin.questionnaires.index') }}"
                   class="btn btn-light">
                    انصراف
                </a>
            </div>

        </form>

    </div>

@endsection
