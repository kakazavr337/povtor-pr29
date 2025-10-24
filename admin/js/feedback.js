var Feedback = function(){}

Feedback.prototype.deleteQuestion = function(id){

	var fd = new FormData();
	fd.append('_method', 'DELETE');

	var data = {
		url: 'feedback/question-' + id,
		data: fd,
		target: sf('.layout-wrapper')[0],
	};

	layout.send(data);

}

Feedback.prototype.deleteAnswer = function(id){

	var fd = new FormData();
	fd.append('_method', 'DELETE');

	var data = {
		url: 'feedback/answer-' + id,
		data: fd,
		target: sf('.layout-wrapper')[0],
	};

	layout.send(data);
}

Feedback.prototype.show = function (id){
	
	var fd = new FormData();
	fd.append('_method', 'PUT');

	var data = {
		url: 'feedback/question-' + id,
		data: fd,
		target: sf('.layout-wrapper')[0],
	};

	layout.send(data);

}

Feedback.prototype.showMessageAdmin = function (id){
	
	var fd = new FormData();
	fd.append('_method', 'PUT');

	var data = {
		url: 'feedback/answer-' + id,
		data: fd,
		target: sf('.layout-wrapper')[0],
	};

	layout.send(data);

}

Feedback.prototype.sendAnswer = function (id) {

	var form = document.forms['answer-for-' + id];
	var fd = new FormData(form);

	var data = {
		url: 'feedback/question-' + id,
		data: fd,
		method: 'POST',
		target: sf('.layout-wrapper')[0],
	};

	layout.send(data);

}

sf.ready(function(){
	feedback = new Feedback();
});
