

$(document).ready(function ()
{
    ajaxCart.overrideButtonsInThePage();

    $(document).on('click', '.block_cart_collapse', function (e)
    {
        e.preventDefault();
        ajaxCart.collapse();
    });

    $(document).on('click', '.block_cart_expand', function (e)
    {
        e.preventDefault();
        ajaxCart.expand();
    });

    var current_timestamp = parseInt(new Date().getTime() / 1000);
    if (typeof $('.ajax_cart_quantity').html() == 'undefined' || (typeof generated_date != 'undefined' && generated_date != null && (parseInt(generated_date) + 30) < current_timestamp))
    {
        ajaxCart.refresh();
    }

    var cart_block_hover = new HoverWatcher('#header .cart-block');
    var shopping_cart = new HoverWatcher('#header .shopping_cart');
    var is_touch_enabled = false;

    if ('ontouchstart' in document.documentElement)
    {
        is_touch_enabled = true;
    }

    $(document).on('click', '.delete_voucher', function (e)
    {
        e.preventDefault();
        $.ajax({
            type: 'POST',
            headers: {
                "cache-control": "no-cache"
            },
            async: true,
            cache: false,
            url: $(this).attr('href') + '?rand=' + new Date().getTime()
        });
        $(this).parent().parent().remove();
        ajaxCart.refresh();
        if ($('body').attr('id') == 'order' || $('body').attr('id') == 'order-opc')
        {
            if (typeof(updateAddressSelection) != 'undefined')
            {
                updateAddressSelection();
            }
            else
            {
                location.reload();
            }
        }
    });

    $(document).on('click', '#cart_navigation input', function (e)
    {
        $(this).prop('disabled', 'disabled').addClass('disabled');
        $(this).closest("form").get(0).submit();
    });

    $(document).on('click', '#layer_cart .cross, #layer_cart .continue, .layer_cart_overlay', function (e)
    {
        e.preventDefault();
        $('.layer_cart_overlay').hide();
        $('#layer_cart').fadeOut('fast');
    });

    $('#columns #layer_cart, #columns .layer_cart_overlay').detach().prependTo('#columns');



    //显示容器
    if (is('devicescreen') || is('sdevicescreen'))
    {
    }
    else
    {
        $('.right-sidebar-con').show();
    }
});
