<?php

function buildTrackingName(array $parts): string
{
    $clean = array_map(function ($p) {
        $p = trim((string) $p);
        $p = preg_replace('/[^A-Za-z0-9]+/', '-', $p);
        $p = trim($p, '-');
        return $p !== '' ? $p : 'NA';
    }, $parts);

    return implode('_', $clean);
}
