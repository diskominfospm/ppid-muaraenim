<?php

return [
    'encoding'         => 'UTF-8',
    'finalize'         => true,
    'ignoreNonStrings' => false,
    'cachePath'        => storage_path('app/purifier'),
    'cacheFileMode'    => 0755,

    'settings' => [
        // Konfigurasi default dipakai oleh helper clean() pada konten statis (editor Trix).
        'default' => [
            'HTML.Doctype'             => 'HTML 4.01 Transitional',
            'HTML.Allowed'             => 'h1,h2,h3,h4,h5,h6,'
                . 'p,br,hr,div[class],span[style],'
                . 'b,strong,i,em,u,s,del,ins,sub,sup,'
                . 'blockquote[class],pre,code,'
                . 'ul,ol,li,'
                . 'a[href|title|class],'
                . 'img[src|alt|width|height|class|style],'
                . 'figure[class],figcaption[class],'
                . 'table,thead,tbody,tfoot,tr,th,td,caption',
            'CSS.AllowedProperties'    => 'font-weight,font-style,text-decoration,text-align,color,background-color',
            'AutoFormat.AutoParagraph' => false,
            'AutoFormat.RemoveEmpty'   => false,
            // Izinkan URI relatif (mis. /storage/konten/...) untuk gambar/lampiran.
            'URI.AllowedSchemes'       => ['http' => true, 'https' => true, 'mailto' => true],
        ],

        // Definisi elemen HTML5 (figure/figcaption) yang dihasilkan editor Trix
        // agar tidak dibuang saat HTML dibersihkan.
        'custom_definition' => [
            'id'  => 'ppid-html5',
            'rev' => 2,
            'debug' => false,
            'elements' => [
                ['figure', 'Block', 'Optional: (figcaption, Flow) | (Flow, figcaption) | Flow', 'Common'],
                ['figcaption', 'Inline', 'Flow', 'Common'],
            ],
        ],

        'test' => [
            'Attr.EnableID' => 'true',
        ],
    ],
];
