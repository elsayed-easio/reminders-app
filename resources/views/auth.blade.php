<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>منبّهي — {{ $register ? 'حساب جديد' : 'تسجيل الدخول' }}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/css/app.css">
</head>
<body>
<div class="auth">
  <form class="card" method="POST" action="{{ $register ? '/register' : '/login' }}">
    @csrf
    <div class="brand"><span class="logo">⏰</span> منبّهي</div>
    <p class="sub">{{ $register ? 'أنشئ حسابك وابدأ بتنظيم مواعيدك' : 'مرحبًا بعودتك، سجّل الدخول للمتابعة' }}</p>
    @foreach($errors->all() as $e)<div class="alert">{{ $e }}</div>@endforeach

    @if($register)
      <label for="name">الاسم</label>
      <input id="name" name="name" value="{{ old('name') }}" required autofocus>
    @endif
    <label for="email">البريد الإلكتروني</label>
    <input id="email" type="email" name="email" value="{{ old('email') }}" dir="ltr" required @unless($register) autofocus @endunless>
    <label for="password">كلمة المرور</label>
    <input id="password" type="password" name="password" dir="ltr" required>
    @if($register)
      <label for="password_confirmation">تأكيد كلمة المرور</label>
      <input id="password_confirmation" type="password" name="password_confirmation" dir="ltr" required>
    @else
      <label class="check"><input type="checkbox" name="remember"> تذكّرني</label>
    @endif

    <button class="btn">{{ $register ? 'إنشاء الحساب' : 'تسجيل الدخول' }}</button>
    <p class="switch">
      @if($register)لديك حساب بالفعل؟ <a href="/login">سجّل الدخول</a>
      @else ليس لديك حساب؟ <a href="/register">أنشئ حسابًا جديدًا</a>@endif
    </p>
  </form>
</div>
</body>
</html>
