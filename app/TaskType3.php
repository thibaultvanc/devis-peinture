<?php
namespace App;

use App\Project;
use App\Surface;
use App\TaskType3;

class TaskType3 extends \Eloquent
{
    protected $table = 'tasks_type3';


    public function project()
    {
        return $this->belongsTo(Project::class);
    }


    public function surfaces()
    {
        return $this->hasMany(Surface::class);
    }


    // Wall statuses
    public static function get_wall_coatings()
    {
        return [
            '1' => 'Peinture',
            '2' => 'Enduit',
            '3' => 'Crépis'
        ];
    }


    public function get_wall_coating($id = null)
    {
        return TaskType3::get_wall_coatings()[isset($id)? $id : $this->wall_coating];
    }


    // Finishes
    public static function get_finishes()
    {
        return [
            '1' => 'Nettoyage standard',
            '2' => 'Nettoyage + anti-mousse',
            '3' => 'Nettoyage + anti-mouse + traitement hydrofuge'
        ];
    }


    public function get_finish($id = null)
    {
        return TaskType3::get_finishes()[isset($id)? $id : $this->finish];
    }


    public function services()
    {
        $services = [];

        // Surfaces
        
        
        $finish_descr='';
        $surface_deductible = 0;
        $price = 0;
        


        /*********FINITION************/
        if ($this->finish == 1) {
            $price += 8;
            $finish_descr = 'Nettoyage standard ( nettoyage haute pression + application d\'un décrassant biologique + rinçage )';
        } elseif ($this->finish == 2) {
            $price += 10;
            $finish_descr = 'Nettoyage + Anti-mousse ( nettoyage haute pression + application d\'un décrassant biologique + rinçage + application d\'un anti-mousse )';
        } elseif ($this->finish == 3) {
            $price += 13;
            $finish_descr = 'Nettoyage + Anti-mousse + traitement hydrofuge ( nettoyage haute pression + application d\'un décrassant biologique + rinçage + application d\'un anti-mousse hydrofuge )';
        }




        /*********FINITION************/
        if ($this->wall_coating == 1) {
            $price += 0;
            $wall_coating_descr = '';
        } elseif ($this->wall_coating == 2) {
            $price += 2;
            $wall_coating_descr = '';
        } elseif ($this->wall_coating == 3) {
            $price += 3;
            $wall_coating_descr = '';
        }





        $counter = 1;
        foreach ($this->surfaces as $surface) {
            $services[] = (object) [
                'element' => 'Mur '. $counter,
                'description' => $finish_descr,
                'qtty' => number_format($surface->surface, 2, ',', ' ') .' m<sup>2</sup>',
                'price' => $price,
                'amount' => $surface->surface  * $price
            ];

            $counter++;
        }



        // Windows
        if ($this->windows > 0) {
            $surface_deductible = 2;

            $services[] = (object) [
                'element' => 'Fenêtres',
                'description' => '',//Mettre '. $this->windows .' par défaut
                'qtty' => $this->windows * -$surface_deductible.' m<sup>2</sup>',
                'price' => $price,
                'amount' => ($this->windows * $surface_deductible) * -$price
            ];
        }

        // Picture windows
        if ($this->picture_windows > 0) {
            $surface_deductible = 5;

            $services[] = (object) [
                'element' => 'Baies vitrées',
                'description' => '' ,//$this->picture_windows
                'qtty' => $this->picture_windows * -$surface_deductible.' m<sup>2</sup>',
                'price' => $price,
                'amount' => ($this->picture_windows * $surface_deductible) * -$price
            ];
        }

        // Doors
        if ($this->doors > 0) {
            $surface_deductible = 2;

            $services[] = (object) [
                'element' => 'Portes',
                'description' => '',//$this->doors
                'qtty' => $this->doors * -$surface_deductible.' m<sup>2</sup>',
                'price' => $price,
                'amount' => ($this->doors * $surface_deductible) * -$price
            ];
        }



        
        return $services;
    }








/*
    public function services() {
        $services = [];

        // Surfaces
        $price = 10;

        if ($this->wall_coating == 2)
            $price += 1;

        elseif ($this->wall_coating == 3)
            $price += 2;

        if ($this->finish == 2)
            $price += 2;

        elseif ($this->finish == 3)
            $price += 5;

        $counter = 1;
        foreach ($this->surfaces as $surface) {
            $services[] = (object) [
                'element' => 'Mur façade '. $counter,
                'description' => 'Nettoyage du mur de façade '. $counter,
                'qtty' => number_format($surface->surface, 2, ',', ' ') .' m<sup>2</sup>',
                'price' => $price,
                'amount' => $surface->surface * $price
            ];

            $counter++;
        }

        // Windows
        if ($this->windows > 0) {
            $price = - ($price * 2);

            $services[] = (object) [
                'element' => 'Fenêtres',
                'description' => '',//$this->windows
                'qtty' => $this->windows,
                'price' => $price,
                'amount' => $this->windows * $price
            ];
        }

        // Picture windows
        if ($this->picture_windows > 0) {
            $price = - ($price * 5);

            $services[] = (object) [
                'element' => 'Baies vitrées',
                'description' => '',//$this->picture_windows
                'qtty' => $this->picture_windows,
                'price' => $price,
                'amount' => $this->picture_windows * $price
            ];
        }

        // Doors
        if ($this->doors > 0) {
            $price = - ($price * 2);

            $services[] = (object) [
                'element' => 'Portes',
                'description' => '',//$this->doors
                'qtty' => $this->doors,
                'price' => $price,
                'amount' => $this->doors * $price
            ];
        }
        return $services;
    }
*/

    public function total_surface()
    {
        $total = 0;
        $surface_deductible = 0;


        if ($this->windows > 0) {
            $surface_deductible += 2;
        }

        // Picture windows
        if ($this->picture_windows > 0) {
            $surface_deductible += 5;
        }

        // Doors
        if ($this->doors > 0) {
            $surface_deductible += 2;
        }



        foreach ($this->surfaces as $surface) {
            $total += $surface->surface ;
                    //$total += -$surface_deductible * $this->doors;
                    //$total += -$surface_deductible * $this->windows;
        }
        $total = $total - $surface_deductible ;
        return $total;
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
