<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aplikasi Modular PHP OOP - Mohamad Faiz Majid</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f4f6f9; color: #333; }
        header { background: #1e293b; color: #fff; padding: 16px 24px; display: flex; justify-content: space-between; align-items: center; }
        header h1 { font-size: 20px; }
        header span { font-size: 13px; color: #94a3b8; }
        .layout { display: flex; min-height: calc(100vh - 110px); }
        nav { width: 230px; background: #0f172a; padding: 20px 0; }
        nav a { display: block; color: #cbd5e1; text-decoration: none; padding: 12px 24px; font-size: 14px; transition: 0.2s; }
        nav a:hover { background: #1e293b; color: #fff; border-left: 4px solid #3b82f6; }
        main { flex: 1; padding: 24px; background: #fff; margin: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        h2 { margin-bottom: 16px; color: #0f172a; border-bottom: 2px solid #e2e8f0; padding-bottom: 8px; }
        table.data-table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        table.data-table th, table.data-table td { border: 1px solid #cbd5e1; padding: 10px 12px; text-align: left; font-size: 14px; }
        table.data-table th { background: #f1f5f9; font-weight: 600; }
        .oop-form table { width: 100%; max-width: 650px; }
        .oop-form td { padding: 8px 6px; vertical-align: top; }
        .oop-form input[type="text"], .oop-form input[type="password"], .oop-form input[type="date"], .oop-form select, .oop-form textarea {
            width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 14px;
        }
        .btn { display: inline-block; padding: 8px 14px; border-radius: 4px; text-decoration: none; font-size: 13px; cursor: pointer; border: none; }
        .btn-primary { background: #2563eb; color: #fff; }
        .btn-warning { background: #d97706; color: #fff; }
        .btn-danger { background: #dc2626; color: #fff; }
        .alert { padding: 10px 14px; margin-bottom: 16px; border-radius: 4px; background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
        footer { background: #1e293b; color: #94a3b8; text-align: center; padding: 14px; font-size: 13px; }
    </style>
</head>
<body>
<header>
    <h1>Aplikasi Modular PHP OOP</h1>
    <span>Mohamad Faiz Majid | NIM: 312510338</span>
</header>
<div class="layout">
    <?php include __DIR__ . "/sidebar.php"; ?>
    <main>
