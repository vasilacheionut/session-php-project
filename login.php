<?php
session_start();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (isset($_SESSION['users'])) {
        foreach ($_SESSION['users'] as $user) {
            if ($user['email'] === $email && $user['password'] === $password) {
                $_SESSION['auth'] = $email;

                // remember me
                if (isset($_POST['remember'])) {
                    setcookie('remember_me', $email, time() + (86400 * 7), "/");
                }

                $_SESSION['logs'][] = [
                    'email' => $email,
                    'action' => 'Autentificare cu succes',
                    'time' => date('Y-m-d H:i:s')
                ];

                header('Location: dashboard.php');
                exit;
            }
        }
    }

    $errors[] = 'Email sau parolă incorecte.';
}
?>

<?php include 'public_header.php'; ?>

<div class="form-container">
<div class="mb-6">
    <p class="mb-2 text-xs font-semibold uppercase tracking-[0.16em] text-teal-700">Bine ai revenit</p>
    <h1>Autentificare</h1>
    <p class="text-sm leading-6 text-slate-500">Introdu datele contului pentru a continua.</p>
</div>

<?php if (!empty($errors)): ?>
    <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700" role="alert">
        <?php foreach ($errors as $e) echo "<p>$e</p>"; ?>
    </div>
<?php endif; ?>

<form method="POST" class="space-y-5">
    <label class="block">Email
        <input type="email" name="email" autocomplete="email" placeholder="nume@exemplu.ro" required>
    </label>

    <label class="block">Parolă
        <input type="password" name="password" autocomplete="current-password" placeholder="Parola contului tău" required>
    </label>

    <label class="flex items-center gap-2 font-medium text-slate-600">
        <input type="checkbox" name="remember" class="h-4 w-4"> Ține-mă minte
    </label>

    <button type="submit" class="w-full">Autentificare</button>
</form>

<p class="mt-6 border-t border-slate-100 pt-5 text-center text-sm text-slate-500">Nu ai cont? <a class="font-semibold" href="register.php">Înregistrează-te</a></p>

</div>

<?php include 'public_footer.php'; ?>
