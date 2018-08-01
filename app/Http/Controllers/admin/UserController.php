<?php namespace App\Http\Controllers\Admin;

use AppUser;
use App\User;
use App\Http\Controllers\Controller;

class UserController extends Controller
{
    public function _list()
    {
        //$this->layout->route = 'users_list';
        $menu = 'users';
        return \View::make('admin.users.list', compact('menu'));
    }


    public function edit($id = null)
    {
        /* $this->layout->route = 'users_edit';
        $this->layout->menu = 'users'; */
        return \View::make('admin.users.edit')->with([
            'user' => $id !== null? User::find($id) : new User,
            'menu' => 'users'
        ]);
    }


    public function save()
    {
        $user = strlen(request('id'))? User::find(request('id')) : new User;

        $user->admin = (boolean) request('admin', false);
        $user->email = request('email');
        $user->password = strlen(request('password'))? \Hash::make(request('password')) : $user->password;
        $user->name = request('name');
        $user->surname = request('surname');
        $user->phone = request('phone');
        $user->address = request('address');
        $user->postal_code = request('postal_code');
        $user->city = request('city');

        $response = [];

        if (!$user->save()) {
            \Session::push('reports', (object) [
                'type' => 'error',
                'text' => !strlen(request('id'))? 'Couldnt create the user' : 'Couldnt save the user'
            ]);

            return \Response::json($response);
        }

        \Session::push('reports', (object) [
            'type' => 'info',
            'text' => !strlen(request('id'))? 'User created successfully' : 'User updated successfully'
        ]);

        $response['result'] = 'OK';

        if (!strlen(request('id'))) {
            $response['redirect'] = '/admin/users/edit/'. $user->id;
        }

        return \Response::json($response);
    }


    public function delete()
    {
        $response = [];

        if (request()->has('id')) {
            $user = User::find(request('id'));

            if (!$user->delete()) {
                \Session::push('reports', (object) [
                    'type' => 'error',
                    'text' => 'Couldnt delete the user'
                ]);
            } else {
                \Session::push('reports', (object) [
                    'type' => 'info',
                    'text' => 'User deleted successfully'
                ]);

                $response['result'] = 'OK';
                $response['redirect'] = '/admin/users/list';
            }
        } elseif (request()->has('selected') and count(request('selected'))) {
            User::destroy(request('selected'));

            \Session::push('reports', (object) [
                'type' => 'info',
                'text' => 'Users deleted successfully'
            ]);

            $response['redirect'] = '/admin/users/list';
        } else {
            \Session::push('reports', (object) [
                'type' => 'info',
                'text' => 'No user selected to delete'
            ]);
        }

        return \Response::json($response);
    }




    /* public function login()
    {
        if (\Auth::check()) {
            return \Redirect::to('/admin/users/list');
        }

        if (request('email')) {
            \Auth::attempt([
                'email' => request('email'),
                'password' => request('password')
            ], (boolean) request('remember', false));

            if (\Auth::check()) {
                return \Redirect::to('/admin/users/list');
            } else {
                \Session::push('reports', (object) [
                    'type' => 'error',
                    'text' => 'Wrong email or password'
                ]);
            }
        }

        $this->layout->route = 'users_login';
        $this->layout->menu = 'users';
        return \View::make('admin.users.login');
    }


    public function logout()
    {
        \Auth::logout();
        \Session::forget('user');

        return \Redirect::to('/admin/users/login');
    } */
}
