<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 6 Q3</title>
    <style>
        :root {
            --purple-900: #3b0a57;
            --purple-700: #5b2a86;
            --purple-500: #7d3ec6;
            --purple-300: #c8a7e8;
            --purple-100: #f5edfd;
            --ink: #2d1435;
            --card: rgba(255, 255, 255, 0.86);
        }
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            padding: 32px 16px;
            min-height: 100vh;
            background: radial-gradient(circle at top left, #f8efff 0%, #e5d2f5 40%, #c59ae6 70%, #9059c7 100%);
            color: var(--ink);
            font-family: "Trebuchet MS", "Gill Sans", "Gill Sans MT", Calibri, sans-serif;
        }
        main {
            max-width: 760px;
            margin: 0 auto;
            background: var(--card);
            border: 1px solid var(--purple-300);
            border-radius: 16px;
            padding: 24px 28px;
            box-shadow: 0 12px 30px rgba(59, 10, 87, 0.2);
        }
        h2 {
            margin: 0 0 16px;
            color: var(--purple-900);
            letter-spacing: 0.5px;
        }
        .stat {
            margin: 0 0 10px;
            padding: 10px 12px;
            background: var(--purple-100);
            border: 1px solid var(--purple-300);
            border-radius: 10px;
        }
        .stat strong {
            color: var(--purple-700);
        }
    </style>
</head>
<body>

<main>
<?php
function calculateArea($length, $width) {
    return $length * $width;
}

$length = 10;
$width  = 5;
$area   = calculateArea($length, $width);
?>

<h2>Rectangle Area Calculation</h2>

<p class="stat">Length: <?php echo $length; ?></p>
<p class="stat">Width: <?php echo $width; ?></p>
<p class="stat"><strong>Area of Rectangle: <?php echo $area; ?></strong></p>

</main>
</body>
</html>
