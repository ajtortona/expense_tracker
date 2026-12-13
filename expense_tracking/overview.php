<?php

include "config.php";


// ==============================
// TOTAL INCOME AND EXPENSES
// ==============================

$summaryQuery = mysqli_query($conn, "
    SELECT
        COALESCE(SUM(CASE WHEN balance > 0 THEN balance ELSE 0 END), 0) AS total_income,
        COALESCE(SUM(CASE WHEN balance < 0 THEN ABS(balance) ELSE 0 END), 0) AS total_expenses
    FROM tracker_tbl
");

$summary = mysqli_fetch_assoc($summaryQuery);

$totalIncome = (float)$summary['total_income'];
$totalExpenses = (float)$summary['total_expenses'];

$currentBalance = $totalIncome - $totalExpenses;


// ==============================
// MONTHLY INCOME AND EXPENSES
// ==============================

$monthlyQuery = mysqli_query($conn, "
    SELECT
        DATE_FORMAT(date, '%Y-%m') AS month_key,
        SUM(CASE WHEN balance > 0 THEN balance ELSE 0 END) AS income,
        SUM(CASE WHEN balance < 0 THEN ABS(balance) ELSE 0 END) AS expenses
    FROM tracker_tbl
    WHERE date >= DATE_FORMAT(
        DATE_SUB(CURDATE(), INTERVAL 5 MONTH),
        '%Y-%m-01'
    )
    GROUP BY DATE_FORMAT(date, '%Y-%m')
    ORDER BY month_key ASC
");

$monthlyRows = [];

while ($row = mysqli_fetch_assoc($monthlyQuery)) {
    $monthlyRows[$row['month_key']] = $row;
}

$monthLabels = [];
$monthlyIncome = [];
$monthlyExpenses = [];

for ($i = 5; $i >= 0; $i--) {

    $monthDate = new DateTime("first day of -$i month");

    $monthKey = $monthDate->format('Y-m');

    $monthLabels[] = $monthDate->format('M Y');

    $monthlyIncome[] = isset($monthlyRows[$monthKey])
        ? (float)$monthlyRows[$monthKey]['income'] : 0;

    $monthlyExpenses[] = isset($monthlyRows[$monthKey])
        ? (float)$monthlyRows[$monthKey]['expenses'] : 0;
}


// ==============================
// EXPENSES BY CATEGORY
// ==============================

$categoryQuery = mysqli_query($conn, "
    SELECT
        category,
        SUM(ABS(balance)) AS total
    FROM tracker_tbl
    WHERE balance < 0
    GROUP BY category
    ORDER BY total DESC
");

$categoryLabels = [];
$categoryTotals = [];

while ($row = mysqli_fetch_assoc($categoryQuery)) {

    $categoryLabels[] = $row['category'];

    $categoryTotals[] = (float)$row['total'];

}


// ==============================
// CURRENCY FORMAT
// ==============================

function peso($amount) {
    return '₱' . number_format($amount, 2);
}

?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FINANCIAL OVERVIEW</title>

    <!-- CSS CONNECTION -->
    <link rel="stylesheet" href="overview.css">

    <!-- CHART.JS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>


<body>

    <main class="dashboard">


        <!-- HEADER -->

        <header class="page-header">

            <div>

                <p class="eyebrow">
                    YOUR MONEY AT A GLANCE
                </p>

                <h1>Financial Overview</h1>

                <p class="subtitle">
                    A summary of your income and expenses.
                </p>

            </div>

            <a href="tracker.php" class="back-link">
                ← Back to Tracker
            </a>

        </header>



        <!-- SUMMARY CARDS -->

        <section class="summary-grid">


            <article class="summary-card income-card">

                <p>Total Income</p>

                <h2>
                    <?= peso($totalIncome) ?>
                </h2>

            </article>


            <article class="summary-card expense-card">

                <p>Total Expenses</p>

                <h2>
                    <?= peso($totalExpenses) ?>
                </h2>

            </article>


            <article class="summary-card balance-card">

                <p>Current Balance</p>

                <h2>
                    <?= peso($currentBalance) ?>
                </h2>

            </article>


        </section>



        <!-- CHARTS -->

        <section class="charts-grid">


            <!-- INCOME VS EXPENSES -->

            <article class="chart-card">

                <div class="card-heading">

                    <h3>Income vs. Expenses</h3>

                    <p>
                        Monthly comparison for the last six months
                    </p>

                </div>

                <div class="chart-area">

                    <canvas id="monthlyChart"></canvas>

                </div>

            </article>



            <!-- EXPENSE CATEGORY -->

            <article class="chart-card">

                <div class="card-heading">

                    <h3>Expenses by Category</h3>

                    <p>
                        How your expenses are distributed
                    </p>

                </div>

                <div class="chart-area">

                    <canvas id="categoryChart"></canvas>

                </div>

                <?php if (count($categoryLabels) === 0): ?>

                    <p class="empty-note">
                        No expense records yet.
                    </p>

                <?php endif; ?>

            </article>


        </section>



        <!-- FOOTNOTE -->

        <p class="footnote">

            Figures are calculated from your saved transactions.

        </p>


    </main>



    <!-- JAVASCRIPT -->

    <script>


        // PHP DATA TO JAVASCRIPT

        const monthLabels = <?= json_encode($monthLabels) ?>;

        const incomeData = <?= json_encode($monthlyIncome) ?>;

        const expenseData = <?= json_encode($monthlyExpenses) ?>;

        const categoryLabels = <?= json_encode($categoryLabels) ?>;

        const categoryData = <?= json_encode($categoryTotals) ?>;



        // ==============================
        // BAR GRAPH
        // ==============================

        new Chart(document.getElementById('monthlyChart'), {

            type: 'bar',

            data: {

                labels: monthLabels,

                datasets: [

                    {
                        label: 'Income',
                        data: incomeData,
                        backgroundColor: '#8999B8',
                        borderRadius: 6
                    },

                    {
                        label: 'Expenses',
                        data: expenseData,
                        backgroundColor: '#C58B72',
                        borderRadius: 6
                    }

                ]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                plugins: {

                    legend: {
                        position: 'top'
                    }

                },

                scales: {

                    y: {

                        beginAtZero: true,

                        ticks: {

                            callback: function(value) {
                                return '₱' + Number(value).toLocaleString('en-PH');
                            }

                        }

                    }

                }

            }

        });



        // ==============================
        // DOUGHNUT GRAPH
        // ==============================

        if (categoryLabels.length > 0) {

            new Chart(document.getElementById('categoryChart'), {

                type: 'doughnut',

                data: {

                    labels: categoryLabels,

                    datasets: [{

                        data: categoryData,

                        backgroundColor: [
                            '#8999B8',
                            '#76582F',
                            '#E8D0A0',
                            '#C58B72',
                            '#A8A0C5',
                            '#B7B99A',
                            '#D6A6A0',
                            '#A5A5A5'
                        ],

                        borderWidth: 2,

                        borderColor: '#FFFFFF'

                    }]

                },

                options: {

                    responsive: true,

                    maintainAspectRatio: false,

                    plugins: {

                        legend: {
                            position: 'bottom'
                        }

                    }

                }

            });

        }


    </script>


</body>

</html>