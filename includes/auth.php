<?php
// Manejo de autenticación simple con usuarios definidos en código
if (session_status() === PHP_SESSION_NONE) session_start();

// Usuarios definidos en el código (cambiar/añadir según convenga)
$USERS = [
    [
        'email' => 'admin@example.com',
        'name' => 'Administrador',
        // contraseña: adminpass
        'password_hash' => password_hash('adminpass', PASSWORD_DEFAULT),
        'role' => 'admin'
    ],
    [
        'email' => 'user@example.com',
        'name' => 'Usuario',
        // contraseña: userpass
        'password_hash' => password_hash('userpass', PASSWORD_DEFAULT),
        'role' => 'user'
    ]
];

function login_user($email, $password) {
    global $USERS;
    foreach ($USERS as $u) {
        if (strcasecmp($u['email'], $email) === 0 && password_verify($password, $u['password_hash'])) {
            // Guardamos solo lo necesario en sesión
            $_SESSION['user'] = [
                'email' => $u['email'],
                'name' => $u['name'],
                'role' => $u['role']
            ];
            return true;
        }
    }
    return false;
}

function logout_user() {
    if (session_status() === PHP_SESSION_NONE) session_start();
    unset($_SESSION['user']);
    session_regenerate_id(true);
}

function is_logged_in() {
    return !empty($_SESSION['user']);
}

function current_user() {
    return $_SESSION['user'] ?? null;
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function require_admin() {
    if (!is_logged_in() || (current_user()['role'] ?? '') !== 'admin') {
        header('Location: index.php');
        exit;
    }
}

?>
