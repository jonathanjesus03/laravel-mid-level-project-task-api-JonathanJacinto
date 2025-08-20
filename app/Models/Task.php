<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Traits\UsesUuid;
use OwenIt\Auditing\Contracts\Auditable;

class Task extends Model implements Auditable
{
    protected $table = 'task'; 
    use \OwenIt\Auditing\Auditable, UsesUuid, SoftDeletes;

    protected $fillable = [
        'project_id','title','description','status','priority','due_date'
    ];

    protected $casts = [
        'due_date' => 'date:Y-m-d',
    ];

    protected static function boot() {
        parent::boot();
        static::bootUsesUuid();
    }

    public function project() { return $this->belongsTo(Project::class); }
}