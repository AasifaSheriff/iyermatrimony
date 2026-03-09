<?php
require_once 'config.php';

if(!isLoggedIn()) {
    redirect('login.php');
}

$current_user_id = $_SESSION['user_id'];
$target_user_id = isset($_GET['id']) ? (int)$_GET['id'] : $current_user_id;

// Fetch Profile
$stmt = $pdo->prepare("SELECT full_name FROM profiles WHERE user_id = ?");
$stmt->execute([$target_user_id]);
$profile = $stmt->fetch();

// Fetch Horoscope
$stmt = $pdo->prepare("SELECT * FROM horoscopes WHERE user_id = ?");
$stmt->execute([$target_user_id]);
$horo = $stmt->fetch();

if(!$horo) {
    // If viewing self, redirect to entry
    if($target_user_id == $current_user_id) {
        redirect('jathagam.php');
    }
    // Else show sorry page
    require_once 'inc/header.php';
    echo '<div class="container py-5 text-center"><h3>Horoscope not provided by this user.</h3></div>';
    require_once 'inc/footer.php';
    exit;
}

$planets = [
    'lagnam' => 'லக்கனம் [Lagnam]',
    'sun'    => 'சூரியன் [Sun]',
    'moon'   => 'சந்திரன் [Moon]',
    'mars'   => 'செவ்வாய் [Mars]',
    'mercury'=> 'புதன் [Mercury]',
    'jupiter'=> 'வியாழன் [Jupiter]',
    'venus'  => 'சுக்ரன் [Venus]',
    'saturn' => 'சனி [Saturn]',
    'rahu'   => 'ராகு [Rahu]',
    'ketu'   => 'கேது [Ketu]',
    'mandi'  => 'மாந்தி [Mandi]'
];
$vakkiram_eligible = ['mars', 'mercury', 'jupiter', 'venus', 'saturn'];

function getPlanetsInHouse($horo, $house, $type = 'r') {
    global $planets, $vakkiram_eligible;
    $found = [];
    foreach($planets as $key => $label) {
        if(($horo["{$type}_{$key}"] ?? 0) == $house) {
            $shortName = '';
            switch($key) {
                case 'lagnam': $shortName = '<span class="chart-lagnam">ல</span>'; break;
                case 'sun': $shortName = 'சூரி'; break;
                case 'moon': $shortName = 'சந்'; break;
                case 'mars': $shortName = 'செவ்'; break;
                case 'mercury': $shortName = 'புத'; break;
                case 'jupiter': $shortName = 'வியா'; break;
                case 'venus': $shortName = 'சுக்'; break;
                case 'saturn': $shortName = 'சனி'; break;
                case 'rahu': $shortName = 'ராகு'; break;
                case 'ketu': $shortName = 'கேது'; break;
                case 'mandi': $shortName = 'மாந்தி'; break;
            }
            if (in_array($key, $vakkiram_eligible) && ($horo["{$type}v_{$key}"] ?? 0) == 1) {
                $shortName .= '(வ)';
            }
            $found[] = $shortName;
        }
    }
    return $found;
}

require_once 'inc/header.php';
?>

