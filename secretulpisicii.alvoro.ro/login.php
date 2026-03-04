<?php
session_start();
require_once __DIR__ . '/config.php';

// Dacă e deja logat, redirect direct
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: admin.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';

    if ($password === ADMIN_PASS) {
        session_regenerate_id(true); // Protecție session fixation
        $_SESSION['admin_logged_in'] = true;
        header('Location: admin.php');
        exit;
    } else {
        // Delay de 1s să descurajeze brute force
        sleep(1);
        $error = 'Parolă incorectă.';
    }
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login – Secretul Pisicii</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: Inter, Arial, sans-serif;
            background: #f3f4f6;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            background: #fff;
            padding: 2.5rem;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,.1);
            width: 100%;
            max-width: 380px;
        }
        .logo { text-align: center; font-size: 3rem; margin-bottom: 0.5rem; }
        h1 { text-align: center; font-size: 1.4rem; font-weight: 800; color: #1f2937; margin-bottom: 0.25rem; }
        p { text-align: center; color: #6b7280; font-size: 0.85rem; margin-bottom: 1.75rem; }
        input[type="password"] {
            width: 100%;
            padding: 0.85rem 1rem;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            font-size: 1rem;
            outline: none;
            margin-bottom: 1rem;
            text-align: center;
            letter-spacing: 0.15em;
            transition: border-color 0.2s;
        }
        input[type="password"]:focus { border-color: #eb2571; box-shadow: 0 0 0 3px rgba(235,37,113,.1); }
        button {
            width: 100%;
            padding: 0.85rem;
            background: #eb2571;
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s;
        }
        button:hover { background: #c91e57; }
        .error {
            color: #dc2626;
            background: #fee2e2;
            border: 1px solid #fecaca;
            border-radius: 8px;
            padding: 0.6rem 1rem;
            text-align: center;
            font-size: 0.875rem;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="logo">😻</div>
        <h1>Admin Panel</h1>
        <p>Secretul Pisicii — Zonă Restricționată</p>

        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="password" name="password" placeholder="••••••••" autofocus required>
            <button type="submit">Intră</button>
        </form>
    </div>
</body>
</html>