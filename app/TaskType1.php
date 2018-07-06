<?php
namespace App;

use App\Project;
use App\TaskType1;

class TaskType1 extends \Eloquent
{
    protected $table = 'tasks_type1';


    public function project()
    {
        return $this->belongsTo(Project::class);
    }
    

    public static function get_rooms()
    {
        return [
            '1' => 'Salon',
            '2' => 'Chambre',
            '3' => 'Salle de bain',
            '4' => 'Cuisine',
            '5' => 'Bureau',
            '99' => 'Autre'
        ];
    }


    public function get_room($id = null)
    {
        return TaskType1::get_rooms()[isset($id)? $id : $this->room];
    }


    // Targets
    public static function get_targets()
    {
        return [
            '1' => 'Murs et plafond',
            '2' => 'Murs uniquement',
            '3' => 'Plafond uniquement'
        ];
    }


    public function get_target($id = null)
    {
        return TaskType1::get_targets()[isset($id)? $id : $this->target];
    }


    // Wall tasks
    public static function get_wall_tasks()
    {
        return [
            '1' => 'Le support est prêt',
            '2' => 'Support à préparer',
            '3' => 'Revêtement à déposer'
        ];
    }


    public function get_wall_task($id = null)
    {
        return TaskType1::get_wall_tasks()[isset($id)? $id : $this->wall_task];
    }


    // Wall statuses
    public static function get_wall_statuses()
    {
        return [
            '1' => 'Bon état',
            '2' => 'Etat moyen',
            '3' => 'Mauvais état'
        ];
    }


    public function get_wall_status($id = null)
    {
        return TaskType1::get_wall_statuses()[isset($id)? $id : $this->wall_status];
    }


    // Old coatings
    public static function get_old_coatings()
    {
        return [
            '1' => 'Papier peint',
            '2' => 'Carrelage',
            '3' => 'Enduit décoratif'
        ];
    }


    public function get_old_coating($id = null)
    {
        return TaskType1::get_old_coatings()[isset($id)? $id : $this->old_coating];
    }


    // Finishes
    public static function get_finishes()
    {
        return [
            '1' => 'Peinture mate',
            '2' => 'Peinture velours',
            '3' => 'Peinture satinée',
            '4' => 'Toile de verre'
        ];
    }


    public function get_finish($id = null)
    {
        return TaskType1::get_finishes()[isset($id)? $id : $this->finish];
    }


    // Price multiplier
    public function multiplier($room = null, $ceiling_height = null)
    {
        if ($room === null) {
            $room = $this->room;
        }

        if ($ceiling_height === null) {
            $ceiling_height = $this->ceiling_height;
        }

        $multipliers = [
            1 => 1.58,
            2 => 3.13,
            3 => 3.1,
            4 => 2.56,
            5 => 3.13,
            99 => 2.7
        ];

        return $ceiling_height * $multipliers[$room] / 2.5;
    }


    public function services()
    {
        $services = [];
        $multiplier = $this->multiplier();
        $element = $this->room == 99? $this->other_room : $this->get_room();



/***************/
        if ($this->target == 1 || $this->target == 2) {
            // Wall status
            if ($this->wall_status !== null && $this->wall_status > 1) {
                if ($this->wall_status == 2) {
                    $price = 4;
                } elseif ($this->wall_status == 3) {
                    $price = 7;
                }

                $services[] = (object) [
                    'element' => $element,
                    'description' => 'Preparation des murs en '. strtolower($this->get_wall_status()),
                    'qtty' => number_format($this->walls_surface * $multiplier, 2, ',', ' ') .' m<sup>2</sup>',
                    'price' => $price,
                    'amount' => $this->walls_surface * $multiplier * $price
                ];
            }

            // Old coating
            if ($this->old_coating !== null) {
                if ($this->old_coating == 1) {
                    $price = 10;
                } elseif ($this->old_coating == 2) {
                    $price = 13;
                } elseif ($this->old_coating == 3) {
                    $price = 10;
                }

                if ($this->old_coating == 1) {
                    $description = 'Dépose du papier peint existant + préparation des murs';
                } elseif ($this->old_coating == 2) {
                    $description = 'Dépose du carrelage existant + préparation des murs';
                } elseif ($this->old_coating == 3) {
                    $description = 'Dépose de l\'enduit décoratif existant + préparation des murs';
                }

                $services[] = (object) [
                    'element' => $element,
                    'description' => $description,
                    'qtty' => number_format($this->walls_surface * $multiplier, 2, ',', ' ') .' m<sup>2</sup>',
                    'price' => $price,
                    'amount' => $this->walls_surface * $multiplier * $price
                ];
            }
        }
        /************/






        // Walls
        if ($this->target == 1 || $this->target == 2) {
            $price = 9;

            if ($this->finish == 2) {
                $price += 0.9;
            } elseif ($this->finish == 3) {
                $price += 1.5;
            } elseif ($this->finish == 4) {
                $price += 7;
            }

            if ($this->finish == 4) {
                //$description = $this->get_finish();
                $description = 'Pose de toile de verre + mise en peinture des murs';
            } else {
                $description = 'Mise en peinture des murs <br>(Impression si nécessaire + 2 couches de '. strtolower($this->get_finish()) .')';
            }

            $services[] = (object) [
                'element' => $element,
                'description' => $description,
                'qtty' => number_format($this->walls_surface * $multiplier, 2, ',', ' ') .' m<sup>2</sup>',
                'price' => $price,
                'amount' => $this->walls_surface * $multiplier * $price
            ];
        }

        // Ceiling
        if ($this->target == 1 || $this->target == 3) {
            $price = 11;

            $services[] = (object) [
                'element' => $element,
                'description' => 'Mise en peinture du plafond <br>(Impression si nécessaire + 2 couches de peinture mate)',
                'qtty' => number_format($this->walls_surface, 2, ',', ' ') .' m<sup>2</sup>',
                'price' => $price,
                'amount' => $this->walls_surface * $price
            ];
        }

        // Windows
        if ($this->windows > 0) {
            $price = 45;

            $services[] = (object) [
                'element' => $element,
                'description' => 'Mise en peinture de fenêtre <br>(Ponçage du support + 2 couches de peinture spéciale boiseries)',
                'qtty' => $this->windows,
                'price' => $price,
                'amount' => $this->windows * $price
            ];
        }

        // Doors
        if ($this->doors > 0) {
            $price = 50;

            $services[] = (object) [
                'element' => $element,
                'description' => 'Mise en peinture de porte <br>(Ponçage du support + 2 couches de peinture spéciale boiseries)',
                'qtty' => $this->doors,
                'price' => $price,
                'amount' => $this->doors * $price
            ];
        }

        // Radiators
        if ($this->radiators > 0) {
            $price = 60;

            $services[] = (object) [
                'element' => $element,
                'description' => 'Mise en peinture de radiateur <br>(Ponçage du support + 2 couches de peinture haute température)',
                'qtty' => $this->radiators,
                'price' => $price,
                'amount' => $this->radiators * $price
            ];
        }

/***************/

        return $services;
    }


    public function total_surface()
    {
        if ($this->target == 1) {//mur et plafond
            return $this->walls_surface * $this->multiplier() + $this->walls_surface;
        } elseif ($this->target == 2) {//mur uniquement
            return $this->walls_surface * $this->multiplier() ;
        } elseif ($this->target == 3) {//plafond uniquement
            return $this->walls_surface;
        }
    }


    public function total_amount()
    {
        $total = 0;

        foreach ($this->services() as $service) {
            $total += $service->amount;
        }

        return $total;
    }
}
