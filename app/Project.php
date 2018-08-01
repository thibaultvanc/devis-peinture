<?php
namespace App;

use App\User;
use App\Surface;
use App\TaskType1;
use App\TaskType2;
use App\TaskType3;

class Project extends \Eloquent
{
    protected $table = 'projects';
    protected $dates = ['created_at', 'updated_at'];


    public function user()
    {
        return $this->belongsTo(User::class);
    }


    public function tasks()
    {
        if ($this->type == 1) {
            return $this->hasMany(TaskType1::class);
        } elseif ($this->type == 2) {
            return $this->hasMany(TaskType2::class);
        }

        return $this->hasMany(TaskType3::class);
    }


    public static function get_types()
    {
        return [
            '1' => 'Peinture Interieure',
            '2' => 'Peinture façade',
            '3' => 'Nettoyage façade'
        ];
    }


    public function get_type($id = null)
    {
        return self::get_types()[isset($id)? $id : $this->type];
    }


    public static function get_delays()
    {
        return [
            'Au plus vite',
            'Sous 1 mois',
            'Sous 2 mois',
            'Sous 3 mois',
            'Sous 6 mois',
            'Pas de date fixée'
        ];
    }


    public static function get_goals()
    {
        return [
            'Obtenir un devis et trouver une entreprise',
            'Trouver une entreprise disponible',
            'Avoir juste une idée de prix'
        ];
    }


    public function add_tasks($data)
    {
        if ($this->type == 1) {
            $tasks = [];

            for ($i = 0, $num_tasks = count(request('room')); $i < $num_tasks; $i++) {
                $task = new TaskType1;
                $task->room = $data['room'][$i];
                $task->other_room = strlen($data['other_room'][$i])? $data['other_room'][$i] : null;
                $task->walls_surface = str_replace(',', '.', $data['walls_surface'][$i]);
                $task->ceiling_height = str_replace(',', '.', $data['ceiling_height'][$i]);
                $task->target = $data['target'][$i];
                $task->windows = $data['windows'][$i];
                $task->doors = $data['doors'][$i];
                $task->radiators = $data['radiators'][$i];
                $task->wall_task = $data['wall_task'][$i];
                $task->wall_status = $data['wall_task'][$i] == 2? each($data['type1_wall_status'])['value'] : null;
                $task->old_coating = $data['wall_task'][$i] == 3? each($data['old_coating'])['value'] : null;
                $task->finish = $data['type1_finish'][$i];

                $tasks[] = $task;
            }

            $this->tasks = $tasks;
        } elseif ($this->type == 2) {

            //dd($data);
            $task = new TaskType2;
            $task->windows = $data['windows_23'];
            $task->picture_windows = $data['picture_windows'];
            $task->doors = $data['doors_23'];
            $task->wall_coating = $data['wall_coating'];
            $task->wall_status = $data['type2_wall_status'];
            $task->finish = $data['type2_finish'];

            $surfaces = [];
            foreach ($data['surfaces'] as $id=>$sqm) {
                $surface = new Surface;
                $surface->surface = str_replace(',', '.', $sqm);
                $surface->hauteur = $data['hauteur'][$id];
                $surface->largeur = $data['largeur'][$id];
                $surfaces[] = $surface;
            }

            $task->surfaces = $surfaces;

            $this->tasks = [$task];
        } elseif ($this->type == 3) {
            $task = new TaskType3;
            $task->windows = $data['windows_23'];
            $task->picture_windows = $data['picture_windows'];
            $task->doors = $data['doors_23'];
            $task->wall_coating = $data['wall_coating'];
            $task->finish = $data['type3_finish'];

            $surfaces = [];
            foreach ($data['surfaces'] as $id=>$sqm) {
                $surface = new Surface;
                $surface->surface = str_replace(',', '.', $sqm);
                $surface->hauteur = $data['hauteur'][$id];
                $surface->largeur = $data['largeur'][$id];
                $surfaces[] = $surface;
            }

            $task->surfaces = $surfaces;

            $this->tasks = [$task];
        }
    }


    public function num_tasks()
    {
        return count($this->tasks);
    }


    public function total_surface()
    {
        $total_surface = 0;

        foreach ($this->tasks as $task) {
            $total_surface += $task->total_surface();
        }

        return $total_surface;
    }


    public function total_amount()
    {
        $total_amount = 0;

        foreach ($this->tasks as $task) {
            $total_amount += $task->total_amount();
        }

        return $total_amount;
    }
}