<style>
.horo-view-card {
    background: white; border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.05);
    overflow: hidden; border: 1px solid #eee; margin-bottom: 40px;
}
.horo-view-header {
    background: #8B0000; padding: 30px; color: white; text-align: center;
}
.rasi-chakra-chart {
    display: grid; grid-template-columns: repeat(4, 1fr); grid-template-rows: repeat(4, 1fr);
    width: 320px; height: 320px; border: 3px solid #8B0000; background: #fff; margin: 0 auto;
}
.rasi-chakra-chart div {
    border: 1.5px solid #8B0000; display: flex; flex-direction: column; 
    align-items: center; justify-content: center; font-size: 0.75rem; 
    font-weight: 700; text-align: center; padding: 2px;
}
.rasi-chakra-chart .center-box {
    grid-area: 2 / 2 / 4 / 4; background: #fff8f8; color: #8B0000; 
    font-size: 1.5rem; font-weight: 900; border: 3px solid #8B0000;
}
.chart-lagnam { color: #007bff; font-weight: 950; border: 1px solid #007bff; border-radius: 50%; width: 22px; height: 22px; display: inline-flex; align-items: center; justify-content: center; }

.box-12 { grid-area: 1 / 1; } .box-1 { grid-area: 1 / 2; } .box-2 { grid-area: 1 / 3; } .box-3 { grid-area: 1 / 4; }
.box-4 { grid-area: 2 / 4; } .box-5 { grid-area: 3 / 4; } .box-6 { grid-area: 4 / 4; } .box-7 { grid-area: 4 / 3; }
.box-8 { grid-area: 4 / 2; } .box-9 { grid-area: 4 / 1; } .box-10 { grid-area: 3 / 1; } .box-11 { grid-area: 2 / 1; }

.info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; padding: 30px; background: #fdfdfd; }
.info-item { border-bottom: 1px solid #f0f0f0; padding-bottom: 10px; }
.info-label { font-size: 0.8rem; color: #888; text-transform: uppercase; letter-spacing: 0.5px; }
.info-value { font-weight: 700; color: #333; font-size: 1.1rem; }
</style>

<div class="container py-5">
    <div class="horo-view-card">
        <div class="horo-view-header">
            <h2 class="mb-1 fw-bold"><?php echo htmlspecialchars($profile['full_name'] ?? 'User'); ?>'s Jathagam</h2>
            <p class="mb-0 opacity-75">Full astrological profile and planetary charts.</p>
        </div>
        
        <div class="info-grid">
            <div class="info-item">
                <div class="info-label">Rasi</div>
                <div class="info-value"><?php echo htmlspecialchars($horo['rasi']); ?></div>
            </div>
            <div class="info-item">
                <div class="info-label">Star (Nakshatra)</div>
                <div class="info-value"><?php echo htmlspecialchars($horo['nakshatra']); ?> (Padam <?php echo $horo['patham']; ?>)</div>
            </div>
            <div class="info-item">
                <div class="info-label">Gothram</div>
                <div class="info-value"><?php echo htmlspecialchars($horo['gothram']); ?></div>
            </div>
            <div class="info-item">
                <div class="info-label">Dosham</div>
                <div class="info-value" style="color: <?php echo $horo['dosham']=='yes'?'#d9534f':'#5cb85c'; ?>">
                    <?php echo ucfirst($horo['dosham']); ?>
                </div>
            </div>
            <div class="info-item">
                <div class="info-label">Birth Place</div>
                <div class="info-value"><?php echo htmlspecialchars($horo['birth_place']); ?></div>
            </div>
            <div class="info-item">
                <div class="info-label">Birth Time</div>
                <div class="info-value"><?php echo htmlspecialchars($horo['birth_time']); ?></div>
            </div>
            <div class="info-item">
                <div class="info-label">Dasa Balance</div>
                <div class="info-value"><?php echo $horo['birth_thisai']; ?> - <?php echo $horo['dasa_balance_years']; ?>y <?php echo $horo['dasa_balance_months']; ?>m</div>
            </div>
        </div>

        <div class="row g-0 border-top">
            <div class="col-md-6 p-5 border-end">
                <h4 class="text-center fw-bold mb-4" style="color:#8B0000">ராசி சக்கரம் (Rasi Chakra)</h4>
                <div class="rasi-chakra-chart">
                    <?php for($h=1;$h<=12;$h++): ?>
                        <div class="box-<?php echo $h; ?>">
                            <?php foreach(getPlanetsInHouse($horo, $h, 'r') as $p) echo "<span>$p</span>"; ?>
                        </div>
                    <?php endfor; ?>
                    <div class="center-box">ராசி</div>
                </div>
            </div>
            <div class="col-md-6 p-5">
                <h4 class="text-center fw-bold mb-4" style="color:#8B0000">அம்சம் சக்கரம் (Amsha Chakra)</h4>
                <div class="rasi-chakra-chart">
                    <?php for($h=1;$h<=12;$h++): ?>
                        <div class="box-<?php echo $h; ?>">
                            <?php foreach(getPlanetsInHouse($horo, $h, 'a') as $p) echo "<span>$p</span>"; ?>
                        </div>
                    <?php endfor; ?>
                    <div class="center-box">அம்சம்</div>
                </div>
            </div>
        </div>
        
        <?php if($horo['dosham_details']): ?>
        <div class="p-4 bg-light border-top">
            <h6 class="fw-bold mb-2">Additional Dosham Details:</h6>
            <p class="mb-0 text-muted"><?php echo nl2br(htmlspecialchars($horo['dosham_details'])); ?></p>
        </div>
        <?php endif; ?>

        <?php if($target_user_id == $current_user_id): ?>
        <div class="p-4 text-center border-top">
            <a href="jathagam.php" class="btn btn-outline-danger">
                <i class="fas fa-edit me-2"></i>Edit My Jathagam
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'inc/footer.php'; ?>
