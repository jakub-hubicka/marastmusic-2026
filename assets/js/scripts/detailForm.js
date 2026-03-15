$('textarea').on('input', function () {
	this.style.height = 'auto';
	this.style.height = (this.scrollHeight) + 'px';
});

$('#detailFormSubmit').click(function(e) {
	e.preventDefault();
	var $button = $(this);

	if ($('#comments_form_text').data('copyText')) {
		finalText = $('#comments_form_text').data('copyText') + $('#comments_form_text').val();
	} else {
		finalText = $('#comments_form_text').val();
	}
	
	$('#comments_form_text').data('copyText', null);	
	$('#comments_form_text').attr('placeholder', 'Zpráva');

	if ($('#comments_form_name').val() != '' && $('#comments_form_text').val() != '') {
		$(this).addClass('c-detail-form__button--clicked');
		var headerTitle = $('.c-info-block__title').length ? $('.c-info-block__title').text() : $('.c-header-large__title').text();
		$.post($button.data('url'), {
			'comments_form[name]': $('#comments_form_name').val(),
			'comments_form[text]': finalText,
			'comments_form[contentobject_id]': $('#comments_form_contentobject_id').val(),
			'comments_form[url]': $('#comments_form_url').val(),
			'comments_form[title]': $('#comments_form_title').val(),
			'comments_form[type]': $('#comments_form_type').val(),
			'comments_form[_token]': $('#comments_form__token').val(),
			'headerTitle': headerTitle
		}, function() {
			$('.c-detail-form__input').val('');
			$('#comments').load('/comments-detail', {
				contentObjectId: $('#comments_form_contentobject_id').val(),
				type: $('#comments_form_type').val()
			});
		});
	}
});

$('.c-detail-form__input').focus(function(){
	$('#detailFormSubmit').removeClass('c-detail-form__button--clicked');
});