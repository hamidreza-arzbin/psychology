
@extends('layouts.admin')

@section('title', 'افزودن کاربر')
@section('page-title', 'افزودن کاربر جدید')

@section('content')

    <div class="mb-4">
        <h4 class="fw-bold">ایجاد حساب کاربری جدید</h4>
        <p class="text-secondary">اطلاعات حساب جدید را وارد کنید.</p>
    </div>

    <div class="panel-card">

        <form action="{{ route('admin.users.store') }}" method="POST">

            @csrf

            <div class="row g-4">

                <div class="col-md-6">

                    <label class="form-label fw-medium">نام و نام خانوادگی</label>

                    <input
                        type="text"
                        name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name') }}"
                        placeholder="مثلاً علی رضایی"
                        required
                    >

                    @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                </div>

                <div class="col-md-6">

                    <label class="form-label fw-medium">کد ملی</label>

                    <input
                        type="text"
                        name="national_code"
                        class="form-control @error('national_code') is-invalid @enderror"
                        value="{{ old('national_code') }}"
                        maxlength="10"
                        inputmode="numeric"
                        placeholder="۱۰ رقم کد ملی"
                        required
                    >

                    @error('national_code')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                </div>

                <div class="col-md-6">

                    <label class="form-label fw-medium">ایمیل (اختیاری)</label>

                    <input
                        type="email"
                        name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email') }}"
                        placeholder="example@email.com"
                    >

                    @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                </div>

                <div class="col-md-6">

                    <label class="form-label fw-medium">نوع حساب</label>

                    <select
                        name="role"
                        class="form-select @error('role') is-invalid @enderror"
                        required
                    >
                        <option value="user" @selected(old('role', 'user') === 'user')>
                            کاربر عادی
                        </option>

                        <option value="admin" @selected(old('role') === 'admin')>
                            مدیر سامانه
                        </option>
                    </select>

                    @error('role')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                </div>

                <div class="col-md-6">

                    <label class="form-label fw-medium">رمز عبور</label>

                    <input
                        type="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="حداقل ۸ کاراکتر"
                        autocomplete="new-password"
                        required
                    >

                    @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                </div>

                <div class="col-md-6">

                    <label class="form-label fw-medium">تکرار رمز عبور</label>

                    <input
                        type="password"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="رمز عبور را مجدداً وارد کنید"
                        autocomplete="new-password"
                        required
                    >

                </div>

            </div>

            <hr class="my-4">

            <div class="d-flex gap-2">

                <button class="btn btn-primary-custom">
                    <i class="bi bi-check-lg ms-1"></i>
                    ثبت کاربر
                </button>

                <a href="{{ route('admin.users.index') }}"
                   class="btn btn-light border">
                    انصراف
                </a>

            </div>

        </form>

    </div>

@endsection
