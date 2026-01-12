<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>String Manipulations</title>
    <style>
        body {
            font-family: 'lato', sans-serif;
        }
        .container {
            max-width: 1000px;
            margin-left: auto;
            margin-right: auto;
            padding-left: 10px;
            padding-right: 10px;
        }

        h2 {
            font-size: 26px;
            margin: 20px 0;
            text-align: center;
        }
        h2 small {
            font-size: 0.5em;
        }

        .responsive-table {
            list-style: none;
            padding: 0;
        }
        .responsive-table li {
            border-radius: 3px;
            padding: 25px 30px;
            display: flex;
            justify-content: space-between;
            margin-bottom: 25px;
        }
        .responsive-table .table-header {
            background-color: #95A5A6;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }
        .responsive-table .table-row {
            background-color: #ffffff;
            box-shadow: 0px 0px 9px 0px rgba(0,0,0,0.1);
        }
        .responsive-table .col-1 {
            flex-basis: 50%;
        }
        .responsive-table .col-2 {
            flex-basis: 50%;
        }

        @media all and (max-width: 767px) {
            .responsive-table .table-header {
                display: none;
            }
            .responsive-table li {
                display: block;
            }
            .responsive-table .col {
                flex-basis: 100%;
                display: flex;
                padding: 10px 0;
            }
            .responsive-table .col:before {
                color: #6C7A89;
                padding-right: 10px;
                content: attr(data-label);
                flex-basis: 50%;
                text-align: right;
            }
        }

        .header {
            text-align: center;
            margin: 40px 0 20px 0;
        }
        .title {
            font-size: 24px;
            font-weight: bold;
            color: #333;
        }
        .features {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f9f9f9;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .features ul {
            list-style: none;
            padding: 0;
        }
        .features li {
            padding: 10px 0;
            border-bottom: 1px solid #ddd;
        }
        .features li:last-child {
            border-bottom: none;
        }
        .features span {
            font-weight: bold;
            color: #007bff;
        }

        footer {
            text-align: center;
            margin-top: 40px;
            padding: 20px;
            background-color: #f4f4f4;
            font-size: 14px;
            color: #666;
        }
    </style>
</head>
<body>
<?php
$hau = "Holy Angel University";
$name = "JUSTIN BALLAN"; // Define $name for the functions below
?>
<?php include "include/header.php"; ?>
<div class="container">
  <h2>String Manipulations <small>Using PHP String Functions</small></h2>
  <ul class="responsive-table">
    <li class="table-header">
      <div class="col col-1">Operation</div>
      <div class="col col-2">Result</div>
    </li>
    <li class="table-row">
      <div class="col col-1" data-label="Operation">Lowercase</div>
      <div class="col col-2" data-label="Result"><?= strtolower($hau) ?></div>
    </li>
    <li class="table-row">
      <div class="col col-1" data-label="Operation">Uppercase</div>
      <div class="col col-2" data-label="Result"><?= strtoupper($hau) ?></div>
    </li>
    <li class="table-row">
      <div class="col col-1" data-label="Operation">First letter Capitalize</div>
      <div class="col col-2" data-label="Result"><?= ucwords($hau) ?></div>
    </li>
    <li class="table-row">
      <div class="col col-1" data-label="Operation">Character Count</div>
      <div class="col col-2" data-label="Result"><?= strlen($hau) ?></div>
    </li>
    <li class="table-row">
      <div class="col col-1" data-label="Operation">Word Count</div>
      <div class="col col-2" data-label="Result"><?= str_word_count($hau) ?></div>
    </li>
    <li class="table-row">
      <div class="col col-1" data-label="Operation">Remove whitespaces from left</div>
      <div class="col col-2" data-label="Result"><?= ltrim($hau, " ") ?></div>
    </li>
    <li class="table-row">
      <div class="col col-1" data-label="Operation">Remove whitespaces from right</div>
      <div class="col col-2" data-label="Result"><?= rtrim($hau, " ") ?></div>
    </li>
    <li class="table-row">
      <div class="col col-1" data-label="Operation">Remove whitespaces from left and right</div>
      <div class="col col-2" data-label="Result"><?= trim($hau, " ") ?></div>
    </li>
    <li class="table-row">
      <div class="col col-1" data-label="Operation">String replace: Replace "Angel" with "Angeles"</div>
      <div class="col col-2" data-label="Result"><?= str_replace('Angel', 'Angeles', $hau) ?></div>
    </li>
    <li class="table-row">
      <div class="col col-1" data-label="Operation">String ireplace: Ireplace 'University' with 'College'</div>
      <div class="col col-2" data-label="Result"><?= str_ireplace('University', 'College', $hau) ?></div>
    </li>
    <li class="table-row">
      <div class="col col-1" data-label="Operation">String repeat</div>
      <div class="col col-2" data-label="Result"><?= str_repeat($hau, 2) ?></div>
    </li>
  </ul>
</div>
<div class="header">
  <div class="title">Other Built-in Functions</div>
</div>
<div class="features">
  <ul>
    <li>Absolute Value: <span><?= abs(-45) ?></span></li>
    <li>Round to Nearest: <span><?= round(15.7) ?></span></li>
    <li>Square Root: <span><?= sqrt(144) ?></span></li>
    <li>Check if String: <span><?= is_string($name) ? "True" : "False" ?></span></li>
    <li>Find Position: <span><?= strpos($hau, "Angel") ?></span></li>
    <li>Get Data Type: <span><?= gettype($hau) ?></span></li>
    <li>Current Year: <span><?= date("Y") ?></span></li>
    <li>MD5 Hash: <span><?= substr(md5($name), 0, 10) ?>...</span></li>
    <li>Number Format: <span><?= number_format(1250.50, 2) ?></span></li>
  </ul>
</div>
<footer>
    JUSTIN BALLAN | DWEB | 01/12/2026
</footer>
</body>
</html>