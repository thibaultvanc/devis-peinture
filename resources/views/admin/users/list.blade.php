@extends('admin.layout')

@section('route', 'user_list')

@section('content')

<h1>Users list</h1>

<div class="block">
	<div class="aright">
		<form method="post" action="javascript: void(0);"><?php
            $filter = isset($filtering->users)? $filtering->users : (object) []; ?>

			<label>Search: <input type="text" name="name" value="<?= (isset($filter->name)? $filter->name : '') ?>" style="width: 300px;"></label>
			<button onclick="$('table[data-rel=users]').table('filter', this.form);"><i class="fa fa-search" style="margin: 0;"></i></button>
		</form>
	</div>
	<div class="spacer"></div>

	<form method="post" action="javascript: void(0);">
		<table class="list editable" data-rel="users">
			<thead>
				<tr>
					<th class="selected"><input type="checkbox" onclick="$(this.form).form('check', {'mode': this});"></th>
					<th data-sort-field="name" data-sort-mode="asc">Nom</th>
					<th data-sort-field="surname" data-sort-mode="asc">Prenom</th>
					<th data-sort-field="email" data-sort-mode="asc">Email</th>
					<th colspan="2" data-sort-field="created_at" data-sort-mode="desc">Date</th>
				</tr>
			</thead>

			<tbody><?php
                $sort = isset($sorting->users)? $sorting->users : (object) [
                    'field' => 'name',
                    'mode' => 'asc'
                ];

                $users = User::orderBy($sort->field, $sort->mode);

                if (isset($filter->name)) {
                    $users = $users->where('name', 'like', '%'. $filter->name .'%')
                        ->orWhere('surname', 'like', '%'. $filter->name .'%')
                        ->orWhere('email', 'like', '%'. $filter->name .'%');
                }

                $users = $users->paginate(40);
                foreach ($users as $user) {
                    $onclick = '$.browser.redirect(\'/admin/users/edit/'. $user->id .'#tab-properties\');'; ?>
					<tr>
						<td class="selected"><input type="checkbox" value="<?= $user->id ?>" name="selected[]"></td>
						<td onclick="<?= $onclick ?>"><?= $user->name ?></td>
						<td onclick="<?= $onclick ?>"><?= $user->surname ?></td>
						<td onclick="<?= $onclick ?>"><?= $user->email ?></td>
						<td onclick="<?= $onclick ?>"><?= $user->created_at->format('d/m/Y') ?></td>
						<td onclick="<?= $onclick ?>"><i class="fa fa-pencil"></i></td>
					</tr><?php

                } ?>
			</tbody>

			<tfoot>
				<tr>
					<td colspan="6" class="buttonset">
						<div class="fclear">
							<div class="fleft"><?= $users->links() ?></div>
							<div class="fright">
								<button onclick="$(this.form).form('send', {'to': '/admin/users/delete', 'confirm': 'Are you sure to delete selected users?', 'mode': 'ajax'});"><i class="fa fa-times"></i>Delete</button>
								<button onclick="$.browser.redirect('/admin/users/edit');"><i class="fa fa-plus"></i>Add</button>
							</div>
						</div>
					</td>
				</tr>
			</tfoot>
		</table>
	</form>
</div>
@endsection


