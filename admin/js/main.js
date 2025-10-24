function sel (id) {
	setTimeout(function() {
		var elem = document.querySelectorAll('label[for="' + id + '"] > input')[0];
		elem ? elem.focus() : '';
	}, 10);
}

function offLink (module, id) {
	var elem = document.getElementById(module + '-link-' + id);
	elem ? elem.checked = false : '';
}

function checkAll (module) {
	var elems = document.querySelectorAll('input[type="checkbox"].' + module + '-check');
	for (var i = 0; i < elems.length; i ++) { elems[i].checked = true; }
}

function uncheckAll (module) {
	var elems = document.querySelectorAll('input[type="checkbox"].' + module + '-check');
	for (var i = 0; i < elems.length; i ++) { elems[i].checked = false; }
}
