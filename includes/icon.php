<?php

/* Ikon SVG */

function ikon($nama, $ukuran = 18, $kelas = '')
{
    $jalan = [
        'book-open'       => '<path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>',
        'book'            => '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/>',
        'library'         => '<path d="m16 6 4 14M2 6h4l4 14M6 6v14M12 6v14"/>',
        'search'          => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
        'check'           => '<path d="M20 6 9 17l-5-5"/>',
        'check-circle'    => '<circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/>',
        'x-circle'        => '<circle cx="12" cy="12" r="10"/><path d="m15 9-6 6M9 9l6 6"/>',
        'alert-circle'    => '<circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/>',
        'lock'            => '<rect width="18" height="11" x="3" y="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
        'file-pen'        => '<path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.4 2.6a2 2 0 0 1 3 3L12 15l-4 1 1-4Z"/>',
        'settings'        => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.8-3.8a6 6 0 0 1-7.9 7.9l-6.9 6.9a2.1 2.1 0 0 1-3-3l6.9-6.9a6 6 0 0 1 7.9-7.9l-3.8 3.8Z"/>',
        'layout-dashboard' => '<rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/>',
        'inbox'           => '<path d="M22 12h-6l-2 3h-4l-2-3H2"/><path d="M5.5 5.1 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.5-6.9A2 2 0 0 0 16.8 4H7.2a2 2 0 0 0-1.7 1.1Z"/>',
        'log-out'         => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5"/><path d="M21 12H9"/>',
        'user'            => '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        'users'           => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.9"/><path d="M16 3.1a4 4 0 0 1 0 7.8"/>',
        'menu'            => '<path d="M4 6h16M4 12h16M4 18h16"/>',
        'x'               => '<path d="M18 6 6 18M6 6l12 12"/>',
        'arrow-left'      => '<path d="m12 19-7-7 7-7"/><path d="M19 12H5"/>',
        'arrow-right'     => '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
        'clock'           => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
        'rotate-ccw'      => '<path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/>',
        'plus'            => '<path d="M5 12h14M12 5v14"/>',
        'calendar'        => '<rect width="18" height="18" x="3" y="4" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
        'tag'             => '<path d="M12.6 2H21v8.4a2 2 0 0 1-.6 1.4L11 21.4a2 2 0 0 1-2.8 0l-6.6-6.6a2 2 0 0 1 0-2.8L12.6 2Z"/><path d="M7 7h.01"/>',
    ];

    if (!isset($jalan[$nama])) {
        return '';
    }

    $kelas = $kelas !== '' ? ' ' . htmlspecialchars($kelas) : '';
    return '<svg class="ikon' . $kelas . '" width="' . (int) $ukuran . '" height="' . (int) $ukuran
        . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"'
        . ' stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">'
        . $jalan[$nama] . '</svg>';
}
