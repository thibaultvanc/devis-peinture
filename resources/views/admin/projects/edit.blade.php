@extends('admin.layout')

@section('route', 'user_edit')

@section('content')

<h1>Editer project</h1>

<ul class="tabs fclear fright">
	<li class="fleft"><a href="#tab-properties">Properties</a></li>
	<li class="fleft"><a href="#tab-tasks">Tasks</a></li>
	<li class="fleft"><a href="#tab-budget">Budget</a></li>
</ul>
<div class="fclear"></div>

<div id="tab-properties" class="block tab">
	<form method="post" action="javascript: void(0);" data-rel="project">
		<div class="grid12">
			<label class="span6">Created: <span style="color: black; font-weight: normal;"><?= $project->created_at->format('d/m/Y') ?></span></label>
			<label class="span6">Updated: <span style="color: black; font-weight: normal;"><?= $project->updated_at->format('d/m/Y') ?></span></label>
		</div>
		<div class="spacer"></div>

		<div class="grid12">
			<label class="span6">User: <span style="color: black; font-weight: normal;"><?= $project->user->name .' '. $project->user->surname ?></span></label>
			<label class="span6">Type: <span style="color: black; font-weight: normal;"><?= $project->get_type() ?></span></label>
		</div>
		<div class="spacer"></div>

		<div class="grid12">
			<label class="span6">Délai
				<select name="delay" size="1" data-required="true">
					<option value="">Choisissez</option><?php
					foreach (Project::get_delays() as $delay) { ?>
						<option value="<?= $delay ?>"<?= ($project->delay == $delay? ' selected' : '') ?>><?= $delay ?></option><?php
					} ?>
				</select>
			</label>

			<label class="span6">Objectif
				<select name="goal" size="1" data-required="true">
					<option value="">Choisissez</option><?php
					foreach (Project::get_goals() as $goal) { ?>
						<option value="<?= $goal ?>"<?= ($project->goal == $goal? ' selected' : '') ?>><?= $goal ?></option><?php
					} ?>
				</select>
			</label>
		</div>
		<div class="spacer"></div>

		<div class="grid12">
			<div class="span12 buttonset aright"><?php
				if ($project->exists) { ?>
					<button onclick="$(this.form).form('send', {'to': '/admin/projects/delete', 'confirm': 'Are you sure to delete this project?', 'mode': 'ajax'});"><i class="fa fa-times"></i>Supprimer</button><?php
				} ?>
				<button onclick="$(this.form).form('send', {'to': '/admin/projects/save', 'mode': 'ajax'});"><i class="fa fa-circle"></i>Enregistrer</button>
			</div>
		</div>
		<input type="hidden" name="id" value="<?= $project->id ?>">
		<input type="hidden" name="type" value="<?= $project->type ?>">
		<input type="hidden" name="user_id" value="<?= $project->user->id ?>">
		

	</form>
</div>

