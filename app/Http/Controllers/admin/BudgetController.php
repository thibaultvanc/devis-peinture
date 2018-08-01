<?php 
namespace App\Http\Controllers\Admin;

use App\User;
use App\Project;
use App\Http\Controllers\Controller;

class BudgetController extends Controller
{
    /**
      ███████╗████████╗███████╗██████╗      ██╗
      ██╔════╝╚══██╔══╝██╔════╝██╔══██╗    ███║
      ███████╗   ██║   █████╗  ██████╔╝    ╚██║
      ╚════██║   ██║   ██╔══╝  ██╔═══╝      ██║
      ███████║   ██║   ███████╗██║          ██║
      ╚══════╝   ╚═╝   ╚══════╝╚═╝          ╚═╝

     *
     * @return void
     */
    public function step1()
    {
        //$project = \Session::has('project')? unserialize(\Session::get('project')) : new \Project;
        //\Session::flush();
        if (request('recup_project')) {
            //\Session::flush();

                


            $recup_project = request('recup_project');
            $project = Project::find($recup_project);
            $project['tasks']=$project->tasks()->get();
            foreach ($project['tasks'] as $task) {
                if (method_exists($task, "surfaces")) {
                    $task['surfaces']=$task->surfaces()->get();
                }
            }
            $user = User::find($project->user_id);
            if (!is_null($user)) {
                \Auth::login($user);
            }
                //\Session::put('project', serialize($project));
                //$project = new \Project;
        } else {
            if (\Session::has('project')) {
                $project = unserialize(\Session::get('project'));
            } else {
                //\Session::flush();
                //\Session::flush();
                $project = new Project;
                //dd($project);
            }
        }

        
        //dd($project->toJson());


        if (request()->has('delay')) {
            $project->delay = request('delay');
            $project->goal = request('goal');
        }

        \Session::put('project', serialize($project));

        if (\Auth::user() !== null) {
            $user = \Auth::user();
        }

        if ((!isset($user) || $user === null) && request()->has('email') && strlen(request('email'))) {
            $user = User::where('email', request('email'))
                ->first();
        }

        if (!isset($user) || $user === null) {
            $user = \Session::has('user')? unserialize(\Session::get('user')) : new User;
        }

        if (request()->has('email')) {
            $user->name = request('name');
            $user->surname = request('surname');
            $user->postal_code = request('postal_code');
            $user->phone = request('phone');
            $user->email = request('email');
        }

        if ($user->exists) {
            $user->save();
            \Auth::login($user);
        } else {
            \Session::put('user', serialize($user));
        }
        


        //$this->layout->route = 'budget_step1';
        return \View::make('web.budget.step1')->with([
            'project' => $project,
            'contact' => request('contact')
        ]);
    }

    /**
     ███████╗████████╗███████╗██████╗     ██████╗
     ██╔════╝╚══██╔══╝██╔════╝██╔══██╗    ╚════██╗
     ███████╗   ██║   █████╗  ██████╔╝     █████╔╝
     ╚════██║   ██║   ██╔══╝  ██╔═══╝     ██╔═══╝
     ███████║   ██║   ███████╗██║         ███████╗
     ╚══════╝   ╚═╝   ╚══════╝╚═╝         ╚══════╝

     *
     */
    public function step2()
    {
        $project = unserialize(\Session::get('project'));
        $project->type = request('type');
        $project->add_tasks(request()->all());
        //dd($project);
        \Session::put('project', serialize($project));

        $user = \Auth::user() !== null? \Auth::user() : unserialize(\Session::get('user'));

        return \View::make('web.budget.step2', [
            'project' => $project,
            'user' => $user
        ]);
    }









