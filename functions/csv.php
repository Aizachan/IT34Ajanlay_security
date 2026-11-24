
<?php

function exportCsv(string $filename, array $headers, array $rows): void
{
    // Clear output buffer
    while (ob_get_level() > 0) {
        ob_end_clean();
    }

    // Sanitize filename
    $safeName = preg_replace('/[^A-Za-z0-9_-]/', '', $filename);
    $safeName .= '_' . date('Y-m-d-His') . '.csv';

    // CSV download headers
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $safeName . '"');
    header('Pragma: no-cache');
    header('Expires: 0');

    // Open output stream
    $out = fopen('php://output', 'w');

    // UTF-8 BOM for Excel compatibility
    fwrite($out, "\xEF\xBB\xBF");

    // Write column headers
    fputcsv($out, $headers);

    // Write database records
    foreach ($rows as $row) {
        fputcsv($out, array_values($row));
    }

    // Close output stream
    fclose($out);

    exit;
}

?>
