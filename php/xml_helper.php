<?php
require_once 'db_config.php';

/**
 * XML layer — attendance logs (mirrors MySQL for portable export)
 * attendance_log.xml structure:
 *   <log> <record sid day_id col_name scanned_at/> </log>
 */

define('ATT_XML',  XML_DIR . 'attendance_log.xml');
define('DAYS_XML', XML_DIR . 'days_log.xml');

// ── Days XML ──────────────────────────────────────────────────

function xmlSaveDays(array $days): void {
    $xml = new SimpleXMLElement('<days/>');
    foreach ($days as $d) {
        $n = $xml->addChild('day');
        foreach ($d as $k => $v) $n->addChild($k, htmlspecialchars((string)$v, ENT_XML1));
    }
    $dom = dom_from_sxml($xml);
    $dom->save(DAYS_XML);
}

function xmlLoadDays(): array {
    if (!file_exists(DAYS_XML)) return [];
    $xml = simplexml_load_file(DAYS_XML);
    $out = [];
    foreach ($xml->day as $d) {
        $out[] = [
            'id'         => (string)$d->id,
            'day_number' => (string)$d->day_number,
            'date'       => (string)$d->date,
            'col_name'   => (string)$d->col_name,
            'active'     => (string)$d->active,
        ];
    }
    return $out;
}

// ── Attendance XML ────────────────────────────────────────────

function xmlMarkAttendance(string $sid, int $dayId, string $colName, string $timestamp): void {
    $records = xmlLoadAttendance();
    // Avoid duplicates
    foreach ($records as $r) {
        if ($r['sid'] === $sid && $r['day_id'] == $dayId) return;
    }
    $records[] = ['sid' => $sid, 'day_id' => $dayId, 'col_name' => $colName, 'scanned_at' => $timestamp];
    xmlSaveAttendance($records);
}

function xmlSaveAttendance(array $records): void {
    $xml = new SimpleXMLElement('<log/>');
    foreach ($records as $r) {
        $n = $xml->addChild('record');
        foreach ($r as $k => $v) $n->addChild($k, htmlspecialchars((string)$v, ENT_XML1));
    }
    $dom = dom_from_sxml($xml);
    $dom->save(ATT_XML);
}

function xmlLoadAttendance(): array {
    if (!file_exists(ATT_XML)) return [];
    $xml = simplexml_load_file(ATT_XML);
    if (!$xml) return [];
    $out = [];
    foreach ($xml->record as $r) {
        $out[] = [
            'sid'        => (string)$r->sid,
            'day_id'     => (string)$r->day_id,
            'col_name'   => (string)$r->col_name,
            'scanned_at' => (string)$r->scanned_at,
        ];
    }
    return $out;
}

function xmlRemoveStudent(string $sid): void {
    $records = xmlLoadAttendance();
    $records = array_values(array_filter($records, fn($r) => $r['sid'] !== $sid));
    xmlSaveAttendance($records);
}

// ── Sync MySQL → XML (full rebuild) ──────────────────────────

function syncXmlFromMySQL(): void {
    try {
        $db   = getDB();
        $days = $db->query("SELECT * FROM days ORDER BY day_number ASC")->fetchAll();
        xmlSaveDays($days);

        $recs = $db->query("SELECT sid, day_id, col_name, scanned_at FROM attendance")->fetchAll();
        xmlSaveAttendance($recs);
    } catch (Exception $e) { /* silent */ }
}

// ── Utility ──────────────────────────────────────────────────

function dom_from_sxml(SimpleXMLElement $xml): DOMDocument {
    $dom = new DOMDocument('1.0', 'UTF-8');
    $dom->preserveWhiteSpace = false;
    $dom->formatOutput = true;
    $dom->loadXML($xml->asXML());
    return $dom;
}
