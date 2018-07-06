// JavaScript Document

/*
** Table
*/

(function($) {
	$.fn.table = function(action, argvs) {
		if (action == 'init') {
			var tables = this.filter('table[data-rel]');

			if (argvs.sorting === true) {
				var sorting = $.cookie('sorting');
				if (sorting === undefined)
					sorting = {}

				tables.each(function(index, element) {
					var table = $(element);
					var rel = table.data('rel');

					if (sorting[rel] === undefined) {
						var th = $('th[data-sort-field]:first', table);

						sorting[rel] = {
							'field': th.data('sort-field'),
							'mode': th.data('sort-mode')
						}
					}

					$('th[data-sort-field]', table).each(function(index, element) {
						var header = $(element);
						var field = header.data('sort-field');
						var mode = header.data('sort-mode');
						var icon = 'fa-sort';

						if (field == sorting[rel].field) {
							mode = sorting[rel].mode == 'asc'? 'desc' : 'asc';
							icon += '-'+ mode;
						}

						header.append('<i class="fa '+ icon +'"></i>');

						header.click(function(event) {
							$(table).table('sort', {'field': field, 'mode': mode});
						});
					});
				});
			}

			tables.each(function(index, element) {
				var table = $(element);
				var rel = table.data('rel');

				var filter_form = $('form.filter[data-rel='+ rel +']');

				if (filter_form.length) {
					$('button.download', filter_form).click(function(event) {
						event.preventDefault();
						$('table[data-rel='+ rel +']').table('download', filter_form);
					});

					$('input[type=text], select', filter_form).keypress(function(event) {
						if (event.which == 13) {
							event.preventDefault();
							$('table[data-rel='+ rel +']').table('filter', event.target.form);
						}
					});

					$('button.filter', filter_form).click(function(event) {
						event.preventDefault();
						$('table[data-rel='+ rel +']').table('filter', filter_form);
					});
				}
			});


		} else if (action == 'filter') {
			var table = this;
			var data = $(argvs).form('read');

			for (name in data) {
				if (data[name].length == 0)
					delete data[name];
			}

			var filtering = $.cookie('filtering');
			if (filtering === undefined)
				filtering = {}

			filtering[table.data('rel')] = data;
			$.cookie('filtering', filtering);

			if (window.location.href == window.location.origin + window.location.pathname + window.location.hash)
				window.location.reload();

			else
				window.location.href = window.location.origin + window.location.pathname + window.location.hash;


		} else if (action == 'sort') {
			var table = this;

			var sorting = $.cookie('sorting');
			if (sorting === undefined)
				sorting = {}

			sorting[table.data('rel')] = argvs;
			$.cookie('sorting', sorting);

			window.location.reload();


		} else if (action == 'download') {
			form = $('<form/>', {
				'method': 'post',
				'action': window.location.href,
				'target': '_blank',
				'html': '<input type="hidden" name="download" value="'+ $(this).data('rel') +'">'
			}).appendTo(document.body);

			form.submit().remove();
		}
	}
} (jQuery));
