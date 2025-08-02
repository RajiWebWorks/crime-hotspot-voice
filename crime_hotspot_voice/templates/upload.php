<?php
if (isset($_POST['filePath'])) {
    $filePath = $_POST['filePath'];

    if (file_exists($filePath)) {
        $fileData = new CURLFile($filePath);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "upload");
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, ['file' => $fileData]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        curl_close($ch);

        echo $response;
    } else {
        echo "File not found.";
    }
}
?>