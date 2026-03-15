<?php
session_start();


if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header('Location: products.php');
    exit;
}

$error = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');


    $valid_username = 'user';
    $valid_password = 'alafia123';
    // ---------------------------------------

    if ($username === $valid_username && $password === $valid_password) {
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $username;
        header('Location: products.php');
        exit;
    } else {
        $error = 'اسم المستخدم أو كلمة المرور غير صحيحة. حاول مجدداً.';
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alafia Medical Store – تسجيل الدخول</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
    <style>

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --teal:    #1abc9c;
            --teal-dk: #148f77;
            --navy:    #1a2e4a;
            --navy-lt: #234567;
            --white:   #ffffff;
            --gray:    #f4f7fb;
            --red:     #e74c3c;
            --shadow:  0 8px 32px rgba(26,44,74,0.13);
        }

        body {
            font-family: 'Cairo', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #e8f8f5 0%, #d0f0ea 40%, #c8e6f5 100%);
            padding: 20px;
            position: relative;
            overflow: hidden;
        }


        body::before, body::after {
            content: '';
            position: fixed;
            border-radius: 50%;
            opacity: .18;
        }
        body::before {
            width: 420px; height: 420px;
            background: var(--teal);
            top: -120px; left: -120px;
        }
        body::after {
            width: 320px; height: 320px;
            background: var(--navy);
            bottom: -100px; right: -80px;
        }


        .card {
            background: var(--white);
            border-radius: 24px;
            box-shadow: var(--shadow);
            width: 100%;
            max-width: 420px;
            padding: 48px 40px 40px;
            position: relative;
            z-index: 1;
            animation: fadeUp .5s ease both;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }


        .logo-wrap {
            text-align: center;
            margin-bottom: 28px;
        }
        .logo-wrap img {
            width: 160px;
            height: auto;
            display: block;
            margin: 0 auto 6px;
        }
        .logo-wrap p {
            font-size: 13px;
            color: #7f8c8d;
            letter-spacing: .5px;
        }


        .divider {
            height: 2px;
            background: linear-gradient(90deg, var(--teal), var(--navy));
            border-radius: 4px;
            margin-bottom: 28px;
        }


        label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 6px;
        }

        .input-wrap {
            position: relative;
            margin-bottom: 18px;
        }

        .input-wrap .icon {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 18px;
            color: var(--teal);
            pointer-events: none;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px 42px 12px 14px;
            border: 1.8px solid #dce8f0;
            border-radius: 10px;
            font-family: 'Cairo', sans-serif;
            font-size: 14px;
            color: var(--navy);
            background: var(--gray);
            outline: none;
            transition: border-color .25s, box-shadow .25s;
            direction: rtl;
        }
        input:focus {
            border-color: var(--teal);
            box-shadow: 0 0 0 3px rgba(26,188,156,.15);
            background: var(--white);
        }


        .error-box {
            background: #fdf2f2;
            border: 1.5px solid #f5c6c6;
            color: var(--red);
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 13px;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
            animation: shake .3s ease;
        }
        @keyframes shake {
            0%,100%{ transform:translateX(0) }
            25%{ transform:translateX(-6px) }
            75%{ transform:translateX(6px) }
        }


        .btn-login {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, var(--teal) 0%, var(--teal-dk) 100%);
            color: var(--white);
            font-family: 'Cairo', sans-serif;
            font-size: 16px;
            font-weight: 700;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            letter-spacing: .5px;
            transition: transform .15s, box-shadow .15s;
            box-shadow: 0 4px 16px rgba(26,188,156,.35);
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(26,188,156,.45);
        }
        .btn-login:active { transform: translateY(0); }


        .hint {
            text-align: center;
            margin-top: 18px;
            font-size: 12px;
            color: #aab;
        }
        .hint span { color: var(--teal); font-weight: 700; }
    </style>
</head>
<body>

<div class="card">


    <div class="logo-wrap">
        <img src="logoo.jpg" alt="Alafia Medical Store Logo">
        <p>نظام إدارة المنتجات الطبية</p>
    </div>

    <div class="divider"></div>


    <?php if ($error): ?>
        <div class="error-box">
            <span>⚠️</span>
            <span><?= htmlspecialchars($error) ?></span>
        </div>
    <?php endif; ?>


    <form method="POST" action="login.php">

        <label for="username">اسم المستخدم</label>
        <div class="input-wrap">
            <span class="icon">👤</span>
            <input
                type="text"
                id="username"
                name="username"
                placeholder="أدخل اسم المستخدم"
                value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                required
                autocomplete="username"
            >
        </div>

        <label for="password">كلمة المرور</label>
        <div class="input-wrap">
            <span class="icon">🔒</span>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="أدخل كلمة المرور"
                required
                autocomplete="current-password"
            >
        </div>

        <button type="submit" class="btn-login">تسجيل الدخول →</button>

    </form>

 

</div>

</body>
</html>
