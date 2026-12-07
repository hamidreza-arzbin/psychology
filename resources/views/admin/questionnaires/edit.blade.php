
@extends('layouts.admin')

@section('content')

    <div class="mb-4">
        <h4 class="fw-bold mb-1">ویرایش آزمون</h4>
        <p class="text-muted mb-0">تغییر مشخصات آزمون</p>
    </div>

    <div class="panel-card">

        <form action="{{ route('admin.questionnaires.update', $questionnaire) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-bold">عنوان آزمون</label>
                <input type="text"
                       name="title"
                       class="form-control"
                       value="{{ old('title', $questionnaire->title) }}"
                       required>

                @error('title')
                <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">توضیحات آزمون</label>
                <textarea name="description"
                          class="form-control"
                          rows="4">{{ old('description', $questionnaire->description) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">مدت زمان آزمون (دقیقه)</label>
                <input type="number"
                       name="duration_minutes"
                       class="form-control"
                       min="1"
                       max="600"
                       value="{{ old('duration_minutes', $questionnaire->duration_minutes) }}">
            </div>

            <div class="form-check form-switch mb-4">
                <input class="form-check-input"
                       type="checkbox"
                       name="is_active"
                       value="1"
                       id="is_active"
                    {{ old('is_active', $questionnaire->is_active) ? 'checked' : '' }}>

                <label class="form-check-label fw-bold" for="is_active">
                    فعال بودن آزمون
                </label>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary-custom">
                    <i class="bi bi-check-lg me-1"></i>
                    ذخیره تغییرات
                </button>

                <a href="{{ route('admin.questionnaires.index') }}"
                   class="btn btn-light">
                    بازگشت
                </a>
            </div>

        </form>

    </div>

@endsection
