<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_group_id',
        'name',
        'slug',
        'description',
        'api_key',
        'is_active',
        'webhook_url',
    ];

    public function projectGroup()
    {
        return $this->belongsTo(ProjectGroup::class);
    }
}
