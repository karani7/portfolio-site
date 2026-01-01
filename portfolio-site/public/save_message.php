<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || !$message) {
    $resp = ['ok'=>false,'error'=>'Validation failed'];
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
        header('Content-Type: application/json');
        echo json_encode($resp);
    } else {
        header('Location: ./?sent=0');
    }
    exit;
}

$dbFile = __DIR__ . '/../data/messages.sqlite';
try {
    $pdo = new PDO('sqlite:' . $dbFile);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("CREATE TABLE IF NOT EXISTS messages (
        id INTEGER PRIMARY KEY,
        name TEXT,
        email TEXT,
        message TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    $stmt = $pdo->prepare('INSERT INTO messages (name,email,message) VALUES (:name,:email,:message)');
    $stmt->execute([':name'=>$name,':email'=>$email,':message'=>$message]);

    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
        header('Content-Type: application/json');
        echo json_encode(['ok'=>true]);
    } else {
        header('Location: ./?sent=1');
    }
} catch (Exception $e) {
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
        header('Content-Type: application/json');
        echo json_encode(['ok'=>false,'error'=>$e->getMessage()]);
    } else {
        header('Location: ./?sent=0');
    }
}
