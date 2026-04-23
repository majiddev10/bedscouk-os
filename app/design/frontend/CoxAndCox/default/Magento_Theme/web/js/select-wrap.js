define(['jquery'], function($) {
    // Add wrapper to <select>s for attaching custom arrows to
    $(document).ready(function () {
        $('select').wrap('<div class="select-wrap"/>');
    });
});
