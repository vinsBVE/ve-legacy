$(document).ready(function() {

    var tabAutocomplete = eval(arrListAutocomplete);

    function formatResult(row) {
        return row[0].replace(/(<.+?>)/gi, '');
    }

    function buttonClickHandler() {
        if ($(this).attr('rel') == "remove" + idDivAutocomplete) {
            var tmpclass = $(this).attr('class');
            tmpclass = tmpclass.substr(23);
            $("li." + tmpclass).remove();
            $("a." + tmpclass).remove();
        }
    }

    $("#" + idDivAutocomplete).autocomplete(tabAutocomplete, {
        minChars: 0,
        width: 310,
        matchContains: "word",
        autoFill: false,
        formatItem: function(row, i, max) {
            return row.name;
        },
        formatMatch: function(row, i, max) {
            return row.name + "<input type=\"hidden\" name=\"" + inputHiddenNameAutocomplete + "[]\" value=\"" + row.id + "\" />";
        },
        formatResult: function(row) {
            return row.name;
        }

    });

    function log(event, data, formatted) {
        if (data['id'] && $("." + idDivAutocomplete + data['id']).length == 0) {
            $("<li  class=\"" + idDivAutocomplete + data['id'] + "\">").html(!data ? "No match!" : formatted).appendTo("#result" + idDivAutocomplete);
            $("<a class=\"removeAutocompleteLink " + idDivAutocomplete + data['id'] + "\" rel=\"remove" + idDivAutocomplete + "\"><img src='/media/images/jquery.autocomplete/cancel.png' alt='supprimer' /></a>").appendTo("#result" + idDivAutocomplete);
        }
        $(".removeAutocompleteLink").click(buttonClickHandler);

        $("#" + idDivAutocomplete).val("");
        return data['id'];
    }
    $(".removeAutocompleteLink").click(buttonClickHandler);

    $(":text, textarea").result(log).next().click(function() {
        $(this).prev().search();
    });

});
