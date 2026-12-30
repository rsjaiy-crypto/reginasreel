/* The photo buttons in The Reel > Settings and on categories. */
jQuery(function ($) {
	$(document).on('click', '.rr-pick', function () {
		var box = $(this).closest('.rr-photo');
		var frame = wp.media({ title: 'Choose a photo', library: { type: 'image' }, multiple: false, button: { text: 'Use this photo' } });
		frame.on('select', function () {
			var p = frame.state().get('selection').first().toJSON();
			box.find('input').val(p.id);
			box.find('img').attr('src', (p.sizes && p.sizes.medium ? p.sizes.medium : p).url).show();
		});
		frame.open();
	});
	$(document).on('click', '.rr-clear', function () {
		var box = $(this).closest('.rr-photo');
		box.find('input').val('');
		box.find('img').hide();
	});
});
