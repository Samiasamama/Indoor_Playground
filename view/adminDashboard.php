<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body.bg {
            background-color: #D2EBD3;
            font-family: Arial, sans-serif;
            min-height: 100vh;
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

        .dashboard-container {
            display: flex;
            width: 100%;
            padding: 30px;
        }

        .boxes-container {
            width: 70%;
            display: flex;
            flex-direction: column;
        }

        .buttons-container {
            width: 30%;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            padding-right: 50px;
            padding-top: 20px;
            gap: 20px; /* Added gap between buttons */
        }

        .row {
            display: flex;
            margin-bottom: 40px; /* Increased gap between rows */
            gap: 40px; /* Increased gap between boxes */
        }

        .box {
            background-color: #D7E0C5; /* Changed box body color */
            border-radius: 10px;
            width: 280px; /* Increased box width */
            height: 180px; /* Increased box height */
            text-align: center;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
        }

        .box h3 {
            background-color: #293F02; /* Same as bar color */
            color: white;
            margin: 0;
            padding: 20px; /* Increased padding */
            font-size: 20px; /* Slightly larger font */
        }

        .box .value {
            font-size: 32px; /* Larger value font */
            font-weight: bold;
            color: #333;
            padding: 20px;
            flex-grow: 1;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .action-button {
            background-color: #293F02;
            color: white;
            padding: 15px 25px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            text-align: center;
            width: 250px;
            transition: background-color 0.3s;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }

        .action-button:hover {
            background-color: #3a5205;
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
        <div class="logo">
            <!-- You can add a logo here if needed -->
        </div>
        <div></div> <!-- Empty div for spacing -->
    <button class="logout-btn" onclick="window.location.href='../controller/logout.php'">Logout</button>
    </div>

    <div>
        <h1 style="color:#3a5205 ;margin-left:25px;margin-top:25px; font-size:50px">Welcome to Admin Dashboard</h1>
    </div>

    <div class="dashboard-container">
        <div class="boxes-container">
            <div class="row">
                <div class="box">
                    <h3>Total Earn</h3>
                    <div class="value"><?= $totalEarn ?></div>
                </div>
                <div class="box">
                    <h3>Total Expenses</h3>
                    <div class="value"><?= $totalExpenses ?></div>
                </div>
                <div class="box">
                    <h3>Total Profit</h3>
                    <div class="value"><?= $totalProfit ?></div>
                </div>
            </div>

            <div class="row">
                <div class="box">
                    <h3>Total Staff</h3>
                    <div class="value"><?= $totalStaff ?></div>
                </div>
                <div class="box">
                    <h3>Total Card Payment</h3>
                    <div class="value"><?= $totalCard ?></div>
                </div>
                <div class="box">
                    <h3>Total Mobile Payment</h3>
                    <div class="value"><?= $totalMobile ?></div>
                </div>
            </div>
        </div>

        <div class="buttons-container">
            <a href="addEmployeeView.php" class="action-button">Add New Employee</a>
            <a href="addGamesView.php" class="action-button">Add New Games</a>
        </div>
    </div>
</body>

</html>