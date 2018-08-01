@extends('admin.layout')

@section('route', 'user_edit')

@section('content')


<h1><?= ($user->exists? 'Editer' : 'Nouveau') ?> user</h1>

<ul class="tabs fclear fright">
	<li class="fleft"><a href="#tab-properties">Properties</a></li>
	<li class="fleft"><a href="#tab-projects">Projects</a></li>
</ul>
<div class="fclear"></div>

<div id="tab-properties" class="block tab">
	<form method="post" action="javascript: void(0);" data-rel="user"><?php
		if ($user->exists) { ?>
			<div class="grid12">
				<label class="span6">Created: <span style="color: black; font-weight: normal;"><?= optional($user->created_at)->format('d/m/Y') ?></span></label>
				<label class="span6">Updated: <span style="color: black; font-weight: normal;"><?= optional($user->updated_at)->format('d/m/Y') ?></span></label>
			</div>
			<div class="spacer"></div><?php
		} ?>

		<div class="grid12">
			<label class="span6">Name
				<input type="text" name="name" value="<?= $user->name ?>" data-required="true" data-hint="Required">
			</label>

			<label class="span6">Surname
				<input type="text" name="surname" value="<?= $user->surname ?>">
			</label>
		</div>
		<div class="spacer"></div>

		<div class="grid12">
			<label class="span6">Email
				<input type="text" name="email" value="<?= $user->email ?>" data-required="true" data-hint="Required">
			</label>

			<label class="span6">Password
				<input type="password" name="password">
			</label>
		</div>
		<div class="spacer"></div>

		<div class="grid12">
			<label class="span6">City
				<input type="text" name="city" value="<?= $user->city ?>">
			</label>

			<label class="span6">Postal code
				<input type="text" name="postal_code" value="<?= $user->postal_code ?>">
			</label>
		</div>
		<div class="spacer"></div>

		<div class="grid12">
			<label class="span6">Address
				<textarea name="address"><?= $user->address ?></textarea>
			</label>

			<div class="span6">
				<label class="span6 nml nmr">Phone
					<input type="text" name="phone" value="<?= $user->phone ?>">
				</label>

				<div class="span6 nml nmr">
					<label class="checkbox"><input type="checkbox" name="admin" value="true" style="margin-top: 28px;"<?= ($user->admin? ' checked' : '') ?>> Admin</label>
				</div>
			</div>
		</div>
		<div class="spacer"></div>

		<div class="grid12">
			<div class="span12 buttonset aright"><?php
				if ($user->exists) { ?>
					<button onclick="$(this.form).form('send', {'to': '/admin/users/delete', 'confirm': 'Are you sure to delete this user?', 'mode': 'ajax'});"><i class="fa fa-times"></i>Supprimer</button><?php
				} ?>
				<button onclick="$(this.form).form('send', {'to': '/admin/users/save', 'mode': 'ajax'});"><i class="fa fa-circle"></i>Enregistrer</button>
			</div>
		</div>
		<input type="hidden" name="id" value="<?= $user->id ?>">
	</form>
</div>

<div id="tab-projects" class="block tab"><?php
	if ($user->exists) { ?>
		<form method="post" action="javascript: void(0);">
			<table class="list editable" data-rel="projects">
				<thead>
					<tr>
						<th class="selected"><input type="checkbox" onclick="$(this.form).form('check', {'mode': this});"></th>
						<th data-sort-field="projects.created_at" data-sort-mode="desc">Date</th>
						<th data-sort-field="projects.type" data-sort-mode="asc">Type</th>
						<th data-sort-field="projects.num_tasks" data-sort-mode="asc">Tasks</th>
						<th data-sort-field="projects.total_surface" data-sort-mode="asc">Surface</th>
						<th colspan="2" data-sort-field="projects.total_amount" data-sort-mode="asc">Amount</th>
					</tr>
				</thead>

				<tbody><?php
					$sort = isset($sorting->projects)? $sorting->projects : (object) [
						'field' => 'projects.created_at',
						'mode' => 'desc'
					];

					$projects = DB::table('projects')
						->select(
							'projects.id',
							'projects.created_at',
							'projects.type',
							'projects.num_tasks',
							'projects.total_surface',
							'projects.total_amount')
						->leftJoin('users', 'users.id', '=', 'projects.user_id')
						->where('users.id', $user->id)
						->orderBy($sort->field, $sort->mode);

					if (isset($filter->name)) {
						$projects = $projects->where('users.name', 'like', '%'. $filter->name .'%')
							->orWhere('users.surname', 'like', '%'. $filter->name .'%')
							->orWhere('users.email', 'like', '%'. $filter->name .'%');
					}

					$projects = $projects->paginate(40);
					foreach ($projects as $project) {
						$onclick = '$.browser.redirect(\'/admin/projects/edit/'. $project->id .'#tab-properties\');'; ?>
						<tr>
							<td class="selected"><input type="checkbox" value="<?= $project->id ?>" name="selected[]"></td>
							<td onclick="<?= $onclick ?>"><?= $project->created_at ?></td>
							<td onclick="<?= $onclick ?>"><?= Project::get_types()[$project->type] ?></td>
							<td onclick="<?= $onclick ?>"><?= $project->num_tasks ?></td>
							<td onclick="<?= $onclick ?>"><?= number_format($project->total_surface, 2, ',', ' ') ?> m<sup>2</sup></td>
							<td onclick="<?= $onclick ?>"><?= number_format($project->total_amount, 2, ',', ' ') ?> &euro;</td>
							<td onclick="<?= $onclick ?>"><i class="fa fa-pencil"></i></td>
						</tr><?php
					} ?>
				</tbody>

				<tfoot>
					<tr>
						<td colspan="7" class="buttonset">
							<div class="fclear">
								<div class="fleft"><?= $projects->links() ?></div>
								<div class="fright">
									<button onclick="$(this.form).form('send', {'to': '/admin/projects/delete', 'confirm': 'Are you sure to delete selected projects?', 'mode': 'ajax'});"><i class="fa fa-times"></i>Delete</button>
								</div>
							</div>
						</td>
					</tr>
				</tfoot>
			</table>
		</form><?php
	} ?>
</div>

<script>
	$(function() {
		$('main').tabs({<?php
			if (!$user->exists) { ?>
				disabled: [1],<?php
			} ?>

			create: function(event, element) {
				$('.tabs li').disableSelection();
			},

			activate: function(event, element) {
				window.location.hash = element.newPanel.attr('id');
			}
		});
	});
</script>
@endsection
