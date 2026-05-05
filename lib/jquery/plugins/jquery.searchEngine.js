/**
 * Classe de gestion du moteur de recherche.
 *
 * Dépendance: - jquery (testé avec la version 1.7).
 */
var SEARCH_ENGINE =
{
    formSent : false,
    searchEngine  : function(){
        if($("#header-search-value").val() != $("#header-search-value").attr('alt')){
            $("#header-search-delete").css("visibility","visible");
        }
    },
    init : function(){

        var tValue = $("#header-search-value").val();
        $("#header-search-value").val('');
        $("#header-search-value").focus();
        $("#header-search-value").val(tValue);

        $("#header-search-value").click( function(){
            SEARCH_ENGINE.emptySearchInput( false);
        });
        $("#header-search-value").keydown( function(event){
            SEARCH_ENGINE.emptySearchInput( false);
        });


        $("#header-search-value").keyup( function(event){
            SEARCH_ENGINE.emptySearchInput( true);
            if(event.keyCode == 13){
                $("#header-search-launch-button").click();
            }
        });
        $("#header-search-launch-button").click( function(){
            if(SEARCH_ENGINE.isSearchInputInitialized() && SEARCH_ENGINE.formSent == false){
                var searchValue = $("input[name='searchValue']").val();
                if(searchValue.length > 0){
                    var searchLanguage = $("input[name='searchLanguage']").val();
                    var searchType = $("input[name='searchType']").val();
                    var searchLink = $("input[name='searchLink']").val();
                    var cleanedSearchValue = SEARCH_ENGINE.cleanWord(searchValue, searchLanguage, searchType);
                    if(cleanedSearchValue.length > 0){
                        if(searchType != 'usefulLinks'){
                            SEARCH_ENGINE.saveSearchIntoDataBase(searchValue, searchType, cleanedSearchValue)
                            var url = searchLink+cleanedSearchValue+'.html';
                        }
                        else{
                            var url = searchLink+cleanedSearchValue;
                        }
                        // Correction du ticket 2236 qui généré une redirection 301 avec les mots clé avec espace
                        // pour éviter ce problème en remplace les espace dans les recherches par des tirets
                        url = url.replace(/ /g,'-');

                        $("input[name='searchValue']").val( getLoadingText() );

                        if(SEARCH_ENGINE.cleanWord( getLoadingText(), searchLanguage, searchType ) != cleanedSearchValue){
                            SEARCH_ENGINE.formSent = true;
                            var urlChecked = SEARCH_ENGINE.checkUrl(url);
                            if(urlChecked.length > 0){
                                url = urlChecked;
                            }
                            SEARCH_ENGINE.loadUrl(url);
                        }else{
                            //S'il y a eu un bug sur la recherche (recherche du message de chargement)
                            //=> on efface le champ
                            $("#header-search-value").find("input[name='searchValue']").val( '' );
                        }
                    }
                    else{
                        $("#header-search-value").val($("#header-search-value").attr('alt'));
                        $("#header-search-delete").css("visibility","hidden");
                    }
                }
            }
        });

        $("#header-search-delete").click( function(event){
            $("input[name='searchValue']").val("");
            $("#header-search-value").val($("#header-search-value").attr('alt'));
            $("#header-search-delete").css("visibility","hidden");

            event.stopPropagation();
            return false;
        });
    },


    /**
     * @param String word
     * @param String language
     * @return String
     */
    cleanWord : function(word, language, type){
        if (language == 'De' && 'cataloges' != type) {
            word = word.replace(/ä/g,'ae');
            word = word.replace(/ü/g,'ue');
            word = word.replace(/ö/g,'oe');
            word = word.replace(/Ä/g,'AE');
            word = word.replace(/Ü/g,'UE');
            word = word.replace(/Ö/g,'OE');
            word = word.replace(/ß/g,'ss');
        }

        word = word.replace(//g,'oe');
        word = word.replace(//g,'OE');
        word = word.replace(/Æ/,'AE');
        word = word.replace(/æ/,'ae');
        var HeadGlobalJsVar_CharNo = '¥µÀÁÂÃÄÅÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝàáâãäåçèéêëìíîïðñòóôõöøùúûüýÿ';
        var HeadGlobalJsVar_CharOk = 'SZszYYuAAAAAACEEEEIIIIDNOOOOOOUUUUYaaaaaaceeeeiiiionoooooouuuuyy';

        for(i=0; i< HeadGlobalJsVar_CharNo.length; i++) {
            while(word.indexOf(HeadGlobalJsVar_CharNo.charAt(i)) >= 0 ) {
                word = word.replace(HeadGlobalJsVar_CharNo.charAt(i), HeadGlobalJsVar_CharOk.charAt(i));
            }
        }

        word = ' '+word;
        var tmp = '';
        var j = -1;
        var quoteRegExp = new RegExp ('\'');
        var alphaNumRegExp = new RegExp ('([a-zA-Z0-9 ]+)');
        for (i=0; i<word.length; i++) {
            if (word.charAt(i).match(quoteRegExp)) {
                if (tmp.charAt(j) != ' ') {
                    tmp+= ' ';
                    j++;
                }
            } else {
                if (word.charAt(i).match(alphaNumRegExp) ) {
                    if (word.charAt(i) == ' ') {
                        if (tmp.charAt(j) != ' ') {
                            tmp+= word.charAt(i);
                            j++;
                        }
                    } else {
                        tmp+= word.charAt(i);
                        j++;
                    }
                } else {
                    tmp+= ' ';
                    j++;
                }
            }
        }

        tmp=tmp+' ';
        for( i=0; i< HeadGlobalJsVar_article.length; i++) {
            while( tmp.indexOf( HeadGlobalJsVar_article[i] ) >= 0 ) {
                tmp = tmp.replace( HeadGlobalJsVar_article[i] , ' ' );
            }
        }

        if( tmp.charAt(0) == ' ' ) {
            tmp = tmp.substr(1, tmp.length);
        }
        while( tmp.charAt(tmp.length-1) == ' ' ) {
            tmp = tmp.substr(0, (tmp.length-1));
        }

        return tmp;
    },

    /**
     * Save search into SaisieMoteur database table
     * @param String searchValue
     * @param String searchType
     * @param String cleanedSearchValue
     * @return void
     */
    saveSearchIntoDataBase : function(searchValue, searchType, cleanedSearchValue){
        var url = '/ajax/ajaxSearchEngine.xml';
        var params = {
            searchValue: searchValue,
            searchType: searchType,
            cleanedSearchValue: cleanedSearchValue
        };
        $(this).ajaxer(url, params, '', false);
    },

    /**
     * Check if URL is relocated
     * @param String url
     * @return string urlOk
     */
    checkUrl : function(url){
        var urlOk = '';
        var ajaxUrlChecker = '/ajax/ajaxCheckUrl.xml';
        var params = {
            urlToLoad: url
        };
        $(this).ajaxer(ajaxUrlChecker,
            params,
            function(data) {
                urlOk = data;
            },
            false
            );
        if(urlOk.length == 0){
            urlOk = url;
        }
        return urlOk;
    },

    /**
     * loadUrl
     * @return void
     */
    loadUrl : function(url){
        if(url.length > 0){
            $(location).attr("href", url);
        }
    },

    /**
     * @return void
     */
    emptySearchInput : function(showEraseText){
        if(!SEARCH_ENGINE.isSearchInputInitialized()){
            $("#header-search-value").val('');
        }
        if( showEraseText ){
            $("#header-search-delete").css("visibility","visible");
        }
    },

    /**
     * @return Boolean
     */
    isSearchInputInitialized : function(){
        return ($("#header-search-value").val() != $("#header-search-value").attr('alt'));
    }
};

$(document).ready(function(){
    SEARCH_ENGINE.init();
});
