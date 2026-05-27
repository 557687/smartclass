<?php
ini_set( 'session.cookie_httponly', 1 );
ini_set('session.use_strict_mode',1);
ini_set('session.cookie_secure',1);
include './../../api/cors.php';
// in case of login __VVSHIS__, incase of after login __VVSHISxxxx...__
session_name('__VVSHIS'.$requestAuthority0->getSessionPrefix().'__');
session_start();
class Captcha {  
function generate_string($strength = 5) {
	$input = 'AB2CD3EF4GH5IJ6KLM7NO8PQ9RS8TU5VW6X3YZ4';
	
    $input_length = strlen($input);
    $random_string = '';
    for($i = 0; $i < $strength; $i++) {
        $random_character = $input[mt_rand(0, $input_length - 1)];
        $random_string .= $random_character;
    }
    return $random_string;
}
function getCaptcha($_cLen){
	global $_SESSION;
	$string_length = $_cLen;
	$captcha_string = $this->generate_string($string_length);
	$_SESSION['CAPTCHA-KEY']=$captcha_string;
	if(isset($_SESSION['CAPTCHA-INITTIME'])){}
	else $_SESSION['CAPTCHA-INITTIME']=time(); // current total seconds since January 1 1970 00:00:00 GMT
	$CAPTCHA_COUNT=0;
	if(isset($_SESSION['CAPTCHA-COUNT'])) { $CAPTCHA_COUNT=intval($_SESSION['CAPTCHA-COUNT']); } 
	else $CAPTCHA_COUNT=0;
	$_SESSION['CAPTCHA-COUNT']=0;//$CAPTCHA_COUNT+1;
	if($CAPTCHA_COUNT>=5){
		if((time()-$_SESSION['CAPTCHA-INITTIME'])<=60) { 
		die("Unauthorized"); 
		}
		$_SESSION['CAPTCHA-INITTIME']=time();
	}
	//$_SESSION['TOKEN']=$captcha_string;
	$image = imagecreatetruecolor(200, 50);
	 
	imageantialias($image, true);
	 
	$colors = [];
	 

	 
	for($i = 0; $i < 5; $i++) {
	 $red = rand(50, 100);
	$green = rand(40, 60);
	$blue = rand(110, 170);	
	  $colors[] = imagecolorallocate($image, $red , $green, $blue);
	}
	 
	imagefill($image, 0, 0, $colors[0]);
	 
	for($i = 0; $i < 100; $i++) {
	  imagesetthickness($image, 5);
	  $rect_color = $colors[rand(1, 4)];
	  imageline($image, rand(-10, 10), rand(-10, 10), rand(180, 200), rand(40, 60), $rect_color); 
	}
	
	$black1 = imagecolorallocate($image, 10, 17, 34);
	$black2 = imagecolorallocate($image, 30, 27, 44);
	$black3 = imagecolorallocate($image, 15, 27, 44);
	$white1 = imagecolorallocate($image, 34, 90, 210);
	$white2 = imagecolorallocate($image, 110, 80, 190);
	$textcolors = [$black1, $black2,$white1,$black3,$white2];
	putenv('GDFONTPATH=' . realpath(dirname(__FILE__)));
	$fonts =[dirname(__FILE__).'/fonts/ubuntu.regular.ttf'];

	 
	for($i = 0; $i < $string_length; $i++) {
	  $letter_space = 170/$string_length;
	  $initial = 15;
	   
	  imagettftext($image, 20, rand(-15, 15), $initial + $i*$letter_space, rand(20, 40), $textcolors[rand(0, 4)], $fonts[0], $captcha_string[$i]);
	  //imagettftext($image, 20, rand(-15, 15), $initial + $i*$letter_space, rand(20, 40), $textcolors[rand(0, 1)], $fonts[array_rand($fonts)], $captcha_string[$i]);
	}
	//header('Content-type: image/png');
	ob_start();
	imagepng($image);
	imagedestroy($image);
	$bin = ob_get_clean(); 
	$b64 = base64_encode($bin);
	return 'data:image/png;base64,'.$b64;  
	}
}; // class
$captchaObj=new Captcha();
echo $captchaObj->getCaptcha(6);

?>
