<?php
// Connexion a la base + fonctions communes
session_start();
$dsn  = getenv('PETSTYLE_DSN') ?: 'mysql:host=localhost;dbname=db_boutique;charset=utf8mb4';
$pdo  = new PDO($dsn, 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                                   PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
// URL de base du projet (fonctionne a la racine ou dans htdocs/petstyle)
$dir  = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
define('BASE', rtrim(preg_replace('#/admin$#', '', $dir), '/') . '/');

function q($sql, $p = []) { global $pdo; $s = $pdo->prepare($sql); $s->execute($p); return $s; }
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function dt($v) { return number_format((float)$v, 3, ',', ' ') . ' DT'; }
function prix_final($p) { return round($p['prix'] * (100 - $p['promo']) / 100, 3); }
function user() { return $_SESSION['user'] ?? null; }
function redirect($url) { header('Location: ' . BASE . $url); exit; }
function flash($m = null) {
    if ($m !== null) { $_SESSION['flash'] = $m; return; }
    $f = $_SESSION['flash'] ?? ''; unset($_SESSION['flash']); return $f;
}
function exiger_connexion() { if (!user()) { flash('Connectez-vous d\'abord.'); redirect('login.php'); } }
function exiger_admin() {
    exiger_connexion();
    // le role est relu dans la base a chaque page
    $r = q('SELECT role FROM utilisateurs WHERE idUtilisateur=?', [user()['id']])->fetchColumn();
    if ($r !== 'admin') { http_response_code(403); exit('Acces refuse'); }
}
// Protection CSRF
function jeton() { return $_SESSION['jeton'] ??= bin2hex(random_bytes(16)); }
function champ_jeton() { return '<input type="hidden" name="jeton" value="' . jeton() . '">'; }
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals(jeton(), $_POST['jeton'] ?? '')) {
    http_response_code(400); exit('Formulaire expire, revenez en arriere et rechargez la page.');
}
// Notification e-mail : envoi si un serveur mail existe, sinon trace dans emails.log
function notifier($email, $sujet, $message) {
    @mail($email, $sujet, $message, 'From: contact@petstyle.tn');
    file_put_contents(__DIR__ . '/emails.log', date('Y-m-d H:i') . " | $email | $sujet | $message\n", FILE_APPEND);
}
function image($p) {
    $i = $p['imageURL'] ?? '';
    return $i ? BASE . $i : BASE . 'assets/produit.svg';
}
