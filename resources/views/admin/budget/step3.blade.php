@extends('web.layout')

@section('route','budget_step3')


@section('content')


<?php

if ($finish) {
	echo "FINISH";
}
?>
@include('admin.budget.steps')



<div class="budget">Votre devis estimatif <em>n°<?= $numero ;?></em> du <em><?= date('d') .' '. Lang::get('months.'. date('M')) .' '. date('Y') ?></em></div>

<ul class="resume">
	<li style="width: 32%;">
		<h2><?= $project->type == 1 ? 'Nbre de pièces' : 'Nbre de mur(s)' ?></h2>
		<div class="num_tasks"><em><?= $project->type == 1 ? $project->num_tasks." </em>pièce(s)"  : $nb_mur." </em>mur(s)" ?></div>
	</li>

	<li style="width: 32%;">
		<h2>Surface totale à <?= $project->type == 3 ? 'nettoyer' : 'peindre' ?></h2>
		<div class="total_surface"><em><?= round($project->total_surface,2) ?></em> m<sup>2</sup></div>
	</li>

	<li style="width: 32%;">
		<h2>Montant du devis*</h2>
		<div class="total_price"><em><?= number_format($project->total_amount * 1.1, 2, ',', ' ') ?></em> &euro; ttc</div>
	</li>
<!--
	<li style="width: 24%;">
		<h2>Votre économie**</h2>
		<div><em><?= number_format($project->total_amount * 1.1 * 0.3, 2, ',', ' ') ?></em> &euro; ttc</div>
	</li>-->
</ul>

<h3>Détails de votre estimation</h3>

<table>
	<thead>
		<tr>
			<th style="width: 18%;"><?= $project->type == 3 ? 'nettoyer' : 'pièce' ?></th>
			<th style="width: 40%;">Prestation</th>
			<th style="width: 12%;">Quantité</th>
			<th style="width: 15%;">Prix unitaire</th>
			<th style="width: 15%;">Prix HT</th>
		</tr>
	</thead>
	<?php
	$i=0;
	?>
	@foreach ($project->tasks as $task)
	
		<tbody>
			@foreach ($task->services() as $service)
				<tr>
					<td><?= $service->element ?></td>
					<td><?= $service->description ?></td>
					<td class="acenter"><?= $service->qtty ?></td>
					<td class="acenter"><?= number_format($service->price, 2, ',', ' ') ?> &euro;</td>
					<td class="acenter"><?= number_format($service->amount, 2, ',', ' ') ?> &euro;</td>
				</tr>
			@endforeach
		</tbody><?php
		//$piece = $service->element[$i];
		//echo $piece;
		$i++; ?>
	@endforeach

	<tfoot>
		<tr>
			<td colspan="3" rowspan="3" style="padding: 4px 6px;" class='acenter'><!--<b>Ce devis est ,</b>-->
				<!--<button onclick="$.browser.redirect('/budget/finish');">Je souhaite rencontrer un technico commercial</button>-->
				<a href="#final_popup" class="btn open-popup-link">Envoyer ce cevis</a><br>
				<a href="/" class="" >Modifier ce devis</a>
			</td>
			<td class="acenter">Total HT</td>
			<td class="acenter"><?= number_format($project->total_amount, 2, ',', ' ') ?> &euro;</td>
		</tr>

		<tr>
			<td class="acenter">TVA 10%</td>
			<td class="acenter"><?= number_format($project->total_amount * 0.1, 2, ',', ' ') ?> &euro;</td>
		</tr>

		<tr>
			<td class="acenter total">Total TTC</td>
			<td class="acenter total"><?= number_format($project->total_amount * 1.1, 2, ',', ' ') ?> &euro;</td>
		</tr>
	</tfoot>
</table>

<p>* Votre devis estimatif est établi en fonction des données que vous avez saisies au cours des précédentes étapes du formulaire, celui-ci devriendra définitif seulement après la visite d’un technico commercial sur votre chantier.</p>

<!--<p>** L’economie réalisée corespond à la différence tarifaire observée entre peintrediscount.com et les peintres pratiquant les tarifs standards de la profession.</p>-->




		<div id="final_popup" class="white-popup mfp-hide">
		  <h2>Votre demande est prise en compte !</h2>
		  <p style="font-size:15px"><b><?= ucfirst($user->surname) ?></b>, un(e) technico-commercial(e) dédié(e) à votre projet va très prochainement
		  vous contacter au <span style="font-weight:bold; color:#99be29"><?= $user->phone ?></span> afin de vous rencontrer.</p>
		  <br><br>
		  <span style="font-size:18px; font-weight:bold; color:#99be29">Merci !</span><br>
		  Toute l'équipe <img src="/img/web/logo_simple.png" class="logo" style="height:20px">
		</div>

		@endsection
