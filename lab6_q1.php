<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 6 Q1</title>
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
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border: 1px solid var(--purple-300);
        }
        td {
            border: 1px solid var(--purple-300);
            padding: 10px 12px;
        }
        tr:nth-child(even) td {
            background: rgba(198, 163, 230, 0.2);
        }
        td:first-child {
            font-weight: 600;
            color: #4a1d6a;
            width: 40%;
        }
    </style>
</head>
<body>

<main>
<?php
$name   = "Siti Nuratiqah Adryiana Binti Mohammad Adli";
$matric = "DI230013";
$course = "Web Development";
$year   = "Year 2";
$address= "Terengganu, Malaysia";
?>

<h2>Student Details</h2>

<table>
    <tr>
        <td>Name</td>
        <td><?php echo $name; ?></td>
    </tr>
    <tr>
        <td>Matric Number</td>
        <td><?php echo $matric; ?></td>
    </tr>
    <tr>
        <td>Course</td>
        <td><?php echo $course; ?></td>
    </tr>
    <tr>
        <td>Year of Study</td>
        <td><?php echo $year; ?></td>
    </tr>
    <tr>
        <td>Address</td>
        <td><?php echo $address; ?></td>
    </tr>
</table>

</main>
</body>
</html>
