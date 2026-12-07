@php
  $meta = [
    'appointment' => ['📅', '#3b82f6'],
    'medicine'    => ['💊', '#16a34a'],
    'meeting'     => ['👥', '#8b5cf6'],
    'work'        => ['💼', '#f59e0b'],
    'other'       => ['📌', '#64748b'],
  ];
  [$upcoming, $past] = $reminders->partition(fn ($r) => $r->remind_at->isFuture());
  $today = $reminders->filter(fn ($r) => $r->remind_at->isToday())->count();
  $user = auth()->user();
@endphp
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>منبّهي</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/css/app.css">
</head>
<body>
<header class="top">
  <div class="wrap">
    <div class="brand"><span class="logo">⏰</span> منبّهي</div>
    <form class="user" method="POST" action="/logout">
      @csrf
      @can('admin')<a class="btn-ghost" href="/admin">🛡️ لوحة الإدارة</a>@endcan
      <span class="name">{{ $user->name }}</span>
      <span class="avatar">{{ mb_substr($user->name, 0, 1) }}</span>
      <button class="btn-ghost">تسجيل الخروج</button>
    </form>
  </div>
</header>

<main class="wrap">
  <div class="stats">
    <div class="stat"><b>{{ $today }}</b><span>مواعيد اليوم</span></div>
    <div class="stat"><b>{{ $upcoming->count() }}</b><span>تذكيرات قادمة</span></div>
    <div class="stat"><b>{{ $past->count() }}</b><span>تذكيرات منتهية</span></div>
  </div>

  <div class="notify" id="perm" hidden>
    <span>🔔 فعّل إشعارات المتصفح لتصلك التنبيهات في وقتها.</span>
    <button class="btn" onclick="Notification.requestPermission().then(showPerm)">تفعيل</button>
  </div>

  <div class="grid">
    <form class="card" method="POST" action="/reminders">
      @csrf
      <h2>إضافة تذكير</h2>
      @foreach($errors->all() as $e)<div class="alert">{{ $e }}</div>@endforeach

      <label>النوع</label>
      <div class="types">
        @foreach($types as $k => $v)
          <input type="radio" name="type" id="t-{{ $k }}" value="{{ $k }}" @checked(old('type', 'appointment') === $k)>
          <label for="t-{{ $k }}"><i>{{ $meta[$k][0] }}</i>{{ $v }}</label>
        @endforeach
      </div>

      <label for="title">العنوان</label>
      <input id="title" name="title" value="{{ old('title') }}" placeholder="مثال: موعد طبيب الأسنان" required>

      <label for="remind_at">الموعد</label>
      <input id="remind_at" type="datetime-local" name="remind_at" value="{{ old('remind_at') }}" required>

      <label for="before">التنبيه قبل الموعد بـ (دقائق)</label>
      <input id="before" type="number" name="before_minutes" value="{{ old('before_minutes', 15) }}" min="0">
      <div class="quick">
        @foreach([0 => 'في وقته', 15 => '15 د', 60 => 'ساعة', 1440 => 'يوم'] as $m => $l)
          <button type="button" data-min="{{ $m }}">{{ $l }}</button>
        @endforeach
      </div>

      <label for="notes">ملاحظات</label>
      <textarea id="notes" name="notes" placeholder="اختياري">{{ old('notes') }}</textarea>

      <button class="btn">إضافة التذكير</button>
    </form>

    <section class="card">
      <div class="section-title"><h2>التذكيرات القادمة</h2><span class="count">{{ $upcoming->count() }}</span></div>
      @forelse($upcoming as $r)
        @include('partials.reminder', ['r' => $r, 'm' => $meta[$r->type] ?? $meta['other']])
      @empty
        <div class="empty"><i>🗓️</i>لا توجد تذكيرات قادمة. أضف أول تذكير من النموذج.</div>
      @endforelse

      @if($past->isNotEmpty())
        <details class="past">
          <summary>التذكيرات المنتهية ({{ $past->count() }})</summary>
          <div style="margin-top:10px">
            @foreach($past->sortByDesc('remind_at') as $r)
              @include('partials.reminder', ['r' => $r, 'm' => $meta[$r->type] ?? $meta['other']])
            @endforeach
          </div>
        </details>
      @endif
    </section>
  </div>
</main>

@if(session('ok'))<div class="toast">✓ {{ session('ok') }}</div>@endif

<script>
// quick "before" buttons
const before = document.getElementById('before');
const quick = document.querySelectorAll('.quick button');
const markQuick = () => quick.forEach(b => b.classList.toggle('on', b.dataset.min === before.value));
quick.forEach(b => b.onclick = () => { before.value = b.dataset.min; markQuick(); });
before.oninput = markQuick; markQuick();

// relative time ("بعد ساعتين")
const rtf = new Intl.RelativeTimeFormat('ar', {numeric: 'auto'});
function rel(t) {
  const s = (new Date(t) - Date.now()) / 1000, a = Math.abs(s);
  const [v, u] = a < 3600 ? [s / 60, 'minute'] : a < 86400 ? [s / 3600, 'hour'] : [s / 86400, 'day'];
  return rtf.format(Math.round(v), u);
}
const tick = () => document.querySelectorAll('[data-when]').forEach(e => e.textContent = rel(e.dataset.when));
tick(); setInterval(tick, 60000);

// browser notifications
const perm = document.getElementById('perm');
function showPerm() { perm.hidden = !('Notification' in window) || Notification.permission !== 'default'; }
showPerm();
async function check() {
  const items = await fetch('/reminders/due').then(r => r.json()).catch(() => []);
  for (const i of items) {
    const msg = 'تذكير: ' + i.title;
    window.Notification?.permission === 'granted' ? new Notification(msg, {body: rel(i.remind_at)}) : alert(msg);
  }
}
check(); setInterval(check, 30000);
</script>
</body>
</html>
