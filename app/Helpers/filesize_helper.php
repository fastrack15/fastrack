<?php

if (!function_exists('formatFileSize')) {
    function formatFileSize($bytes)
    {
        if (empty($bytes) || !is_numeric($bytes)) {
            return '0 KB';
        }

        $units = ['Bytes', 'KB', 'MB', 'GB', 'TB'];
        $size = (float)$bytes;
        $unitIndex = 0;

        while ($size >= 1024 && $unitIndex < count($units) - 1) {
            $size /= 1024;
            $unitIndex++;
        }

        if ($size >= 10) {
            $formatted = number_format($size, 0);
        } else {
            $formatted = number_format($size, 1);
        }

        return "{$formatted} {$units[$unitIndex]}";
    }
}
