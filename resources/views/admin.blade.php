<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>منبّهي — لوحة الإدارة</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/css/app.css">
</head>
<body>
<header class="top">
  <div class="wrap">
    <div class="brand"><span class="logo">🛡️</span> لوحة الإدارة</div>
    <a class="btn-ghost" href="/">العودة إلى تذكيراتي</a>
  </div>
</header>

<main class="wrap">
  <div class="stats">
    <div class="stat"><b>{{ $users->count() }}</b><span>المستخدمون</span></div>
    <div class="stat"><b>{{ $totalReminders }}</b><span>إجمالي التذكيرات</span></div>
    <div class="stat"><b>{{ $upcoming }}</b><span>تذكيرات قادمة</span></div>
  </div>

  <section class="card" style="margin-top:16px">
    <div class="section-title"><h2>المستخدمون</h2><span class="count">{{ $users->count() }}</span></div>
    @foreach($users as $u)
      <div class="item" style="--c: {{ $u->is_admin ? '#8b5cf6' : '#64748b' }}">
        <div class="ico" style="font-weight:800">{{ mb_substr($u->name, 0, 1) }}</div>
        <div class="body">
          <b>{{ $u->name }} @if($u->is_admin)<span class="when">مدير</span>@endif</b>
          <div class="meta">
            <span dir="ltr">{{ $u->email }}</span>
            <span>📋 {{ $u->reminders_count }} تذكير</span>
            <span>📅 انضم {{ $u->created_at->locale('ar')->diffForHumans() }}</span>
          </div>
        </div>
        @unless($u->is(auth()->user()))
          <form method="POST" action="/admin/users/{{ $u->id }}/toggle-admin">
            @csrf
            <button class="quick-btn">{{ $u->is_admin ? 'إلغاء الإدارة' : 'جعله مديرًا' }}</button>
          </form>
          <form method="POST" action="/admin/users/{{ $u->id }}" onsubmit="return confirm('حذف هذا المستخدم وكل تذكيراته نهائيًا؟')">
            @csrf @method('DELETE')
            <button class="del" title="حذف" aria-label="حذف">✕</button>
          </form>
        @endunless
      </div>
    @endforeach
  </section>
</main>

@if(session('ok'))<div class="toast">✓ {{ session('ok') }}</div>@endif
</body>
</html>
