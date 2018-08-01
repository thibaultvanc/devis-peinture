<!DOCTYPE html>
<!--[if lt IE 7]>      <html lang="fr" class="no-js lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
<!--[if IE 7]>         <html lang="fr" class="no-js lt-ie9 lt-ie8"> <![endif]-->
<!--[if IE 8]>         <html lang="fr" class="no-js lt-ie9"> <![endif]-->
<!--[if gt IE 8]><!--> <html class="no-js" lang="fr"> <!--<![endif]-->
	<head>
		<meta charset="utf-8">
		<meta name="csrf-token" content="{{ csrf_token() }}">

		<title>Admin panel</title>

		<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/normalize/2.1.3/normalize.min.css">
		<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.1.0/css/all.css" integrity="sha384-lKuwvrZot6UHsBSfcMvOkWwlCMgc0TaWr+30HWe3a4ltaBwTZhyTEggF5tJv8tbt" crossorigin="anonymous">
		<link rel="stylesheet" href="/css/admin/base.css">
		<link rel="stylesheet" href="/css/admin/structure.css">
		<link rel="stylesheet" href="/css/admin/core.css">
		<link rel="stylesheet" href="/css/admin/form.css">
		<link rel="stylesheet" href="/css/admin/page.css">

		<script src="//cdnjs.cloudflare.com/ajax/libs/modernizr/2.7.1/modernizr.min.js"></script>
		<script src="//ajax.googleapis.com/ajax/libs/jquery/2.1.0/jquery.min.js"></script>
	</head>

	<body class="<?= (Auth::user()->exists? 'loggedin' : '') ?>">
		<!--[if lt IE 7]>
			<p class="chromeframe">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> or <a href="http://www.google.com/chromeframe/?redirect=true">activate Google Chrome Frame</a> to improve your experience.</p>
		<![endif]-->

		
			

			
			<header class="fclear">
				<div class="name">
						Nom Projet
				</div>
				<div class="block logout">
					<a class="" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"> {{ __('Logout') }} <i class="fa fa-power-off"></i> </a>
		
				 <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
					 @csrf
				 </form>
				
			</div>
		</header>


		<div class="sidebar">
			<div class="title">
					<i style="color:#4A8BC2" class="fa fa-paint-brush"></i>
					<span style="color:#ed145b">devis</span> <span style="color:#4A8BC2">Peinure</span>
			</div>
			<hr>
			<nav class="menu">
				<ul>
					
					<li<?= ($menu == 'users'? ' class="active"' : '') ?>><a href="/admin/users/list"><i class="fa fa-users"></i> Users</a></li>
					<li<?= ($menu == 'projects'? ' class="active"' : '') ?>><a href="/admin/projects/list"><i class="fa fa-briefcase"></i> Projects</a></li>
				</ul>
			</nav>
		</div>

		<main class="@yield('route')">
				@yield('content')
			<div class="filler"></div>
		</main>

		<ul class="reports" data-num="<?= count(Session::get('reports', [])) ?>"></ul>

		<script src="//ajax.googleapis.com/ajax/libs/jqueryui/1.10.3/jquery-ui.min.js"></script>
		<script src="/js/prototype.js"></script>
		<script src="/js/jquery/jquery.browser.js"></script>
		<script src="/js/jquery/jquery.cookie.js"></script>
		<script src="/js/jquery/jquery.form.js"></script>
		<script src="/js/jquery/jquery.table.js"></script>
		<script src="/js/jquery/jquery.reports.js"></script>
		<script src="/js/jquery/jquery.switcher.js"></script>
		<script src="/js/admin/core.js"></script>
		@foreach (Session::get('scripts', []) as $script)
			<script src="<?= $script ?>"></script>
		@endforeach
	</body>
</html>