const $ = require('jquery');

$( document ).ready(function() {

    const btnFacebook = document.querySelector('.btn-facebook');
    const btnTwitter = document.querySelector('.btn-twitter');
    const btnReddit = document.querySelector('.btn-reddit');

    var popupCenter = function(url, title, width, height){
        var popupWidth = width || 640;
        var popupHeight = height || 320;
        var windowLeft = window.screenLeft || window.screenX;
        var windowTop = window.screenTop || window.screenY;
        var windowWidth = window.innerWidth || document.documentElement.clientWidth;
        var windowHeight = window.innerHeight || document.documentElement.clientHeight;
        var popupLeft = windowLeft + windowWidth / 2 - popupWidth / 2 ;
        var popupTop = windowTop + windowHeight / 2 - popupHeight / 2;
        var popup = window.open(url, title, 'scrollbars=yes, width=' + popupWidth + ', height=' + popupHeight + ', top=' + popupTop + ', left=' + popupLeft);
        popup.focus();
        return true;
    };

    if(btnFacebook != null) {
        btnFacebook.addEventListener('click', function (e) {
            e.preventDefault();
            var url = this.getAttribute('data-url');
            var shareUrl = "https://www.facebook.com/sharer/sharer.php?u=" + encodeURIComponent(url);
            popupCenter(shareUrl, "Partager sur Facebook");
        });
    }

    if(btnTwitter != null) {
        btnTwitter.addEventListener('click', function (e) {
            e.preventDefault();
            var url = this.getAttribute('data-url');
            var shareUrl = "https://twitter.com/intent/tweet?text=" + encodeURIComponent(document.title) +
                "&url=" + encodeURIComponent(url);
            popupCenter(shareUrl, "Partager sur Twitter");
        });
    }

    if(btnReddit != null) {
        btnReddit.addEventListener('click', function (e) {
            e.preventDefault();
            var url = this.getAttribute('data-url');
            var shareUrl = "https://www.reddit.com/r/test/submit?title=" + encodeURIComponent(document.title) +
                "&url=" + encodeURIComponent(url);
            popupCenter(shareUrl, "Partager sur Reddit");
        });
    }

});