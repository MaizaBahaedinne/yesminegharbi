<?php
/** Icône au trait dans un cercle sauge. Attend $name. */
$paths = [
    'user'      => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6.5 8-6.5s8 2.5 8 6.5"/>',
    'users'     => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.6 2.900-5.500 6.500-5.500s6.500 1.900 6.500 5.500M16 4.800a3.500 3.500 0 0 1 0 6.400M18 14.800c2.200.700 3.500 2.500 3.500 5.200"/>',
    'building'  => '<path d="M5 21V4h9v17M14 9h5v12M3 21h18M8 8h3M8 12h3M8 16h3"/>',
    'megaphone' => '<path d="M4 10v4h3l9 5V5l-9 5zM19.500 9.500a4 4 0 0 1 0 5M8 14.500V20h3"/>',
    'target'    => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1"/>',
    'cap'       => '<path d="M2 9l10-5 10 5-10 5zM6 11.500V17c3.500 2.700 8.500 2.700 12 0v-5.500M22 9v6"/>',
    'mail'      => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3.500 7l8.500 6 8.500-6"/>',
    'chat'      => '<path d="M4 5h16v11H11l-5 4v-4H4zM8 9h8M8 12h5"/>',
    'file'      => '<path d="M6 3h8l4 4v14H6zM14 3v4h4M9 12h6M9 16h6"/>',
    'check'     => '<rect x="4" y="4" width="16" height="16" rx="3"/><path d="M8 12.500l3 3 5-6.500"/>',
    'edit'      => '<path d="M4 20l1-4L16 5l3 3L8 19zM13.500 7.500l3 3"/>',
    'download'  => '<path d="M12 4v11M7.500 11l4.500 4.500 4.500-4.500M4 20h16"/>',
    'book'      => '<path d="M12 6c-2.500-1.700-5.500-2-9-1.500V19c3.500-.500 6.500-.200 9 1.500 2.500-1.700 5.500-2 9-1.500V4.500C17.500 4 14.500 4.300 12 6zM12 6v14.500"/>',
    'video'     => '<rect x="3" y="6" width="12" height="12" rx="2"/><path d="M15 10.500l6-3.500v10l-6-3.500"/>',
    'route'     => '<circle cx="6" cy="18" r="2.500"/><circle cx="18" cy="6" r="2.500"/><path d="M8.500 18H15a3 3 0 0 0 0-6H9a3 3 0 0 1 0-6h6.500"/>',
    'box'       => '<path d="M12 3l8 4.500v9L12 21l-8-4.500v-9zM4 7.500l8 4.500 8-4.500M12 12v9"/>',
    'home'      => '<path d="M4 11l8-7 8 7v9h-5v-6H9v6H4z"/>',
    'quote'     => '<path d="M10 7H5v6h5zM10 13c0 2.500-1.500 4-4 4.500M19 7h-5v6h5zM19 13c0 2.500-1.500 4-4 4.500"/>',
    'gear'      => '<path d="M4 7h9M17 7h3M4 17h3M11 17h9"/><circle cx="15" cy="7" r="2"/><circle cx="9" cy="17" r="2"/>',
    'link'      => '<path d="M10 14a4 4 0 0 0 5.700 0l3-3A4 4 0 0 0 13 5.300l-1 1M14 10a4 4 0 0 0-5.700 0l-3 3A4 4 0 0 0 11 18.700l1-1"/>',
    'bell'      => '<path d="M6 16V11a6 6 0 0 1 12 0v5l1.500 2h-15zM10 21h4"/>',
    'menu'      => '<path d="M4 7h16M4 12h16M4 17h16"/>',
];
?><span class="p-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><?= $paths[$name] ?? $paths['file'] ?></svg></span>
