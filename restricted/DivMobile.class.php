<?php

/**
 * @theme Classe DIV mobile
 * 
 * Div mobile
 */

class DivMobile{

	public $nbStep; 			//nombre d'etapes pour le deplacement
	public $refresh; 			//frequence de rafraichissement de la div
	public $innerCode;			//contenu html de la div
	public $leftStart; 			// position de depart par rapport au bord gauche
	public $topStart; 			//position de depart par rapport au haut de la page
	public $nom; 				//id de la div
	public $zIndex;				//position dans l'axe des z
	public $width;				//largeur de la div
	public $height;				//hauteur de la div
	public $bgColor;			//couleur de fond
	public $frame;				//frame ou element de page contenant le scroll et la div
	public $deplacementLeft;	//type de deplacement sur axe des x
	public $deplacementTop;		//type de deplacement sur axe des y
	public $coefLeft;			//coef de positionnement a gauche selon taille du contener
	public $coefTop;			//coef de positionnement en haut selon taille du contener
	public $minLeft;			//position min sur x
	public $minTop;				//position min sur y
	public $topSupp;			//hauteur supplementaire
	public $leftSupp;			//largeur supplementaire
	public $maxLeft;			//position max sur x
	public $maxTop;				//position max sur y
	public $position='relative';
	private $cssScroll;
	
	private $objGlob = false;
	/**
	 * Constructeur de la classe DivMobile
	 *
	 * @param int $nb_step
	 * @param int $frequence
	 * @param string $code_html
	 * @param int $position_left
	 * @param int $position_top
	 * @param string $le_nom
	 * @param int $zind 
	 * @param string $largeur
	 * @param string $hauteur
	 * @param string $couleur
	 * 
	 * @return DivMobile
	 */
	public function DivMobile($nb_step, $frequence, $code_html, $position_left, $position_top, $le_nom, $zind, $largeur, $hauteur, $couleur, $frame="document.body", $dep_left="scroll", $dep_top="scroll", $coef_left=0, $coef_top=0, $min_left=0, $min_top=0, $hauteur_sup=0, $largeur_sup=0, $max_left=0, $max_top=0){
		
		global $__GLOB__;
		
		$this->cssScroll = False;
		
		$this->nbStep 			= $nb_step;
		$this->refresh 			= $frequence;
		$this->innerCode 		= $code_html;
		$this->leftStart 		= $position_left;
		$this->topStart	 		= $position_top;
		$this->nom 				= $le_nom;
		$this->zIndex 			= $zind;
		$this->width 			= $largeur;
		$this->height 			= $hauteur;
		$this->bgColor 			= $couleur;
		$this->frame 			= $frame;
		$this->deplacementLeft 	= $dep_left;
		$this->deplacementTop 	= $dep_top;
		$this->coefLeft 		= $coef_left;
		$this->coefTop 			= $coef_top;
		$this->minLeft 			= $min_left;
		$this->minTop 			= $min_top;
		$this->topSupp			= $hauteur_sup;
		$this->leftSupp			= $largeur_sup;
		$this->maxLeft 			= $max_left;
		$this->maxTop 			= $max_top;
		
		$this->objGlob = &$__GLOB__;
	}
	
