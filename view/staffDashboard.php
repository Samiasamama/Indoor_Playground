<?php

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Staff Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body.bg {
            background-color: #D2EBD3;
            font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .bar {
            background-color: #293F02;
            width: 100%;
            height: 70px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }

        .dashboard {
            display: flex;
            width: 90%;
            margin-top: 30px;
            gap: 20px;
        }

        .left-side, .right-side {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .left-side {
            width: 40%;
        }

        .right-side {
            width: 60%;
        }

        .box {
            background-color: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.15);
        }

        .box h3 {
            color: #293F02;
            margin-bottom: 10px;
        }

        .incident-form textarea {
            width: 100%;
            height: 80px;
            padding: 10px;
            border-radius: 5px;
            resize: none;
        }

        .incident-form input[type="submit"] {
            background-color: #293F02;
            color: white;
            padding: 10px 20px;
            border: none;
            margin-top: 10px;
            cursor: pointer;
            border-radius: 5px;
        }

        .shift-item {
            margin-bottom: 8px;
            font-weight: bold;
        }
        
        .logout-btn {
            background-color: red;
            color: #293F02;
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }
        
        .logout-btn:hover {
            background-color:rgb(85, 6, 6);
        }
    </style>
</head>
<body class="bg">

<div class="bar">
    <div></div> <!-- Empty div for spacing -->
    <button class="logout-btn" onclick="window.location.href='../controller/logout.php'">Logout</button>
</div>

<div>
        <h1 style="color:#3a5205 ;margin-left:25px;margin-top:25px; font-size:50px">Welcome to Staff Dashboard</h1>
    </div>
<div class="dashboard">
    <div class="left-side">
        <div class="box">
            <h3>Overtimes</h3>
            <p><?= $overtime ?> hours</p>
        </div>
        <div class="box">
            <h3>Fine</h3>
            <p><?= $deduction ?> BDT</p>
        </div>
        <div class="box">
            <h3>Report Incident</h3>
            <form class="incident-form" method="post" action="../controller/staffDashboardController.php">
                <textarea name="description" required></textarea>
                <input type="submit" name="submit_incident" value="Submit">
            </form>
        </div>
    </div>

    <div class="right-side">
        <div class="box">
            <h3>Shifts</h3>
            <?php foreach ($shifts as $shift): ?>
                <div class="shift-item"><?= $shift['START_TIME'] ?> - <?= $shift['END_TIME'] ?></div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

</body>
</html>