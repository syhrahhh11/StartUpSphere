<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>StartUpSphere</title>

<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">

<link rel="stylesheet" href="<?= base_url('assets/css/auth.css') ?>">

<link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">

<link href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

</head>

<body>

<nav class="landing-navbar">

<div class="container">

<div class="navbar-wrapper">

<!-- Logo -->

<a href="<?= base_url('/') ?>" class="landing-logo">

<img

src="<?= base_url('assets/images/logos/logo.png') ?>"

class="logo-img">

<span>

StartUpSphere

</span>

</a>

<!-- Menu -->

<ul class="landing-menu">

<li>

<a href="<?= base_url('/') ?>">

Home

</a>

</li>

<li>

<a href="<?= base_url('about') ?>">

About

</a>

</li>

<li>

<a href="<?= base_url('solution') ?>">

Solution

</a>

</li>

<li>

<a href="<?= base_url('features') ?>">

Features

</a>

</li>

<li>

<a href="<?= base_url('pricing') ?>">

Pricing

</a>

</li>

</ul>

<!-- Right -->

<div class="landing-right">

<?php if(session()->get('logged_in')): ?>

<a

href="<?= base_url(session()->get('role')) ?>"

class="btn btn-gradient">

Dashboard

</a>

<a

href="<?= base_url('logout') ?>"

class="btn btn-danger">

Logout

</a>

<?php else: ?>

<a

href="<?= base_url('login') ?>"

class="btn btn-gradient">

Login

</a>

<?php endif; ?>

</div>

</div>

</div>

</nav>