@extends('layouts.auth')
@section('title', 'تأكيد البريد الإلكتروني')
@section('auth-content')
<span class="section-kicker">فاضل خطوة واحدة</span><h2>أكّد بريدك الإلكتروني.</h2><p>راجع بريدك وافتح رابط التأكيد للمتابعة.</p>@if(session('resent'))<div class="feedback success" role="status">تم إرسال رابط تأكيد جديد.</div>@endif<form method="POST" action="{{ route('verification.resend') }}">@csrf<button type="submit" class="button primary full-width register-submit">إعادة إرسال رابط التأكيد <x-workspace-icon name="arrow" /></button></form>
@endsection
