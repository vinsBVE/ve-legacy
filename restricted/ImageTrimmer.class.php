<?php
/**
 * Image Trimmer
 * This class crops images
 * 
 * @project Virtual Expo
 * @author MDZ - Mickael DEHEZ
 * @date 2009-06-05 rev 2010-02-03
 */
class ImageTrimmer{

	/**
     * needTrim() detects if the image should be cropped or not
     * @param $sourcepath, path, image to crop
     * @param $maxborder, max borders width
     * @return true if the image needs to be trimmmed
     */
    public static function needToBeTrimmed($sourcepath,$maxborder){
    	$image = new Imagick($sourcepath);
    	if( $image ){
    		$color = $image->getImagePixelColor(0,0); // FIX $image->getImageBackgroundColor() not working ..
	    	$width = $image->getImageWidth();
	    	$height = $image->getImageHeight();
    		$image->trimImage(0);
    		$border_width = $width-$image->getImageWidth();
	    	$border_height = $height-$image->getImageHeight();
			if( $border_width > $maxborder || $border_height > $maxborder ){
	    		return true;
			}
    	}
    	return false;
    }	
	
	/**
     * trimImage() removes the blank spaces around an image and add borders
     * @param $sourcepath, path, image to crop
     * @param $border, borders width to add (-1 = auto)
     * @return Imagick Object if success, false in the other cases
     */
    public static function trimImage($sourcepath,$border = -1){
    	if( $image = new Imagick($sourcepath) ){
    		$oldSize = max($image->getImageWidth(),$image->getImageHeight());
	    	$color = $image->getImagePixelColor(0,0); // FIX $image->getImageBackgroundColor() not working ..
    		$image->trimImage(0);
    		if( $border < 0 ){
    			$width = $oldSize;
    			$height = $oldSize;
    			if( $image->getImageWidth() > $image->getImageHeight() ){
    				$height = $image->getImageHeight() * $oldSize / $image->getImageWidth();
    			}else if( $image->getImageWidth() < $image->getImageHeight() ){
    				$width = $image->getImageWidth() * $oldSize / $image->getImageHeight();
    			}
    		//	$image->resizeImage($width,$height,Imagick::FILTER_LANCZOS,1);
    		}
    		else if( $border > 0 ){
		    	$image->borderImage($color,$border,$border);
    		}
			return $image;
    	}
    	return false;
    }	
	
	/**
     * saveTrimmedImageAs() removes the blank space around an image, add borders, and save it to destinationpath
     * note: You can overwrite the image if $sourcepath == $destinationpath
     * @param $sourcepath, path, image to crop
     * @param $destinationpath, path, where to save the cropped image
     * @param $border, border width to add
     * @return true if success
     */
    public static function saveTrimmedImageAs($sourcepath,$destinationpath,$border = -1){
		if( $image = ImageTrimmer::trimImage($sourcepath,$border) ){
			$image->writeImage($destinationpath);
			$image->clear();
			return true;
		}
		return false;
    }

    /**
     * showTrimmedImage() sends the trimmed image to the browser
     * @param $sourcepath, path, image to crop
     * @param $border, border width
     */
    public function showTrimmedImage($sourcepath,$border = -1){
		if( $image = ImageTrimmer::trimImage($sourcepath,$border) ){
			header("Content-Type: image/" . $image->getImageFormat());
			echo $image;
			$image->clear();
		}
		else{
			echo "no image";
		}
    }
}
?>