define([
    'jquery',
], function ($) {
    return function (widget) {
        $.widget('mage.breadcrumbs', widget, {
            options: {
                menuContainer: '[data-action="navigation"] ul.nav',
                parentMenuSelector: 'ul',
                parentMenuItemSelector: 'li',
                categoryItemSelector: 'li'
            },

            _resolveCategoryMenuItem: function () {
                var item = this._super();

                return item && item.length ? item.first() : null;
            },

            _getParentMenuItem: function (menuItem) {
                if (!menuItem) {
                    return null;
                }

                var menu = $(this.options.menuContainer);
                var parentItem = menuItem
                    .closest(this.options.parentMenuSelector, menu)
                    .closest(this.options.parentMenuItemSelector, menu)
                    .children('a');

                return parentItem.length ? parentItem : null;
            }
        });

        return $.mage.breadcrumbs;
    };
});
