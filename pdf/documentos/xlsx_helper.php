<?php

function xlsx_column_name($index)
{
    $name = '';
    while ($index >= 0) {
        $name = chr($index % 26 + 65) . $name;
        $index = floor($index / 26) - 1;
    }
    return $name;
}

function xlsx_xml_escape($value)
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_XML1, 'UTF-8');
}

function xlsx_safe_filename($filename)
{
    $filename = str_replace(array('\\', '/', ':', '*', '?', '"', '<', '>', '|'), '_', $filename);
    $filename = preg_replace('/\.xls$/i', '.xlsx', $filename);
    if (!preg_match('/\.xlsx$/i', $filename)) {
        $filename .= '.xlsx';
    }
    return $filename;
}

function xlsx_html_to_rows($html)
{
    $rows = array();
    $html = preg_replace('/<script\b[^>]*>.*?<\/script>/is', '', $html);
    $html = preg_replace('/<style\b[^>]*>.*?<\/style>/is', '', $html);

    libxml_use_internal_errors(true);
    $dom = new DOMDocument('1.0', 'UTF-8');
    $dom->loadHTML('<?xml encoding="UTF-8">' . $html, LIBXML_NOWARNING | LIBXML_NOERROR);
    libxml_clear_errors();

    $tables = $dom->getElementsByTagName('table');
    foreach ($tables as $table) {
        if (!empty($rows)) {
            $rows[] = array();
        }

        foreach ($table->getElementsByTagName('tr') as $tr) {
            $row = array();
            foreach ($tr->childNodes as $cell) {
                if (!in_array(strtolower($cell->nodeName), array('td', 'th'))) {
                    continue;
                }

                $value = trim(preg_replace('/\s+/', ' ', $cell->textContent));
                $is_header = strtolower($cell->nodeName) === 'th';
                $colspan = intval($cell->getAttribute('colspan'));
                if ($colspan < 1) {
                    $colspan = 1;
                }

                $row[] = array('value' => $value, 'header' => $is_header);
                for ($i = 1; $i < $colspan; $i++) {
                    $row[] = array('value' => '', 'header' => $is_header);
                }
            }

            if (!empty($row)) {
                $rows[] = $row;
            }
        }
    }

    return $rows;
}

function xlsx_sheet_xml($rows)
{
    $max_cols = 1;
    $widths = array();
    foreach ($rows as $row) {
        $max_cols = max($max_cols, count($row));
        foreach ($row as $i => $cell) {
            $length = function_exists('mb_strlen') ? mb_strlen($cell['value'], 'UTF-8') : strlen($cell['value']);
            $widths[$i] = max(isset($widths[$i]) ? $widths[$i] : 0, min(max($length + 2, 10), 45));
        }
    }

    $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
    $xml .= '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">';
    $xml .= '<sheetViews><sheetView workbookViewId="0"/></sheetViews>';
    $xml .= '<cols>';
    for ($i = 0; $i < $max_cols; $i++) {
        $width = isset($widths[$i]) ? $widths[$i] : 12;
        $col = $i + 1;
        $xml .= '<col min="' . $col . '" max="' . $col . '" width="' . $width . '" customWidth="1"/>';
    }
    $xml .= '</cols><sheetData>';

    foreach ($rows as $r => $row) {
        $row_num = $r + 1;
        $xml .= '<row r="' . $row_num . '">';
        foreach ($row as $c => $cell) {
            $ref = xlsx_column_name($c) . $row_num;
            $style = $cell['header'] ? ' s="1"' : '';
            $value = xlsx_xml_escape($cell['value']);
            $xml .= '<c r="' . $ref . '" t="inlineStr"' . $style . '><is><t>' . $value . '</t></is></c>';
        }
        $xml .= '</row>';
    }

    $xml .= '</sheetData></worksheet>';
    return $xml;
}

function create_xlsx_file_from_html($path, $html)
{
    $rows = xlsx_html_to_rows($html);
    if (empty($rows)) {
        $rows = array(array(array('value' => 'Sin datos', 'header' => true)));
    }

    $zip = new ZipArchive();
    $zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE);

    $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/docProps/app.xml" ContentType="application/vnd.openxmlformats-officedocument.extended-properties+xml"/><Override PartName="/docProps/core.xml" ContentType="application/vnd.openxmlformats-package.core-properties+xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/></Types>');
    $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/><Relationship Id="rId2" Type="http://schemas.openxmlformats.org/package/2006/relationships/metadata/core-properties" Target="docProps/core.xml"/><Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/extended-properties" Target="docProps/app.xml"/></Relationships>');
    $zip->addFromString('docProps/app.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Properties xmlns="http://schemas.openxmlformats.org/officeDocument/2006/extended-properties" xmlns:vt="http://schemas.openxmlformats.org/officeDocument/2006/docPropsVTypes"><Application>SUMED</Application></Properties>');
    $zip->addFromString('docProps/core.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><cp:coreProperties xmlns:cp="http://schemas.openxmlformats.org/package/2006/metadata/core-properties" xmlns:dc="http://purl.org/dc/elements/1.1/" xmlns:dcterms="http://purl.org/dc/terms/" xmlns:dcmitype="http://purl.org/dc/dcmitype/" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"><dc:creator>SUMED</dc:creator><cp:lastModifiedBy>SUMED</cp:lastModifiedBy></cp:coreProperties>');
    $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Reporte" sheetId="1" r:id="rId1"/></sheets></workbook>');
    $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/><Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/></Relationships>');
    $zip->addFromString('xl/styles.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><fonts count="2"><font><sz val="11"/><color theme="1"/><name val="Calibri"/></font><font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font></fonts><fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FF1C4F7A"/><bgColor indexed="64"/></patternFill></fill></fills><borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders><cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs><cellXfs count="2"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/><xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/></cellXfs><cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles></styleSheet>');
    $zip->addFromString('xl/worksheets/sheet1.xml', xlsx_sheet_xml($rows));
    $zip->close();
}

function output_xlsx_from_html($filename, $html)
{
    if (!class_exists('ZipArchive')) {
        header('Content-Type: text/html; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . xlsx_safe_filename($filename) . '.html"');
        echo $html;
        exit;
    }

    $filename = xlsx_safe_filename($filename);
    $temp = tempnam(sys_get_temp_dir(), 'xlsx_');
    create_xlsx_file_from_html($temp, $html);

    while (ob_get_level()) {
        ob_end_clean();
    }

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="' . $filename . '"; filename*=UTF-8\'\'' . rawurlencode($filename));
    header('Content-Length: ' . filesize($temp));
    header('Cache-Control: max-age=0');
    readfile($temp);
    unlink($temp);
    exit;
}