    /**
     ███████╗████████╗███████╗██████╗     ██████╗
     ██╔════╝╚══██╔══╝██╔════╝██╔══██╗    ╚════██╗
     ███████╗   ██║   █████╗  ██████╔╝     █████╔╝
     ╚════██║   ██║   ██╔══╝  ██╔═══╝      ╚═══██╗
     ███████║   ██║   ███████╗██║         ██████╔╝
     ╚══════╝   ╚═╝   ╚══════╝╚═╝         ╚═════╝

     *
     * @return void
     */
    public function step3()
    {
        //$project = unserialize(\Session::get('project'));
        //echo \Session::get('project');
        $project = request('recup_project')? Project::find(request('recup_project')) : unserialize(\Session::get('project'));
        //dd($project);
        //(request('recup_project'))?  $project = request('recup_project' : $project = unserialize(\Session::get('project'));
        //print_r($project);
        
        $project->delay = request('delay');
        $project->goal = request('goal');


        $project->num_tasks = $project->num_tasks();
        $project->total_surface = $project->total_surface();
        $project->total_amount = $project->total_amount();
        
        

        //\Session::put('project', serialize($project));


        if (\Auth::user() !== null) {
            $user = \Auth::user();
        }

        if (!isset($user) || $user === null) {
            $user = User::where('email', request('email'))
                ->first();

            if ($user === null) {
                $user = \Session::has('user')? unserialize(\Session::get('user')) : new User;
            }
        }





        $user->name = request('name');
        $user->surname = request('surname');
        $user->postal_code = request('postal_code');
        $user->phone = request('phone');
        $user->email = request('email');



        if (request('recup_project')) {
            $user = \user::find(request('us'));
        }


        if ($user->exists) {
            $user->save();
            \Auth::login($user);
        } else {
            \Session::put('user', serialize($user));
        }



            //
            $project->user_id = $user->id;

        $tasks = $project->tasks;
            //print_r($project->tasks);
            unset($project->tasks);

        $project->save();
            
        $project->tasks()->delete();
            

            // Tasks
            foreach ($tasks as $task) {
                $task->project_id = $project->id;

                if (isset($task->surfaces)) {
                    $surfaces = $task->surfaces;
                    unset($task->surfaces);

                    $task->save();

                    foreach ($surfaces as $surface) {
                        $surface->{'task_type'. $project->type .'_id'} = $task->id;
                        $surface->save();
                    }
                } else {
                    $task->save();
                }
            }
            //
    
        
        $numero = \DB::table('projects')->orderBy('created_at', 'desc')->first();
        $numero = $numero->id;
        \Session::put('numero', $numero);

        $numero = date('dmy').$numero;
        

        $nb_mur=0;
        if ($project->type == 2 || $project->type == 2) {
            foreach ($task->surfaces as $key => $value) {
                $nb_mur++;
            }
        }





        $data = array(
                         'userid' => $user->id,
                         'postal_code'=>$user->postal_code,
                         'numero' => $numero,
                         'prenom' => $user->surname,
                         'nom' => $user->name,
                         'email'=> $user->email,
                         'phone' => $user->phone,
                         'num_tasks' => $project->num_tasks,
                         'total_surface' => $project->total_surface,
                         'total_amount' => $project->total_amount,
                         'idproject' => $project->id,
                         'project' => $project,
                         'nb_mur' => $nb_mur,
                         'delay' => $project->delay,
                         'goal' => $project->goal

                         
                         

                          );

        \Mail::send('web.mail', $data, function ($message) use ($data) {
            $message->to($data['email']);
            //$message->cc('j.ferrando@direct-peinture.com');
            //$message->cc('l.desimone@me.com');
            $message->bcc('info@organit.fr');
            //$message->to('thibaultvanc@gmail.com');
            $message->subject("Devis Direct Peinture n° : $data[numero] ");
        });


        $finish = false;
        return  \View::make('web.budget.step3', [
            'project' => $project,
            'user' => $user,
            'numero' => $numero,
            'finish' => $finish,
            'nb_mur' => $nb_mur
        ]);
    }



    /**
     ███████╗██╗███╗   ██╗██╗███████╗██╗  ██╗
     ██╔════╝██║████╗  ██║██║██╔════╝██║  ██║
     █████╗  ██║██╔██╗ ██║██║███████╗███████║
     ██╔══╝  ██║██║╚██╗██║██║╚════██║██╔══██║
     ██║     ██║██║ ╚████║██║███████║██║  ██║
     ╚═╝     ╚═╝╚═╝  ╚═══╝╚═╝╚══════╝╚═╝  ╚═╝

     *
     */
    public function finish()
    {


        // User
        $user = \Auth::user() !== null? \Auth::user() : unserialize(\Session::get('user'));

        if (!$user->exists) {
            $user->save();
            \Auth::login($user);
        }

        // Project
        $project = unserialize(\Session::get('project'));
        $project->user_id = $user->id;

        $numero = \Session::get('numero');

        $tasks = $project->tasks;
        unset($project->tasks);
/*
        $project->save();

        // Tasks
        foreach ($tasks as $task) {
            $task->project_id = $project->id;

            if (isset($task->surfaces)) {
                $surfaces = $task->surfaces;
                unset($task->surfaces);

                $task->save();

                foreach ($surfaces as $surface) {
                    $surface->{'task_type'. $project->type .'_id'} = $task->id;
                    $surface->save();
                }
            } else {
                $task->save();
            }
        }
*/
        //\Session::forget('project');
        //\Session::forget('user');
        //\Session::flush();

        $finish = true;

        $this->layout->route = 'budget_step3';
        $this->layout->content = \View::make('web.budget.step1', [
            'project' => $project,
            'user' => $user,
            'numero' => $numero,
            'finish' => $finish
        ]);
        /*
        $this->layout->route = 'budget_finish';
        $this->layout->content = \View::make('web.budget.finish', [
            'project' => $project,
            'user' => $user,
            'numero' => $numero
        ]);
        */
    }









    public function test()
    {
        $project = \Session::has('project')? unserialize(\Session::get('project')) : new \Project;
        //dd($project);
        if (request()->has('delay')) {
            $project->delay = request('delay');
            $project->goal = request('goal');
        }

        \Session::put('project', serialize($project));

        if (\Auth::user() !== null) {
            $user = \Auth::user();
        }

        if ((!isset($user) || $user === null) && request()->has('email') && strlen(request('email'))) {
            $user = \User::where('email', request('email'))
                ->first();
        }

        if (!isset($user) || $user === null) {
            $user = \Session::has('user')? unserialize(\Session::get('user')) : new \User;
        }

        if (request()->has('email')) {
            $user->name = request('name');
            $user->surname = request('surname');
            $user->postal_code = request('postal_code');
            $user->phone = request('phone');
            $user->email = request('email');
        }

        if ($user->exists) {
            $user->save();
            \Auth::login($user);
        } else {
            \Session::put('user', serialize($user));
        }

        $this->layout->route = 'budget_step1';
        $this->layout->content = \View::make('web.budget.test')->with([
            'project' => $project
        ]);
    }
}
