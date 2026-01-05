<?php

if (! function_exists('format_filesize  ')) {
    /**
     * Convert bytes to a human readable filesize (B, KB, MB, GB...).
     * Returns null for null input, '-' for empty values, or a formatted string.
     *
     * @param int|string|null $bytes
     * @param int $decimals
     * @return string|null
     */
    function format_filesize($bytes, int $decimals = 2)
    {
        if ($bytes === null) {
            return null;
        }

        if ($bytes === '' || $bytes === false) {
            return '-';
        }

        $bytes = (float) $bytes;

        if ($bytes < 1) {
            return '0 B';
        }

        $units = ['B', 'KB', 'MB', 'GB', 'TB', 'PB'];
        $i = (int) floor(log($bytes, 1024));
        $i = max(0, min($i, count($units) - 1));

        $size = $bytes / pow(1024, $i);

        // Use number_format to keep consistent decimals
        return number_format($size, $decimals) . ' ' . $units[$i];
    }
}
