<?php

echo UrlClassViewer::getViewer();


class UrlClassViewer {
	
	/**
	 * @return string
	 */
	public static function getViewer(){
		$urlClassesByKey = Application::getCurrentUrlTool()->getK2s();
		$keysGroupedByUrlClass = self::_groupKeysByUrlClass($urlClassesByKey);
		$keysGroupedByUrlClass = self::_sortKeysGroupedByUrlClass($keysGroupedByUrlClass);
		$keysGroupedByUrlClass = self::_addUrlsData($keysGroupedByUrlClass);
		$viewer = self::_getCss();
		$viewer .= self::_getHtml($keysGroupedByUrlClass);
		return $viewer;
	}
	
	/**
	 * @param array $urlClassesByKey
	 * @return array
	 */
	private static function _groupKeysByUrlClass($urlClassesByKey){
		$keysGroupedByUrlClass = array();
		foreach($urlClassesByKey as $urlKey => $urlClass){
			if(!isset($keysGroupedByUrlClass[$urlClass])){
				$keysGroupedByUrlClass[$urlClass] = array();
			}
			$keysGroupedByUrlClass[$urlClass][$urlKey] = $urlKey;
		}
		return $keysGroupedByUrlClass;
	}
	
	/**
	 * @param array $keysGroupedByUrlClass
	 * @return array
	 */
	private static function _sortKeysGroupedByUrlClass($keysGroupedByUrlClass){
		if(is_array($keysGroupedByUrlClass) && !empty($keysGroupedByUrlClass)){
			ksort($keysGroupedByUrlClass);
			foreach($keysGroupedByUrlClass as $urlClass => $urlKeys){
				ksort($keysGroupedByUrlClass[$urlClass]);
			}
		}
		return $keysGroupedByUrlClass;
	}
	
	/**
	 * @param array $keysGroupedByUrlClass
	 * @return array
	 */
	private static function _addUrlsData($keysGroupedByUrlClass){
		foreach($keysGroupedByUrlClass as $urlClass => $urlKeys){
			require_once(Application::getPathBeginning().'/scripts/'.$urlClass.'.class.php');
			foreach($urlKeys as $urlKey){
				$urlTg = new $urlClass(Application::getCurrentUrlTool(), $urlKey);
				$keysGroupedByUrlClass[$urlClass][$urlKey] = array(
					'prefix' 	=> $urlTg->getPrefix($urlKey),
					'filePathEnd' 	=> $urlTg->getFilePathEnd(),
					'args' 	 	=> $urlTg->getArgs(),
					'args4log' 	=> $urlTg->getArgs4log(),
					'context' 	=> $urlTg->getContext()
				);
			}
		}
		return $keysGroupedByUrlClass;
	}
	
	/**
	 * @param array $keysGroupedByUrlClass
	 * @return string
	 */
	private static function _getHtml($keysGroupedByUrlClass){
		$html = '
	<div class="url-key-list">
		<table class="url-key-table">
			<caption>URL keys list</caption>
			<thead>
				<tr>
					<th>Class name</th>
					<th>Key</th>
					<th>Prefix</th>
					<th>Args</th>
					<th>File path end</th>
					<th>Context</th>
					<th>Args4log</th>
				</tr>
			</thead>
			<tbody>
		';
		foreach($keysGroupedByUrlClass as $urlClass => $urlKeysData){
			$urlKeysCount = count($urlKeysData);
			$first = true;
			foreach($urlKeysData as $urlKey => $urlKeyData){
				$html .= '
			<tr>
			';
				if($first){
					$first = false;
					$html .= '
				<td rowspan="'.$urlKeysCount.'">'.$urlClass.'</td>';
				}
				$html .= '
				<td>'.$urlKey.'</td>
				<td>'.$urlKeyData['prefix'].'</td>
				<td>'.self::_linearize($urlKeyData['args']).'</td>
				<td>'.$urlKeyData['filePathEnd'].'</td>
				<td>'.$urlKeyData['context'].'</td>
				<td>'.self::_linearize($urlKeyData['args4log']).'</td>
			</tr>';
			}
		}
		$html .= '
			</tbody>
		</table>
	<div/>';
		return $html;
	}
	
	/**
	 * @return string
	 */
	private static function _getCss(){
		return '
	<style>
		.url-key-list {
			font-family : Arial;
			text-align : center;
		}
	
		.url-key-table {
			border-collapse : collapse;
			border-left : 1px solid #C0C0C0;
			margin-left : auto;
			margin-right : auto;
		}
		
		.url-key-table caption, th, td {
			border-right : 1px solid #C0C0C0;
			border-bottom : 1px solid #C0C0C0;
		}
		
		.url-key-table caption, th {
			font-weight : bold;
		}
		
		.url-key-table caption {
			border-top : 1px solid #C0C0C0;
			border-left : 1px solid #C0C0C0;
			font-size : 14px;
			padding : 3px;
		}
		
		.url-key-table th {
			font-size : 12px;
		}
		
		.url-key-table td {
			font-size : 11px;
			padding : 2px;
		}
	</style>
		';
	}
	
	/**
	 * @param array $array
	 * @return string
	 */
	private static function _linearize($array){
		$string = '';
		if(is_array($array) && !empty($array)){
			$string = implode('<br/>', $array);
		}
		return $string;
	}
}
?>