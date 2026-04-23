define(['jquery', 'jquery/ui'], function($) {
    var _name = 'mobileNavigation';

    $.widget('cox.' + _name, {
        options: {
            toggle: '.nav-toggle',
            classes: {
                active: 'is-open',
                openBody: 'nav-before-open nav-open',
                open: 'is-open'
            },
            selectors: {
                nav: '.nav',
                item: 'li',
                expand: '.nav__expand'
            }
        },

        /**
         *  @private
         */
        _create: function() {
            this.toggle = $(this.options.toggle);
            this.$nav = $(this.options.selectors.nav, this.element);
            this.$items = $(this.options.selectors.item, this.element);

            this.activeClass = this.options.classes.active;
            this.openClass = this.options.classes.open;
            this.openBodyClass = this.options.classes.openBody;
            $(".nav__level1-wrap").prepend($("<button class='nav__expand' type='button'>Menu</button>"));
            this._bind();
            this._trigger('ready');
        },

        /**
         *  @private
         */
        _bind: function() {
            this.element.on(
                'click.' + _name,
                this.options.selectors.expand,
                this._handleClick.bind(this)
            );
            this.toggle.on(
                'click.toggle' + _name,
                this._handleToggleClick.bind(this)
            );
            $(document).on('search:open', this.closeCanvas.bind(this));
            $(document).on('minicart:open', this.closeCanvas.bind(this));
        },

        /**
         *  @private
         *  @param {Event}
         */
        _handleToggleClick: function(event) {
            var active = this._isActive();

            active ? this.closeCanvas() : this.openCanvas();
        },

        /**
         *  @private
         *  @returns {Boolean}
         */
        _isActive: function() {
            return $('html').hasClass(this.openBodyClass);
        },

        /**
         *  @private
         *  @param {Event} event
         */
        _handleClick: function(event) {
            event.preventDefault();

            var $link = $(event.target);
            var $parent = $link.closest(this.options.selectors.item);

            $parent.toggleClass(this.options.classes.active);
            $parent.siblings().toggleClass('not-open');
            $('.nav-bottom').toggle();
        },

        /**
         *  @private
         */
        _destroy: function() {
            this.element.off('click.' + _name);
            this.toggle.off('click.toggle' + _name);
            $(document).off('search:open');
            $(document).off('minicart:open');

            $('html').removeClass(this.openBodyClass);
            this.toggle.removeClass(this.activeClass);
        },

        /**
         * Open the canvas
         *  @public
         */
        openCanvas: function() {
            $('html').addClass(this.openBodyClass);

            this._trigger('afterOpenCanvas');
        },

        /**
         * Close the canvas
         *  @public
         */
        closeCanvas: function() {
            $('html').removeClass(this.openBodyClass);

            this._trigger('afterCloseCanvas');
        },
    });

    return $.cox[_name];
});
