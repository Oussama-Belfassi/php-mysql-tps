<?php
// Shared helpers (safe to include several times)
if (!function_exists('h')) {
    function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
}
if (!function_exists('initials')) {
    function initials(string ...$parts): string {
        $out = '';
        foreach ($parts as $p) {
            $p = trim($p);
            if ($p !== '') $out .= mb_strtoupper(mb_substr($p, 0, 1));
        }
        return mb_substr($out ?: '?', 0, 2);
    }
}
if (!function_exists('avatarColor')) {
    // Stable colour derived from a string
    function avatarColor(string $s): string {
        return 'hsl(' . (abs(crc32($s)) % 360) . ',62%,46%)';
    }
}
if (!function_exists('formatSize')) {
    function formatSize(int $bytes): string {
        if ($bytes >= 1048576) return round($bytes / 1048576, 2) . ' Mo';
        if ($bytes >= 1024) return round($bytes / 1024, 1) . ' Ko';
        return $bytes . ' o';
    }
}
