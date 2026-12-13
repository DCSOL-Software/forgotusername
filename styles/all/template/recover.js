(function () {
	'use strict';
	var source = document.getElementById('dcsol-fu-link');
	var login = document.getElementById('login');
	if (!source || !login) { return; }
	var password = login.querySelector('input[type="password"]');
	var field = password && password.closest('dl');
	if (!field) { return; }
	var links = field.querySelectorAll('dd a');
	var anchor = null;
	for (var i = 0; i < links.length; i++) {
		if (links[i].href.indexOf('reset_password') !== -1 || links[i].href.indexOf('mode=sendpassword') !== -1) {
			anchor = links[i].closest('dd');
			break;
		}
	}
	var dd = document.createElement('dd');
	dd.appendChild(source.querySelector('a'));
	if (anchor) { anchor.after(dd); } else { field.appendChild(dd); }
	source.remove();
}());
