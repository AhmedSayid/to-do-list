<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;


class TaskController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function store(Request $request, Project $project)
    {
        abort_unless($project->user_id === Auth::id(), 403);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'notes' => 'nullable|string|max:10000',
            'stage' => ['required', Rule::in(['todo', 'in_progress', 'done'])],
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:2048',
        ]);

        $max = (int) $project->tasks()->where('stage', $data['stage'])->max('position');

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('tasks', 'public');
        }

        Task::create([
            'project_id' => $project->id,
            'title'      => $data['title'],
            'notes'      => $data['notes'] ?? null,
            'stage'      => $data['stage'],
            'position'   => $max + 1,
            'image_path' => $imagePath,
        ]);

        // ⬅️ بدل back()/route إلى /projects/{id}/tasks (اللي ملوش View)
        return redirect()->route('projects.show', $project)->with('status', 'تمت إضافة المهمة');
    }

    public function reorder(Request $request, Project $project)
    {
        abort_unless($project->user_id === Auth::id(), 403);

        $payload = $request->validate([
            'stage' => ['required', Rule::in(['todo', 'in_progress', 'done'])],
            'task_ids' => ['present', 'array'],
            'task_ids.*' => [
                'integer',
                Rule::exists('tasks', 'id')->where(fn($q) => $q->where('project_id', $project->id)),
            ],
        ]);

        DB::transaction(function () use ($payload, $project) {
            foreach ($payload['task_ids'] as $i => $taskId) {
                Task::where('id', $taskId)->where('project_id', $project->id)
                    ->update(['stage' => $payload['stage'], 'position' => $i + 1]);
            }
        });

        return response()->json(['ok' => true]);
    }

    public function update(Request $request, Project $project, Task $task)
    {
        abort_unless($project->user_id === Auth::id() && $task->project_id === $project->id, 403);
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'notes' => 'nullable|string|max:10000',
            'stage' => ['required', Rule::in(['todo', 'in_progress', 'done'])],
        ]);
        if ($task->stage !== $data['stage']) {
            $data['position'] = (int) $project->tasks()->where('stage', $data['stage'])->max('position') + 1;
        }
        $task->update($data);
        return redirect()->route('projects.show', $project)->with('status', 'تم تحديث المهمة');
    }

    public function destroy(Project $project, Task $task)
    {
        abort_unless($project->user_id === Auth::id(), 403);
        abort_unless($task->project_id === $project->id, 403);

        if ($task->image_path) Storage::disk('public')->delete($task->image_path);
        $task->delete();

        return response()->json(['ok' => true]);
    }
}
