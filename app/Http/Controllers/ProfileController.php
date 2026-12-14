<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $projects = Project::where('user_id', $request->user()->id)->withCount('tasks')->ordered()->get();
        return view('profile.edit', ['user' => $request->user(), 'projects' => $projects]);
    }

    public function update(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:255'], [
            'name.required' => 'اكتب اسمك الأول.',
            'name.max' => 'الاسم لازم يكون 255 حرف أو أقل.',
        ]);
        $request->user()->update($data);
        return to_route('profile.edit')->with('status', 'تم تحديث اسمك بنجاح');
    }

    public function password(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password:web'],
            'password' => ['required', 'string', 'min:8', 'max:72', 'confirmed', 'different:current_password'],
        ], [
            'current_password.required' => 'اكتب كلمة المرور الحالية.',
            'current_password.current_password' => 'كلمة المرور الحالية غير صحيحة.',
            'password.required' => 'اكتب كلمة المرور الجديدة.',
            'password.min' => 'كلمة المرور الجديدة لازم تكون 8 أحرف على الأقل.',
            'password.max' => 'كلمة المرور الجديدة لازم تكون 72 حرف أو أقل.',
            'password.confirmed' => 'تأكيد كلمة المرور مش مطابق.',
            'password.different' => 'اختار كلمة مرور مختلفة عن الحالية.',
        ]);
        // The User model hashes the password through its hashed cast.
        $request->user()->forceFill(['password' => $data['password'], 'remember_token' => null])->save();
        $request->session()->regenerate();
        return to_route('profile.edit')->with('status', 'تم تغيير كلمة المرور بنجاح');
    }
}
