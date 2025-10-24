'use strict';

var CloneChild = function(container, _class){

	this._clones = [];
	this._container = container ? container : document.body;
	this._class = _class ? _class : 'template';
	this._template = sf('.' + this._class, this._container)[0];

}

CloneChild.prototype.addClone = function(){

	try{
		var clone = sf.cloneNode(this._template);
		sf(clone).rmAttr('class', this._class);
		sf.addNode(clone, this._container);
		this._clones.push(clone);
	}
	catch(e){ console.log(e); }

}

CloneChild.prototype.subClone = function(){

	try{
		var clone = this._clones.pop();
		if(clone) sf.rmNode(clone);
	}
	catch(e){ console.log(e); };

}
