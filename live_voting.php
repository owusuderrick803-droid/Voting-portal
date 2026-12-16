<?php
session_start();
$host = "localhost";
$dbname = "voting_system";
$username = "root";
$password = "";

$conn = mysqli_connect($host, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Count total students registered
$total_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM students"))['total'];

// Count total students who have voted (those who appear in president_votes)
$total_voted = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT student_id) as total FROM president_votes"))['total'];

// Calculate percentage
$percentage = $total_students > 0 ? round(($total_voted / $total_students) * 100) : 0;

// Get recent voters
$recent_voters = mysqli_query($conn, "SELECT student_id FROM president_votes ORDER BY vote_id DESC LIMIT 10");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Voting - UPSA</title>
    <meta http-equiv="refresh" content="5">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            min-height: 100vh;
            background-image: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('your-background-url.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            padding: 30px;
        }
        h1 {
            text-align: center;
            color: white;
            font-size: 36px;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        .subtitle {
            text-align: center;
            color: #FFD700;
            font-size: 16px;
            margin-bottom: 30px;
        }
        .stats-row {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        .stat-card {
            background-color: rgba(255,255,255,0.95);
            border-radius: 15px;
            padding: 25px 40px;
            text-align: center;
            box-shadow: 0 8px 32px rgba(0,0,0,0.3);
            min-width: 200px;
        }
        .stat-card h2 {
            font-size: 48px;
            color: #007bff;
            margin-bottom: 5px;
        }
        .stat-card p {
            color: #666;
            font-size: 14px;
        }
        .progress-container {
            background-color: rgba(255,255,255,0.95);
            border-radius: 15px;
            padding: 25px;
            max-width: 800px;
            margin: 0 auto 30px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.3);
        }
        .progress-container h3 {
            color: #333;
            margin-bottom: 15px;
            font-size: 18px;
        }
        .progress-bar-bg {
            background-color: #eee;
            border-radius: 10px;
            height: 30px;
            overflow: hidden;
        }
        .progress-bar-fill {
            background-color: #007bff;
            height: 100%;
            border-radius: 10px;
            transition: width 0.5s;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 14px;
        }
        .recent-voters {
            background-color: rgba(255,255,255,0.95);
            border-radius: 15px;
            padding: 25px;
            max-width: 800px;
            margin: 0 auto;
            box-shadow: 0 8px 32px rgba(0,0,0,0.3);
        }
        .recent-voters h3 {
            color: #333;
            margin-bottom: 15px;
            font-size: 18px;
        }
        .voter-row {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        .voter-row:last-child {
            border-bottom: none;
        }
        .voter-icon {
            width: 40px;
            height: 40px;
            background-color: #007bff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }
        .voter-id {
            font-size: 16px;
            color: #333;
        }
        .voted-badge {
            margin-left: auto;
            background-color: green;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
        }
        .refresh-note {
            text-align: center;
            color: #aaa;
            font-size: 13px;
            margin-top: 20px;
        }
        footer {
            text-align: center;
            color: #aaa;
            margin-top: 30px;
            font-size: 13px;
        }
    </style>
</head>
<body>

    <h1>UPSA Student Voting</h1>
    <p class="subtitle">Live Voting Monitor</p>

    <div class="stats-row">
        <div class="stat-card">
            <h2><?php echo $total_students; ?></h2>
            <p>Total Registered Students</p>
        </div>
        <div class="stat-card">
            <h2><?php echo $total_voted; ?></h2>
            <p>Students Voted</p>
        </div>
        <div class="stat-card">
            <h2><?php echo $total_students - $total_voted; ?></h2>
            <p>Yet to Vote</p>
        </div>
        <div class="stat-card">
            <h2><?php echo $percentage; ?>%</h2>
            <p>Voter Turnout</p>
        </div>
    </div>

    <div class="progress-container">
        <h3>Voting Progress</h3>
        <div class="progress-bar-bg">
            <div class="progress-bar-fill" style="width: <?php echo $percentage; ?>%">
                <?php echo $percentage; ?>%
            </div>
        </div>
    </div>

    <div class="recent-voters">
        <h3>Recent Voters</h3>
        <?php while ($voter = mysqli_fetch_assoc($recent_voters)): ?>
        <div class="voter-row">
            <div class="voter-icon">✓</div>
            <span class="voter-id">Student ID: <?php echo $voter['student_id']; ?></span>
            <span class="voted-badge">Voted</span>
        </div>
        <?php endwhile; ?>
    </div>

    <p class="refresh-note">Page refreshes every 5 seconds</p>
    <footer>UPSA Voting Site &copy; 2023</footer>

</body>
</html>