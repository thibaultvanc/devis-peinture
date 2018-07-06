// JavaScript Document

/*
** Object reports
*/

jQuery.reports = {
	init: function(options) {
		$('head').append('<link rel="stylesheet" href="'+ options.css +'" />');

		this.url = options.url;
		this.sound = options.sound;

		if ($('ul.reports').data('num') > 0)
			$.reports.load();
	},


	load: function() {
		var sound = this.sound;

		$.get(this.url, function(response) {
			if (response.length && sound !== undefined)
				(new Audio(sound)).play();

			$(response).each(function(index, element) {
				var report = $('<li class="'+ element.type +' hidden">'+ element.text +'</li>');
				$('ul.reports').append(report);

				var timer;
				report.slideDown(600, 'easeOutQuad', function() {
					timer = setTimeout(function() {
						report.fadeOut(function() { report.remove(); });
					}, 5000);
				});

				report.mouseover(function() { clearTimeout(timer); });

				report.mouseout(function() {
					clearTimeout(timer);
					timer = setTimeout(function() {
						report.fadeOut(function() { report.remove(); });
					}, 5000);
				});

				report.click(function(event) {
					clearTimeout(timer);
					report.fadeOut(function() { report.remove(); });
				});
			});
		});
	}
}
