<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $userId = Auth::id();
        if (!$userId) return redirect()->route('login');

        $projects = Project::where('user_id', $userId)->withCount(['tasks', 'tasks as done_count' => fn ($q) => $q->where('stage', 'done'), 'tasks as active_count' => fn ($q) => $q->where('stage', 'in_progress')])->ordered()->get();
        return view('projects.index', compact('projects'));
    }

    public function store(Request $request)
    {
        $userId = Auth::id();
        if (!$userId) return redirect()->route('login');

        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'priority' => 'required|in:low,medium,high',

            'color'    => ['required', 'regex:/^#([A-Fa-f0-9]{6})$/'],
        ]);


        $project = Project::create(array_merge($data, ['user_id' => $userId, 'position'=>(int) Project::where('user_id',$userId)->max('position') + 1]));

        return redirect()
            ->route('projects.show', $project)
            ->with('status', 'تم إنشاء المشروع');
    }

    public function show(Project $project)
    {
        abort_unless($project->user_id === Auth::id(), 403);

        $projects   = Project::where('user_id', Auth::id())->withCount('tasks')->ordered()->get();
        $todo       = $project->tasks()->where('stage', 'todo')->get();
        $inProgress = $project->tasks()->where('stage', 'in_progress')->get();
        $done       = $project->tasks()->where('stage', 'done')->get();


        return view('projects.show', compact('projects', 'project', 'todo', 'inProgress', 'done'));
    }

    public function reorder(Request $request)
    {
        $data = $request->validate([
            'project_ids'=>['present','array'],
            'project_ids.*'=>['required','integer','distinct',\Illuminate\Validation\Rule::exists('projects','id')->where('user_id',Auth::id())],
        ]);
        \Illuminate\Support\Facades\DB::transaction(function () use ($data) {
            $owned = Project::where('user_id', Auth::id())->lockForUpdate()->pluck('id')->all();
            $received = array_map('intval',$data['project_ids']);
            sort($owned); sort($received);
            abort_unless($owned === $received, 422, 'المشاريع اتغيرت. حدّث الصفحة وحاول تاني.');
            foreach ($data['project_ids'] as $i=>$id) Project::where('user_id',Auth::id())->whereKey($id)->update(['position'=>$i+1]);
        });
        return response()->json(['ok'=>true]);
    }

    public function update(Request $request, Project $project)
    {
        abort_unless($project->user_id === Auth::id(), 403);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'color' => ['required', 'regex:/^#([A-Fa-f0-9]{6})$/'],
        ], [
            'name.required' => 'اكتب اسم المشروع.',
            'name.max' => 'اسم المشروع لازم يكون 255 حرف أو أقل.',
            'color.required' => 'اختار لون المشروع.',
            'color.regex' => 'اختار لون صحيح للمشروع.',
        ]);
        $project->update($data);
        return to_route('projects.show', $project)->with('status', 'تم تحديث اسم المشروع ولونه');
    }

    public function destroy(Project $project)
    {
        abort_unless($project->user_id === Auth::id(), 403);
        $project->delete();
        return response()->json(['ok' => true]);
    }
}
