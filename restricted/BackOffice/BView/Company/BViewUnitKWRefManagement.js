function popupGoogleRank(s, w) {
	var args = $('#KWRefArray input[name^="IDForGoogleRank"]').serialize();
	var url = '/restricted/popupGoogleRank.php?s=' + s + '&w=' + w;
    $.ajax({type:"POST", data: args, url:url,
            success: function(data){
                var win = window.open(
                    "",
                    'POPUP_GOOGLE_RANK',
                    centered_param(800, 600) + ',toolbar=0,location=0,directories=0,status=0,menubar=0,scrollbars=1,resizable=1'
                );
                $(win.document.body).html(data);
            }
    });
}