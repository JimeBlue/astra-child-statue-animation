/**
 * iOS Safari only applies :active (the pressed state) on touch when the
 * page has a touch listener. This empty, passive listener switches it on,
 * so buttons show their pressed state on iPhone and iPad.
 */
document.addEventListener( 'touchstart', function () {}, { passive: true } );
