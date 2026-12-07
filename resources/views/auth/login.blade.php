
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>ورود به سامانه | روان‌سنج</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Vazirmatn', sans-serif;
        }

        body {
            min-height: 100vh;
            background: #f3f6f5;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 1000px;
            min-height: 570px;
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 15px 55px rgba(25, 55, 45, 0.09);
        }

        .login-info {
            background: linear-gradient(145deg, #123f36, #087e69);
            color: white;
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-form {
            padding: 55px 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand-icon {
            width: 58px;
            height: 58px;
            background: rgba(255,255,255,.15);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 27px;
            margin-bottom: 30px;
        }

        .form-control {
            height: 52px;
            border-radius: 12px;
            background: #f7f9f8;
            border: 1px solid #e8eeeb;
        }

        .form-control:focus {
            background: white;
            border-color: #15977c;
            box-shadow: 0 0 0 3px rgba(21,151,124,.10);
        }

        .btn-login {
            height: 52px;
            border: none;
            border-radius: 12px;
            background: #087e69;
            color: white;
            font-weight: 600;
            transition: .2s;
        }

        .btn-login:hover {
            background: #066653;
            color: white;
            transform: translateY(-2px);
        }

        .info-line {
            color: rgba(255,255,255,.8);
            line-height: 2;
        }

        @media(max-width: 767px) {
            .login-info {
                padding: 35px;
            }

            .login-form {
                padding: 40px 25px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper row g-0">

    <div class="col-md-5 login-info">

        <div class="brand-icon">✦</div>

        <h2 class="fw-bold mb-3">روان‌سنج</h2>

        <p class="info-line">
            به سامانه ارزیابی و پرسش‌نامه‌های روان‌شناختی خوش آمدید.
        </p>

        <div class="mt-4">
            <div class="mb-3">✓ محیطی امن و اختصاصی</div>
            <div class="mb-3">✓ پاسخ‌گویی آسان و سریع</div>
            <div>✓ ثبت و نگهداری پاسخ‌ها</div>
        </div>

        <div class="mt-5 small text-white-50">
            سامانه ارزیابی روان‌شناختی
        </div>

    </div>

    <div class="col-md-7 login-form">

        <h3 class="fw-bold mb-2">ورود به حساب کاربری</h3>

        <p class="text-secondary mb-4">
            برای ورود، کد ملی و رمز عبور خود را وارد کنید.
        </p>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.submit') }}" method="POST">

            @csrf

            <div class="mb-4">
                <label class="form-label fw-medium">کد ملی</label>

                <input
                    type="text"
                    name="national_code"
                    class="form-control"
                    placeholder="کد ملی ۱۰ رقمی"
                    value="{{ old('national_code') }}"
                    maxlength="10"
                    inputmode="numeric"
                    autocomplete="username"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label fw-medium">رمز عبور</label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="رمز عبور خود را وارد کنید"
                    autocomplete="current-password"
                    required
                >
            </div>

            <div class="form-check mb-4">
                <input
                    class="form-check-input"
                    type="checkbox"
                    name="remember"
                    value="1"
                    id="remember"
                >

                <label class="form-check-label text-secondary" for="remember">
                    مرا به خاطر بسپار
                </label>
            </div>

            <button type="submit" class="btn btn-login w-100">
                ورود به سامانه
            </button>

        </form>

        <div class="text-center text-secondary small mt-4">
            در صورت نداشتن حساب کاربری، با مدیر سامانه تماس بگیرید.
        </div>

    </div>

</div>

</body>
</html>
