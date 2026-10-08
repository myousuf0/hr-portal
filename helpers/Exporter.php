<?php
/**
 * App\Helpers\Exporter
 * CSV, Excel (via CSV with UTF-8 BOM), and simple HTML-based PDF export.
 */
namespace App\Helpers;

class Exporter
{
    /** Download a CSV (Excel-friendly with UTF-8 BOM). */
    public static function csv(array $headers, array $rows, string $filename): void
    {
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM for Excel
        fputcsv($out, $headers);
        foreach ($rows as $row) {
            fputcsv($out, array_values($row));
        }
        fclose($out);
        exit;
    }

    /** Download a simple styled PDF (HTML → embedded, opens in browser). */
    public static function pdf(string $title, array $headers, array $rows, string $filename): void
    {
        header('Content-Type: text/html; charset=UTF-8');
        header('Content-Disposition: inline; filename="' . $filename . '"');
        $html = self::buildPdfHtml($title, $headers, $rows);
        // If mPDF/DomPDF is installed via composer, use it; else fallback HTML.
        if (class_exists('\Mpdf\Mpdf')) {
            $mpdf = new \Mpdf\Mpdf();
            $mpdf->WriteHTML($html);
            $mpdf->Output($filename, 'D');
            exit;
        }
        $styler = '<style>body{font-family:Segoe UI,Arial;color:#222;padding:20px}
            h2{color:#1f4e8c}.t{border-collapse:collapse;width:100%;margin-top:10px}
            .t th,.t td{border:1px solid #ccc;padding:6px 8px;font-size:12px;text-align:left}
            .t th{background:#1f4e8c;color:#fff}.t tr:nth-child(even){background:#f4f6f9}
            .brand{color:#1f4e8c;font-size:13px}</style>';
        echo $styler . $html;
        exit;
    }

    private static function buildPdfHtml(string $title, array $headers, array $rows): string
    {
        $h = '';
        foreach (array_values($headers) as $col) {
            $h .= '<th>' . htmlspecialchars((string)$col) . '</th>';
        }
        $b = '';
        foreach ($rows as $row) {
            $b .= '<tr>';
            foreach (array_values($row) as $cell) {
                $b .= '<td>' . htmlspecialchars((string)$cell) . '</td>';
            }
            $b .= '</tr>';
        }
        return '<div class="brand">' . htmlspecialchars(setting('company_name', 'HR Portal')) . '</div>'
            . '<h2>' . htmlspecialchars($title) . '</h2>'
            . '<p style="color:#777;font-size:11px">Generated: ' . date('d M Y H:i') . ' • ' . count($rows) . ' record(s)</p>'
            . '<table class="t"><thead><tr>' . $h . '</tr></thead><tbody>' . $b . '</tbody></table>';
    }
}