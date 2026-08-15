$(document).on('slideStop', '#sl2', function(e) {

    let min = e.value[0];
    let max = e.value[1];
    let url = $(this).data('search-url');

    console.log('MIN:', min);
    console.log('MAX:', max);

    $.ajax({
        type: 'GET',
        url: url,
        data: {
            min: min,
            max: max
        },
        success: function(data) {
            console.log('AJAX thành công');
            $('.features_items').html(data);
        },
        error: function(xhr) {
            console.log('Lỗi:', xhr.responseText);
        }
    });

});