<div id="tab-tasks" class="block tab">
	<form method="post" action="javascript: void(0);" data-rel="project"><?php
		if ($project->type == 1) {
			foreach ($project->tasks as $task) { ?>
				<div class="grid12">
					<label class="span3">Piece
						<select name="task[<?= $task->id ?>][room]" size="1" onchange="budget.render_form();"><?php
							foreach (TaskType1::get_rooms() as $value => $text) { ?>
								<option value="<?= $value ?>"<?= ($task->room == $value? 'selected' : '') ?>><?= $text ?></option><?php
							} ?>
						</select>
					</label>

					<label class="span3">Nom de la pièce
						<input type="text" name="task[<?= $task->id ?>][other_room]" value="<?= $task->other_room ?>" data-hint="Requis">
					</label>

					<label class="span3">Surface de la pièce
						<input type="text" name="task[<?= $task->id ?>][walls_surface]" value="<?= $task->walls_surface ?>" data-required="true" data-matches="^[0-9\.\,]+$">
					</label>

					<label class="span3">Hauteur sous plafond
						<input type="text" name="task[<?= $task->id ?>][ceiling_height]" value="<?= $task->ceiling_height ?>" data-required="true" data-matches="^[0-9\.\,]+$">
					</label>
				</div>
				<div class="spacer"></div>

				<div class="grid12">
					<label class="span3">Type de prestation
						<select name="task[<?= $task->id ?>][target]" size="1"><?php
							foreach (TaskType1::get_targets() as $value => $text) { ?>
								<option value="<?= $value ?>"<?= ($task->target == $value? 'selected' : '') ?>><?= $text ?></option><?php
							} ?>
						</select>
					</label>

					<label class="span3">Fenêtres
						<input type="text" name="task[<?= $task->id ?>][windows]" value="<?= $task->windows ?>" data-required="true" data-matches="^[0-9]+$">
					</label>

					<label class="span3">Portes
						<input type="text" name="task[<?= $task->id ?>][doors]" value="<?= $task->doors ?>" data-required="true" data-matches="^[0-9]+$">
					</label>

					<label class="span3">Radiateurs
						<input type="text" name="task[<?= $task->id ?>][radiators]" value="<?= $task->radiators ?>" data-required="true" data-matches="^[0-9]+$">
					</label>
				</div>
				<div class="spacer"></div>

				<div class="grid12">
					<label class="span3">Préparation des murs
						<select name="task[<?= $task->id ?>][wall_task]" size="1" onchange="budget.render_form();"><?php
							foreach (TaskType1::get_wall_tasks() as $value => $text) { ?>
								<option value="<?= $value ?>"<?= ($task->wall_task == $value? 'selected' : '') ?>><?= $text ?></option><?php
							} ?>
						</select>
					</label>

					<label class="span3">Etat des murs
						<select name="task[<?= $task->id ?>][wall_status]" size="1"><?php
							foreach (TaskType1::get_wall_statuses() as $value => $text) { ?>
								<option value="<?= $value ?>"<?= ($task->wall_status == $value? 'selected' : '') ?>><?= $text ?></option><?php
							} ?>
						</select>
					</label>

					<label class="span3">Ancien revêtement
						<select name="task[<?= $task->id ?>][old_coating]" size="1"><?php
							foreach (TaskType1::get_old_coatings() as $value => $text) { ?>
								<option value="<?= $value ?>"<?= ($task->old_coating == $value? 'selected' : '') ?>><?= $text ?></option><?php
							} ?>
						</select>
					</label>

					<label class="span3">Finition souhaitée
						<select name="task[<?= $task->id ?>][finish]"><?php
							foreach (TaskType1::get_finishes() as $value => $text) { ?>
								<option value="<?= $value ?>"<?= ($task->finish == $value? 'selected' : '') ?>><?= $text ?></option><?php
							} ?>
						</select>
					</label>
				</div>
				<div class="spacer"></div><?php
			}

		} elseif ($project->type == 2) {
			$task = $project->tasks[0]; ?>

			<div class="grid12 maximized">
				<label class="span2">Façade
					<input type="text" name="walls" value="<?= count($task->surfaces) ?>" onchange="budget.update_surfaces();" data-required="true" data-matches="^[0-9]+$" data-greater="0">
				</label><?php

				$counter = 1;
				foreach ($task->surfaces as $surface) { ?>
					<label class="span1">Mur <span class="num"><?= $counter ?></span>
						<input type="text" name="surface[<?= $surface->id ?>][surface]" value="<?= $surface->surface ?>" data-required="true" data-matches="^[0-9\.\,]+$" data-greater="0">
					</label><?php

					$counter++;
				} ?>
			</div>
			<div class="spacer"></div>

			<div class="grid12 maximized">
				<label class="span2">Fenêtres
					<input type="text" name="task[<?= $task->id ?>][windows]" value="<?= $task->windows ?>" data-required="true" data-matches="^[0-9]+$">
				</label>

				<label class="span2">Baies vitrées
					<input type="text" name="task[<?= $task->id ?>][picture_windows]" value="<?= $task->picture_windows ?>" data-required="true" data-matches="^[0-9]+$">
				</label>

				<label class="span2">Portes
					<input type="text" name="task[<?= $task->id ?>][doors]" value="<?= $task->doors ?>" data-required="true" data-matches="^[0-9]+$">
				</label>

				<label class="span3">Etat général des murs
					<select name="task[<?= $task->id ?>][wall_status]" size="1"><?php
						foreach (TaskType2::get_wall_statuses() as $value => $text) { ?>
							<option value="<?= $value ?>"<?= ($task->wall_status == $value? 'selected' : '') ?>><?= $text ?></option><?php
						} ?>
					</select>
				</label>

				<label class="span3">Finition souhaitée
					<select name="task[<?= $task->id ?>][finish]" size="1"><?php
						foreach (TaskType2::get_finishes() as $value => $text) { ?>
							<option value="<?= $value ?>"<?= ($task->finish == $value? 'selected' : '') ?>><?= $text ?></option><?php
						} ?>
					</select>
				</label>
			</div>
			<div class="spacer"></div><?php

		} elseif ($project->type == 3) {
			$task = $project->tasks[0]; ?>

			<div class="grid12 maximized">
				<label class="span2">Façade
					<input type="text" name="walls" value="<?= count($task->surfaces) ?>" onchange="budget.update_surfaces();" data-required="true" data-matches="^[0-9]+$" data-greater="0">
				</label><?php

				$counter = 1;
				foreach ($task->surfaces as $surface) { ?>
					<label class="span1">Mur <span class="num"><?= $counter ?></span>
						<input type="text" name="surface[<?= $surface->id ?>][surface]" value="<?= $surface->surface ?>" data-required="true" data-matches="^[0-9\.\,]+$" data-greater="0">
					</label><?php

					$counter++;
				} ?>
			</div>
			<div class="spacer"></div>

			<div class="grid12 maximized">
				<label class="span2">Fenêtres
					<input type="text" name="task[<?= $task->id ?>][windows]" value="<?= $task->windows ?>" data-required="true" data-matches="^[0-9]+$">
				</label>

				<label class="span2">Baies vitrées
					<input type="text" name="task[<?= $task->id ?>][picture_windows]" value="<?= $task->picture_windows ?>" data-required="true" data-matches="^[0-9]+$">
				</label>

				<label class="span2">Portes
					<input type="text" name="task[<?= $task->id ?>][doors]" value="<?= $task->doors ?>" data-required="true" data-matches="^[0-9]+$">
				</label>

				<label class="span3">Revêtement des murs
					<select name="task[<?= $task->id ?>][wall_coating]" size="1"><?php
						foreach (TaskType3::get_wall_coatings() as $value => $text) { ?>
							<option value="<?= $value ?>"<?= ($task->wall_coating == $value? 'selected' : '') ?>><?= $text ?></option><?php
						} ?>
					</select>
				</label>

				<label class="span3">Finition souhaitée
					<select name="task[<?= $task->id ?>][finish]" size="1"><?php
						foreach (TaskType3::get_finishes() as $value => $text) { ?>
							<option value="<?= $value ?>"<?= ($task->finish == $value? 'selected' : '') ?>><?= $text ?></option><?php
						} ?>
					</select>
				</label>
			</div>
			<div class="spacer"></div><?php
		} ?>

		<div class="grid12">
			<div class="span12 buttonset aright">
				<!--<button onclick="$(this.form).form('send', {'to': '/admin/tasks/save', 'mode': 'ajax'});"><i class="fa fa-circle"></i>Enregistrer</button>-->
				<button onclick="$(location).attr('href','http://peinturediscount.organit.fr/?recup_project=<?= $project->id ?>')"><i class="fa fa-circle"></i>Modifier</button>
				
			</div>
		</div>

		<input type="hidden" name="project_id" value="<?= $project->id ?>">
	</form>
