	<?php
		if ($contact) {
			echo 'Nous vous recontacterons dans les meilleurs délais';
		}
		?>


<span class="fclear web_no_resp"></span>
<span class="fclear web_no_resp"></span>

<h1>Facilitez vous la vie pour rédiger vos devis de peinture !</h1>

<p>Peinture-direct vous propose un outils exclusif pour rédiger vos devus pour chiffrer les travaux de peinture de vos clients. Présentez  maintenant à vos clients et prospects des devis clairs, précis et <b>professionnels</b>. Faîtes la différence sur le papier. Votre travail sur le chantier fera le reste !</p>

<? include app_path() .'/views/web/budget/steps.php'; ?>

<form method="post" action="javascript: void(0);" data-rel="step1">
	<ul class="fclear">
		<li>
			<label style="background-color:#F3F3F3">
				<div class="name">Type de projet</div>
				<div class="field">
					<select name="type" size="1" onchange="budget.render_form();"><?
						foreach (Project::get_types() as $value => $text) { ?>
							<option value="<?= $value ?>"><?= $text ?></option><?
						} ?>
					</select>
				</div>
			</label>
		</li>
	</ul>
	<?php for($x=0;$x<max(1,count($project->tasks));$x++) { ?>
		<ul class="fields fclear">
			<li class="type1">
				<label class="remark">
					<div class="name"><i class="fa fa-times" style="margin-right: 6px; color: red;" onclick="budget.remove_type1_task(this);"></i>Pièce</div>
					<div class="field">
						<select name="room[]" size="1" onchange="budget.render_form();"><?
							foreach (TaskType1::get_rooms() as $value => $text) { ?>
								<option value="<?= $value ?>"><?= $text ?></option><?
							} ?>
						</select>
					</div>
				</label>
			</li>

			<li class="type1 hidden">
				<label>
					<div class="name">Nom de la pièce</div>
					<div class="field"><input type="text" name="other_room[]" data-hint="Champ obligatoire"></div>
				</label>
			</li>

			<li class="type1">
				<label>
					<div class="name">Surface de la pièce</div>
					<div class="field"><input type="text" name="walls_surface[]" value="" placeholder="Surface au sol de la pîèce en m2" data-required="true" data-hint="Champ obligatoire" data-matches="^[0-9\.\,]+$"></div>
				</label>
			</li>

			<li class="type1">
				<label>
					<div class="name">Hauteur sous plafond</div>
					<div class="field"><input type="text" name="ceiling_height[]" value="2,5" data-required="true" data-hint="Champ obligatoire" data-matches="^[0-9\.\,]+$"></div>
				</label>
			</li>

			<li class="type2">
				<label style="background-color:#EFF4E1">
					<div class="name">Façade</div>
					<div class="field"><input type="text" name="walls" placeholder="Nombre de murs à peindre" id="walls_type2" class="spinner" onchange="budget.update_surfaces();" data-required="true" data-hint="Champ obligatoire" data-matches="^[0-9]+$"></div>
				</label>
			</li>
			<li class="type3"  >
				<label style="background-color:#EFF4E1">
					<div class="name">Façade</div>
					<div class="field"><input type="text" name="walls" placeholder="Nombre de murs à nettoyer" id="walls_type3" class="spinner" onchange="budget.update_surfaces_type3();" data-required="true" data-hint="Champ obligatoire" data-matches="^[0-9]+$"></div>
				</label>
			</li>

			<li class="type2 type3 surfaces">
				<label >
					<div class="name">Mur <span class="num">1</span></div>
					<div class="field">
						<input type="hidden" name="surfaces[]" id="mur1" >
						<input type="text" class="dimension_input" name="largeur[]" placeholder="Largeur (m)" style="margin-right:10px" data-required="true" data-hint="Champ obligatoire" 
								data-matches="^[0-9\.\,]+$" data-greater="0" ><span style="font-weight:bold">X</span><input type="text" name="hauteur[]" class="dimension_input" style="margin-left:10px"
								 data-required="true"  placeholder="Hauteur (m)" data-hint="Champ obligatoire" data-matches="^[0-9\.\,]+$" data-greater="0">
					</div>

				</label>
			</li>

			<li class="type1">
				<label>
					<div class="name">Type de prestation</div>
					<div class="field">
						<select name="target[]" size="1" data-required="true" data-hint="Champ obligatoire">
							<!--<option value="">Choisissez</option>-->
							<?
							foreach (TaskType1::get_targets() as $value => $text) { ?>
								<option value="<?= $value ?>"><?= $text ?></option><?
							} ?>
						</select>
					</div>
				</label>
			</li>

			<li class="type1">
				<label>
					<div class="name">Fenêtres</div>
					<div class="field"><input type="text" name="windows[]" placeholder="Nombre de fenêtres à peindre" class="spinner" data-required="true" data-hint="Champ obligatoire" data-matches="^[0-9]+$"></div>
				</label>
			</li>
			<li class="type2 type3">
				<label>
					<div class="name">Fenêtres</div>
					<div class="field"><input type="text" id="windows_23"  name="windows_23" placeholder="Nombre total de fenêtres" class="spinner" data-required="true" data-hint="Champ obligatoire" data-matches="^[0-9]+$"></div>
				</label>
			</li>

			<li class="type2 type3">
				<label>
					<div class="name">Baies vitrées</div>
					<div class="field"><input type="text" name="picture_windows" placeholder="Nombre total de baies vitrées" class="spinner" data-required="true" data-hint="Champ obligatoire" data-matches="^[0-9]+$"></div>
				</label>
			</li>

			<li class="type1">
				<label>
					<div class="name">Portes</div>
					<div class="field"><input type="text" name="doors[]" placeholder="Nombre total de portes à peindre" class="spinner" data-required="true" data-hint="Champ obligatoire" data-matches="^[0-9]+$"></div>
				</label>
			</li>
			<li class="type2 type3">
				<label>
					<div class="name">Portes</div>
					<div class="field"><input type="text" name="doors_23" id="doors_23" placeholder="Nombre total de portes" class="spinner" data-required="true" data-hint="Champ obligatoire" data-matches="^[0-9]+$"></div>
				</label>
			</li>

			<li class="type1">
				<label>
					<div class="name">Radiateurs</div>
					<div class="field"><input type="text" name="radiators[]" placeholder="Nombre de radiateurs à peindre" class="spinner" data-required="true" data-hint="Champ obligatoire" data-matches="^[0-9]+$"></div>
				</label>
			</li>

			<li class="type1">
				<label>
					<div class="name">Préparation des murs</div>
					<div class="field">
						<select name="wall_task[]" size="1" onchange="budget.render_form();"><?
							foreach (TaskType1::get_wall_tasks() as $value => $text) { ?>
								<option value="<?= $value ?>"><?= $text ?></option><?
							} ?>
						</select>
					</div>
				</label>
			</li>

			<li class="type1 hidden">
				<label>
					<div class="name">Etat des murs</div>
					<div class="field">
						<select name="type1_wall_status[]" size="1"><?
							foreach (TaskType1::get_wall_statuses() as $value => $text) { ?>
								<option value="<?= $value ?>"><?= $text ?></option><?
							} ?>
						</select>
					</div>
				</label>
			</li>

			<li class="type1 hidden">
				<label>
					<div class="name">Ancien revêtement</div>
					<div class="field">
						<select name="old_coating[]" size="1"><?
							foreach (TaskType1::get_old_coatings() as $value => $text) { ?>
								<option value="<?= $value ?>"><?= $text ?></option><?
							} ?>
						</select>
					</div>
				</label>
			</li>


			<li class="type3 type2">
				<label>
					<div class="name">Revêtement des murs</div>
					<div class="field">
						<select name="wall_coating" size="1" data-required="true">
							<option value="">Choisissez</option><?
							foreach (TaskType3::get_wall_coatings() as $value => $text) { ?>
								<option value="<?= $value ?>"><?= $text ?></option><?
							} ?>
						</select>
					</div>
				</label>
			</li>
			<li class="type2">
				<label>
					<div class="name">Etat général des murs</div>
					<div class="field">
						<select name="type2_wall_status" size="1" data-required="true">
							<option value="">Choisissez</option><?
							foreach (TaskType2::get_wall_statuses() as $value => $text) { ?>
								<option value="<?= $value ?>"><?= $text ?></option><?
							} ?>
						</select><div style="width:105px; margin-left:10px" class="fright"><a href="#exemple_degradation" class="open-popup-link">Voir des exemples<br> de dégradations</a></div>
					</div>
				</label>
			</li>

			<li class="type1">
				<label>
					<div class="name">Finition souhaitée</div>
					<div class="field">
						<select name="type1_finish[]" size="1"><?
							foreach (TaskType1::get_finishes() as $value => $text) { ?>
								<option value="<?= $value ?>"><?= $text ?></option><?
							} ?>
						</select>
					</div>
				</label>
			</li>

			<li class="type2">
				<label>
					<div class="name">Finition souhaitée</div>
					<div class="field">
						<select name="type2_finish" size="1" data-required="true">
							<option value="">Choisissez</option><?
							foreach (TaskType2::get_finishes() as $value => $text) { ?>
								<option value="<?= $value ?>"><?= $text ?></option><?
							} ?>
						</select><div style="width:105px; margin-left:10px" class="fright"><a href="#savoir_finition" style="position:absolute" class="open-popup-link">En savoir plus<br> sur les finitions</a></div>
					</div>
				</label>
			</li>

			<li class="type3">
				<label>
					<div class="name">Prestation souhaitée</div>
					<div class="field">
						<select name="type3_finish" size="1" data-required="true">
							<option value="">Choisissez</option><?
							foreach (TaskType3::get_finishes() as $value => $text) { ?>
								<option value="<?= $value ?>"><?= $text ?></option><?
							} ?>prestation_souhaitee
						</select><div style="width:105px; margin-left:10px" class="fright"><a href="#prestation_souhaitee" class="open-popup-link">En savoir plus<br> sur les prestations</a></div>
					</div>
				</label>
				
			</li>
		</ul>
	<?php } ?>

	<ul class="buttons fclear acenter">
		<li class="type1">
			<!--<div class="field fclear">-->
				
					<button class="blue" style="width:190px" onclick="budget.add_type1_task();">Ajouter une pièce</button>
					<button class="validy" style="width:190px" onclick="$(this.form).form('send', {to: '/budget/step2'});">Valider mon projet ></button>
				
			<!--</div>-->
		</li>

		<li class="type2 type3">
			<br><br>
			<div class="fclear acenter">
				<button class="" style="" onclick="$(this.form).form('send', {to: '/budget/step2'});">Valider mon projet</button>
			</div>
		</li>
	</ul>
