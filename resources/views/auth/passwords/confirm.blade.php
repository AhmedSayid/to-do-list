@extends('layouts.auth')
@section('title', 'تأكيد كلمة المرور')
@section('auth-content')
<span class="section-kicker">خطوة لحماية حسابك</span><h2>أكّد كلمة المرور.</h2><p>اكتب كلمة المرور عشان تكمّل الخطوة دي.</p><form method="POST" action="{{ route('password.confirm') }}">@csrf<label for="password">كلمة المرور</label><input id="password" type="password" name="password" required autocomplete="current-password" dir="ltr"><button type="submit" class="button primary full-width register-submit">تأكيد ومتابعة <x-workspace-icon name="arrow" /></button></form>
@endsection