</div>

<div id="tab-budget" class="block tab">
	<table>
		<thead>
			<tr>
				<th style="width: 18%;">Pièce</th>
				<th style="width: 40%;">Prestation</th>
				<th style="width: 12%;">Quantité</th>
				<th style="width: 15%;">Prix unitaire</th>
				<th style="width: 15%;">Prix HT</th>
			</tr>
		</thead><?php

		foreach ($project->tasks as $task) { ?>
			<tbody><?php
				foreach ($task->services() as $service) { ?>
					<tr>
						<td><?= $service->element ?></td>
						<td><?= $service->description ?></td>
						<td class="aright"><?= $service->qtty ?></td>
						<td class="aright"><?= number_format($service->price, 2, ',', ' ') ?> &euro;</td>
						<td class="aright"><?= number_format($service->amount, 2, ',', ' ') ?> &euro;</td>
					</tr><?php
				} ?>
			</tbody><?php
		} ?>

		<tfoot>
			<tr>
				<td colspan="3" rowspan="3" style="border-top: transparent; border-bottom: transparent; border-left: transparent;"></td>
				<td class="aright">Total HT</td>
				<td class="aright"><?= number_format($project->total_amount, 2, ',', ' ') ?> &euro;</td>
			</tr>

			<tr>
				<td class="aright">TVA 10%</td>
				<td class="aright"><?= number_format($project->total_amount * 0.1, 2, ',', ' ') ?> &euro;</td>
			</tr>

			<tr>
				<td class="aright total">Total TTC</td>
				<td class="aright total"><?= number_format($project->total_amount * 1.1, 2, ',', ' ') ?> &euro;</td>
			</tr>
		</tfoot>
	</table>
</div>

<script>
	$(function() {
		$('main').tabs({
			create: function(event, element) {
				$('.tabs li').disableSelection();
			},

			activate: function(event, element) {
				window.location.hash = element.newPanel.attr('id');
			}
		});
	});


	budget = {
		render_form: function() {

		},


		update_surfaces: function() {

		}
	}
</script>
@endsection