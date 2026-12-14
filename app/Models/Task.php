<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    // app/Models/Task.php
    protected $fillable = ['project_id', 'title', 'notes', 'stage', 'position', 'image_path'];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
