<?php

namespace App\Models;

use App\Models\subSystem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Project extends Model
{
    use HasFactory;

    protected $table = 'projects';
    protected $fillable = ['name', 'user_id'];

    public function subSystem()
    {
        return $this->hasMany(SubSystem::class, 'project_id', 'id');
    }

    public function user() 
    {
        return $this->belongsTo(User::class);
    }

    public function subSystemDescription()
    {
        return $this->hasMany(subSystemDescription::class);
    }

    public function specification()
    {
        return $this->belongsTo(Specification::class);
    }

    public function ManagesubSystem()
    {
        return $this->belongsTo(ManagesubSystem::class);
    }

}
