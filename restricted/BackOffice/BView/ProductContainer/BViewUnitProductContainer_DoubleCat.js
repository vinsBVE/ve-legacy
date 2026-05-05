function selectProductInParent(product_id, value, color) {
	if (!window.opener.closed) {
		window.opener.doublon_focus(product_id, value, color);
	}
}

function updateParentWindowDuplicate() {
	$(".doublonList").each(
			function() {
				var temp = $(this).val().split("_");
				var color = temp[0];
				var value = temp[1];
				var product_id = $(this).attr("id").split("_");
				product_id = product_id[1];
				if (!window.opener.closed) {
					window.opener.updateDuplicateValues(product_id, value,
							color, false);
				}
			});
}