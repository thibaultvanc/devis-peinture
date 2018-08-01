@extends('admin.layout')



@section('content')

<h1>Projects list</h1>

<div class="block">
	<div class="aright">
		<form method="post" action="javascript: void(0);"><?php
			$filter = isset($filtering->projects)? $filtering->projects : (object) []; ?>

			<label>Search: <input type="text" name="name" value="<?= (isset($filter->name)? $filter->name : '') ?>" style="width: 300px;"></label>
			<button onclick="$('table[data-rel=projects]').table('filter', this.form);"><i class="fa fa-search" style="margin: 0;"></i></button>
		</form>
	</div>
	<div class="spacer"></div>

	<form method="post" action="javascript: void(0);">
		<table class="list editable" data-rel="projects">
			<thead>
				<tr>
					<th class="selected"><input type="checkbox" onclick="$(this.form).form('check', {'mode': this});"></th>
					<th data-sort-field="projects.created_at" data-sort-mode="desc">Date</th>
					<th data-sort-field="users.name" data-sort-mode="asc">Nom</th>
					<th data-sort-field="users.surname" data-sort-mode="asc">Prenom</th>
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
						'projects.total_amount',
						'users.name',
						'users.surname')
					->leftJoin('users', 'users.id', '=', 'projects.user_id')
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
						<td onclick="<?= $onclick ?>"><?= $project->name ?></td>
						<td onclick="<?= $onclick ?>"><?= $project->surname ?></td>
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
					<td colspan="9" class="buttonset">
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
	</form>
</div>
@endsection
