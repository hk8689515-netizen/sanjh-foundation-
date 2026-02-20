<?php
// admin/_header.php
require_once __DIR__.'/../server/lib/auth.php';
require_admin();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin — Sanjh Foundation</title>
  <link rel="stylesheet" href="/admin/admin.css">
</head>
<body>
<div class="topbar">
  <div class="wrap">
    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
      <div style="font-weight:900">Sanjh Foundation — Admin Panel</div>
      <div class="nav" style="margin-left:auto">
        <a href="/admin/dashboard.php">Dashboard</a>
        <a href="/admin/donors.php">Donors</a>
        <a href="/admin/volunteers.php">Volunteers</a>
        <a href="/admin/projects.php">Projects</a>
        <a href="/admin/gallery.php">Gallery</a>
        <a href="/admin/contacts.php">Contacts</a>
        <a href="/admin/logout.php">Logout</a>
      </div>
    </div>
  </div>
</div>
<div class="wrap">
