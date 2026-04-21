<?php

$folder = __DIR__ . '/storage/app/public/users'; // فولدر الصور
$outputFile = __DIR__ . '/image_paths.txt'; // ملف .txt اللي هيتكتب فيه المسارات

// افتح الملف للكتابة (هيعمله لو مش موجود)
$fh = fopen($outputFile, 'w');

if (!$fh) {
    die("مش قادر افتح الملف للكتابة");
}

// جلب كل الصور في الفولدر
$files = glob($folder . '/*.{jpg,jpeg,png,gif}', GLOB_BRACE);

if (empty($files)) {
    fwrite($fh, "مفيش صور في الفولدر!\n");
    fclose($fh);
    die("مفيش صور في الفولدر");
}

// عداد للصور
$counter = 1;

foreach ($files as $filePath) {
    $ext = pathinfo($filePath, PATHINFO_EXTENSION); // امتداد الصورة
    $newName = 'image' . $counter . '.' . $ext;
    $newPath = $folder . '/' . $newName;

    // اعادة تسمية الصورة
    if (!rename($filePath, $newPath)) {
        fwrite($fh, "مفيش صلاحية لإعادة تسمية: $filePath\n");
        continue;
    }

    // سجل المسار القديم والاسم الجديد في الملف
    fwrite($fh, "تمت إعادة التسمية: $filePath => $newName\n");

    $counter++;
}

fclose($fh);

echo "تمت عملية إعادة التسمية وتسجيل المسارات في $outputFile\n";