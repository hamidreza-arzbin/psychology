
@extends('layouts.admin')

@section('title', 'ویرایش کاربر')
@section('page-title', 'ویرایش اطلاعات کاربر')

@section('content')

    <div class="mb-4">
        <h4 class="fw-bold">ویرایش حساب کاربری</h4>
        <p class="text-secondary">اطلاعات کاربر را اصلاح کنید.</p>
    </div>

    <div class="panel-card">

        <form action="{{ route('admin.users.update', $user) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="row g-4">

                <div class="col-md-6">

                    <label class="form-label fw-medium">نام و نام خانوادگی</label>

                    <input
                        type="text"
                        name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $user->name) }}"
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
                        value="{{ old('national_code', $user->national_code) }}"
                        maxlength="10"
                        inputmode="numeric"
                        required
                    >

                    @error('national_code')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                </div>

                <div class="col-md-6">

                    <label class="form-label fw-medium">ایمیل</label>

                    <input
                        type="email"
                        name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email', $user->email) }}"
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
                        <option value="user" @selected(old('role', $user->role) === 'user')>
                            کاربر عادی
                        </option>

                        <option value="admin" @selected(old('role', $user->role) === 'admin')>
                            مدیر سامانه
                        </option>
                    </select>

                    @error('role')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                </div>

                <div class="col-md-6">

                    <label class="form-label fw-medium">رمز عبور جدید</label>

                    <input
                        type="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="در صورت عدم تغییر خالی بگذارید"
                        autocomplete="new-password"
                    >

                    @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                </div>

                <div class="col-md-6">

                    <label class="form-label fw-medium">تکرار رمز عبور جدید</label>

                    <input
                        type="password"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="تکرار رمز عبور جدید"
                        autocomplete="new-password"
                    >

                </div>

            </div>

            <hr class="my-4">

            <div class="d-flex gap-2">

                <button class="btn btn-primary-custom">
                    <i class="bi bi-check-lg ms-1"></i>
                    ذخیره تغییرات
                </button>

                <a href="{{ route('admin.users.index') }}"
                   class="btn btn-light border">
                    بازگشت
                </a>

            </div>

        </form>

    </div>

@endsection
