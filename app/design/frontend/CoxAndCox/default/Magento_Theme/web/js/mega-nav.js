define(['jquery', 'jquery/ui'], function($) {
    'use strict';

    var _name = 'meganav';

    $.widget('cox.' + _name, {
        options: {
            selectors: {
                item: '.js-nav-level0'
            },
            classes: {
                active: 'is-open',
                timer: 'timer-ok'
            },
            delay: 400
        },

        /**
         *  @private
         */
        _create: function() {
            this._bind();
            this._trigger('ready');

            this.$items = $(this.options.selectors.item, this.element);
        },

        /**
         *  @private
         */
        _bind: function() {
            $(document).on(
                'touchstart.item.' + _name,
                this._handleTouchStart.bind(this)
            );

            this.element.on(
                'click.item.' + _name,
                this.options.selectors.item,
                this._handleClick.bind(this)
            );

            this.element.on(
                'mouseenter.' + _name,
                this.options.selectors.item,
                this._handleMouseEnter.bind(this)
            );

            this.element.on(
                'mouseenter.' + _name,
                this._handleNavEnter.bind(this)
            );

            this.element.on(
                'mouseleave.' + _name,
                this._handleMouseLeave.bind(this)
            );
        },

        /**
         *  @private
         *  @param {Event} event
         */
        _handleTouchStart: function(event) {
            var target = event.target;
            var $target = $(target);

            var $match = this.$items.filter(function(_, el) {
                return $(el).has($target).length >= 1;
            });

            if ($match.hasClass(this.options.classes.active)) {
                this.touch = false;
            } else {
                this.touch = true;
            }

            this.$items.removeClass(this.options.classes.active);
            $match.addClass(this.options.classes.active);
        },

        /**
         *  @private
         *  @param {Event} event
         */
        _handleClick: function(event) {
            if (this.touch) {
                event.preventDefault();
            }
        },

        /**
         *  @private
         */
        _handleNavEnter: function() {
            this.timer = this._runTimer();
        },

        /**
         *  @private
         *  @param {Event}
         */
        _handleMouseEnter: function(event) {
            var target = $(event.currentTarget);

            this._hideItems();
            target.addClass(this.options.classes.active);
        },

        /**
         *  @private
         */
        _handleMouseLeave: function() {
            this.timer && window.clearTimeout(this.timer);
            this.element.removeClass(this.options.classes.timer);
        },

        /**
         *  @private
         */
        _hideItems: function() {
            this.$items.removeClass(this.options.classes.active);
        },

        /**
         *  @private
         *  @returns {Number} - Timeout identifier
         */
        _runTimer: function() {
            return window.setTimeout(
                function() {
                    this.element.addClass(this.options.classes.timer);
                }.bind(this),
                this.options.delay
            );
        },

        /**
         *  @public
         */
        destroy: function() {
            this.element.off('mouseenter.' + name);
            this.element.off('mouseleave.' + name);
            this.element.off('click.item.' + _name);

            $(document).off('touchstart.item.' + _name);

            this.element.removeClass(this.options.classes.timer);
            this.$items.removeClass(this.options.classes.active);
        },
    });

    return $.cox[_name];
});
