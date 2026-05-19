<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Menggunakan null coalescing operator (??) agar lebih ringkas -->
    <title><?= $title ?? 'Dashboard'; ?> - Sistem Perpustakaan</title>

    <!-- Bootstrap CSS untuk utilitas layout dan komponen -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Pastikan path CSS benar, jika di dalam folder pages/ maka ../assets sudah benar -->
    <link rel="stylesheet" href="../assets/style.css">
    <!-- Font Awesome untuk ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body {
            margin: 0;
            background-color: #f8fafc;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }

        /* Wrapper untuk konten utama setelah sidebar */
        .main-wrapper {
            margin-left: 260px;
            width: calc(100% - 260px);
            min-height: 100vh;
        }
    </style>
</head>
<body>
    <!-- 
      Penting: Tag <body> jangan ditutup di sini. 
      Nanti sidebar akan muncul di bawah sini, 
      lalu konten utama, dan terakhir </body> ada di footer.php 
    -->