define(['jquery'], function($) {

    /*  Bind to quantity + and - buttons, and set value on input and span */
    return function (config, node) {
        var qty = config.initialQty;

        /* Cache DOM lookups */
        var $inc = $(node).find(config.increment);
        var $dec = $(node).find(config.decrement);
        var $input = $(node).find(config.input);
        var $text = $(node).find(config.text || ''); // (Optional)

        var increment = function () {
            qty++;
            $text.html(qty);
            $input.val(qty);
        }

        var decrement = function () {
            if (qty > 1) {
                qty--;
                $text.html(qty);
                $input.val(qty);
            }
        }

        $inc.on('click', increment);
        $dec.on('click', decrement);
    }

});
