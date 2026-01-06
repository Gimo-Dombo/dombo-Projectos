$(document).ready(function() {
    // Estilos e animações com jQuery
    $('body').css({
        'font-family': 'Arial, sans-serif',
        'margin': '0',
        'padding': '0',
        'box-sizing': 'border-box'
    });

    $('header').css({
        'display': 'flex',
        'justify-content': 'space-between',
        'align-items': 'center',
        'padding': '20px',
        'background-color': '#f8f8f8'
    });

    $('#search').css({
        'padding': '10px',
        'font-size': '16px'
    });

    $('#cart').css({
        'font-size': '16px',
        'cursor': 'pointer'
    });

    $('#product-gallery').css({
        'display': 'flex',
        'flex-wrap': 'wrap',
        'gap': '20px',
        'padding': '20px'
    });

    $('.product-card').css({
        'border': '1px solid #ddd',
        'padding': '20px',
        'width': '200px',
        'text-align': 'center',
        'transition': 'all 0.3s ease'
    });

    $('.product-card img').css({
        'max-width': '100%',
        'height': 'auto'
    });

    $('.product-card').hover(function() {
        $(this).css({
            'border-color': '#333',
            'opacity': '0.9'
        });
    }, function() {
        $(this).css({
            'border-color': '#ddd',
            'opacity': '1'
        });
    });

    $('button').css({
        'padding': '10px 20px',
        'background-color': '#28a745',
        'color': 'white',
        'border': 'none',
        'cursor': 'pointer'
    });

    $('button').hover(function() {
        $(this).css('background-color', '#218838');
    }, function() {
        $(this).css('background-color', '#28a745');
    });

    $('#confirmation').css({
        'position': 'fixed',
        'bottom': '20px',
        'left': '50%',
        'transform': 'translateX(-50%)',
        'background-color': '#28a745',
        'color': 'white',
        'padding': '10px 20px',
        'display': 'none'
    });

    $('.modal').css({
        'display': 'none',
        'position': 'fixed',
        'z-index': '1',
        'left': '0',
        'top': '0',
        'width': '100%',
        'height': '100%',
        'overflow': 'auto',
        'background-color': 'rgb(0,0,0)',
        'background-color': 'rgba(0,0,0,0.4)'
    });

    $('.modal-content').css({
        'background-color': '#fefefe',
        'margin': '15% auto',
        'padding': '20px',
        'border': '1px solid #888',
        'width': '80%'
    });

    $('.close').css({
        'color': '#aaa',
        'float': 'right',
        'font-size': '28px',
        'font-weight': 'bold'
    });

    $('.close').hover(function() {
        $(this).css('color', 'black');
    }, function() {
        $(this).css('color', '#aaa');
    });

    // Tornando o sistema responsivo
    $(window).resize(function() {
        if ($(window).width() < 768) {
            $('header').css({
                'flex-direction': 'column',
                'align-items': 'flex-start'
            });
            $('#product-gallery').css({
                'flex-direction': 'column',
                'align-items': 'center'
            });
            $('.product-card').css({
                'width': '100%'
            });
        } else {
            $('header').css({
                'flex-direction': 'row',
                'align-items': 'center'
            });
            $('#product-gallery').css({
                'flex-direction': 'row',
                'align-items': 'flex-start'
            });
            $('.product-card').css({
                'width': '200px'
            });
        }
    }).resize();
});
