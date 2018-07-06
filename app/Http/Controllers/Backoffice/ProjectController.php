<?php namespace App\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;

class ProjectController extends Controller
{
    protected $layout = 'admin.layout';


    public function _list()
    {
        $this->layout->route = 'projects_list';
        $this->layout->menu = 'projects';
        $this->layout->content = \View::make('admin.projects.list');
    }


    public function edit($id = null)
    {
        $this->layout->route = 'projects_edit';
        $this->layout->menu = 'projects';
        $this->layout->content = \View::make('admin.projects.edit')->with([
            'project' => $id !== null? \Project::find($id) : new \Project
        ]);
    }


    public function save()
    {
        $project = \Project::find(request('id'));
        $project->type = request('type');
        $project->user_id = request('user_id');

        $response = [];

        if (!$project->save()) {
            \Session::push('reports', (object) [
                'type' => 'error',
                'text' => 'Couldnt save the project'
            ]);

            return \Response::json($response);
        }

        \Session::push('reports', (object) [
            'type' => 'info',
            'text' => 'Project updated successfully'
        ]);

        $response['result'] = 'OK';

        if (!strlen(request('id'))) {
            $response['redirect'] = '/admin/projects/edit/'. $project->id;
        }

        return \Response::json($response);
    }


    public function delete()
    {
        $response = [];

        if (request()->has('id')) {
            $project = \Project::find(request('id'));

            if (!$project->delete()) {
                \Session::push('reports', (object) [
                    'type' => 'error',
                    'text' => 'Couldnt delete the project'
                ]);
            } else {
                \Session::push('reports', (object) [
                    'type' => 'info',
                    'text' => 'Project deleted successfully'
                ]);

                $response['result'] = 'OK';
                $response['redirect'] = '/admin/projects/list';
            }
        } elseif (request()->has('selected') and count(request('selected'))) {
            \Project::destroy(request('selected'));

            \Session::push('reports', (object) [
                'type' => 'info',
                'text' => 'Projects deleted successfully'
            ]);

            $response['redirect'] = '/admin/projects/list';
        } else {
            \Session::push('reports', (object) [
                'type' => 'info',
                'text' => 'No project selected to delete'
            ]);
        }

        return \Response::json($response);
    }
}
