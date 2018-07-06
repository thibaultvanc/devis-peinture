// JavaScript Document

/*
** Number
*/

Number.prototype.format = function(c, d, t) {
	var n = this;
	c = isNaN(c = Math.abs(c)) ? 2 : c;
	d = d == undefined? '.' : d;
	t = t == undefined? ' ' : t;
	s = n < 0? '-' : '';
	i = parseInt(n = Math.abs(+n || 0).toFixed(c)) + '';
	j = (j = i.length) > 3 ? j % 3 : 0;
	return s + (j? i.substr(0, j) + t : '') + i.substr(j).replace(/(\d{3})(?=\d)/g, '$1' + t) + (c? d + Math.abs(n - i).toFixed(c).slice(2) : '');
}



/*
** String
*/

String.prototype.lpad = function(pad, length) {
	var str = this;
	while (str.length < length) str = pad + str;
	return str;
}


String.prototype.ucfirst = function() {
	return this.charAt(0).toUpperCase() + this.slice(1);
}


String.prototype.trim = function() {
	return this.replace(/^[\s\t]+|[\s\t]+$/g, '');
}


String.prototype.ltrim = function() {
	return this.replace(/^\s+/,'');
}


String.prototype.rtrim = function() {
	return this.replace(/\s+$/,'');
}


String.prototype.fulltrim = function() {
	return this.replace(/(?:(?:^|\n)\s+|\s+(?:$|\n))/g,'').replace(/\s+/g,' ');
}



/*
** Array
*/

Array.prototype.remove = function(f, t) {
	var r = this.slice((t || f) + 1 || this.length);
	this.length = f < 0 ? this.length + f : f;
	return this.push.apply(this, r);
}



/*
** Date
*/

Date.prototype.format = function(format) {
	var days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
	var months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

	var string = '';
	var char;

	for (var i = 0; i < format.length; i++) {
		char = format.charAt(i);

		switch(char) {
			case 'd':
				string += this.getDate().toString().lpad('0', 2); break;
			case 'D':
				string += (this.toLocaleDateString().split(' ').length > 1? this.toLocaleDateString() : days[this.getDay()]).substr(0, 3).ucfirst(); break;
			case 'j':
				string += this.getDate().toString(); break;
			case 'l':
				string += (this.toLocaleDateString().split(' ').length > 1? this.toLocaleDateString().split(' ')[0] : days[this.getDay()]).replace(',', '').ucfirst(); break;
			case 'N':
				string += (this.getDay() + 1).toString(); break;
			case 'w':
				string += this.getDay().toString(); break;
			case 'F':
				string += (this.toLocaleDateString().split(' ').length > 1? this.toLocaleDateString().split(' ')[3] : months[this.getMonth()]).ucfirst(); break;
			case 'm':
				string += (this.getMonth() + 1).toString().lpad('0', 2); break;
			case 'M':
				string += (this.toLocaleDateString().split(' ').length > 1? this.toLocaleDateString().split(' ')[3] : months[this.getMonth()]).substr(0, 3).ucfirst(); break;
			case 'n':
				string += this.getDay().toString(); break;
			case 'Y':
				string += this.getFullYear().toString(); break;
			case 'y':
				string += this.getFullYear().substr(2, 2); break;
			case 'a':
				string += this.getHours() < 12? 'am' : 'pm'; break;
			case 'A':
				string += this.getHours() < 12? 'AM' : 'PM'; break;
			case 'g':
				string += this.getHours() < 12? this.getHours().toString() : (this.getHours() - 12).toString(); break;
			case 'G':
				string += this.getHours(); break;
			case 'h':
				string += (this.getHours() < 12? this.getHours() : (this.getHours() - 12)).lpad('0', 2); break;
			case 'H':
				string += this.getHours().toString().lpad('0', 2); break;
			case 'i':
				string += this.getMinutes().toString().lpad('0', 2); break;
			case 's':
				string += this.getSeconds().toString().lpad('0', 2); break;
			case '\\':
				i++; string += format.charAt(i); break;
			case ',':
				string += ','; break;
			default:
				string += char; break;
		}
	}

	return string;
}
