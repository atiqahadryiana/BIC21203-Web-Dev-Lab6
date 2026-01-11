<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 6 Q2</title>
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
        th, td {
            border: 1px solid var(--purple-300);
            padding: 10px 12px;
        }
        th {
            background: linear-gradient(90deg, var(--purple-700), var(--purple-500));
            color: #fff;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.08em;
        }
        tr:nth-child(even) td {
            background: rgba(198, 163, 230, 0.2);
        }
        .table-centered td {
            text-align: center;
        }
    </style>
</head>
<body>

<main>
<?php
$students = array(
    array(
        "name" => "Ali",
        "matric" => "B2011111",
        "course" => "BIT21503"
    ),
    array(
        "name" => "Aisyah",
        "matric" => "B2022222",
        "course" => "BIT21503"
    ),
    array(
        "name" => "Ahmad",
        "matric" => "B2033333",
        "course" => "BIT21503"
    )
);
?>

<h2>Students List</h2>

<table class="table-centered">
    <tr>
        <th>Name</th>
        <th>Matric Number</th>
        <th>Course</th>
    </tr>

    <?php foreach ($students as $student) { ?>
    <tr>
        <td><?php echo $student["name"]; ?></td>
        <td><?php echo $student["matric"]; ?></td>
        <td><?php echo $student["course"]; ?></td>
    </tr>
    <?php } ?>

</table>

</main>
</body>
</html>
