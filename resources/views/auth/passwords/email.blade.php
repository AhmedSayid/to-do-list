@extends('layouts.auth')
@section('title', 'استعادة كلمة المرور')
@section('auth-content')
<span class="section-kicker">نرجّعك لمساحتك</span><h2>نسيت كلمة المرور؟</h2><p>اكتب بريدك الإلكتروني، وهنبعتلك رابط لتعيين كلمة مرور جديدة.</p><form method="POST" action="{{ route('password.email') }}">@csrf<label for="email">البريد الإلكتروني</label><input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" dir="ltr" placeholder="you@example.com"><button type="submit" class="button primary full-width register-submit">إرسال رابط الاستعادة <x-workspace-icon name="arrow" /></button></form>
@endsection
