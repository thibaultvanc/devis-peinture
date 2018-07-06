<form method="post" action="javascript: void(0);">
	<div class="grid12">
		<label class="span6">Email <input type="text" name="email"></label>
	</div>
	<div class="spacer"></div>

	<div class="grid12">
		<label class="span6">Password <input type="password" name="password"></label>
	</div>
	<div class="spacer"></div>

	<div class="grid12">
		<label class="span3"><input type="checkbox" name="remember" value="true">Remember</label>
		<div class="span3 aright"><button onclick="$(this.form).form('send', {'to': '/admin/users/login'})">Login</button></div>
	</div>
</form>

<script>
	$(function() {
		$('form input:first').focus();
	});
</script>
