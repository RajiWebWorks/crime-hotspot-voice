<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
</head>

<body>
<?php
extract($_REQUEST);
$fn=$bc.".wav";

?>
<h3 align="center">Recorded Voice</h3>
<!--<p align="center"><embed src="uploads/<?php //echo $fn; ?>" autostart="true" width="200" height="50"></embed></p>-->
<div align="center">
<audio 
  id="myAudio" 
  src="uploads/<?php echo $fn; ?>" 
  type="audio/wav" 
  controls 
  autoplay
  style="width: 400px; height: 50px;">
  Your browser does not support the audio element.
</audio>
</div>
</body>
</html>
