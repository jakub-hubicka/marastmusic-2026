$('.c-text *:not(img):not(iframe)').removeAttr("style");

$('iframe').filter(function() {
    return $(this).attr('src').includes('bandcamp.com');
}).each(function() {
    this.style.setProperty('width', '100%', 'important');
    this.style.setProperty('margin-left', '1.7%', 'important');
});

$('.c-text img').filter(function() {
    return $(this).width() === $(this).parent().width();
}).addClass('c-text__img--fullwidth');

$('.c-text font').removeAttr('color');

$('.c-tag-link').click(function() {
    var host = window.location.host,
        type = $(this).text();

        if (type === 'novinka') {
            type = 'novinky';
        }
        if (type === 'report') {
            type = 'reporty';
        }
        if (type === 'event') {
            type = 'akce';
        }
        if (type === 'rozhovor') {
            type = 'rozhovory';
        }
        if (type === 'článek') {
            window.location.href = "https://" + host + '/clanky';
        } else if (type === 'novinky') {
            window.location.href = "https://" + host + '/novinky';
        } else {
            window.location.href = "https://" + host + '/clanky?katerogie=' + type;
        }
});

$('.c-tag-link--v2').click(function() {
    var host = window.location.host,
        targetTag = $(this).text();
    
    //var encodedString = encodeURIComponent(targetTag);

    targetTag = targetTag.replace(/[^a-zA-Z0-9]/g, '+');

    window.location.href = "https://" + host + '/tagy/' + targetTag;
});
