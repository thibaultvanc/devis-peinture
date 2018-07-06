// JavaScript Document

$(function() {
	$.browser.init();

	$.reports.init({
		'url': '/admin/system/load_reports',
		'css': '/css/jquery/jquery.reports.css',
		'sound': '/sounds/report.mp3'
	});

	$('form[data-rel]').form('init', {
		check_changes: true,
		validate: true,
		css: '/css/jquery/jquery.form.css'
	});

	$('table[data-rel]').table('init', {
		sorting: true
	});
});
