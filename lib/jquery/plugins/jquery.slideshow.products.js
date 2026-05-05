(function($) {
$.fn.slideshow = function(of, ajaxUrl, event) {
	var divCount;
	var overflow = 'hidden';
	if($.browser.msie){
		overflow = '';
	}
	var id = $('.carousel-container').attr('id').match(/company_(\d+)$/);
	var companyId = id[1];
	$('.carousel-container').css('overflow', overflow).wrap('<div class="carousel-btn-wrapper" style="position: relative;"></div>')
		.each(function() {
			var div = this; // carousel container div
			div.carousel = {}; // carousel element and attributes
			div.carousel.itemWidth = $(div).find('td[id]:not(.carousel-empty-item)').outerWidth();
			div.carousel.count     = $(div).find('td[id]:not(.carousel-empty-item)').size();
			div.carousel.value     = $(div).find('.highlight:first'); // current highlighted TD jquery element;
			div.carousel.scroll    = function(val, highlight, click) {
				highlight = highlight || false;
				click = click || false;
				
				if(typeof val == 'number') val = $(div).find('td[id]:eq('+val+')');
				this.value = val.size() > 0 ? val : this.value;

				var scrollElement = this.value;
				if (scrollElement.prev().size()) {
					scrollElement = scrollElement.prev();
					if (scrollElement.prev().size()) {
						scrollElement = scrollElement.prev();
					}
				}
				
				$(div).stop(); 
					
					if(this.value.attr('id')){
						if( this.value.attr('id').match(/(\d+)_(\d+)$/) || ( this.value.attr('id').match(/subcat_(\d+)$/) && !click ) ){
							$(div).scrollTo(scrollElement, 0, {axis: 'x'});		
						}
						slider.slider('value', this.value.prevAll(':not(.carousel-empty-item)').size());
					
						if(this.value.attr('id').match(/(\d+)_(\d+)$/)){
							var id = this.value.attr('id').match(/(\d+)_(\d+)$/);
							var subcatId = id[1], productId = id[2];
							select.attr('value', subcatId);
							$(div).find('td').removeClass('highlight-subcat')
						          .filter('[id^="Product_'+subcatId+'_"]').addClass('highlight-subcat');
							if(highlight) {
								this.value.addClass('highlight').siblings('.highlight').removeClass('highlight');
								//slider.find('.ui-slider-handle').html((this.value.prevAll(':not(.carousel-empty-item)').size()+1)+' '+of+' '+div.carousel.count);
								$('#ViewDetailProduct').ajaxer(ajaxUrl, {productId: productId, companyId : companyId}, function(data) { $(this).replaceWith($(data)); 
										
								});
								
							}
						}
						else{
							// assume that user click on separator or separator is in the middle of carousel
							var id = this.value.attr('id').split('_');
							var subcatId = id[1];
							select.attr('value', subcatId);
						} 
					}
			};
	
			var prev = $('<div class="carousel-btn carousel-btn-prev">&#160;</div>')
				.click(function() {
					var element = div.carousel.value.prev(':not(.carousel-empty-item)');
					if(element.size() && element.attr('id').match(/subcat_(\d+)$/)){
						element = element.prev(':not(.carousel-empty-item)');
					}
					div.carousel.scroll(element, false, 'clickPrev');
				});
			var next = $('<div class="carousel-btn carousel-btn-next">&#160;</div>')
				.click(function() {
					var element = div.carousel.value.next(':not(.carousel-empty-item)');
					if(element.size() && element.attr('id').match(/subcat_(\d+)$/)){
						element = element.next(':not(.carousel-empty-item)');
					}
					div.carousel.scroll(element, false, 'clickNext');
				});
	
			var slider = $('<div class="carousel-slider"></div>')
				.slider({
					animate: false, max: div.carousel.count-1, min: 0, orientation: 'horizontal',
					range: false, step: 1, value: 0, values: null,
					slide: function(event, ui) { div.carousel.scroll(ui.value); },
					stop: function(event, ui) { div.carousel.scroll(ui.value); }
				});

			var select = $(div).parent().prev('.list-stand-other-header').children('select')
				.change(function() {
					div.carousel.scroll($(div).find('td[id^="Product_'+$(this).attr('value')+'"]:first'));
				});
			var width = select.parent().innerWidth() - select.prev().outerWidth() - 70;
			if($.browser.msie && (parseFloat($.browser.version) < 7.0))
				width -= 30;
			if(width > 0) // protect a problem with opera and safari
				select.css('width', width+'px');
			
			$(div)
				.css('width', '920')
				.after(prev).after(next)
				.find('td[id]:not(.carousel-empty-item)')
				.click(function() { div.carousel.scroll($(this), true, true); })
				.find('a').each(function() { $(this).replaceWith($(this).html()); });
			div.carousel.scroll(div.carousel.value);
			if($.browser.msie != true){
				$(div).after($('<div class="carousel-slider-container ui-corner-all"></div>').html(slider))
			}
			else{
				var index = 0;
				$(div).scroll(function(){
					var unitWidth= 182;
					var borderWidth =1;
					var unitNumFromRightToCenter =2;
					var BorderNumFromRightToCenter =3;
					index= Math.round(($(div).scrollLeft()+unitWidth*unitNumFromRightToCenter-borderWidth*BorderNumFromRightToCenter)/(unitWidth+1));
					var productBlock = $(div).find('td[id]:eq('+index+')');
					var subcat = productBlock.attr('id').split('_');
					select.attr('value', subcat[1]);
				});
			}
			//slider.find('.ui-slider-handle').html((div.carousel.value.prevAll(':not(.carousel-empty-item)').size()+1)+' '+of+' '+div.carousel.count);
			divCount = div.carousel.count;
		});
	if ( divCount > 5 ){
		$('.carousel-btn-wrapper').hover(function() { $(this).children('.carousel-btn').fadeIn(200); }, function() { $(this).children('.carousel-btn').fadeOut(200); })
	}
};
}
)(jQuery);