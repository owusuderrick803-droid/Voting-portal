<?php
$host = "localhost";
$dbname = "voting_system";
$username = "root";
$password = "";

$conn = mysqli_connect($host, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Function to get results for each position
function getResults($conn, $votes_table, $candidates_table) {
    $sql = "SELECT c.candidate_name, COUNT(v.vote_id) as total_votes 
            FROM $candidates_table c 
            LEFT JOIN $votes_table v ON c.candidate_id = v.candidate_id 
            GROUP BY c.candidate_id";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

$president = getResults($conn, 'president_votes', 'president_candidates');
$financial = getResults($conn, 'financial_secretary_votes', 'financial_secretary_candidates');
$electoral = getResults($conn, 'electoral_commissioner_votes', 'electoral_commissioner_candidates');
$womens = getResults($conn, 'womens_commissioner_votes', 'womens_commissioner_candidates');
$external = getResults($conn, 'external_affairs_votes', 'external_affairs_candidates');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Results - UPSA Voting</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        .charts-row {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
        }
        .chart-card {
            background-color: rgba(255,255,255,0.95);
            border-radius: 15px;
            padding: 25px;
            width: 380px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.3);
            text-align: center;
        }
        .chart-card h3 {
            color: #333;
            font-size: 18px;
            margin-bottom: 15px;
            text-transform: uppercase;
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
        }
        .vote-count {
            margin-top: 15px;
            text-align: left;
        }
        .vote-count p {
            font-size: 14px;
            color: #555;
            padding: 5px 0;
            border-bottom: 1px solid #eee;
        }
        .vote-count span {
            font-weight: bold;
            color: #007bff;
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

    <h1>UPSA Election Results</h1>
    <p class="subtitle">Live Vote Count & Percentages</p>

    <div class="charts-row">

        <!-- President -->
        <div class="chart-card">
            <h3>President & Vice President</h3>
            <canvas id="presidentChart"></canvas>
            <div class="vote-count">
                <?php foreach ($president as $p): ?>
                <p><?php echo $p['candidate_name']; ?>: <span><?php echo $p['total_votes']; ?> votes</span></p>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Financial Secretary -->
        <div class="chart-card">
            <h3>Financial Secretary</h3>
            <canvas id="financialChart"></canvas>
            <div class="vote-count">
                <?php foreach ($financial as $f): ?>
                <p><?php echo $f['candidate_name']; ?>: <span><?php echo $f['total_votes']; ?> votes</span></p>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Electoral Commissioner -->
        <div class="chart-card">
            <h3>Electoral Commissioner</h3>
            <canvas id="electoralChart"></canvas>
            <div class="vote-count">
                <?php foreach ($electoral as $e): ?>
                <p><?php echo $e['candidate_name']; ?>: <span><?php echo $e['total_votes']; ?> votes</span></p>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Women's Commissioner -->
        <div class="chart-card">
            <h3>Women's Commissioner</h3>
            <canvas id="womensChart"></canvas>
            <div class="vote-count">
                <?php foreach ($womens as $w): ?>
                <p><?php echo $w['candidate_name']; ?>: <span><?php echo $w['total_votes']; ?> votes</span></p>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- External Affairs -->
        <div class="chart-card">
            <h3>External Affairs</h3>
            <canvas id="externalChart"></canvas>
            <div class="vote-count">
                <?php foreach ($external as $ex): ?>
                <p><?php echo $ex['candidate_name']; ?>: <span><?php echo $ex['total_votes']; ?> votes</span></p>
                <?php endforeach; ?>
            </div>
        </div>

    </div>

    <footer>UPSA Voting Site &copy; 2023</footer>

    <script>
        const colors = [
            '#007bff', '#FFD700', '#28a745', '#dc3545', '#6f42c1',
            '#fd7e14', '#20c997', '#e83e8c'
        ];

        function makeChart(id, labels, data) {
            new Chart(document.getElementById(id), {
                type: 'pie',
                data: {
                    labels: labels,
                    datasets: [{
                        data: data,
                        backgroundColor: colors.slice(0, labels.length),
                        borderWidth: 2,
                        borderColor: '#fff'
                    }]
                },
                options: {
                    plugins: {
                        legend: { position: 'bottom' },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    let total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    let percentage = total > 0 ? Math.round((context.raw / total) * 100) : 0;
                                    return context.label + ': ' + context.raw + ' votes (' + percentage + '%)';
                                }
                            }
                        }
                    }
                }
            });
        }

        // President Chart
        makeChart('presidentChart',
            [<?php foreach ($president as $p) echo "'" . $p['candidate_name'] . "',"; ?>],
            [<?php foreach ($president as $p) echo $p['total_votes'] . ","; ?>]
        );

        // Financial Secretary Chart
        makeChart('financialChart',
            [<?php foreach ($financial as $f) echo "'" . $f['candidate_name'] . "',"; ?>],
            [<?php foreach ($financial as $f) echo $f['total_votes'] . ","; ?>]
        );

        // Electoral Commissioner Chart
        makeChart('electoralChart',
            [<?php foreach ($electoral as $e) echo "'" . $e['candidate_name'] . "',"; ?>],
            [<?php foreach ($electoral as $e) echo $e['total_votes'] . ","; ?>]
        );

        // Women's Commissioner Chart
        makeChart('womensChart',
            [<?php foreach ($womens as $w) echo "'" . $w['candidate_name'] . "',"; ?>],
            [<?php foreach ($womens as $w) echo $w['total_votes'] . ","; ?>]
        );

        // External Affairs Chart
        makeChart('externalChart',
            [<?php foreach ($external as $ex) echo "'" . $ex['candidate_name'] . "',"; ?>],
            [<?php foreach ($external as $ex) echo $ex['total_votes'] . ","; ?>]
        );
    </script>

</body>
</html>