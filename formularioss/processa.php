<?php
session_start();

$fields = ['nome','email','telefone','cpf','endereco','cidade','estado','cep','data_nascimento','login'];
$errors = [];
$old = [];

foreach ($fields as $f) {
    $old[$f] = $_POST[$f] ?? '';
    if (empty(trim($old[$f]))) {
        $errors[$f] = 'Campo obrigatório';
    } else {
        if ($f === 'email' && !filter_var($old[$f], FILTER_VALIDATE_EMAIL)) {
            $errors[$f] = 'Email inválido';
        }

    }
}

if ($errors) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $old;
    header('Location: index.php');
    exit;
}

// Montar linha de registro, campos separados por |
$line = implode('|', array_map(fn($v) => str_replace(["\r", "\n"], ' ', $v), $old));

// Escrever no arquivo TXT
$file = 'cadastros.txt';
$content = (file_exists($file) ? file_get_contents($file) . "\n" : '') . $line . '_';
file_put_contents($file, $content);

$_SESSION['success'] = true;
header('Location: index.php');
exit;
