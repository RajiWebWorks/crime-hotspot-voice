<?php

 $fp=fopen("bc.txt","r");
$bc=fread($fp,filesize("bc.txt"));
fclose($fp);

 $fp=fopen("mob.txt","r");
$mob=fread($fp,filesize("mob.txt"));
fclose($fp);

//echo '<iframe src="http://iotcloud.co.in/testsms/sms.php?sms=crimevoice&name=User&mess=Voice Message&mobile='.$mob.'&bc='.$bc.'" width="10" height="10" ></iframe>'; 

if (isset($_FILES['audio'])) {
    $uploadDir = 'uploads/'; // Make sure this folder exists and is writable
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
	$fn=$_POST['filename'];
    //$filename = uniqid() . '_' . basename($_FILES['audio']['name']);
	//wav,webm
	$filename=$bc.".wav";
    $uploadFile = $uploadDir . $filename;

    if (move_uploaded_file($_FILES['audio']['tmp_name'], $uploadFile)) {
        echo "Audio successfully uploaded: " . $filename;
    } else {
        echo "Failed to upload audio.";
    }
} else {
    echo "No audio file received.";
}
?>
