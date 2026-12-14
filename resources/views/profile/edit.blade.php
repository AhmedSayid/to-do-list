@extends('layouts.app')
@section('title', 'الملف الشخصي')
@section('breadcrumb', 'الملف الشخصي')
@section('content')
<section class="page-heading"><div><div class="eyebrow">مساحتك، على طريقتك</div><h1>الملف الشخصي</h1><p>حدّث اسمك وخلي بيانات حسابك دايمًا معاك.</p></div><span class="profile-large-avatar">{{ mb_substr($user->name, 0, 1) }}</span></section>
<div class="profile-grid">
<section class="profile-panel"><span class="section-kicker">التفاصيل الصغيرة بتفرق</span><h2>بياناتك الشخصية</h2><p>الاسم ده بيظهر في مساحتك وقائمة البروفايل.</p>
<form method="POST" action="{{ route('profile.update') }}">@csrf @method('PATCH')
<label for="profile-name">الاسم</label><input id="profile-name" name="name" value="{{ old('name', $user->name) }}" maxlength="255" autocomplete="name" required @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
@error('name')<small class="field-error" id="name-error">{{ $message }}</small>@enderror
<label for="profile-email">البريد الإلكتروني</label><input id="profile-email" type="email" value="{{ $user->email }}" readonly dir="ltr"><small class="profile-help">البريد المستخدم لتسجيل الدخول.</small>
<button type="submit" class="button primary register-submit"><x-workspace-icon name="check" />حفظ الاسم</button></form></section>
<section class="profile-panel"><span class="section-kicker">حافظ على خصوصية مساحتك</span><h2>تغيير كلمة المرور</h2><p>اختار كلمة مرور جديدة من 8 أحرف على الأقل.</p>
<form method="POST" action="{{ route('profile.password') }}">@csrf @method('PUT')
<label for="current-password">كلمة المرور الحالية</label><input id="current-password" type="password" name="current_password" autocomplete="current-password" dir="ltr" required @error('current_password') aria-invalid="true" aria-describedby="current-password-error" @enderror>
@error('current_password')<small class="field-error" id="current-password-error">{{ $message }}</small>@enderror
<label for="new-password">كلمة المرور الجديدة</label><input id="new-password" type="password" name="password" autocomplete="new-password" minlength="8" maxlength="72" dir="ltr" required @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
@error('password')<small class="field-error" id="password-error">{{ $message }}</small>@enderror
<label for="password-confirmation">تأكيد كلمة المرور الجديدة</label><input id="password-confirmation" type="password" name="password_confirmation" autocomplete="new-password" minlength="8" maxlength="72" dir="ltr" required>
<button type="submit" class="button primary register-submit"><x-workspace-icon name="check" />تحديث كلمة المرور</button></form></section>
</div>
@endsection
