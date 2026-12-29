<?php
session_start();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'user';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email invalid.';
    }

    if (strlen($password) < 3) {
        $errors[] = 'Parola trebuie să aibă minim 3 caractere.';
    }

    // verificare existență
    foreach ($_SESSION['users'] ?? [] as $user) {
        if ($user['email'] === $email) {
            $errors[] = 'Email deja folosit.';
            break;
        }
    }

    if (empty($errors)) {
        $_SESSION['users'][] = [
            'email' => $email,
            'password' => $password,
            'role' => $role
        ];

        $_SESSION['logs'][] = [
            'email' => $email,
            'action' => 'Înregistrare cont',
            'time' => date('Y-m-d H:i:s')
        ];

        $_SESSION['auth'] = $email;
        header('Location: dashboard.php');
        exit;
    }
}
?>

<?php include 'public_header.php'; ?>

<div class="form-container">

<div class="mb-6">
    <p class="mb-2 text-xs font-semibold uppercase tracking-[0.16em] text-teal-700">Începe acum</p>
    <h1>Creează un cont</h1>
    <p class="text-sm leading-6 text-slate-500">Completează datele de mai jos pentru a-ți crea contul.</p>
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
        <input type="password" name="password" autocomplete="new-password" placeholder="Cel puțin 3 caractere" required>
    </label>

    <label class="block">Rol
        <select name="role">
            <option value="user">Utilizator</option>
            <option value="admin">Administrator</option>
        </select>
    </label>

    <button type="submit" class="w-full">Înregistrează-te</button>
</form>

<p class="mt-6 border-t border-slate-100 pt-5 text-center text-sm text-slate-500">Ai deja cont? <a class="font-semibold" href="login.php">Autentificare</a></p>

</div>

<?php include 'public_footer.php'; ?>
