<?php
if(isset($_POST['add'])){
    $nam=$_POST['Name'];
    $teat= $_POST['Teacher'];
    $num=$_POST['Number'];
    $font=realpath('arial.ttf');
    $image=imagecreatefromjpeg("cer.jpg");
    $color=imagecolorallocate($image,51,51,102);
    imagettftext($image, 45, 0, 120, 530, $color, $font, $nam);
    imagettftext($image, 20, 0, 255, 1130, $color, $font, $teat);
    imagettftext($image, 20, 0, 255, 1190, $color, $font, $num);
    imagejpeg($image,"Student/".$nam.".jpg");
    imagedestroy($image);
}
?>
