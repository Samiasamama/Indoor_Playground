<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manager Dashboard</title>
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
            overflow-x: hidden;
        }

        .bar {
            background-color: #293F02;
            width: 100%;
            height: 70px;
        }

        .container {
            display: flex;
            gap: 20px;
            margin: 30px auto;
            width: 95%;
            max-height: 80vh;
            overflow-y: auto;
        }

        .left-panel, .middle-panel, .right-panel {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .left-panel {
            width: 20%;
        }

        .middle-panel {
            width: 45%;
        }

        .right-panel {
            width: 35%;
        }

        .box, .form-box {
            background-color: #D7E0C5;
            padding: 0;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .box h3, .form-box h3 {
            background-color: #293F02;
            color: white;
            padding: 15px;
            margin: 0;
        }

        .box-content {
            padding: 15px;
        }

        .stats-container {
            display: flex;
            gap: 20px;
        }

        .stats-container .box {
            flex: 1;
        }

        .reviews-box {
            max-height: 200px;
            overflow-y: auto;
        }

        .incidents-box {
            max-height: 300px;
            overflow-y: auto;
        }

        button, input[type="submit"] {
            background-color: #293F02;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
            transition: background-color 0.3s;
        }

        button:hover, input[type="submit"]:hover {
            background-color: #3a5205;
        }

        textarea {
            width: 100%;
            height: 100px;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            resize: vertical;
        }

        .popup {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 60%;
            max-width: 600px;
            background-color: #fff;
            padding: 0;
            border-radius: 10px;
            z-index: 9999;
            box-shadow: 0 0 20px rgba(0,0,0,0.2);
            max-height: 80vh;
            overflow-y: auto;
        }

        .popup h4 {
            background-color: #293F02;
            color: white;
            padding: 15px;
            margin: 0;
        }

        .popup-content {
            padding: 20px;
            background-color: #D7E0C5;
        }

        .popup ul {
            list-style: none;
            padding-left: 0;
        }

        .popup ul li {
            margin-bottom: 10px;
            padding: 8px;
            background-color: white;
            border-radius: 5px;
        }

        .popup button {
            float: right;
            margin: 15px;
            width: auto;
        }

        ul {
            list-style: none;
        }

        li {
            margin-bottom: 10px;
            padding: 10px;
            background-color: white;
            border-radius: 5px;
        }
         .logout-btn {
     margin-left: 94.5%;
     margin-top: 20px;
            width: 5%;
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
        <div style="display: flex; align-items:end;"> <!-- Empty div for spacing -->
    <button class="logout-btn" onclick="window.location.href='../controller/logout.php'">Logout</button>
    </div>
<div>
        <h1 style="color:#3a5205 ;margin-left:25px;margin-top:25px; font-size:50px">Welcome to Manger Dashboard</h1>
    </div>
<div class="container">
   

    <!-- Middle Panel (Main Content) -->
    <div class="middle-panel">
        <div class="stats-container">
            <div class="box">
                <h3>Overtime</h3>
                <div class="box-content">
                    <p><?= $overtime ?> hours</p>
                </div>
            </div>

            <div class="box">
                <h3>Fine</h3>
                <div class="box-content">
                    <p><?= $deduction ?> BDT</p>
                </div>
            </div>
        </div>

        <div class="box reviews-box">
            <h3>Reviews from Users</h3>
            <div class="box-content">
                <ul>
                    <?php foreach ($reviews as $review): ?>
                        <li><?= htmlspecialchars($review) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <div class="box incidents-box">
            <h3>Incidents from Staff</h3>
            <div class="box-content">
                <ul>
                    <?php foreach ($incidents as $incident): ?>
                        <li>
                            <strong>Description:</strong> <?= $incident['description'] ?><br>
                            <strong>Resolution:</strong> <?= $incident['resolution'] ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>

    <!-- Right Panel (Forms and Lists) -->
    <div class="right-panel">
        <div class="form-box box">
            <h3>Send Notification</h3>
            <div class="box-content">
                <form method="post" action="../controller/managerDashboardController.php">
                    <textarea name="notification_content" required></textarea>
                    <input type="submit" name="send_notification" value="Send">
                </form>
            </div>
        </div>

        <button onclick="showPopup('userPopup')">See User List</button>
        <button onclick="showPopup('staffPopup')">See Staff List</button>

        <!-- User Email Popup -->
        <div id="userPopup" class="popup">
            <h4>User Emails</h4>
            <div class="popup-content">
                <ul>
                    <?php foreach ($userEmails as $email): ?>
                        <li><?= $email ?></li>
                    <?php endforeach; ?>
                </ul>
                <button onclick="closePopup('userPopup')">Close</button>
            </div>
        </div>

        

        <!-- Staff Email Popup -->
        <div id="staffPopup" class="popup">
            <h4>Staff Emails</h4>
            <div class="popup-content">
                <ul>
                    <?php foreach ($staffEmails as $email): ?>
                        <li><?= $email ?></li>
                    <?php endforeach; ?>
                </ul>
                <button onclick="closePopup('staffPopup')">Close</button>
            </div>
        </div>
    </div>
     <!-- Left Panel (Action Buttons) -->
    <div class="left-panel">
        <button>Make Coupons</button>
        <button>Assign Shift to Staff</button>
        <button>Make Membership Offer</button>
        <button>Give Health Waiver to User</button>
    </div>
</div>

<script>
    function showPopup(id) {
        document.getElementById(id).style.display = 'block';
    }
    function closePopup(id) {
        document.getElementById(id).style.display = 'none';
    }
</script>
</body>
</html>