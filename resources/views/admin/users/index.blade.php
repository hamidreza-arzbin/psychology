
@extends('layouts.admin')

@section('title', 'مدیریت کاربران')
@section('page-title', 'مدیریت کاربران')

@section('content')

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

        <div>
            <h4 class="fw-bold mb-1">مدیریت کاربران</h4>
            <p class="text-secondary mb-0">مشاهده و مدیریت حساب‌های سامانه</p>
        </div>

        <a href="{{ route('admin.users.create') }}" class="btn btn-primary-custom">
            <i class="bi bi-plus-lg ms-1"></i>
            افزودن کاربر جدید
        </a>

    </div>

    <div class="panel-card">

        <form method="GET" action="{{ route('admin.users.index') }}"
              class="row g-2 mb-4">

            <div class="col-lg-5">
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="جست‌وجو بر اساس نام یا کد ملی..."
                    value="{{ request('search') }}"
                >
            </div>

            <div class="col-lg-3">
                <select name="role" class="form-select">
                    <option value="">همه حساب‌ها</option>
                    <option value="user" @selected(request('role') === 'user')>
                        کاربران عادی
                    </option>
                    <option value="admin" @selected(request('role') === 'admin')>
                        مدیران
                    </option>
                </select>
            </div>

            <div class="col-lg-4 d-flex gap-2">
                <button class="btn btn-primary-custom flex-grow-1">
                    <i class="bi bi-search ms-1"></i>
                    جست‌وجو
                </button>

                <a href="{{ route('admin.users.index') }}"
                   class="btn btn-outline-secondary">
                    پاک کردن
                </a>
            </div>

        </form>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="fw-bold">فهرست حساب‌های کاربری</span>

            <span class="badge bg-success-subtle text-success">
            {{ $users->total() }} حساب
        </span>
        </div>

        <div class="table-responsive">

            <table class="table table-hover mb-0">

                <thead>
                <tr>
                    <th>کاربر</th>
                    <th>کد ملی</th>
                    <th>ایمیل</th>
                    <th>نوع حساب</th>
                    <th>تاریخ عضویت</th>
                    <th class="text-center">عملیات</th>
                </tr>
                </thead>

                <tbody>

                @forelse($users as $user)

                    <tr>

                        <td>
                            <div class="d-flex align-items-center gap-2">

                                <div class="avatar">
                                    {{ mb_substr($user->name, 0, 1) }}
                                </div>

                                <span class="fw-medium">
                                    {{ $user->name }}
                                </span>

                            </div>
                        </td>

                        <td>{{ $user->national_code }}</td>

                        <td>{{ $user->email ?: '---' }}</td>

                        <td>
                            @if($user->role === 'admin')
                                <span class="badge bg-primary-subtle text-primary">
                                    مدیر
                                </span>
                            @else
                                <span class="badge bg-success-subtle text-success">
                                    کاربر عادی
                                </span>
                            @endif
                        </td>

                        <td>{{ $user->created_at?->format('Y/m/d') ?? '---' }}</td>

                        <td>
                            <div class="d-flex justify-content-center gap-2">

                                <a href="{{ route('admin.users.edit', $user) }}"
                                   class="btn btn-sm btn-outline-primary"
                                   title="ویرایش">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form
                                    action="{{ route('admin.users.destroy', $user) }}"
                                    method="POST"
                                    onsubmit="return confirm('آیا از حذف این حساب مطمئن هستید؟')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-outline-danger"
                                        title="حذف"
                                    >
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </form>

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="text-center py-5 text-secondary">
                            <i class="bi bi-people fs-2 d-block mb-2"></i>
                            هیچ کاربری پیدا نشد.
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-4">
            {{ $users->links('pagination::bootstrap-5') }}
        </div>

    </div>

@endsection
