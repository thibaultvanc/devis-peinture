<!DOCTYPE html>
<!--[if lt IE 7]>      <html lang="fr" class="no-js lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
<!--[if IE 7]>         <html lang="fr" class="no-js lt-ie9 lt-ie8"> <![endif]-->
<!--[if IE 8]>         <html lang="fr" class="no-js lt-ie9"> <![endif]-->
<!--[if gt IE 8]><!--> <html class="no-js" lang="fr"> <!--<![endif]-->
	<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge, chrome=1">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>Direct peinture : votre devis de peinture en 3 minutes</title>
		<meta name="csrf-token" content="{{ csrf_token() }}">
		<meta name="description" content="Créez immédiatement vos devis peinture pour vos clients !">
		<meta name="keywords" content="entreprise de peinture, devis façade, artisan peinture, peinture plafond, devis plafond, peintre prix, peinture chambre, devis peinture m2, devis peinture chambre, devis pour peinture, artisan peintre, devis ravalement de facade, tarif peintre, devis travaux peinture, devis peinture batiment, tarif peinture plafond, prix peintre, prix peinture chambre, prix de travaux de peinture, estimation devis travaux, tarif travaux peinture, entreprises de peinture">
		<link rel="icon" href="/img/web/favicon.ico" />
		<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/normalize/2.1.3/normalize.min.css">
		<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.1.0/css/all.css" integrity="sha384-lKuwvrZot6UHsBSfcMvOkWwlCMgc0TaWr+30HWe3a4ltaBwTZhyTEggF5tJv8tbt" crossorigin="anonymous">
		<link rel="stylesheet" href="/css/web/base.css">
		<link rel="stylesheet" href="/css/web/structure.css">
		<link rel="stylesheet" href="/css/web/core.css">
		<link rel="stylesheet" href="/css/web/form.css">
		<link rel="stylesheet" href="/css/web/page.css">
		<link rel="stylesheet" href="/css/jquery/jquery.magnific-popup.css"> 
		<link href="{{ asset('css/app.css') }}" rel="stylesheet">
		<script src="//cdnjs.cloudflare.com/ajax/libs/modernizr/2.7.1/modernizr.min.js"></script>
		<script src="//ajax.googleapis.com/ajax/libs/jquery/2.1.0/jquery.min.js"></script>

		
		<!-- Magnific Popup core JS file -->
		<script src="/js/jquery/jquery.magnific-popup.js"></script>
		
		<script type="text/javascript">
		window.$zopim||(function(d,s){var z=$zopim=function(c){z._.push(c)},$=z.s=
		d.createElement(s),e=d.getElementsByTagName(s)[0];z.set=function(o){z.set.
		_.push(o)};z._=[];z.set._=[];$.async=!0;$.setAttribute('charset','utf-8');
		$.src='//v2.zopim.com/?2S4M69HCfswh0qrDbbwlsGjVBa8MyQck';z.t=+new Date;$.
		type='text/javascript';e.parentNode.insertBefore($,e)})(document,'script');
		</script>
		

		
		

		
	</head>
 
	<body>

			<nav class="navbar navbar-expand-md navbar-light navbar-laravel">
					<div class="container">
						<a class="navbar-brand" href="{{ url('/') }}">
							{{ config('app.name', 'Laravel') }}
						</a>
						<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
							<span class="navbar-toggler-icon"></span>
						</button>
		
						<div class="collapse navbar-collapse" id="navbarSupportedContent">
							<!-- Left Side Of Navbar -->
							<ul class="navbar-nav mr-auto">
		
							</ul>
		
							<!-- Right Side Of Navbar -->
							<ul class="navbar-nav ml-auto">
								<!-- Authentication Links -->
								@guest
									<li class="nav-item">
										<a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
									</li>
									<li class="nav-item">
										<a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
									</li>
								@else
									<li class="nav-item dropdown">
										<a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
											{{ Auth::user()->name }} <span class="caret"></span>
										</a>
		
										<div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
											<a class="dropdown-item" href="{{ route('logout') }}"
											   onclick="event.preventDefault();
															 document.getElementById('logout-form').submit();">
												{{ __('Logout') }}
											</a>
		
											<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
												@csrf
											</form>
										</div>
									</li>
								@endguest
							</ul>
						</div>
					</div>
				</nav>
		<a href="" class="btn"></a>
		<div class="top_nav">
			
				<li class="nav-item">
					<a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
				</li>

		</div>


		<!--[if lt IE 7]>
			<p class="chromeframe">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> or <a href="http://www.google.com/chromeframe/?redirect=true">activate Google Chrome Frame</a> to improve your experience.</p>
		<![endif]--> 
 
			<div class="wrapper" style="background:none; height:100px ;margin-top:0px; margin-bottom:0px" >
				<div class="" >
					<div class="aqal">
						
						<h1 style="font-size:2.5rem">
							<i style="color:#1972A2" class="fa fa-paint-brush"></i>
							<span style="color:#ed145b">devis</span> <span style="color:#1972A2">Peinure</span></h1>
							<h2></h2>
					</div>
					<div class="aqar">
						<div class="contact web_no_resp">
							<div class="border">
								<p><b>Envie de créer des devis de peinure clairs et rapides ?</b></p>
								<p style="font-size: 11px; margin-bottom: 4px; ">Notre service client est à votre écoute au numéro ci-dessous</p>
								<!--<div class="fclear"></div>-->
								<!--<p><span class="numero_azur"><i class="fa fa-play-circle-o" style="font-size:15px"></i> <b>Nº Azur 0 810 123 123</b></span></p>-->
								<!---<img src="/img/web/tel.png">-->
								<center><h3  style="background-color:#1782c9; color:#FFF;padding:5px">N<sup>o</sup> 07 86 38 02 85</h3></center>
								<!--<div class="fclear"></div>-->
								
							</div>
						</div>
					</div>	
				</div>
			</div>
		<header>
			<!--
			<div class="grid12">
				<div class="span7 fluid-5 wrap7">
					<a href="/"><img src="/img/web/logo.png" class="logo"></a>
				</div>

				<div class="span5 wrap7">
					<div class="contact">
						<div class="border">
							<p><b>BESOIN D'UN CONSEIL ?</b></p>
							<p style="font-size: 11px; margin-bottom: 4px;">Notre service client est à votre écoute au numéro ci-dessous</p>
			
							<img src="/img/web/tel.png">
							
							<p style="font-size: 10px; margin-left:10px"><span style="color:#1782c9">Prix d'un appel local</span> depuis un poste fixe France Télécom</p>
						</div>
					</div>
				</div>
			</div>
		-->

		</header> 
 
		<div class="reports"><?
			if (Session::has('report')) { ?>
				<div class="acenter"><?= Session::get('report') ?></div><?
			} ?>
		</div>
		<br>
		<div class="wrapper">
			<div class="label">Application pour création de <b>devis</b> de peinture pour le bâtiment<i class="fa fa-caret-down"></i></div>

			<div class="grid12 ">
				<main class="span9 fluid-3 wrap12 @yield('route') nml page">
					@yield('content')



					<div class="privacy">
					</div>
				</main>

				<aside class="span3 wrap12 nmr sidebar">

					<div class="aqar_resp">
						<div class="contact resp_no_web">
							<div class="border">
								<p><b>BESOIN D'UN CONSEIL ?</b></p>
								<p style="font-size: 11px; margin-bottom: 4px;">Notre service client est à votre écoute au numéro ci-dessous</p>
								<!--<div class="fclear"></div>-->
								<!--<p><span class="numero_azur"><i class="fa fa-play-circle-o" style="font-size:15px"></i> <b></b></span></p>-->
								<!--<img src="/img/web/tel.png">-->
								<h3>N<sup>o</sup> 07 86 38 02 85</h3>
								<!--<div class="fclear"></div>-->
								<p style="font-size: 10px; margin-left:10px"><span style="color:#1782c9">Prix d'un appel local</span> depuis un poste fixe France Télécom</p>
							</div>
						</div>
					</div>

					<hr class="resp_no_web"  >

					<div class="who">
						<h2>QUI SOMMES NOUS ?</h2>
						<p>Edité par l'agence Web <a href="http://www.organit.fr" target="_blank">Organit</a>, Direct Peinture est un logiciel exclusivement déstiné aux peintres professionnels et artisans.</p>
					</div>

					<hr class="web_no_resp">

					<div class="advantages">
						<ul>
							<li>Pourquoi l'utiliser ?</li>
							<li><i class="fa fa-check-circle-o" style="font-size:16px"></i> Créez vos devis en 5 minutes</li>
							<li><i class="fa fa-check-circle-o" style="font-size:16px"></i> Augmentez vos ventes </li>
							<li><i class="fa fa-check-circle-o" style="font-size:16px"></i> Différenciez vous </li>
							<li><i class="fa fa-check-circle-o" style="font-size:16px"></i> Suivez vos ventes </li>
							<li><i class="fa fa-check-circle-o" style="font-size:16px"></i> 3,60€ HT par mois seulement</li>
						</ul>
					</div>

					<hr>

					<div class="comments">
						<h2 style="margin-bottom:10px"><img src="/img/web/icon_temoignage.png" width="10%">TEMOIGNAGE CLIENT ?</h2>
						<b>Michel C. : </b><span class="blue">"A recommander ! "</span> <br>
						<div style="margin-bottom:3px"><img src="/img/web/circle.png" ><img src="/img/web/circle.png"><img src="/img/web/circle.png"><img src="/img/web/circle.png"><img src="/img/web/circle.png">
						<span class='up'>9,8 /</span><span>10</span></div>
						<ul>Pour ma part, j'utilise direct-peinture pour rédiger mes devis. Je les rédige en 5 minutes. Le client le reçois par mail instantannément ...Rapide et Pro, Merci !</ul>
						<hr>	
						<b>Jérôme P. : </b><span class="blue">"Sans hésitations "</span> <br>
						<div style="margin-bottom:3px"><img src="/img/web/circle.png" ><img src="/img/web/circle.png"><img src="/img/web/circle.png"><img src="/img/web/circle.png"><img src="/img/web/circle.png">
						<span class='up'>9,8 /</span><span>10</span></div>
						<ul>Peinture-direct est un must pour mon activité. Sans passer est simplement dommage, vu son prix... Je me sert du backoffice pour avoir un suivi de tous devis en cours à relancer. Outils formidable</ul>
					</div>

					<hr>

					<div class="providers">
						<h2>NOS MARQUES PARTENAIRES</h2>
						<div class="fclear"></div>
						<TABLE width="90%" class="web_no_resp">
							<tr>
								<td><img  src="/img/web/partenaires/toutpret.png" alt="toutpret.png"></td>
								<td><img  src="/img/web/partenaires/zolplan.png" alt="zolpan"></td>
							</tr>
							<tr>
								<td><img   src="/img/web/partenaires/unikalo.png" alt="unikalo.png"></td>
								<td><img   src="/img/web/partenaires/tollens.png" alt="tollens"></td>
							</tr>
							<tr>
								<td><img style="width:90%" src="/img/web/partenaires/pattex.png" alt="pattex.png"></td>
								<td></td>
							</tr>
						</TABLE>

						<TABLE width="100%" class="resp_no_web" border="0">
							<tr>
								<td><img  style="width:85%"src="/img/web/partenaires/toutpret.png" alt="toutpret.png"></td>
								<td><img  style="width:85%"src="/img/web/partenaires/zolplan.png" alt="zolpan"></td>
								<td><img style="width:85%" src="/img/web/partenaires/pattex.png" alt="pattex.png"></td>
							</tr>
							<tr>
								<td><img  style="width:85%" src="/img/web/partenaires/unikalo.png" alt="unikalo.png"></td>
								<td><img  style="width:85%" src="/img/web/partenaires/tollens.png" alt="tollens"></td>
							</tr>
							
						</TABLE>
					
					</div>
				</aside>
			</div>
 
			
			<div class="grid12 aqw web_no_resp" style="margin-top:30px">
				<div class="span9 fluid-3 wrap12">
					
						<hr></hr>
						<div class="cnil ">
 											<!--<img class="cnil" src="/img/web/cnil.png">-->
								<img class="thumbnail" src="/img/web/logo_cnil.gif" width="107" height="90">
 
								<p style="margin:0px; padding:5px"><span class="respect" style="text-decoration:underline"><b>Respect de la vie privée :</b></span><br> 
										Les informations qui vous concernent sont exclusivement destinées à direct-peinture.com afin de traiter votre demande de devis. Le site a fait l'objet d'une déclaration à la CNIL sous le n° (en cours d’attribution). A ce titre, vous disposez d'un droit d'accès, de modification ou de suppression des données vous concernant (art. 34 de la loi « informatique et libertés »)
										<br>Pour l'exercer, adressez vous à contact@Direct-peinture.com
										</span> </p>
					 					
					 			
			 			</div>
				</div>

				<span class="span3 wrap12 "></span>
			</div>
						
 											 
 										 
 									 
 										 
 										
 			
			<footer style="font-size:12px">
		
				<center>
				<p style="padding-bottom:10px;margin-bottom:0px"><a href="#" >Mentions légales</a></p>
				<p style="padding-top:0px;margin-top:0px; font-size:11px">© devis-peinture.com. Tous droits réservés <?= date('Y') ?>.<br>Déclaration CNIL n°1099850<br>OrganiT SARL, 31, route de Saint Mathieu - 06130 Grasse</p>
				</center>
			</footer>
		</div>
		<br><br><br><br><br><br><br>

		<script src="//ajax.googleapis.com/ajax/libs/jqueryui/1.10.3/jquery-ui.min.js"></script>

		<script src="/js/prototype.js"></script>
		<script src="/js/jquery/jquery.browser.js"></script>
		<script src="/js/jquery/jquery.cookie.js"></script>
		<script src="/js/jquery/jquery.form.js"></script>
		<!--<a href="#exemple_degradation" class="open-popup-link">Show inline popup</a>-->
		<SCRIPT TYPE="text/javascript">
		$('.open-popup-link').magnificPopup({
		  type:'inline',
		  midClick: true // Allow opening popup on middle mouse click. Always set it to true if you don't provide alternative source in href.
		});
		</SCRIPT>


		<script src="/js/web/core.js"></script>
		@foreach (Session::get('scripts', []) as $script) 
			{{-- <script src="<?= $script ?>"></script> --}}
		@endforeach


		<script>
		  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
		  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
		  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
		  })(window,document,'script','//www.google-analytics.com/analytics.js','ga');

		  ga('create', 'UA-61659246-1', 'auto');
		  ga('send', 'pageview');

		</script>
		
		  	
	</body>
</html>

