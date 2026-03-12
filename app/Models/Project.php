<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = ['title', 'manager_id', 'deadline'];

    public function manager() {
        return $this->belongsTo(Manager::class);
    }
}
