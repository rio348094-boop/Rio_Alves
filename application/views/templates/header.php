<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Repair Shop Management System</title>
    <link rel="stylesheet" href="<?php echo base_url('assets/css/bootstrap.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/css/style.css'); ?>">
</head>
<body>
<nav class="navbar navbar-default">
    <div class="container-fluid">
        <div class="navbar-header">
            <a class="navbar-brand" href="<?php echo base_url(); ?>">Car Repair Shop</a>
        </div>
        <div class="collapse navbar-collapse">
            <ul class="nav navbar-nav">
                <li><a href="<?php echo base_url('dashboard'); ?>">Dashboard</a></li>
                <li><a href="<?php echo base_url('customers'); ?>">Customers</a></li>
                <li><a href="<?php echo base_url('jobsheets'); ?>">Job Sheets</a></li>
                <li><a href="<?php echo base_url('inventory'); ?>">Inventory</a></li>
                <li><a href="<?php echo base_url('complaints'); ?>">Complaints</a></li>
                <li><a href="<?php echo base_url('invoices'); ?>">Invoices</a></li>
                <li><a href="<?php echo base_url('staff'); ?>">Staff</a></li>
                <li><a href="<?php echo base_url('tools'); ?>">Tools & Equipment</a></li>
            </ul>
            <ul class="nav navbar-nav navbar-right">
                <li><a href="<?php echo base_url('logout'); ?>">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>
<div class="container-fluid">
