function updateCalc(el) {
	var url = document.location.origin+'/'+el.getAttribute('action');
	var getParam = '?';
	
	for(var i = 0; i < el.elements.length; i++) {
		if(el.elements[i].getAttribute('type') == 'radio' && el.elements[i].checked)
			getParam += el.elements[i].name+'='+el.elements[i].value+'&';
		else if(el.elements[i].getAttribute('type') != 'radio')
			getParam += el.elements[i].name+'='+el.elements[i].value+'&';
	}

	url += getParam;

	var data = {
		dst: url,
		method: 'GET',
		callback: function(req) {
			el.innerHTML  = req.responseText;
			var req_price = document.getElementById('req_price');
			var price     = document.getElementById('price').innerHTML;
			req_price.innerHTML = price;
			//document.getElementById('replace_table').innerHTML = req.responseText
		},
	}

	sf.ajax(data).send();
}

function sendForm(el) {
	var form = new FormData(el);
	var calc = document.forms['calculator'];
	for(var i = 0; i < calc.elements.length; i++) {
		var temp  = calc.elements[i];
		if(temp.tagName == 'SELECT') {
			var name  = temp.getAttribute('name');
			var value = temp.options[temp.selectedIndex].getAttribute('value');
			form.append(name, value);
		}
		else if(temp.hasAttribute('type') && temp.getAttribute('type') == 'radio') {
			if(temp.checked) {
				var name  = temp.getAttribute('name');
				var value = temp.value;
				form.append(name, value);
			}
		}
		else{
			var name  = temp.getAttribute('name');
			var value = temp.getAttribute('value');
			form.append(name, value);
		}
	}

	var data = {
		dst: document.location.origin + el.getAttribute('action'),
		method: 'POST',
		callback: function(req) {
			window.location.reload();
		}
	};
	sf.ajax(data).send(form);
}

window.addEventListener('load',function(){
	try{
		var menu = sf('.blockMenu')[0];
			secondMenu = sf('#row')[0];
			main = sf('.main')[0];
			addClass = 'scrolled';
			header = sf('.block')[0].offsetHeight+sf('.header')[0].offsetHeight;
			offset = window.pageYOffset || document.documentElement.scrollTop;
			if(offset > header) {
				menu.classList.add(addClass);
				secondMenu.classList.add(addClass);
				main.style.marginTop = '80px';
			}
			else {
				menu.classList.remove(addClass);
				secondMenu.classList.remove(addClass);
				main.style.marginTop = '0px';
			}
	}
	catch(e){console.log(e);}
},true);

window.onscroll = function() {
	var menu = sf('.blockMenu')[0];
		secondMenu = sf('#row')[0];
		main = sf('.main')[0];
		addClass = 'scrolled';
		header = sf('.block')[0].offsetHeight+sf('.header')[0].offsetHeight;
	var offset = window.pageYOffset || document.documentElement.scrollTop;
	if(offset > header) {
		menu.classList.add(addClass);
		secondMenu.classList.add(addClass);
		main.style.marginTop = '80px';
	}
	else {
		menu.classList.remove(addClass);
		secondMenu.classList.remove(addClass);
		main.style.marginTop = '0px';
	}
}
