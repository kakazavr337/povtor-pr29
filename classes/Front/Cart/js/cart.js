var Cart = function(){}

Cart.prototype.add = function(id){

	var fd = new FormData;
	fd.append('id', id);

	var data = {
		dst: '/cart/add-to-cart',
		callback: function(req){
			console.log(req.responseText);
		},
		fallback: function(req){ sf.alert('Проверьте подключение.', 'err'); }
	};

	sf.ajax(data).send(fd);

}

Cart.prototype.rm = function(id){

}

Cart.prototype.setCount = function(id, count){

}

sf.ready(function(){
	cart = new Cart;
});