	/**
	 * Cree le code des fonctions javascript de deplacement de la div
	 *
	 * @return $js = code javascript des fonctions de deplacement
	 */
	public function FonctionsJS(){
		
		$js = '
		var nb_step='.$this->nbStep.';
		var refresh='.$this->refresh.';
		
		el_top_start = '.$this->topStart.';
		el_left_start = '.$this->leftStart.';
	
		function el_move(){

			coef_left = '.$this->coefLeft.';
			coef_top = '.$this->coefTop.';
			ymin = '.$this->minTop.';
			deplacement_left = "'.$this->deplacementLeft.'";
			deplacement_top = "'.$this->deplacementTop.'";
			pos_top = '.$this->topSupp.';
			xmax = '.$this->maxLeft.';
			ymax = '.$this->maxTop.';
			xmin = '.$this->minLeft.';
			pos_left = '.$this->leftSupp.';
			nb_step='.$this->nbStep.';
			ladiv = '.$this->frame.';

			if(deplacement_top == "scroll"){
				ydest = ladiv.scrollTop + pos_top;
				if(ymin > 0 && ydest < ymin) ydest = ymin;
				if(ymax > 0 && ydest > ymax) ydest = ymax;
				ydiff = el_top_start - ydest;
			}
			else if(deplacement_top == "coef"){
				hauteur = ladiv.clientHeight;
				ydest = hauteur * coef_top;
				ydest = ydest + pos_top;
				if(ymin > 0 && ydest < ymin) ydest = ymin;
				if(ymax > 0 && ydest > ymax) ydest = ymax;
				ydiff = el_top_start - ydest;
			}
			else{
				ydiff = 0;
			}
		
			if(deplacement_left == "scroll"){
				xdest = ladiv.scrollLeft + pos_left;
				if(xmin > 0 && xdest < xmin) xdest = xmin;
				if(xmax > 0 && xdest > xmax) xdest = xmax;
				xdiff = el_left_start - xdest;
			}
			else if(deplacement_left == "coef"){
				largeur = ladiv.clientWidth;
				xdest = largeur * coef_left;
				xdest = xdest + pos_left;
				if(xmin > 0 && xdest < xmin) xdest = xmin;
				if(xmax > 0 && xdest > xmax) xdest = xmax;
				xdiff = el_left_start - xdest;
			}
			else{
				xdiff = 0;
			}
				
			if(ydiff != 0){
				if(ydiff<0){
					movey = Math.ceil(ydiff/nb_step);
					el_top_start -= movey;
				}
				else{
					movey = Math.floor(ydiff/nb_step);
					el_top_start -= movey;
					
				}
			}
			if(xdiff != 0){
				if(xdiff<0){
					movex = Math.ceil(xdiff/nb_step);
					el_left_start -= movex;
				}
				else{
					movex = Math.floor(xdiff/nb_step);
					el_left_start -= movex;
				}
			}	
			if(deplacement_top != "rien") document.getElementById("'.$this->nom.'").style.top = el_top_start + "px";
			if(deplacement_left != "rien") document.getElementById("'.$this->nom.'").style.left = el_left_start + "px";
		}
			
		var elmove;
		
		function start_moves() {
			elmove = setInterval("el_move()",'.$this->refresh.');
		}
		function stop_moves() {
			clearInterval(elmove);
		}
	
		';
		ob_start();
		$this->objGlob->getCSM()->registerStartEval('DivMobile::getJS_pour_'.$this->nom, $js);
		$return = ob_get_clean();
		
		return $return;
	}
	
	public function setCssScroll($active=True) {
	    if(True === is_bool($active)) {
	        $this->cssScroll = $active;
	    }
	} 
	
	/**
	 * @theme : Affichage de la div mobile
	 *
	 * @return $html = code html de la div et du lancement du mouvement
	 */
	function AfficheDiv(){
	    $scrolling = '';
	    if($this->cssScroll) {
	        $scrolling = 'bottom : 0px; left :' . $this->leftStart . 'px;';
	    }
		$html = '
		<div id="'.$this->nom.'" style="
			z-index:'.$this->zIndex.'; 
			position:'.$this->position.'; 
			width:'.$this->width.'; 
			height:'.$this->height.'; 
			overflow:auto; 
			'.($this->bgColor ? 'background-color:'.$this->bgColor : '').';  
			padding-bottom : 30px;
			border:0px solid red;
			' . $scrolling . '
		">
			'.$this->innerCode.'
		</div>';
		ob_start();
		$this->objGlob->getCSM()->registerEndEval('DivMobile::AfficheDiv_pour_'.$this->nom, 'start_moves();');
		$js = ob_get_clean();
		return $html.$js;
	}
}