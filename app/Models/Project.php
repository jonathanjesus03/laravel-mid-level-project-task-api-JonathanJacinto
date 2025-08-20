<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Traits\UsesUuid;
use OwenIt\Auditing\Contracts\Auditable;

class Project extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable, UsesUuid, SoftDeletes;

    protected $fillable = ['name','description','status'];

    protected static function boot() {
        parent::boot();
        static::bootUsesUuid();
    }

    public function tasks() { return $this->hasMany(Task::class); }
}
