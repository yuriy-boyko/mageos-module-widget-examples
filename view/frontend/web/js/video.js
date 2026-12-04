/**
 * Video widget of MageOS_WidgetExamples: replaces the poster with the YouTube or Vimeo player when the visitor
 * presses play. Until then the page makes no request to the provider. Without this script the poster is a link to
 * the video. Plain JavaScript, no dependencies.
 */
(function () {
    'use strict';

    document.addEventListener('click', function (event) {
        var trigger = event.target.closest ? event.target.closest('[data-mwe-video-play]') : null,
            root = trigger ? trigger.closest('[data-mwe-video]') : null,
            url = root ? root.getAttribute('data-embed-url') : '',
            iframe;

        if (!url || event.ctrlKey || event.metaKey || event.shiftKey) {
            return;
        }
        event.preventDefault();
        iframe = document.createElement('iframe');
        iframe.className = 'mwe-video__media';
        iframe.src = url;
        iframe.title = root.getAttribute('data-title') || '';
        iframe.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
        iframe.allowFullscreen = true;
        iframe.referrerPolicy = 'strict-origin-when-cross-origin';
        trigger.replaceWith(iframe);
        iframe.focus();
    });
}());
