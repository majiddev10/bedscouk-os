define(['jquery', "jquery/ui", 'domReady!', 'matchMedia'], function($) {
    $.widget("cox.addtocartsticky", {
        _create: function () {
            mediaCheck({
                media: '(max-width: 767px)',
                // default options
                options: {
                    productInfo: ".product-add-form"
                },
                
                entry: function () {
                    var self = this;

                    var screenHeight = jQuery(window).height()

                    $(self.options.productInfo).addClass("sticky");
                    $('body').addClass("basket-btn-sticky");
                    if($('button#product-addtocart-button').is('.action.tocart')) {
                        $(window).scroll(function () {
                            var infoHeight = $(self.options.productInfo).position();
                            var x = $(this).scrollTop() > ((infoHeight.top + 150) - screenHeight);
                            var y = $(this).scrollTop() > (infoHeight.top + 150);
                                if(x) {
                                    $(self.options.productInfo).removeClass("sticky");
                                    $('body').removeClass("basket-btn-sticky");
                                    $('body').addClass("basket-sticky-none");
                                } else {
                                    $(self.options.productInfo).addClass("sticky");
                                    $('body').addClass("basket-btn-sticky");
                                    $('body').removeClass("basket-sticky-none");
                                }

                                if(y) {
                                    $(self.options.productInfo).addClass("sticky");
                                    $('body').addClass("basket-btn-sticky");
                                    $('body').removeClass("basket-sticky-none");
                                }
                        });
                    }
                }
            });
        }
    });

    return $.cox.addtocartsticky;
}); 