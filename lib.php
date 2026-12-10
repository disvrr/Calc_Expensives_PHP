<?php
declare(strict_types=1);
 
session_start();

function page_header(): void
{
    function page_header(string $title, ?array $user = null): void
{
    echo '<!doctype html><html lang="uk"><head><meta charset="utf-8">'
       . '<meta name="viewport" content="width=device-width, initial-scale=1">'
       . '<title>' . e($title) . '</title>'
       . '<style>
            body{font-family:system-ui,sans-serif;max-width:640px;margin:2rem auto;padding:0 1rem;color:#222}
            h1{font-size:1.5rem} form{display:grid;gap:.6rem;margin:1rem 0}
            input,button{padding:.5rem;font-size:1rem} button{cursor:pointer}
            table{width:100%;border-collapse:collapse} th,td{padding:.5rem;border-bottom:1px solid #ddd;text-align:left}
            td.num,th.num{text-align:right} .err{background:#fde8e8;color:#9b1c1c;padding:.6rem;border-radius:4px}
            .ok{background:#e6f4ea;color:#1e6b34;padding:.6rem;border-radius:4px}
            .top{display:flex;justify-content:space-between;align-items:center}
          </style></head><body>';
    echo '<div class="top"><h1>' . e($title) . '</h1>';
    if ($user) {
        echo '<span>' . e($user['username']) . ' · <a href="logout.php">Вийти</a></span>';
    }
    echo '</div>';
}
}

function page_footer(): void
{
    echo '</body></html>';
}