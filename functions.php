
<?php

session_start();

define('DATA_DIR', __DIR__ . '/data');
define('USERS_FILE', DATA_DIR . '/users.json');
define('EXPENSES_DIR', DATA_DIR . '/expenses');

if (!is_dir(DATA_DIR)) {
    mkdir(DATA_DIR, 0775, true);
}

if (!is_dir(EXPENSES_DIR)) {
    mkdir(EXPENSES_DIR, 0775, true);
}

if (!file_exists(USERS_FILE)) {
    file_put_contents(USERS_FILE, '[]');
}


function read_json_file($file) {

    if (!file_exists($file)) {
        return [];
    }

    $content = file_get_contents($file);

    return json_decode($content, true) ?? [];
}


function write_json($file, $data) {

    $json = json_encode(
        $data,
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
    );

    file_put_contents($file, $json, LOCK_EX);
}


function current_user() {

    if (!isset($_SESSION['user_id'])) {
        return null;
    }

    $users = read_json_file(USERS_FILE);

    foreach ($users as $user) {

        if ($user['id'] === $_SESSION['user_id']) {
            return $user;
        }
    }

    return null;
}

function require_login() {

    if (current_user() === null) {

        header('Location: login.php');
        exit;
    }
}

?>
