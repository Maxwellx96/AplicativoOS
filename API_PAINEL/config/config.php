<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'aplicativo');
define('DB_USER', 'root');
define('DB_PASS', '');

define('UPLOAD_DIR', __DIR__ . '../uploads/');
define('UPLOAD_URL','../uploads/');
define("LINK_LOGO", 'https://inforlicit.com.br/wp-content/themes/inforlicit/img/inforlicit.svg');

define('EMPRESA_NOME', 'Inforlicit');
define('EMPRESA_CONTATO', '(82) 2022-8159 / (82) 9 9987-1873');
define('EMPRESA_ENDERECO', 'R. Expedicionário Brasileiro 1929, Cavaco, Arapiraca - AL');

function conectar() {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8',
        DB_USER,
        DB_PASS
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $pdo;
}