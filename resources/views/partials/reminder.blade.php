@php
  $b = $r->before_minutes;
  $beforeText = match (true) {
      $b === 0 => 'في وقت الموعد',
      $b % 1440 === 0 => 'قبل الموعد بـ ' . ($b / 1440 === 1 ? 'يوم واحد' : ($b / 1440) . ' أيام'),
      $b % 60 === 0 => 'قبل الموعد بـ ' . ($b / 60 === 1 ? 'ساعة' : ($b / 60) . ' ساعات'),
      default => "قبل الموعد بـ {$b} دقيقة",
  };
@endphp
<div class="item" style="--c: {{ $m[1] }}">
  <div class="ico">{{ $m[0] }}</div>
  <div class="body">
    <b>{{ $r->title }} <span class="when" data-when="{{ $r->remind_at->toIso8601String() }}"></span></b>
    <div class="meta">
      <span>🕒 {{ $r->remind_at->locale('ar')->translatedFormat('l j F، g:i A') }}</span>
      <span>🔔 {{ $beforeText }}</span>
    </div>
    @if($r->notes)<div class="notes">{{ $r->notes }}</div>@endif
  </div>
  <form method="POST" action="/reminders/{{ $r->id }}" onsubmit="return confirm('حذف هذا التذكير؟')">
    @csrf @method('DELETE')
    <button class="del" title="حذف" aria-label="حذف">✕</button>
  </form>
</div>
