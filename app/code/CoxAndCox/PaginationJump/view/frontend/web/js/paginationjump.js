require(['jquery', 'jquery/ui'], function($) {
    $(document).ready(function () {
        var uri = window.location.search;
        if (uri.indexOf("?p=") != -1) {
            document.getElementById("toolbar-amount").scrollIntoView();
        }
    });
});
