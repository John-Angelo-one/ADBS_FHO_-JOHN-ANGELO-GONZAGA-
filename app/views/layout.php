<?php
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>HRMIS — Starter</title>
  <link rel="stylesheet" href="/css/bootstrap.min.css">
  <style> body { padding-top: 70px; } </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <div class="container">
    <a class="navbar-brand" href="/">HRMIS</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto">
         <li class="nav-item"><a class="nav-link" href="/?route=employees">Employees</a></li>
         <li class="nav-item"><a class="nav-link" href="/?route=employees_add">Add Employee</a></li>
      </ul>
      <ul class="navbar-nav">
        <?php if (Auth::check()): ?>
          <li class="nav-item"><span class="nav-link">Hello <?=htmlspecialchars($_SESSION['username'])?></span></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="#">Login</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<div class="container">
  <?php if ($msg = flash('success')): ?>
    <div class="alert alert-success"><?=htmlspecialchars($msg)?></div>
  <?php endif; ?>
  <?php if ($err = flash('error')): ?>
    <div class="alert alert-danger"><?=htmlspecialchars($err)?></div>
  <?php endif; ?>
