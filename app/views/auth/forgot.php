<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Lupa Password</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        /* RESET */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', Arial, sans-serif;
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        form {
            background: #fff;
            padding: 30px 25px;
            width: 100%;
            max-width: 400px;
            border-radius: 10px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        form:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .info {
            color: #555;
            font-size: 14px;
            margin-bottom: 15px;
            text-align: center;
            line-height: 1.4;
        }

        label {
            display: block;
            margin: 10px 0 5px;
            color: #444;
            font-weight: 600;
        }

        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        input:focus {
            border-color: #007bff;
            box-shadow: 0 0 6px rgba(0, 123, 255, 0.3);
            outline: none;
        }

        button {
            width: 100%;
            background: #007bff;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 6px;
            margin-top: 15px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s, transform 0.1s;
        }

        button:hover {
            background: #0056b3;
        }

        button:active {
            transform: scale(0.98);
        }

        .success {
            color: #007bff;
            background: #e3f2fd;
            padding: 8px;
            border-radius: 6px;
            font-size: 14px;
            margin-bottom: 15px;
            text-align: center;
        }

        .error {
            color: #e53935;
            background: #ffebee;
            padding: 8px;
            border-radius: 6px;
            font-size: 14px;
            margin-bottom: 15px;
            text-align: center;
        }

        .link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }

        .link a {
            color: #007bff;
            text-decoration: none;
            transition: color 0.3s;
            font-weight: 500;
        }

        .link a:hover {
            color: #0056b3;
            text-decoration: underline;
        }

        /* RESPONSIVE */
        @media (max-width: 480px) {
            body {
                padding: 20px;
            }

            form {
                padding: 25px 20px;
            }

            h2 {
                font-size: 20px;
            }
        }
    </style>
</head>

<body>

    <form method="POST" action="index.php?controller=auth&action=forgot">
        <h2>Lupa Password</h2>

        <p class="info">
            Masukkan email akun kamu. Kami akan mengirimkan tautan reset password jika email ditemukan.
        </p>

        <?php if (!empty($success)): ?>
            <p class="success"><?= htmlspecialchars($success) ?></p>
        <?php elseif (!empty($error)): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <label>Email</label>
        <input type="email" name="username" required placeholder="Masukkan email kamu">

        <button type="submit">Kirim Link Reset</button>

        <div class="link">
            <a href="index.php?controller=auth&action=login">Kembali ke Login</a>
        </div>
    </form>

</body>

</html>