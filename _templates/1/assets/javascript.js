// default front theme of ultimate Z ("rabbit")
$(document).ready(function() {
    var menu = $("#zRB-menu");
    var pill = $(".zRB-pill");

    // the menu becomes a bar with the site mark once the capsule scrolls under it,
    // and the background moves at half speed
    function onScroll() {
        var scroll = $(window).scrollTop();
        var limit = pill.length ? pill.offset().top + pill.outerHeight() / 2 - menu.outerHeight() : 100;
        menu.toggleClass("zRB-down", scroll >= limit);
        $("body.zRB").css("background-position", "50% -" + (scroll / 2) + "px");
    }
    $(window).on("scroll resize", onScroll);
    onScroll();

    // mobile menu
    $(".zRB-burger").on("click", function() {
        menu.toggleClass("zRB-open");
    });

    // content blocks slide in when they reach the screen
    var blocks = $(".zRB-content").children();
    if ("IntersectionObserver" in window) {
        var observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    $(entry.target).addClass("zRB-in");
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });
        blocks.each(function() { observer.observe(this); });
    } else {
        blocks.addClass("zRB-in");
    }
});
