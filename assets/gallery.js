jQuery(function ($) {
    var frame;

    $('#cv-gallery-select').on('click', function () {
        if (!frame) {
            frame = wp.media({ title: 'Secondary Images', library: { type: 'image' }, multiple: 'add' });

            // Pre-select the images already saved.
            frame.on('open', function () {
                var selection = frame.state().get('selection');
                $('#cv-gallery-ids').val().split(',').filter(Boolean).forEach(function (id) {
                    var image = wp.media.attachment(id);
                    image.fetch();
                    selection.add(image);
                });
            });

            frame.on('select', function () {
                var images = frame.state().get('selection').toJSON();
                $('#cv-gallery-ids').val(images.map(function (i) { return i.id; }).join(','));
                $('#cv-gallery-preview').empty().append(images.map(function (i) {
                    var src = i.sizes && i.sizes.thumbnail ? i.sizes.thumbnail.url : i.url;
                    return $('<img>', { src: src, width: 60, height: 60 });
                }));
            });
        }
        frame.open();
    });

    $('#cv-gallery-clear').on('click', function () {
        $('#cv-gallery-ids').val('');
        $('#cv-gallery-preview').empty();
    });
});

jQuery(function ($) {
    $('#cv-color-add').on('click', function () {
        var row = $('#cv-color-template').html().replace(/__i__/g, Date.now());
        $('#cv-color-list').append(row);
    });

    $('#cv-color-list').on('click', '.cv-color-remove', function () {
        $(this).closest('.cv-color-row').remove();
    });
});
