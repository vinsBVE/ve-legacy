$(document).ready(function() {

    var tabSingleAutocomplete = eval(arrListSingleAutocomplete);

    function formatResult(row) {
        return row[0].replace(/(<.+?>)/gi, '');
    }

   $("#"+idDivSingleAutocomplete).autocomplete(tabSingleAutocomplete, {
        minChars: 0,
        width: 200,
        matchContains: "word",
        autoFill: false,
        formatItem: function(row, i, max) {
                return row.name;
        },
        formatMatch: function(row, i, max) {
            return row.name+"<input type=\"hidden\" name=\""+inputHiddenNameSingleAutocomplete+"\" value=\""+row.id+"\" />";
        },
        formatResult: function(row) {
                return row.name;
        }
    });

    function log(event, data, formatted) {
        if(data['id'] ){
            $("#result"+idDivSingleAutocomplete).html(formatted);
        }

        return data['id'];
    }
    $(":text, textarea").result(log).next().click(function() {
        $(this).prev().search();
    });
    $("#result"+idDivSingleAutocomplete).hide();
});