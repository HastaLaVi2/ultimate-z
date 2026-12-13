
<script>
$(document).on('click.zSidebar', '.button-sidebar', function() { $('#zSidebar').addClass('is-open'); });
$(document).on('click.zSidebar', '.button-sidebar-in', function() { $('#zSidebar').removeClass('is-open'); });
// Esc closes the popup in front: a <dialog> closes itself; a .zModal is open while the address ends
// with its #id, so the address loses it (the page does not scroll); then the menu on small screens
$(document).off('keydown.zEscape').on('keydown.zEscape', function(e) {
    if (e.key !== 'Escape' || e.defaultPrevented || document.querySelector('dialog[open]')) { return; }
    var modal = document.querySelector('.zModal:target');
    if (modal) {
        e.preventDefault();
        var scroll = document.documentElement.scrollTop;
        // a hash change updates :target (replaceState alone would not); then drop the empty "#"
        window.location.replace('#');
        history.replaceState(history.state, '', location.pathname + location.search);
        window.scrollTo({ top: scroll, left: 0, behavior: 'instant' });
        return;
    }
    if ($('#zSidebar').hasClass('is-open')) { $('#zSidebar').removeClass('is-open'); }
});
</script>
