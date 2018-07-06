@extends('backoffice.layout')

@yield('title', 'Bachoffice')

@section('content')

    <h1>{{User::count()}} Users</h1>
    <h1>{{Project::count()}} Projects</h1>
    <h1 style="color:gray">{{Project::count()}} validatd Projects (ajouter satut)</h1>


@endsection