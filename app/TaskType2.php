<?php
namespace App;

use App\Project;
use App\Surface;
use App\TaskType2;

class TaskType2 extends \Eloquent
{
    protected $table = 'tasks_type2';


    public function project()
    {
        return $this->belongsTo(Project::class);
    }


    public function surfaces()
    {
        return $this->hasMany(Surface::class);
    }


    // Wall statuses
    public static function get_wall_statuses()
    {
        return [
            '1' => 'Bon état',
            '2' => 'Fisurés',
            '3' => 'Cloqués',
            '4' => 'Fisurés et cloqués',
            '5' => 'Faïencés ou farinants'
        ];
    }


    public function get_wall_status($id = null)
    {
        return TaskType2::get_wall_statuses()[isset($id)? $id : $this->wall_status];
    }






    // Wall coating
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
        return TaskType2::get_wall_coatings()[isset($id)? $id : $this->wall_coating];
    }






    // Finishes
    public static function get_finishes()
    {
        return [
            '1' => 'Peinture standard',
            '2' => 'Peinture anti-encrassement'
        ];
    }


    public function get_finish($id = null)
    {
        return TaskType2::get_finishes()[isset($id)? $id : $this->finish];
    }




    public function services()
    {
        $services = [];

        // Surfaces
        
        
        $surface_deductible = 0;
        $price = 0;
        



        /*********FINITION************/
        if ($this->finish == 1) {
            $price += 18;
            $finish_descr = '';
        } elseif ($this->finish == 2) {
            $price += 26;
            $finish_descr = '';
        }



        $price_ws = 0;
        /*********REVETEMENT************/
        if ($this->wall_status == 1) {
            $price_ws = 0;
            $wall_status_descr = '';
        }

        if ($this->wall_status == 2) {
            $price_ws = 7;
            $wall_status_descr = 'Réparation des fissures ( Ouverture des fissures + rebouchage au mortier ou mastic élastomère suivant type de fissures )';
        } elseif ($this->wall_status == 3) {
            $price_ws = 6;
            $wall_status_descr = 'Elimination des cloques ( Grattage de la zone cloquée + rebouchage avec produit adapté à votre revêtement )';
        } elseif ($this->wall_status == 4) {
            $price_ws = 7;
            $wall_status_descr = 'Réparation des fissures et élimination des cloques (Ouverture des fissures + Grattage des zones cloquées + rebouchage)';
        } elseif ($this->wall_status == 5) {
            $price_ws = 4;
            $wall_status_descr = 'Traitement des murs farinants ou fayancés ( Nettoyage haute pression + pose d\'une couche de fixateur de fond)';
        }



        if ($price_ws > 0) {
            # code...
            $services[] = (object) [
                    'element' => 'Mur ',
                    'description' => $wall_status_descr,
                    'qtty' => number_format($this->total_surface(), 2, ',', ' ') .' m<sup>2</sup>',
                    'price' => $price_ws,
                    'amount' => $this->total_surface()  * $price_ws
                ];
        }






        /*********FINITION************/
        if ($this->wall_coating == 1) {
            $price += 0;
            $finish_descr = '';
        } elseif ($this->wall_coating == 2) {
            $price += 2;
            $finish_descr = '';
        } elseif ($this->wall_coating == 3) {
            $price += 3;
            $finish_descr = '';
        }




        $counter = 1;
        foreach ($this->surfaces as $surface) {
            $services[] = (object) [
                'element' => 'Mur '. $counter,
                'description' => 'Mise en peinture du mur de façade<br>'.
                 '( Nettoyage haute pression + Sous couche d\'accroche si neccessaire + 2 couches de '.strtolower($this->get_finish()).')',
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
