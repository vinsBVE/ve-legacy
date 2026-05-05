window.selectedSubCategories = [];
/**
 * synchronizeSubCategoriesID(0 get the ID from the checkbox in the list and save it to window.selectedSubCategories
 * window.selectedSubCategories will be sent and saved to the edited KW
 * @param string selector
 * @return int (how many cats are selected)
 */
function synchronizeSubCategoriesID(selector){
	window.selectedSubCategories = [];
	$(selector).find('input:checkbox:checked').each(function(i, e){
		if( !isNaN(parseInt(value = $(e).val())) ){
			window.selectedSubCategories.push(value);
		}
	});
	return window.selectedSubCategories.length;
}

function updateCats(){
	synchronizeSubCategoriesID('#selectedCatContainer');
	$('#selectedCatContainer').find('input:checkbox').each(function(i,e){
		if( !$(e).attr("checked") ){
			var container = $(e).parents('.subCategoriesContainer');
			$(e).parents('.subCategoryHeader').remove();
			if( container.children().length == 0 ){
				container.parents('.categoryContainer').remove();
			}
		}
	});
}

/**
 * getSubCats() retrieves all the sub-categories of one category
 * @param row. clicked object
 * @param catID, category to open
 */
function getSubCats(row,catID){
	var container = $(row).next();
	if( container.html().length < 16 ){
		load('Category-getSubCategories',{categoryID:catID},function(response){
			container.html(getResponseHTML(response));
		});
	}
	else{
		container.toggle();
	}
}

/**
 * changeSubCats() is the event called when one sub-cat is selected or unselected
 * @param row. clicked object
 * @param subCatID
 */
function changeSubCats(row,subCatID){
	var source = $(row).find('input');
	source.parents('.BViewCategoryUniverse').find('input[value='+subCatID+']').each(function(i,e){
		var catDiv = $(e).parents('.categoryContainer');
		catDiv.find('.subCatCount').html(catDiv.find('input:checked').size());
	});
}
