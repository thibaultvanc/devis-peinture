// JavaScript Document

/*
** Object browser
*/

jQuery.browser = {
	init: function() {
		this.agent = navigator.userAgent;

		if (opera = window.opera && window.opera.buildNumber) this.engine = 'opera';
		else if (/WebKit/.test(this.agent)) this.engine = 'webkit';
		else if ((/MSIE/gi).test(this.agent) && (/Explorer/gi).test(navigator.appName) && (/MSIE (\w+)\./.exec(this.agent)[1])) this.engine = 'ie';
		else if ((/Gecko/).test(this.agent)) this.engine = 'gecko';
		else if (this.agent.indexOf('Mac') != -1) this.engine = 'mac';
		else if (/(iPad|iPhone)/.test(userAgent)) this.engine = 'idevice';
		else this.engine = 'unknown';
	},


	redirect: function(url, target, set_referer) {
		if (target !== undefined && target !== null) {
			window.open(url, target);

		} else {
			if (set_referer === true)
				$.cookie('referer', window.location.hash, { 'path': url });

			else
				$.cookie('referer', null, { 'path': url });

			window.location.href = url;

			if (url.indexOf('#') != -1) {
				na_url = url.substr(0, url.indexOf('#'));
				na_href = window.location.href.indexOf('#') != -1? window.location.href.substr(0, window.location.href.indexOf('#')) : window.location.href;
				na_href = na_href.substr(na_href.length - na_url.length);
				if (na_href == na_url) window.location.reload(false);
			}
		}
	},


	supports: function(property) {
		var check = $('<div></div>').css(property);

		return check !== undefined;
	}
}
