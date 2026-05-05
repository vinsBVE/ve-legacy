function urlRedirectJquery (url,wait){ 
    setTimeout(function() {
      window.location.href = url;
    }, wait);
}