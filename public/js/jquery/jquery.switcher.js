// JavaScript Document

/*
** Object switch
*/

(function($) {
	$.fn.switcher = function(options) {
		var options = $.extend({
			'width': 'auto',
			'height': 'auto',
			'time': 500
		}, options);

		this.find('input[type=checkbox], input[type=radio]').hide();

		this.css({
			'position': 'relative',
			'overflow': 'hidden',
			'white-space': 'nowrap',
			'cursor': 'pointer'

		}).click(function(event) {
			var switcher = $(event.target).parent();

			$('input', switcher).prop('checked', !$('input', switcher).prop('checked'));

			$('.unchecked', switcher).animate({
				'margin-left': parseInt($('.unchecked', switcher).css('margin-left')) == 0? - switcher.width() : 0
			}, options.time);
		});

		this.each(function(index, element) {
			if (options.width == 'auto') {
				var width_left = $(element).children('.unchecked').width();
				var width_right = $(element).children('.checked').width();
				var width = (width_left > width_right? width_left : width_right) +'px';

			} else
				var width = options.width;

			var height = options.height == 'auto'? $(element).parent().css('line-height') : options.height;

			$(element).html($('.unchecked', element)[0].outerHTML + $('.checked', element)[0].outerHTML + $('input', element)[0].outerHTML);

			$(element).add('.unchecked, .checked', element).css({
				'width': width,
				'height': height
			});

			$('.unchecked, .checked', element).css({
				'display': 'inline-block',
				'line-height': height,
				'text-align': 'center'
			});

			$('.unchecked', element).css('margin-left', !$('input', element).prop('checked')? 0 : '-'+ width);
		});
	}
} (jQuery));
