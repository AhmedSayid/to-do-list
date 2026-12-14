@extends('layouts.auth')
@section('title', 'كلمة مرور جديدة')
@section('auth-content')
<span class="section-kicker">بداية جديدة</span><h2>اختار كلمة مرور جديدة.</h2><p>خلّيها مميزة وسهلة التذكّر ليك وحدك.</p><form method="POST" action="{{ route('password.update') }}">@csrf<input type="hidden" name="token" value="{{ $token }}"><label for="email">البريد الإلكتروني</label><input id="email" type="email" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" dir="ltr"><label for="password">كلمة المرور الجديدة</label><input id="password" type="password" name="password" required minlength="8" autocomplete="new-password" dir="ltr"><label for="password-confirm">تأكيد كلمة المرور</label><input id="password-confirm" type="password" name="password_confirmation" required autocomplete="new-password" dir="ltr"><button type="submit" class="button primary full-width register-submit">حفظ كلمة المرور <x-workspace-icon name="check" /></button></form>
@endsection
