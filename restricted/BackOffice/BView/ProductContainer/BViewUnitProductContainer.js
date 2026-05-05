/**
 *
 * @param id
 * @param product
 * @param moveToProductID
 * @param order
 * @param additional_callback
 * @return
 */
function change_product_order_list(id, product, moveToProductID, order, additional_callback, error_function){
		if(check_orderby_mode(id)!="numeric"){
			frameMessage('warning',HeadGlobalJsVar_blockSortOrderAlert);
			return;
		}

		var params = {
			containerID:id,
			productID:product,
			moveToProductID:moveToProductID,
			newOrder:order
		};

		var callback = function(request){
			var html = getResponseHTML(request);
			if(html){
				if( html==1 && additional_callback ){
					additional_callback(request);
				}
			}
		};
		load('Product-ChangeProductOrder',params,callback,error_function);
}


function change_product_order_swap(id, subCat_or_GroupId, type){
	if(check_orderby_mode(subCat_or_GroupId)!="numeric"){
		frameMessage('warning',HeadGlobalJsVar_blockSortOrderAlert);
		return;
	}

	var $product = $("#product_"+id);
	var a = $product[0];
	var b = null;
	var b_destination = null;
	var temp;
	var order = null;

	if (type === 'down') {
		if( b = $product.next()[0] ){
			temp = b.id.split('_');
			b_destination = temp[1];
		}
		else{
			return; // end
		}
	}else{
		b = $product.prev()[0];
		if($('#prod_detailed_order_'+id).val()>2){
			if( temp = $product.prev().prev()[0] ){
				temp = temp.id.split('_');
				b_destination = temp[1];
			}
			else{
				return; // begining
			}
		}else{
			order = 1;
		}
	}

	if(typeof(b) != 'undefined'){
		$(".change_gorder_button").attr("disabled", true);
		b_id =b.id.split('_');
		b_id = b_id[1];

		var additionalcallback = function(request){
			var aparent= a.parentNode;
			var asibling= a.nextSibling===b? a : a.nextSibling;

			b.parentNode.insertBefore(a, b);
			aparent.insertBefore(b, asibling);

			var tempVal = $('#prod_detailed_order_'+id).val();
			$('#prod_detailed_order_'+id).val($('#prod_detailed_order_'+b_id).val());
			$('#prod_detailed_order_'+b_id).val(tempVal);
			$(".change_gorder_button").attr("disabled", false);
			fixProductArrows(subCat_or_GroupId);
		};

		change_product_order_list(subCat_or_GroupId,  id, b_destination, order, additionalcallback);

	}

}

function fixProductArrows(containerID){
	var container = $('.container'+containerID);
	container.find('.arrow').each(function() {
		$(this).show();
	});
	container.find('.upArrow:first, .downArrow:last').each(function() {
		$(this).hide();
	});
}

function change_product_order_by_text(item, sub_group_id){
	if(check_orderby_mode(sub_group_id)!="numeric"){
		alert(HeadGlobalJsVar_blockSortOrderAlert);
		return;
	}

	var item_class = item.className;
	var list_length = $('.'+item_class).length;
	var new_order = item.value;
	var item_id = item.name;
	var item_id_next;
	var item_id_destination;
	var item_id_destination_previous;
	var item_id_next_flag =false;
	var max =false;
	var same = false;
	var found = false;

	if(new_order>=list_length){
		new_order = list_length;
		max = true;
	}

	if(new_order<1){
		new_order = 1;
	}

	var itemsArr = [];
	var counter = 1;

	$('.'+item_class).each(function() {
		var product_id = $(this).attr('name');
		if(product_id!=item_id){
			if(counter!=new_order){
				itemsArr.push(product_id);
				counter++;
			}else{
				itemsArr.push(item_id);
				counter++;
				item_id_destination = product_id;
				itemsArr.push(product_id);
				counter++;
				found = true;
			}

			if(item_id_next_flag){
				item_id_next = product_id;
				item_id_next_flag = false;
			}
		}else{
			if(counter==new_order){
				same = true;
			}
			item_id_next_flag = true;
		}
    });

	if(same)
		return;

	var order = "";

	if(new_order==1)
		item_id_destination_previous = null;
	else
		item_id_destination_previous = itemsArr[new_order-2];

	change_product_order_list(sub_group_id, item_id, item_id_destination_previous, new_order, function(request){
		if(!found){
			var a = $("#product_"+item_id)[0];
			var b = $("#product_"+itemsArr[itemsArr.length-1])[0];
			itemsArr.push(item_id);
			b.parentNode.insertBefore(a, b.nextSibling);
		}
		if(!max){
			var a = $("#product_"+item_id)[0];
			var b = $("#product_"+item_id_destination)[0];//a's destination
			var c = $("#product_"+item_id_next)[0];//item next to a

			var aparent= a.parentNode;
			var asibling= a.nextSibling===b? a : a.nextSibling;

			b.parentNode.insertBefore(a, b);
			if(typeof(c) != 'undefined'){
				aparent.insertBefore(c, asibling);
			}else{
			}
		}
		for(var i=0;i<itemsArr.length;i++) {
			$("#prod_detailed_order_"+itemsArr[i]).val(i+1);
		}
		fixProductArrows(sub_group_id);
	});
}