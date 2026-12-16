<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

$host = "localhost";
$dbname = "voting_system";
$username = "root";
$password = "";

$conn = mysqli_connect($host, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (!isset($_SESSION["index_number"])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION["index_number"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $candidate_id = $_POST["candidate"] ?? null;

    if ($candidate_id === null) {
        die("No candidate was selected.");
    }

    $sql = "INSERT INTO electoral_commissioner_votes (student_id, candidate_id) VALUES ('$student_id', '$candidate_id')";
    if (mysqli_query($conn, $sql)) {
        header("Location: womens_commissioner.php");
        exit();
    }

    die("Voting failed: " . mysqli_error($conn));
}

$sql = "SELECT * FROM electoral_commissioner_candidates";
$result = mysqli_query($conn, $sql);

if ($result === false) {
    die("Failed to load candidates: " . mysqli_error($conn));
}

$candidates = mysqli_fetch_all($result, MYSQLI_ASSOC);
$placeholder_count = max(0, 4 - count($candidates));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="upsa-favi.png">

    <title>Electoral Commissioner</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            min-height: 100vh;
            background-image: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://upsa.edu.gh/wp-content/uploads/2021/06/campus-13.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            padding: 30px 30px 100px;
        }
        .page-title { text-align: center; color: darkblue; font-size: 36px; font-weight: bold; margin-bottom: 5px; text-transform: uppercase; }
        .position-title { text-align: center; color: #FFD700; font-size: 24px; font-weight: bold; margin-bottom: 10px; }
        .subtitle { text-align: center; color: #ddd; margin-bottom: 10px; font-size: 15px; }
        .progress { text-align: center; color: #aaa; margin-bottom: 30px; font-size: 13px; }
        .instruction { text-align: center; color: #FFD700; font-size: 15px; margin-bottom: 25px; font-style: italic; }
        .candidates-row { display: flex; flex-wrap: wrap; justify-content: center; gap: 20px; margin-bottom: 30px; }
        .candidate-card { background-color: rgba(255,255,255,0.95); border-radius: 12px; padding: 15px; text-align: center; width: 240px; box-shadow: 0 8px 24px rgba(0,0,0,0.25); transition: transform 0.2s, border 0.2s; border: 2px solid transparent; }
        .candidate-card:hover { transform: scale(1.01); border-color: #007bff; }
        .candidate-card img { width: 180px; height: 180px; object-fit: cover; border-radius: 10px; background-color: #eee; display: block; margin: 0 auto; }
        .candidate-placeholder { border-style: dashed; border-color: rgba(0, 123, 255, 0.45); }
        .placeholder-photo { width: 180px; height: 180px; display: flex; align-items: center; justify-content: center; margin: 0 auto; border-radius: 10px; background-color: #e9eef5; color: #667085; font-size: 14px; }
        .candidate-card h3 { margin-top: 12px; font-size: 18px; color: #333; }
        .placeholder-note { margin-top: 10px; color: #667085; font-size: 13px; }
        .radio-label { display: flex; align-items: center; justify-content: center; gap: 8px; font-size: 13px; font-weight: bold; cursor: pointer; color: #007bff; padding: 8px 10px; border-radius: 8px; background-color: #f0f7ff; margin-top: 10px; }
        .radio-label input[type="radio"] { transform: scale(1.2); cursor: pointer; accent-color: #007bff; }
        .next-btn { display: block; margin: 0 auto; padding: 15px 60px; background-color: #007bff; color: white; border: none; border-radius: 10px; font-size: 20px; cursor: pointer; transition: background-color 0.3s; }
        .next-btn:hover { background-color: #0a396bb9; }
        footer {
            position: fixed;
            left: 50%;
            bottom: 0;
            transform: translateX(-50%);
            width: 100vw;
            box-sizing: border-box;
            padding: 15px 0;
            background-color: rgba(0, 0, 0, 0.75);
            color: #ddd;
            text-align: center;
            font-size: 13px;
            border-top: 1px solid rgba(255, 255, 255, 0.25);
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
        }
    </style>
</head>
<body>
    <h1 class="page-title">UPSA Student Voting</h1>
    <p class="position-title">Electoral Commissioner</p>
    <p class="instruction">Select only ONE candidate then click Next</p>

    <form method="POST" action="electoral_commissioner.php">
        <div class="candidates-row">
            <?php if (empty($candidates)): ?>
                <p class="instruction">No candidates are available for this position yet.</p>
            <?php else: ?>
                <?php foreach ($candidates as $candidate): ?>
                <?php
                $photo_path = str_replace('\\', '/', $candidate['photo']);
                if (strpos($photo_path, '/') === false) {
                    $photo_path = 'ec_images/' . $photo_path;
                }
                ?>
                <div class="candidate-card">
                    <img src="<?php echo htmlspecialchars($photo_path, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($candidate['candidate_name'], ENT_QUOTES, 'UTF-8'); ?>">
                    <h3><?php echo htmlspecialchars($candidate['candidate_name'], ENT_QUOTES, 'UTF-8'); ?></h3>
                    <label class="radio-label">
                        <input type="radio" name="candidate" value="<?php echo htmlspecialchars($candidate['candidate_id'], ENT_QUOTES, 'UTF-8'); ?>" required>
                        Vote for this candidate
                    </label>
                </div>
                <?php endforeach; ?>
                <?php for ($i = 1; $i <= $placeholder_count; $i++): ?>
                <div class="candidate-card candidate-placeholder">
                    <div class="placeholder-photo" role="img" aria-label="Candidate photo placeholder">Photo pending</div>
                    <h3>Candidate <?php echo count($candidates) + $i; ?></h3>
                    <p class="placeholder-note">Candidate details to be added</p>
                </div>
                <?php endfor; ?>
            <?php endif; ?>
        </div>

        <?php if (!empty($candidates)): ?>
            <button type="submit" class="next-btn">Next &rarr;</button>
        <?php endif; ?>
    </form>

    <footer>UPSA Voting Site &copy; 2023</footer>
</body>
</html>