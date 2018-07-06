// JavaScript Document

/*
** Form
*/

(function($) {
	$.fn.form = function(action, argvs, callback) {
		if (action == 'init') {
			var forms = this;

			$('input[type=text], input[type=password]', forms).keypress(function(event) {
				if (event.which == 13)
					return false;
			});

			if (argvs.validate === true) {
				if (!$('head link[href="'+ argvs.css +'"]').length)
					$('head').append('<link rel="stylesheet" href="'+ argvs.css +'" />');

				forms.data('validate', true);
				forms.addClass('validate');

				$('input[type=text], input[type=password], textarea', forms).each(function(index, element) {
					$(element).focus(function(event) {
						$(event.target).removeClass('valid invalid');

						if ($(event.target).data('hint') !== undefined)
							$(event.target).form('display_hint');
					});

					$(element).blur(function(event) {
						if ($(event.target).data('hint') !== undefined)
							$(event.target).form('hide_hint');

						$(event.target).form('validate', false);
					});
				});
			}

			if (argvs.check_changes === true) {
				if (argvs.check_changes_message === undefined)
					argvs.check_changes_message = 'Do you really want to leave this page and lose your changes?';

				forms.data('check_changes', true);

				$('a, *[data-check-changes=true]').each(function(index, element) {
					var click = element.onclick;
					$(element).attr('onclick', null);

					$(element).click(function(event) {
						var changed_elements = forms.form('check_changes');

						if (changed_elements.length) {
							if (confirm(argvs.check_changes_message)) {
								forms.each(function(index, element) {
									element.reset();
								});

								changed_elements.removeClass('valid invalid');

							} else {
								event.stopImmediatePropagation();
								return false;
							}

						} else
							$('.valid, .invalid', forms).removeClass('valid invalid');
					});

					var handlers = $._data(element, 'events').click;
					if (handlers.length > 1)
						handlers.splice(0, 0, handlers.pop());

					if (click !== undefined)
						$(element).click(click);
				});				
			}

		} else if (action == 'check') {
			var form = this;
			var elements = argvs.selector === undefined? $(':checkbox:visible:enabled', form) : $(argvs.selector, form).filter(':checkbox:visible:enabled');

			if (argvs.mode.tagName !== undefined && argvs.mode.tagName.toLowerCase() == 'input' && argvs.mode.type.toLowerCase() == 'checkbox')
				argvs.mode = $(argvs.mode).prop('checked');

			if (argvs.mode === false)
				argvs.mode = 'none';

			switch (argvs.mode) {
				case 'inverse':
					elements.each(function(index, element) {
						$(element).prop('checked', !$(element).prop('checked'));
					});
					break;

				case 'none':
					elements.prop('checked', false);
					break;

				default:
					elements.prop('checked', true);
			}

		} else if (action == 'read') {
			var form = this;
			var data = {};

			elements = 'input[type=text], input[type=password], input[type=hidden], input[type=checkbox]:checked, input[type=radio]:checked, select, textarea';
			$(elements, form).each(function(index, element) {
				var name = $(element).attr('name');
				if (name != undefined) {
					if (name.match('\\\[\]$') !== null) {
						if (data[name] === undefined)
							data[name] = Array();

						data[name].push($(element).val());

					} else
						data[name] = $(element).val();
				}
			});

			return data;

		} else if (action == 'send') {
			var form = this;

			if (form.data('validate') === true && !form.form('validate'))
				return false;

			if (argvs.confirm !== undefined && !confirm(argvs.confirm))
				return false;

			if (argvs.mode !== undefined && argvs.mode == 'ajax') {
				$.post(argvs.to, form.form('read'), function(response) {
					if (typeof response.redirect != 'undefined') {
						window.location.href = response.redirect;
						return true;
					}

					if (typeof response.eval != 'undefined')
						eval(response);

					if (typeof argvs.sent != 'undefined')
						argvs.sent(response);

					if ($.reports !== undefined)
						$.reports.load();

					if (form.data('check_changes') === true && typeof response.result != 'undefined' && response.result == 'OK')
						form.form('update_changed');

					if (callback !== undefined) {
						callback(response);
					}
				});

			} else {
				form.attr('action', argvs.to).submit();
			}

		} else if (action == 'check_changes') {
			var forms = this;
			var changed_elements = $();

			$(':input', forms).each(function(index, element) {
				if ($(element).data('check_changes') == 'false')
					return true;

				var name = element.tagName.toLowerCase();
				var type = element.type.toLowerCase();
				var changed = false;

				if (name == 'select' && element.options.length > 0) {
					for (var i = 0; i < element.options.length; i++) {
						if (element.options[i].defaultSelected)
							changed = element.options.length > 1 && !element.options[element.selectedIndex].defaultSelected;
					}

				} else if (name == 'input' && (type == 'checkbox' || type == 'radio'))
					changed = element.checked != element.defaultChecked;

				else if (name == 'input' || name == 'textarea')
					changed = element.value != element.defaultValue;

				if (changed)
					changed_elements = changed_elements.add(element);
			});

			return changed_elements;

		} else if (action == 'update_changed') {
			var form = this;

			$(':input', form).each(function(index, element) {
				var name = element.tagName.toLowerCase();
				var type = element.type.toLowerCase();

				if (name == 'select') {
					$('options', element).attr('defaultSelected', false);

					if (element.options.length)
						element.options[element.selectedIndex].defaultSelected = true;

				} else if (name == 'input' && (type == 'checkbox' || type == 'radio'))
					element.defaultChecked = element.checked;

				else if (name == 'input' || name == 'textarea')
					element.defaultValue = this.value;
			});

		} else if (action == 'display_hint') {
			var input = this;
			var position = $(input).position();

			var windowWidth = $(window).width();

			if (windowWidth > 658) {

					var left = position.left + 320;

					var hint = $('<div class="form_hint">'+ $(input).data('hint') +'</div>').css({
						'display': 'none',
						//'top': (position.top + $(input).outerHeight() + 8) +'px',
						'top': (position.top + $(input).outerHeight()/2-5) +'px',
						'left': (left) +'px'
					}).insertAfter(input);

					hint.fadeIn(300);
					
			} else{

					var hint = $('<div class="form_hint">'+ $(input).data('hint') +'</div>').css({
						'display': 'none',
						'top': (position.top + $(input).outerHeight() + 8) +'px',
						'left': position.left +'px'
					}).insertAfter(input);

					hint.fadeIn(300);


			};


		} else if (action == 'hide_hint') {
			var input = this;
			var hint = $(input).nextAll('.form_hint');

			hint.fadeOut(300, function() {
				hint.remove();
			});

		} else if (action == 'validate') {
			var name = this[0].tagName.toLowerCase();

			if (name != 'form') {
				var element = this;
				var type = element[0].type.toLowerCase();
				var pass = true;

				if ((name == 'input' && (type == 'text' || type == 'password')) || name == 'textarea') {
					if (element.data('required') !== undefined && element.data('required') === true && element.val().length == 0)
						pass = false;

					else if (element.data('min_chars') !== undefined && element.val().length > 0 && element.val().length < element.data('min_chars'))
						pass = false;

					else if (element.data('max_chars') !== undefined && element.val().length > element.data('max_chars'))
						pass = false;

					else if (element.data('greater') !== undefined && (!$.isNumeric(element.val()) || element.val() <= element.data('greater')))
						pass = false;

					else if (element.data('lesser') !== undefined && (!$.isNumeric(element.val()) || element.val() >= element.data('lesser')))
						pass = false;

					else if (element.data('matches') !== undefined && element.val().length > 0 && element.val().match(element.data('matches')) === null)
						pass = false;

				} else if (element.data('required') !== undefined && element.data('required') === true) {

					if (name == 'select' && element[0].options.length > 1 && (element.val() === null || element.val().length == 0))
						pass = false;

					else if (name == 'input' && type == 'checkbox' && !element.is(':checked'))
						pass = false;

					else if (name == 'input' && type == 'radio' && $('input:radio[name='+ element[0].name +']:checked', element[0].form).length == 0)
						pass = false;

					else if (name == 'input' && type == 'file' && element.val().length == 0)
						pass = false;
				}

				element.removeClass('valid invalid').addClass(pass? 'valid' : 'invalid');

				return pass;
			}

			var form = this;
			var invalid_elements = $();
			$('input, textarea, select', form).filter(':visible').each(function(index, element) {
				if (!$(element).form('validate'))
					invalid_elements = invalid_elements.add(element);
			});

			if (invalid_elements.length) {
				if (argvs === undefined || argvs.focus === undefined || argvs.focus === true)
					invalid_elements.first().focus();

				return false;
			}

			return true;
		}
	}
} (jQuery));
