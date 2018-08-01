@extends('web.layout')


@section('route','budget_step2')



@section('content')
<h1>Obtenez gratuitement et immédiatement un devis pour vos travaux de peinture !</h1>

<p>Réalisez une simulation du prix de vos travaux de peinture avec notre outil d’estimation en ligne. Remplissez notre formulaire en 2 minutes et recevez immédiatement votre devis estimatif. Après avoir obtenu votre estimation vous serez contacté par un technico commercial dédié à votre projet.</p>

@include('admin.budget.steps')

<form method="post" action="javascript: void(0);" data-rel="step2">
	@csrf
	<ul class="fclear">
		<li>
			<label>
				<div class="name">Délai de réalisation</div>
				<div class="field">
					<select name="delay" size="1" data-required="true">
						<option value="">Choisissez</option>
						@foreach (Project::get_delays() as $delay)
							<option value="<?= $delay ?>"<?= ($project->delay == $delay? ' selected' : '') ?>><?= $delay ?></option>
						@endforeach
					</select>
				</div>
			</label>
		</li>
<!--
		<li>
			<label>
				<div class="name">Votre objectif</div>
				<div class="field">
					<select name="goal" size="1" data-required="true">
						<option value="">Choisissez</option><?
						//foreach (Project::get_goals() as $goal) { ?>
							<option value="<?php //echo $goal ?>"<?php //echo ($project->goal == $goal? ' selected' : '') ?>><?php  //echo $goal ?></option><?
						//} ?>
					</select>
				</div>
			</label>
		</li>
-->
<input type="hidden" value="1" name="goal">
		<li>
			<label>
				<div class="name">Nom</div>
				<div class="field"><input type="text" name="name" value="<?= $user->name ?>" data-required="true" data-hint="Champ obligatoire"></div>
			</label>
		</li>

		<li>
			<label>
				<div class="name">Prénom</div>
				<div class="field"><input type="text" name="surname" value="<?= $user->surname ?>" data-required="true" data-hint="Champ obligatoire"></div>
			</label>
		</li>

		

		<!--<li>
			<label>
				<div class="name">Code postal</div>
				<div class="field"><input type="text" name="postal_code" value="<?= $user->postal_code ?>" placeholder="Code postal du chantier" data-required="true" data-matches="^[0-9]{5}$" data-hint="Champ obligatoire"></div>
			</label>
		</li>-->

		<li>
			<label>
				<div class="name">Téléphone</div>
				<div class="field"><input type="text" name="phone" value="<?= $user->phone ?>" data-required="true" data-matches="^[0-9]{10}$" data-hint="Champ obligatoire"></div>
			</label>
		</li>

		<li>
			<label>
				<div class="name">Email</div>
				<div class="field"><input type="text" name="email" value="<?= $user->email ?>" data-required="true" data-hint="Champ obligatoire" data-matches="^[_a-zA-Z0-9-]+(\.[_a-zA-Z0-9-]+)*@[a-zA-Z0-9-]+(\.[a-zA-Z0-9-]+)*(\.[a-zA-Z]{2,3})$"></div>
			</label>
		</li>

		<li>
			<label>
				<div class="name">Adresse</div>
				<div class="field"><textarea></textarea> </div>
			</label>
		</li>

		
	</ul>
	<ul class="buttons fclear acenter">
		<li class='type1'>
			<!--<div class="field fclear">-->
				
					<button onclick="$(this.form).form('send', {to: '/'});"><i class="fa fa-arrow-left aleft"></i>Retour</button>
				<button class="validy" style="margin-right: 8px;" onclick="$(this.form).form('send', {to: '/budget/step3'});"><i class="fa fa-file-text"></i>Obtenir mon devis</button>
				
			<!--</div>-->
		</li>

		
	</ul>
	
</form>

@endsection
