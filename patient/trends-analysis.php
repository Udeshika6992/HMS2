<?php
$page_title = 'Health Trends Analysis';
require_once '../functions.php';

// Check if user is patient
if (!isPatient()) {
    $_SESSION['error'] = 'Access denied';
    redirect('../login.php');
}

$patient_id = $_SESSION['user_id'];

// Get data for analysis
$sql = "SELECT * FROM patient_progress 
        WHERE patient_id = $patient_id 
        ORDER BY recorded_date ASC";
$result = mysqli_query($conn, $sql);

$readings = [];
while ($row = mysqli_fetch_assoc($result)) {
    $readings[] = $row;
}

// Perform trend analysis
function analyzeTrends($readings) {
    $trends = [];
    
    if (count($readings) < 5) {
        return ['error' => 'Need at least 5 readings for trend analysis'];
    }
    
    // Weight trend
    $weights = array_column($readings, 'weight');
    $weights = array_filter($weights);
    if (count($weights) >= 5) {
        $first_third = array_slice($weights, 0, floor(count($weights)/3));
        $last_third = array_slice($weights, -floor(count($weights)/3));
        
        $avg_first = array_sum($first_third) / count($first_third);
        $avg_last = array_sum($last_third) / count($last_third);
        
        $change = $avg_last - $avg_first;
        $trends['weight'] = [
            'direction' => $change > 0 ? 'increasing' : ($change < 0 ? 'decreasing' : 'stable'),
            'change' => round(abs($change), 1),
            'percent' => round(($change / $avg_first) * 100, 1),
            'recommendation' => getWeightRecommendation($change)
        ];
    }
    
    // Blood pressure trend
    $bp_values = array_column($readings, 'blood_pressure_systolic');
    $bp_values = array_filter($bp_values);
    if (count($bp_values) >= 5) {
        $first_third = array_slice($bp_values, 0, floor(count($bp_values)/3));
        $last_third = array_slice($bp_values, -floor(count($bp_values)/3));
        
        $avg_first = array_sum($first_third) / count($first_third);
        $avg_last = array_sum($last_third) / count($last_third);
        
        $change = $avg_last - $avg_first;
        $trends['bp'] = [
            'direction' => $change > 0 ? 'increasing' : ($change < 0 ? 'decreasing' : 'stable'),
            'change' => round(abs($change), 1),
            'status' => getBPStatus($avg_last),
            'recommendation' => getBPRecommendation($avg_last, $change)
        ];
    }
    
    return $trends;
}

function getWeightRecommendation($change) {
    if ($change > 2) return "Your weight is increasing significantly. Consider reviewing your diet and exercise routine.";
    if ($change < -2) return "You're losing weight steadily. Make sure you're maintaining a healthy diet.";
    return "Your weight is stable. Great job maintaining!";
}

function getBPStatus($bp) {
    if ($bp < 120) return "Normal";
    if ($bp < 130) return "Elevated";
    if ($bp < 140) return "High (Stage 1)";
    if ($bp < 180) return "High (Stage 2)";
    return "Hypertensive Crisis";
}

function getBPRecommendation($bp, $change) {
    if ($bp > 140) return "Your blood pressure is high. Please consult your doctor soon.";
    if ($bp > 130) return "Your blood pressure is elevated. Consider lifestyle changes.";
    if ($change > 5) return "Your blood pressure is trending upward. Monitor closely.";
    return "Your blood pressure is well controlled. Keep up the good work!";
}

$trends = analyzeTrends($readings);
?>
<?php include '../includes/patient-header.php'; ?>

<style>
.trends-page {
    padding: 20px;
}

.page-header {
    background: white;
    border-radius: 20px;
    padding: 25px 30px;
    margin-bottom: 25px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    border-left: 5px solid #8b5cf6;
}

.page-title {
    margin: 0;
    font-size: 1.8rem;
    font-weight: 700;
    color: #1f2937;
}

.page-title i {
    color: #8b5cf6;
    margin-right: 12px;
}

.trends-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}

.trend-card {
    background: white;
    border-radius: 16px;
    padding: 25px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.trend-header {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
}

.trend-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
}

