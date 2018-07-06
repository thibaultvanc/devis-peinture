// JavaScript Document

$(function() {
	$.browser.init();

	//$('button').click(function(){
		
		$('form[data-rel]').form('init', { //init
			check_changes: false, 
			validate: true,
			css: '/css/jquery/jquery.form.css'
		});
	//})

});
 