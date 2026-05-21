<?php

$directory = __DIR__; // thư mục cần quét
$keyword = "api.js";

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($directory)
);

foreach ($iterator as $file) {

    // Bỏ qua thư mục
    if ($file->isDir()) {
        continue;
    }

    $filePath = $file->getPathname();

    // Đọc nội dung file
    $content = @file_get_contents($filePath);

    // Nếu đọc lỗi thì bỏ qua
    if ($content === false) {
        continue;
    }

    // Kiểm tra chuỗi
    if (strpos($content, $keyword) !== false) {
        echo $filePath . PHP_EOL;
    }
}