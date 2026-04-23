define(['jquery'], function($) {

    var tabs = root = {
        /* Customised tabs component, with ability to open multiple tabs simultaneously */
        init: function (config, node) {
            var initalTabName = config.initialTab.substr(1, config.initialTab.length);
            this.$el = $(node);

            this.$('[data-role="content"]').hide();
            this.$(config.initialTab).show();
            this.$('#tab-label-' + initalTabName).addClass('active');

            this.bindActions();
        },

        bindActions: function () {
            this.$('a[data-toggle="switch"]').on('click', function (event) {
                var $this = $(this);
                var hash = $this.prop('hash');
                var $content = root.$(hash);

                event.preventDefault();

                /* Essentially a toggle, with an 'active' class */
                if ($content.is(':visible')) {
                    $content.hide();
                    $this.parent().removeClass('active');
                } else {
                    $content.show();
                    $this.parent().addClass('active');
                }
            });
        },

        $: function (query) {
            /* Helper method: jQuery with context, and with selectors escaped */
            return $(this.escapeDots(query), this.$el);
        },

        escapeDots: function (input) {
            return input.replace(/\./g, '\\.');
        }
    };

    return function (config, node) {
        tabs.init(config, node);
    };

});
