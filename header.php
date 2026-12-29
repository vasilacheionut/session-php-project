<?php
include 'auth.php';
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0f172a">
    <title>Session — Spațiul tău</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">
<div class="min-h-screen">
    <header class="border-b border-slate-800 bg-slate-950">
        <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-4 sm:px-6 lg:flex-row lg:items-center lg:justify-between lg:px-8">
            <a href="dashboard.php" class="inline-flex items-center gap-3 text-white hover:text-white">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-500 text-lg font-bold text-slate-950">S</span>
                <span>
                    <span class="block text-sm font-semibold tracking-wide">SESSION</span>
                    <span class="block text-xs text-slate-400">Spațiul tău personal</span>
                </span>
            </a>
            <div class="menu">
                <?php include 'menu.php'; ?>
            </div>
        </div>
    </header>
    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