</form>









		<div id="exemple_degradation" class="white-popup mfp-hide">
		  exemple_degradation
		</div>

		<div id="savoir_finition" class="white-popup mfp-hide">
		  savoir_finition
		</div>



		<div id="prestation_souhaitee" class="white-popup mfp-hide">
		  prestation_souhaitee
		</div>














<script>
	$(function() {
		$('input.spinner').spinner({
			min: 0,
			stop: function(event, element) {
				$(this).change();
			}
		});




		$('input[name="hauteur[]"], input[name="largeur[]"]').keyup(function(){
			var container = jQuery(this).closest('.field');
			var hauteur = parseFloat(container.find('input[name="hauteur[]"]').val());
			var largeur = parseFloat(container.find('input[name="largeur[]"]').val());
			container.find('input[name="surfaces[]"]').val(hauteur*largeur);
		});

<?php
		if (strlen($project->type)) { ?>
			var project = <?= json_encode($project) ?>;

			$('input[name=type]').val(project.type);

			if (project.type == 1) {
				for (var i = 1; i < project.tasks.length; i++)
					budget.add_type1_task();
				$('ul.fields').each(function(index, element) {
					$('select[name="room[]"]', element).val(project.tasks[index].room);
					$('input[name="other_room[]"]', element).val(project.tasks[index].other_room);
					$('input[name="walls_surface[]"]', element).val(project.tasks[index].walls_surface);
					$('input[name="ceiling_height[]"]', element).val(project.tasks[index].ceiling_height);
					$('select[name="target[]"]', element).val(project.tasks[index].target);
					$('input[name="windows[]"]', element).val(project.tasks[index].windows);
					$('input[name="doors[]"]', element).val(project.tasks[index].doors);
					$('input[name="radiators[]"]', element).val(project.tasks[index].radiators);
					$('select[name="wall_task[]"]', element).val(project.tasks[index].wall_task);

					if (project.tasks[index].wall_status !== undefined)
						$('select[name="type1_wall_status[]"]', element).val(project.tasks[index].wall_status);

					if (project.tasks[index].old_coating !== undefined)
						$('select[name="old_coating[]"]', element).val(project.tasks[index].old_coating);

					$('select[name="type1_finish[]"]', element).val(project.tasks[index].finish);
				});

			} else {
				$('ul.fields:gt(0)').remove();
				$('select[name=type]').val(project.type);

				console.log(project.tasks[0]);
				$('input[name=walls]').val(project.tasks[0].surfaces.length);
				budget.update_surfaces();

				for (var i = 0; i < project.tasks[0].surfaces.length; i++){
					$('input[name="surfaces[]"]').eq(i).val(project.tasks[0].surfaces[i].surface);
					$('input[name="largeur[]"]').eq(i).val(project.tasks[0].surfaces[i].largeur);
					$('input[name="hauteur[]"]').eq(i).val(project.tasks[0].surfaces[i].hauteur);
				}
				


				$('input[id="windows_23"]').val(project.tasks[0].windows);
				$('input[id="doors_23"]').val(project.tasks[0].doors);
				
				$('input[name="picture_windows"]').val(project.tasks[0].picture_windows);
					$('select[name=wall_coating]').val(project.tasks[0].wall_coating);

				if (project.type == 2) {
					$('select[name=type2_wall_status]').val(project.tasks[0].wall_status);
					$('select[name=type2_finish]').val(project.tasks[0].finish);

				} else {
					$('select[name=type3_finish]').val(project.tasks[0].finish);
				}
			}<?
		} ?>

		budget.render_form();
	});


	budget = {
		render_form: function() {
			var type = $('form select[name=type]').val();

			if (type == 1) {
				$('li.type1').not('.hidden').show();
				$('li.type2, li.type3').not('.type1').hide();

				$('ul.fields').each(function(index, element) {
					var room = $('select[name="room[]"]', element).val();

					if (room == 99) {
						$('input[name="other_room[]"]', element).attr('data-required', 'true');
						$('input[name="other_room[]"]', element).parent().parent().parent().show();

					} else {
						$('input[name="other_room[]"]', element).parent().parent().parent().hide();
						$('input[name="other_room[]"]', element).attr('data-required', 'false');
					}

					$('input[name="picture_windows"]', element).attr('data-required', 'false');
					$('input[name="radiators[]"]', element).attr('data-required', 'true');

					var wall_task = $('select[name="wall_task[]"]', element).val();
					$('select[name="type1_wall_status[]"]', element).attr('data-required', 'false');
					$('select[name="old_coating[]"]', element).attr('data-required', 'false');

					if (wall_task == 2) {
						$('select[name="old_coating[]"]', element).parent().parent().parent().hide();
						$('select[name="type1_wall_status[]"]', element).parent().parent().parent().show();
						$('select[name="type1_wall_status[]"]', element).attr('data-required', 'true');

					} else if (wall_task == 3) {
						$('select[name="type1_wall_status[]"]', element).parent().parent().parent().hide();
						$('select[name="old_coating[]"]', element).parent().parent().parent().show();
						$('select[name="old_coating[]"]', element).attr('data-required', 'true');

					} else {
						$('select[name="type1_wall_status[]"]', element).parent().parent().parent().hide();
						$('select[name="old_coating[]"]', element).parent().parent().parent().hide();
					}
				});

			} else if (type == 2) {
				$('ul.fields:gt(0)').remove();
				$('li.type2').not('.hidden').show();
				$('li.type1, li.type3').not('.type2').hide();

				$('form input[name=picture_windows]').attr('data-required', 'true');
				$('form input[name="radiators[]"]').attr('data-required', 'false');

			} else {
				$('ul.fields:gt(0)').remove();
				$('li.type3').not('.hidden').show();
				$('li.type1, li.type2').not('.type3').hide();

				$('form input[name=picture_windows]').attr('data-required', 'true');
				$('form input[name="radiators[]"]').attr('data-required', 'false');
			}
		},


		update_surfaces: function() {
			var num_surfaces = $('form #walls_type2').val();

			if (num_surfaces <= 0)
				return false;

			while (num_surfaces != $('li.surfaces').length) {
				if ($('li.surfaces').length < num_surfaces) {
					var surface = $('li.surfaces:first').clone(true);
					$('input', surface).removeClass('valid invalid');

					$('.num', surface).html($('li.surfaces').length + 1);
					$('input', surface).val('');

					$('li.surfaces:last').after(surface);


				} else {
					$('li.surfaces:last').remove();
				}
			}

			$('li.surfaces .form_hint').remove();
		},

		update_surfaces_type3: function() {
			var num_surfaces = $('form #walls_type3').val();

			if (num_surfaces <= 0)
				return false;

			while (num_surfaces != $('li.surfaces').length) {
				if ($('li.surfaces').length < num_surfaces) {
					var surface = $('li.surfaces:first').clone(true);
					$('input', surface).removeClass('valid invalid');

					$('.num', surface).html($('li.surfaces').length + 1);
					$('input', surface).val('');

					$('li.surfaces:last').after(surface);


				} else {
					$('li.surfaces:last').remove();
				}
			}

			$('li.surfaces .form_hint').remove();
		},

		

		add_type1_task: function() {
			if (!$('form[data-rel="step1"]').form('validate'))
				return false;

			$('input.spinner').spinner('destroy');

			var task = $('<ul class="fields fclear"></ul>');
			$('ul.fields:first li.type1').each(function(index, element) {
				var li = $(element).clone(true);

				if ($('input', li).length)
					$('input', li).val($('input', li).attr('value'));

				else
					$('select', li).val($('select option:first', li).attr('value'));

				task.append(li);
			});

			$('ul.buttons').before(task);

			$('input.spinner').spinner({
				min: 0,
				stop: function(event, element) {
					$(this).change();
				}
			});

			this.render_form();
		},


		remove_type1_task: function(task) {
			$(task.parentNode.parentNode.parentNode.parentNode).remove();
		}
	};
</script>
