<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $projects = Project::where('user_id',$request->user()->id)->withCount('tasks')->ordered()->get();
        $users = User::withCount('projects')->latest('id')->paginate(20);
        return view('admin.users.index', compact('projects','users'));
    }

    public function store(Request $request)
    {
        $request->merge(['email'=>mb_strtolower(trim((string) $request->input('email')))]);
        $data = $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|max:255|unique:users,email',
            'password'=>'required|string|min:8|max:72|confirmed',
        ],[
            'name.required'=>'اكتب اسم المستخدم.',
            'email.required'=>'اكتب البريد الإلكتروني.',
            'email.email'=>'اكتب بريد إلكتروني صحيح.',
            'email.unique'=>'البريد الإلكتروني مسجل بالفعل.',
            'password.required'=>'اكتب كلمة المرور.',
            'password.min'=>'كلمة المرور لازم تكون 8 أحرف على الأقل.',
            'password.confirmed'=>'تأكيد كلمة المرور مش مطابق.',
        ]);
        // Never accept roles or permissions from this form.
        $user = new User($data);
        $user->forceFill(['is_admin'=>false])->save();
        return to_route('admin.users.index')->with('status','تم إنشاء المستخدم. يقدر يدخل بالإيميل وكلمة المرور اللي حددتهم.');
    }
}
