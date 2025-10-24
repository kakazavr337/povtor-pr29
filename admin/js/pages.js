var Pages = function() {}

Pages.prototype.drag = function() {
	sf.drag(
		function(event) {
			var event = event ? event : window.event;
			event.preventDefault();

			var dt = event.dataTransfer;
			var self = sf(this);
			var cid = self.attr('data-id');
			var page = dt.getData('text');

			layout.send({
				url: document.location.href + '/update-cid/id-' + page + '/cid-' + cid,
				target: sf('.layout-wrapper')[0],
				method: 'GET',
				after: function() {

					pages.drag();

					CKEDITOR.replaceAll('ckeditor');
					sf('.filesMin').each(function(){
						FilesMin.bind(this, this.dataset);
					});

				}
			});
		},
		sf('[data-class="drag-item"]'),
		sf('[data-class="drag-drop-place"]'),
		'data-link'
	);
}

Pages.prototype.moveTo = function(href) {
	layout.send({
		url: href,
		target: sf('.layout-wrapper')[0],
		method: 'GET',
		after: function() {

			pages.drag();
			sf.changeURL(href);

			CKEDITOR.replaceAll('ckeditor');
			sf('.filesMin').each(function(){
				FilesMin.bind(this, this.dataset);
			});

		}
	});
}

Pages.prototype.post = function(form) {
	for(var id in CKEDITOR.instances)
		CKEDITOR.instances[id].updateElement();

	var fd = new FormData(form);

	layout.send({
		url: form.action,
		data: fd,
		target: sf('.layout-wrapper')[0],
		method: 'POST',
		after: function() {

			pages.drag();

			CKEDITOR.replaceAll('ckeditor');
			sf('.filesMin').each(function(){
				FilesMin.bind(this, this.dataset);
			});

		}
	});
}

sf.ready(function() {

	pages = new Pages;
	pages.drag();

});
