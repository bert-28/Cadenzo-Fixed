<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . " | CADENZO" : "CADENZO - Musical Instrument Shop"; ?></title>
    <link rel="stylesheet" href="css/style.css">
    <?php if (isset($extra_css)): ?>
        <link rel="stylesheet" href="css/<?php echo $extra_css; ?>">
    <?php endif; ?>
</head>
<body>