<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $targetDir = "student_doc/";
    $fileName = basename($_FILES["student_file"]["name"]);
    $targetFilePath = $targetDir . $fileName;
    $uploadOk = 1;
    $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));

    // Create folder if it doesn't exist
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    // Optional: Allow certain file formats
    $allowedTypes = array("jpg", "png", "pdf", "doc", "docx");
    if (!in_array($fileType, $allowedTypes)) {
        echo "Sorry, only JPG, PNG, PDF, DOC & DOCX files are allowed.";
        $uploadOk = 0;
    }

    if ($uploadOk) {
        if (move_uploaded_file($_FILES["student_file"]["tmp_name"], $targetFilePath)) {
            echo "The file " . htmlspecialchars($fileName) . " has been uploaded.";
        } else {
            echo "Sorry, there was an error uploading your file.";
        }
    }
}
?>