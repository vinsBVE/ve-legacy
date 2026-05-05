<?php
require_once(Application::getPathBeginning().'/scripts/View/AbstractView.class.php');


class ViewDebug extends AbstractView
{

	public function getElementData()
    {
	}

	public function initHtmlContent()
    {
		$html = '';
		if (Application::getDebug()) {
			$this->registerStyle('Debugger', '
				#Debug{
					background-color:#EEE;
					position: absolute;
					top:0px;
					right:0px;
					z-index: 9999;
				}
				#Debug td {
					padding:5px;
				}
			');
			$this->registerEndEval('toggleDebug', '$("#Debug").dblclick(function(){
				$(this).hide();
			})');
			$html = '
				<div id="Debug">
					<table>
						<tr>
							<td>UrlKey</td><td>'.Application::getCurrentUrlTool()->getKey().'</td>
						</tr>
						<tr>
							<td>UrlArgs</td><td><pre>'.print_r(Application::getCurrentUrlTool()->getArgs(), true).'</pre></td>
						</tr>
						<tr>
							<td>PageClassName</td><td>'.Application::getCurrentUrlTool()->getPageClassName().'</td>
						</tr>
						<tr>
							<td>PageClassPath</td><td>'.Application::getCurrentUrlTool()->getPageClassPath().'</td>
						</tr>
						<tr>
							<td class="tright">LogVisitArgs</td><td class="tleft"><pre>'.print_r(Application::getPage()->_visitArgs, true).'</pre></td>
						</tr>
						';
			$classList = Application::getDebugObject();
			$html .= '
						<tr>
							<td class="tright">Slice View</td><td class="tleft"><a id="showSlicesTrigger" title="best viewed on Firefox">Show Slices</a> - <a id="hideSlicesTrigger">Hide Slices</a></td>
						</tr>
						<tr>
							<td class="tleft">&nbsp;</td>
							<td>
								<span class="hide" style="border:2px solid #000000; cursor: pointer;" onclick="$(\'#Debug\').hide();">
									Hide this box
								</span>
							</td>
						</tr>
					</table>
				</div>';
		}
		return $html;
	}

	protected function includeCSS()
    {
		parent::includeCSS();
		$style = '
		.viewwrapper {display:block;}
		.viewborder {border:1px dotted green;}
		.viewname {position:absolute; z-index: 5000; background-color:yellow;}';
		$this->registerStyle('show-view-slices-css', $style);
	}

	protected function includeJS()
    {
		parent::includeJS();
		$js = '
			//hides the slices
			$("#hideSlicesTrigger").click(function(e) {
				e.preventDefault();

				$(".viewborder").removeClass("viewborder");
				$(".viewname").remove();
			});

			//shows view slices
			$("#showSlicesTrigger").click(function(e) {
				e.preventDefault();

				$(".viewwrapper").each(function() {
					var postValSplitter = (this.id).split("_");
					var viewname 	= postValSplitter[0];

					if($(this).children().not("form").length==1) {
						$(this).children().each(function() {
							$(this).addClass("viewborder");

							//adds view label
							$(this).prepend(\'<div class="viewname">\'+viewname+\'</div>\');
						});
					}
					else {
						$(this).addClass("viewborder");

						//adds view label
						$(this).prepend(\'<div class="viewname">\'+viewname+\'</div>\');
					}
				});
			});
		';
		$this->registerEndEval('show-view-slices-js', $js);
	}

}

?>
