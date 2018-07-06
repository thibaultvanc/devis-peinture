<?php
namespace App;

use App\TaskType2;
use App\TaskType3;

class Surface extends \Eloquent
{
    protected $table = 'surfaces';


    public function task()
    {
        if ($this->task_type2_id !== null) {
            return $this->belongsTo(TaskType2::class);
        }

        return $this->belongsTo(TaskType3::class);
    }
}
