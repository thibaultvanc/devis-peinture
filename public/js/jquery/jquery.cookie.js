// JavaScript Document

/*
** Object cookie
*/

jQuery.cookie = function(name, value, options) {
	if (arguments.length > 1) {
		if (typeof options != 'object')
			options = {};

		if (value === null || value === undefined)
			options.expires = -1;

		else
			value = /Object/.test(Object.prototype.toString.call(value))? JSON.stringify(value) : String(value);

		if (typeof options.expires == 'number') {
			days = options.expires;
			options.expires = new Date();
			options.expires.setDate(options.expires.getDate() + days);

		} else
			options.expires = null;

		return (document.cookie = encodeURIComponent(name) +'='+ encodeURIComponent(value) +
			(options.expires? '; expires='+ options.expires.toUTCString() : '') +
			(options.path? '; path='+ options.path : '') +
			(options.domain? '; domain='+ options.domain : '') +
			(options.secure? '; secure' : ''));
	}

	var cookies = document.cookie.split('; ');
	for (var i = 0, cookie, num_cookies = cookies.length; i < num_cookies; i++) {
		cookie = cookies[i].split('=');
		cookie = {'name': decodeURIComponent(cookie[0]), 'value': decodeURIComponent(cookie[1])};

		if (cookie.name == name) {
			return cookie.value[0] == '{'? JSON.parse(cookie.value) : (cookie.value || '');
		}
	}

	return undefined;
};
