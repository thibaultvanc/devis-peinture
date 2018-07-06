<style>

/*
** Page Budget Step3
*/


#page{
	display: block;
	width: 100%;
	background-color: #EEEEEE;
	padding: 20px;


}

#wrap{
	display: block;
	margin: 0 auto;
	background-color: white;
	width: 80%;
	padding: 20px;
	
	margin-top: 20px;
	margin-bottom: 20px;

}

ul.steps li:nth-child(2) {
	color: white;
	background: #93b726 url('/img/web/steps/number2_active.png') no-repeat 10px center; }

ul.steps li:nth-child(3) {
	color: white;
	background: #8db021 url('/img/web/steps/number3_active.png') no-repeat 10px center; }

.budget {
	margin-bottom: 12px;
	padding: 13px 8px;
	font-family: Arial;
	font-weight: bold;
	font-size: 20px;
	text-align: center;
	background-color: #f3f3f3;
	border-radius: 5px; }

ul.resume {
	overflow: hidden;
	margin-bottom: 25px; }

ul.resume li {
	float: left;
	margin-right: 1%;
	padding: 0px 0;
	text-align: center;
	background-color: #f1f6e2;
	border-radius: 5px; }

ul.resume li h2 {
	margin: 8px 0 4px 0;
	font-size: 13px;
	font-weight: normal; }

ul.resume li div {
	font-size: 18px;
	font-weight: bold; }

ul.resume li:last-child {
	margin-right: 0; }

h3 {
	margin-bottom: 6px; }

table th {
	height: 35px;
	background-color: #f0f5e2;
	border: 1px solid #e2e2e2; }

table tbody:after {
  content: '';
  display: block;
  height: 15px; }

table td {
	padding-left: 8px;
	height: 35px;
	border: 1px solid #e2e2e2; }

table td.aright {
	padding-left: 0;
	padding-right: 8px; }

table td.total {
	background-color: #f0f5e2; }

h3{
	font-size: 18px;
	color: #000;
	font-weight: bold;
}	

h4{
	color: #99BE29;
	font-size:14px;
	font-weight: bold;
	
}

.button_recup {
    padding: 10px;
    box-shadow: 0px 1px 0px 0px #A4E271 inset;
    background: linear-gradient(to bottom, #89C403 5%, #77A809 100%) repeat scroll 0% 0% #89C403;
    border-radius: 3px;
    border: 1px solid #74B807;
    display: inline-block;
    cursor: pointer;
    color: #FFF;
    font-size: 15px;
    font-weight: bold;
    text-decoration: none;
    text-shadow: 0px 1px 0px #528009;
}
.footer{
	color: grey;
	font-size: 10px;
}
</style>
<div id="page" style="display: block;width: 100%;background-color: #EEEEEE;padding: 20px;">
<div id="wrap" style="display: block;margin: 0 auto;background-color: white;width: 80%;padding: 20px;margin-top: 20px;margin-bottom: 20px;-moz-border-radius: 5px;">
	<img src="http://www.direct-peinture.com/img/web/logo.png">
	<br>
	<h3 style="margin-bottom: 6px;color: #000;font-size: 18px;font-weight: bold;">Cher(ère), <?= $prenom?></h3><p>Suite à votre demande de devis, nous avons le plaisir de vous informer que vous serez contacté très prochainement par un technico-commercial dédié à votre projet</p>
	<h4 style="color: #99BE29;font-size: 14px;font-weight: bold;">Récapitulatif de votre demande</h4>
	<div class="budget" style="margin-bottom: 12px;padding: 13px 8px;font-family: Arial;font-weight: bold;font-size: 20px;text-align: center;background-color: #f3f3f3;border-radius: 5px;">Votre devis estimatif <span style="color:#99BE29">n°<?= $numero ;?></span> du <?= date('d') .' '. Lang::get('months.'. date('M')) .' '. date('Y') ?></div>

	<ul class="resume" style="overflow: hidden;margin-bottom: 25px;">
		<li style="width: 20%;height:70px; list-style-type: none;float: left;margin-right: 1%;padding: 13px 0;text-align: center;background-color: #f1f6e2;border-radius: 5px;">
			<h2 style="margin: 8px 0 4px 0;font-size: 13px;font-weight: normal;"><?= $project->type == 1 ? 'Nbre de pièces' : 'Nbre de mur(s)' ?></h2>
			<div class="num_tasks" style="font-size: 18px;font-weight: bold;"><span style="color:#99BE29"><?= $project->type == 1 ? $project->num_tasks." </span> pièce(s)"  : $nb_mur." </span> mur(s)" ?></div>
		</li>
		<li style="width: 20%;height:70px; list-style-type: none;float: left;margin-right: 1%;padding: 13px 0;text-align: center;background-color: #f1f6e2;border-radius: 5px;">
			<h2 style="margin: 8px 0 4px 0;font-size: 13px;font-weight: normal;">Surface totale</h2>
			<div class="num_tasks" style="font-size: 18px;font-weight: bold;"><span style="color:#99BE29"><?= $total_surface ?></span> m<sup>2</sup></div>
		</li>
		<!--
		<li style="width: 20%height:70px;list-style-type: none;float: left;margin-right: 1%;padding: 13px 0;text-align: center;background-color: #f1f6e2;border-radius: 5px;">
			<h2 style="margin: 8px 0 4px 0;font-size: 13px;font-weight: normal;">Surface totale à peindre</h2>
			<div class="total_surface" style="font-size: 18px;font-weight: bold;"><span style="color:#99BE29"><?= $total_surface ?></span> m<sup>2</sup></div>
		</li>
		-->
		<li style="width: 20%;height:70px; list-style-type: none;float: left;margin-right: 1%;padding: 13px 0;text-align: center;background-color: #f1f6e2;border-radius: 5px;">
			<h2 style="margin: 8px 0 4px 0;font-size: 13px;font-weight: normal;">Montant du devis*</h2>
			<div class="total_price" style="font-size: 18px;font-weight: bold;"><span style="color:#99BE29"><?= number_format($total_amount * 1.1, 2, ',', ' ') ?></span> &euro; ttc<sup> </sup></div>
		</li>

		<li style="width: 20%;height:70px; list-style-type: none;float: left;margin-right: 0;padding: 13px 0;text-align: center;background-color: #f1f6e2;border-radius: 5px;">
			<h2 style="margin: 8px 0 4px 0;font-size: 13px;font-weight: normal;">Votre économie**</h2>
			<div style="font-size: 18px;font-weight: bold;"><span style="color:#99BE29"><?= number_format($total_amount * 1.1 * 0.3, 2, ',', ' ') ?></span> &euro; ttc<sup> </sup></div>
		</li>
	</ul>



	<center><a class='button_recup' href="http://www.direct-peinture.com?recup_project=<?= $idproject ?>&us=<?= $userid ?>">Modifier mon devis ></a></center><br><br>
	

	<h3>Détails de votre estimation</h3>
<center>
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

    $i=0;
    foreach ($project->tasks as $task) {
        ?>
		<tbody><?php
            foreach ($task->services() as $service) {
                ?>
				<tr>
					<td><?= $service->element ?></td>
					<td><?= $service->description ?></td>
					<td style="text-align:center"><?= $service->qtty ?></td>
					<td style="text-align:center"><?= number_format($service->price, 2, ',', ' ') ?> &euro;</td>
					<td style="text-align:center"><?= number_format($service->amount, 2, ',', ' ') ?> &euro;</td>
				</tr><?php

            } ?>
		</tbody><?php
        //$piece = $service->element[$i];
        //echo $piece;
        $i++;
    } ?>

	<tfoot>
		<tr>
			<td colspan="3" rowspan="3" style="padding: 4px 6px;" class='acenter'><b>Ce devis m’interesse,</b>
				<a class="button_recup" href="http://www.direct-peinture.com?contact=true">Je souhaite rencontrer un technico commercial</a>
			</td>
			<td style="text-align:center">Total HT</td>
			<td style="text-align:center"><?= number_format($project->total_amount, 2, ',', ' ') ?> &euro;</td>
		</tr>

		<tr>
			<td style="text-align:center">TVA 10%</td>
			<td style="text-align:center"><?= number_format($project->total_amount * 0.1, 2, ',', ' ') ?> &euro;</td>
		</tr>

		<tr>
			<td class="total" style="text-align:center">Total TTC</td>
			<td class="total" style="text-align:center"><?= number_format($project->total_amount * 1.1, 2, ',', ' ') ?> &euro;</td>
		</tr>
	</tfoot>
</table>
</center>
<p>* Votre devis estimatif est établi en fonction des données que vous avez saisies au cours des précédentes étapes du formulaire, celui-ci devriendra définitif seulement après la visite d’un technico commercial sur votre chantier.</p>

<p>** L’economie réalisée corespond à la différence tarifaire observée entre direct-peinture.com et les peintres pratiquant les tarifs standards de la profession.</p>





	
						 <?= $prenom ?> <?= $nom ?><br>
						 <br>
						 <?= $email ?><br>
						 <?= $phone ?><br>
						 Code Postal : <?= $postal_code ?><br>


						 <!--<?= $idproject ?>-->
						
						 <?= $delay ?><br>
						<?=  $goal ?><br>



	<span style="background-color:#EEE"><img src="http://www.direct-peinture.com/img/web/contact_block.png"></span><br><br>
	<span style="color:#99BE29; font-size:11px">
	<a href="http://www.direct-peinture.com/">Obtenir un nouveau devis</a> | <a href="http://www.direct-peinture.com/">Mentions légales</a><br></span>
	<span style="color: grey; font-size:11px">&copy;2014. Tous droits réservés</span>
</div>
<center class="footer"><span>direct-peinture.com est un service proposé par Direct travaux SAS au capital de 30 000 € immatriculé au RCS de Toulouse .<br>
Pour ne plus recevoir d'email desinscrivez-vous <a href="http://www.direct-peinture.com/">en cliquant ici</span></a>
 </center>
<!--
<p>* Votre devis estimatif est établi en fonction des données que vous avez saisies au cours des précédentes étapes du formulaire, celui-ci devriendra définitif seulement après la visite d’un technico commercial sur votre chantier.</p>

<p>** L’economie réalisée corespond à la différence tarifaire observée entre direct-peinture.com et les peintres pratiquant les tarifs standards de la profession.</p>-->
</div>