.trend-icon.blue { background: #3b82f6; }
.trend-icon.green { background: #10b981; }
.trend-icon.purple { background: #8b5cf6; }
.trend-icon.orange { background: #f59e0b; }

.trend-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: #1f2937;
}

.trend-value {
    display: flex;
    align-items: baseline;
    gap: 10px;
    margin-bottom: 15px;
}

.trend-number {
    font-size: 2rem;
    font-weight: 700;
    color: #1f2937;
}

.trend-direction {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 500;
}

.direction-up { background: #fee2e2; color: #ef4444; }
.direction-down { background: #d1fae5; color: #10b981; }
.direction-stable { background: #f3f4f6; color: #6b7280; }

.trend-stats {
    display: flex;
    justify-content: space-between;
    padding: 15px 0;
    border-bottom: 1px solid #e9ecef;
    margin-bottom: 15px;
}

.stat-item {
    text-align: center;
}

.stat-label {
    font-size: 0.75rem;
    color: #6c757d;
    margin-bottom: 4px;
}

.stat-number {
    font-size: 1.1rem;
    font-weight: 600;
    color: #1f2937;
}

.trend-recommendation {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 15px;
    font-size: 0.9rem;
    color: #4b5563;
    line-height: 1.5;
}

.trend-recommendation i {
    color: #8b5cf6;
    margin-right: 8px;
}

@media (max-width: 768px) {
    .trends-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="trends-page">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-chart-line"></i>
            Health Trends Analysis
        </h1>
    </div>

    <?php if (isset($trends['error'])): ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> <?php echo $trends['error']; ?>
        </div>
    <?php else: ?>
        <div class="trends-grid">
            <?php if (isset($trends['weight'])): ?>
            <div class="trend-card">
                <div class="trend-header">
                    <div class="trend-icon green">
                        <i class="fas fa-weight-scale"></i>
                    </div>
                    <div>
                        <div class="trend-title">Weight Trend</div>
                        <span class="trend-direction direction-<?php echo $trends['weight']['direction']; ?>">
                            <i class="fas fa-arrow-<?php 
                                echo $trends['weight']['direction'] == 'increasing' ? 'up' : 
                                    ($trends['weight']['direction'] == 'decreasing' ? 'down' : 'right'); 
                            ?>"></i>
                            <?php echo ucfirst($trends['weight']['direction']); ?>
                        </span>
                    </div>
                </div>
                
                <div class="trend-value">
                    <span class="trend-number"><?php echo abs($trends['weight']['change']); ?> kg</span>
                    <span class="text-muted">change (<?php echo $trends['weight']['percent']; ?>%)</span>
                </div>
                
                <div class="trend-recommendation">
                    <i class="fas fa-lightbulb"></i>
                    <?php echo $trends['weight']['recommendation']; ?>
                </div>
            </div>
            <?php endif; ?>

            <?php if (isset($trends['bp'])): ?>
            <div class="trend-card">
                <div class="trend-header">
                    <div class="trend-icon blue">
                        <i class="fas fa-heartbeat"></i>
                    </div>
                    <div>
                        <div class="trend-title">Blood Pressure</div>
                        <span class="trend-direction direction-<?php echo $trends['bp']['direction']; ?>">
                            <i class="fas fa-arrow-<?php 
                                echo $trends['bp']['direction'] == 'increasing' ? 'up' : 
                                    ($trends['bp']['direction'] == 'decreasing' ? 'down' : 'right'); 
                            ?>"></i>
                            <?php echo ucfirst($trends['bp']['direction']); ?>
                        </span>
                    </div>
                </div>
                
                <div class="trend-value">
                    <span class="trend-number"><?php echo abs($trends['bp']['change']); ?> mmHg</span>
                    <span class="badge bg-<?php 
                        echo $trends['bp']['status'] == 'Normal' ? 'success' : 
                            ($trends['bp']['status'] == 'Elevated' ? 'warning' : 'danger'); 
                    ?>"><?php echo $trends['bp']['status']; ?></span>
                </div>
                
                <div class="trend-recommendation">
                    <i class="fas fa-lightbulb"></i>
                    <?php echo $trends['bp']['recommendation']; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Additional Insights -->
        <div class="trend-card">
            <h5><i class="fas fa-chart-pie"></i> Health Insights</h5>
            <div class="row mt-3">
                <div class="col-md-6">
                    <h6>Patterns Detected</h6>
                    <ul class="list-unstyled">
                        <?php if (count($readings) > 10): ?>
                            <li><i class="fas fa-check-circle text-success"></i> Consistent tracking habit</li>
                        <?php endif; ?>
                        <?php if (isset($trends['weight']) && $trends['weight']['direction'] == 'decreasing'): ?>
                            <li><i class="fas fa-check-circle text-success"></i> Positive weight trend</li>
                        <?php endif; ?>
                        <?php if (isset($trends['bp']) && $trends['bp']['status'] == 'Normal'): ?>
                            <li><i class="fas fa-check-circle text-success"></i> Healthy blood pressure</li>
                        <?php endif; ?>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h6>Recommendations</h6>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-arrow-right text-primary"></i> Track at least 3 times per week</li>
                        <li><i class="fas fa-arrow-right text-primary"></i> Log symptoms promptly</li>
                        <li><i class="fas fa-arrow-right text-primary"></i> Review trends monthly</li>
                    </ul>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/patient-footer.php'; ?>