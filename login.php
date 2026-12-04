
<?php
session_start();
require_once 'koneksi.php';

// Jika sudah login, langsung ke halaman utama
if (isset($_SESSION['id_login'])) {
    header("Location: index.php");
    exit;
}

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $pesan = "Username dan password wajib diisi!";
    } else {

        $sql = "SELECT id_login, username, password_hash
                FROM login
                WHERE username = ?
                LIMIT 1";

        $stmt = mysqli_prepare($koneksi, $sql);
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);

        mysqli_stmt_bind_result(
            $stmt,
            $id_login,
            $username_db,
            $password_hash
        );

        if (mysqli_stmt_fetch($stmt)) {

            if (password_verify($password, $password_hash)) {

                $_SESSION['id_login'] = $id_login;
                $_SESSION['username'] = $username_db;

                mysqli_stmt_close($stmt);

                header("Location: index.php");
                exit;

            } else {
                $pesan = "Password yang kamu masukkan salah!";
            }

        } else {
            $pesan = "Username tidak ditemukan!";
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Pengguna</title>
</head>
<body>

    <h2>LOGIN PENGGUNA</h2>

    <form method="POST" action="">

        <p>
            <label>Username</label><br>
            <input type="text" name="username"
                   placeholder="Masukkan username"
                   required>
        </p>

        <p>
            <label>Password</label><br>
            <input type="password" name="password"
                   placeholder="Masukkan password"
                   required>
        </p>

        <button type="submit">Login</button>

    </form>

    <p style="color:red;">
        <?= e($pesan); ?>
    </p>

</body>
</html>
