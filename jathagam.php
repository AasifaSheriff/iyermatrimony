<?php
require_once __DIR__.'/inc/config.php';

if(!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$msg = '';

// Array of planetary labels for the forms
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

// Planets that can be retrograde (Vakkiram)
$vakkiram_eligible = ['mars', 'mercury', 'jupiter', 'venus', 'saturn'];

$rasi_names = [
    1  => 'மேஷம் (Aries)', 
    2  => 'ரிஷபம் (Taurus)', 
    3  => 'மிதுனம் (Gemini)', 
    4  => 'கடகம் (Cancer)', 
    5  => 'சிம்மம் (Leo)', 
    6  => 'கன்னி (Virgo)', 
    7  => 'துலாம் (Libra)', 
    8  => 'விருச்சிகம் (Scorpio)', 
    9  => 'தனுசு (Sagittarius)', 
    10 => 'மகரம் (Capricorn)', 
    11 => 'கும்பம் (Aquarius)', 
    12 => 'மீனம் (Pisces)'
];

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Basic fields
    $rasi = trim($_POST['rasi'] ?? '');
    $nakshatra = trim($_POST['nakshatra'] ?? '');
    $gothram = trim($_POST['gothram'] ?? '');
    $dosham = trim($_POST['dosham'] ?? 'no');
    $dosham_details = trim($_POST['dosham_details'] ?? '');
    $birth_time = empty($_POST['birth_time']) ? null : trim($_POST['birth_time']);
    $birth_place = trim($_POST['birth_place'] ?? '');
    $patham = trim($_POST['patham'] ?? '');
    $birth_thisai = trim($_POST['birth_thisai'] ?? '');
    $dasa_years = (int)($_POST['dasa_years'] ?? 0);
    $dasa_months = (int)($_POST['dasa_months'] ?? 0);
    $dasa_days = (int)($_POST['dasa_days'] ?? 0);

    // Build params for the update/insert
    $params = [
        $rasi, $nakshatra, $gothram, $dosham, $dosham_details, 
        $birth_time, $birth_place, $patham, $birth_thisai, 
        $dasa_years, $dasa_months, $dasa_days
    ];

    $set_sql = "rasi=?, nakshatra=?, gothram=?, dosham=?, dosham_details=?, 
                birth_time=?, birth_place=?, patham=?, birth_thisai=?, 
                dasa_balance_years=?, dasa_balance_months=?, dasa_balance_days=?";

    // Rasi planetary placements
    foreach($planets as $key => $label) {
        $val = (int)($_POST["r_$key"] ?? 0);
        $set_sql .= ", r_$key=?";
        $params[] = $val;
    }
    // Rasi Vakkiram states
    foreach($vakkiram_eligible as $key) {
        $val = isset($_POST["rv_$key"]) ? 1 : 0;
        $set_sql .= ", rv_$key=?";
        $params[] = $val;
    }
    // Amsha planetary placements
    foreach($planets as $key => $label) {
        $val = (int)($_POST["a_$key"] ?? 0);
        $set_sql .= ", a_$key=?";
        $params[] = $val;
    }
    // Amsha Vakkiram states
    foreach($vakkiram_eligible as $key) {
        $val = isset($_POST["av_$key"]) ? 1 : 0;
        $set_sql .= ", av_$key=?";
        $params[] = $val;
    }
    $params[] = $user_id;

    // Check if record exists
    $check = $pdo->prepare("SELECT id FROM horoscopes WHERE user_id = ?");
    $check->execute([$user_id]);
    
    if($check->rowCount() > 0) {
        $update = $pdo->prepare("UPDATE horoscopes SET $set_sql WHERE user_id=?");
        $update->execute($params);
    } else {
        // Insert new record
        // Need to extract column names from set_sql for insert
        $cols = str_replace('=?,', ',', $set_sql);
        $cols = str_replace('=?', '', $cols);
        $placeholders = implode(',', array_fill(0, count($params)-1, '?'));
        
        // Manual build is safer than string manipulation
        $col_names = "rasi, nakshatra, gothram, dosham, dosham_details, 
                     birth_time, birth_place, patham, birth_thisai, 
                     dasa_balance_years, dasa_balance_months, dasa_balance_days";
        foreach($planets as $k => $l) $col_names .= ", r_$k";
        foreach($vakkiram_eligible as $k) $col_names .= ", rv_$k";
        foreach($planets as $k => $l) $col_names .= ", a_$k";
        foreach($vakkiram_eligible as $k) $col_names .= ", av_$k";
        $col_names .= ", user_id";
        
        $placeholders = implode(',', array_fill(0, count($params), '?'));
        $insert = $pdo->prepare("INSERT INTO horoscopes ($col_names) VALUES ($placeholders)");
        $insert->execute($params);
    }
    $msg = "Jathagam details updated successfully!";
}

// Fetch current
$stmt = $pdo->prepare("SELECT * FROM horoscopes WHERE user_id = ?");
$stmt->execute([$user_id]);
$horo = $stmt->fetch();

// Helper to get planets in a specific house for the chart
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
            // Add (வ) for retrograde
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
/* ── Jathagam Premium Styles ────────────────────────── */
.jathagam-card {
    background: white; border-radius: 20px;
    box-shadow: 0 10px 40px rgba(130,17,17,0.08);
    overflow: hidden; border: 1px solid #f0e0e0; margin-bottom: 40px;
}
.jathagam-header {
    background: linear-gradient(135deg, #8B0000, #B22222); padding: 25px 30px; color: white;
}
.jathagam-section-title {
    color: #8B0000; font-weight: 800; border-left: 5px solid #8B0000;
    padding-left: 15px; margin: 30px 0 20px; text-transform: uppercase; letter-spacing: 1px;
}
.form-label { font-weight: 600; color: #555; font-size: 0.9rem; }
.form-select, .form-control { border-radius: 10px; border: 1.5px solid #eee; padding: 10px 15px; }
.form-select:focus, .form-control:focus { border-color: #8B0000; box-shadow: 0 0 0 0.2rem rgba(139,0,0,0.1); }

/* ── South Indian Chart Grid ─────────────────────── */
.horo-chart-container {
    max-width: 400px; margin: 0 auto;
}
.rasi-chakra-chart {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    grid-template-rows: repeat(4, 1fr);
    width: 320px; height: 320px;
    border: 3px solid #8B0000;
    position: relative;
    background: #fff;
}
.rasi-chakra-chart div {
    border: 1.5px solid #8B0000;
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    font-size: 0.75rem; font-weight: 700; line-height: 1.2; text-align: center;
    padding: 2px;
}
.rasi-chakra-chart .center-box {
    grid-area: 2 / 2 / 4 / 4;
    background: #fff8f8;
    color: #8B0000; font-size: 1.5rem; font-weight: 900;
    border: 3px solid #8B0000;
}
.chart-lagnam { color: #007bff; font-weight: 900; border: 1px solid #007bff; border-radius: 50%; width: 22px; height: 22px; display: inline-flex; align-items: center; justify-content: center; }

/* Box Mapping for South Indian Style */
/* 12 | 1  | 2  | 3  */
/* 11 |    |    | 4  */
/* 10 |    |    | 5  */
/* 9  | 8  | 7  | 6  */
.box-12 { grid-area: 1 / 1; }
.box-1  { grid-area: 1 / 2; }
.box-2  { grid-area: 1 / 3; }
.box-3  { grid-area: 1 / 4; }
.box-4  { grid-area: 2 / 4; }
.box-5  { grid-area: 3 / 4; }
.box-6  { grid-area: 4 / 4; }
.box-7  { grid-area: 4 / 3; }
.box-8  { grid-area: 4 / 2; }
.box-9  { grid-area: 4 / 1; }
.box-10 { grid-area: 3 / 1; }
.box-11 { grid-area: 2 / 1; }

@media (max-width: 768px) {
    .rasi-chakra-chart { width: 280px; height: 280px; margin: 0 auto; }
}
</style>

<div class="container py-4">
    <div class="dashboard-layout">
        <div class="dashboard-sidebar-wrapper">
            <?php require_once 'inc/sidebar.php'; ?>
        </div>
        <div class="dashboard-content">
            
            <?php if($msg): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i><?php echo $msg; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="jathagam-card">
                <div class="jathagam-header">
                    <h3 class="mb-0 fw-bold"><i class="fas fa-om me-3"></i> ஜாதகம் (Jathagam Entry)</h3>
                    <p class="mb-0 opacity-75">Submit your astrological planetary placements for matching.</p>
                </div>

                <form method="POST" class="p-4 p-md-5">
                    <!-- Section 1: Basic Astro -->
                    <h4 class="jathagam-section-title">தனிப்பட்ட விவரங்கள் (Birth Details)</h4>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Rasi</label>
                            <input type="text" name="rasi" class="form-control" value="<?php echo htmlspecialchars($horo['rasi'] ?? ''); ?>" placeholder="e.g. Kanni" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nakshatra (Star)</label>
                            <input type="text" name="nakshatra" class="form-control" value="<?php echo htmlspecialchars($horo['nakshatra'] ?? ''); ?>" placeholder="e.g. Rohini" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Gothram</label>
                            <input type="text" name="gothram" class="form-control" value="<?php echo htmlspecialchars($horo['gothram'] ?? ''); ?>" placeholder="e.g. Bharadwaja" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Patham</label>
                            <select name="patham" class="form-select">
                                <?php for($i=1;$i<=4;$i++): ?>
                                    <option value="<?php echo $i; ?>" <?php echo (($horo['patham']??'')==$i)?'selected':''; ?>><?php echo $i; ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Birth Place</label>
                            <input type="text" name="birth_place" class="form-control" value="<?php echo htmlspecialchars($horo['birth_place'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Birth Time</label>
                            <input type="time" step="1" name="birth_time" class="form-control" value="<?php echo htmlspecialchars($horo['birth_time'] ?? ''); ?>">
                        </div>
                    </div>

                    <h4 class="jathagam-section-title">திசை இருப்பு (Dasa Balance)</h4>
                    <div class="row g-3 mb-4">
                        <div class="col-md-3">
                            <label class="form-label">Thisai Name</label>
                            <input type="text" name="birth_thisai" class="form-control" value="<?php echo htmlspecialchars($horo['birth_thisai'] ?? ''); ?>" placeholder="e.g. Sani">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Years</label>
                            <input type="number" name="dasa_years" class="form-control" value="<?php echo $horo['dasa_balance_years'] ?? 0; ?>" min="0">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Months</label>
                            <input type="number" name="dasa_months" class="form-control" value="<?php echo $horo['dasa_balance_months'] ?? 0; ?>" min="0" max="11">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Days</label>
                            <input type="number" name="dasa_days" class="form-control" value="<?php echo $horo['dasa_balance_days'] ?? 0; ?>" min="0" max="31">
                        </div>
                    </div>

                    <h4 class="jathagam-section-title">ஏற்கனவே உள்ள தோஷம் (Dosham)</h4>
                    <div class="row g-3 mb-5">
                        <div class="col-md-4">
                            <label class="form-label">Manglik / Dosham?</label>
                            <select name="dosham" class="form-select">
                                <option value="no" <?php echo (($horo['dosham']??'')=='no')?'selected':''; ?>>No</option>
                                <option value="yes" <?php echo (($horo['dosham']??'')=='yes')?'selected':''; ?>>Yes</option>
                                <option value="don't know" <?php echo (($horo['dosham']??'')=="don't know")?'selected':''; ?>>Don't Know</option>
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Dosham Details</label>
                            <input type="text" name="dosham_details" class="form-control" value="<?php echo htmlspecialchars($horo['dosham_details'] ?? ''); ?>" placeholder="Specify details if any">
                        </div>
                    </div>

                    <!-- RASI CHAKRA -->
                    <div class="border-top pt-5">
                        <h3 class="text-center fw-bold mb-4" style="color:#8B0000">ராசி சக்கரம் (Rasi Chakra)</h3>
                        <div class="row g-4 align-items-center">
                            <div class="col-lg-6">
                                <div class="row g-3">
                                    <?php foreach($planets as $key => $label): ?>
                                    <div class="col-6">
                                        <label class="form-label"><?php echo $label; ?></label>
                                        <select name="r_<?php echo $key; ?>" class="form-select rasi-sel" data-target="rbox" data-planet="<?php echo $key; ?>">
                                            <option value="0">--Select--</option>
                                            <?php foreach($rasi_names as $num => $name): ?>
                                                <option value="<?php echo $num; ?>" <?php echo (($horo["r_$key"]??0)==$num)?'selected':''; ?>><?php echo $num; ?> - <?php echo $name; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <?php if(in_array($key, $vakkiram_eligible)): ?>
                                        <div class="col-6 d-flex align-items-end pb-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="rv_<?php echo $key; ?>" id="rv_<?php echo $key; ?>" <?php echo (($horo["rv_$key"]??0)==1)?'checked':''; ?>>
                                                <label class="form-check-label" for="rv_<?php echo $key; ?>">வக்கிரம் (Ret)</label>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <div class="col-6"></div>
                                    <?php endif; ?>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="horo-chart-container">
                                    <div class="rasi-chakra-chart mx-auto shadow-sm">
                                        <?php for($h=1;$h<=12;$h++): ?>
                                            <div class="box-<?php echo $h; ?>" id="rbox-<?php echo $h; ?>">
                                                <?php 
                                                $planetsInHouse = getPlanetsInHouse($horo, $h, 'r');
                                                foreach($planetsInHouse as $p) echo "<span>$p</span>";
                                                ?>
                                            </div>
                                        <?php endfor; ?>
                                        <div class="center-box">ராசி</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- AMSHA CHAKRA -->
                    <div class="border-top pt-5 mt-5">
                        <h3 class="text-center fw-bold mb-4" style="color:#8B0000">அம்சம் சக்கரம் (Amsha Chakra)</h3>
                        <div class="row g-4 align-items-center">
                            <div class="col-lg-6">
                                <div class="row g-3">
                                    <?php foreach($planets as $key => $label): ?>
                                    <div class="col-6">
                                        <label class="form-label"><?php echo $label; ?></label>
                                        <select name="a_<?php echo $key; ?>" class="form-select rasi-sel" data-target="abox" data-planet="<?php echo $key; ?>">
                                            <option value="0">--Select--</option>
                                            <?php foreach($rasi_names as $num => $name): ?>
                                                <option value="<?php echo $num; ?>" <?php echo (($horo["a_$key"]??0)==$num)?'selected':''; ?>><?php echo $num; ?> - <?php echo $name; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <?php if(in_array($key, $vakkiram_eligible)): ?>
                                        <div class="col-6 d-flex align-items-end pb-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="av_<?php echo $key; ?>" id="av_<?php echo $key; ?>" <?php echo (($horo["av_$key"]??0)==1)?'checked':''; ?>>
                                                <label class="form-check-label" for="av_<?php echo $key; ?>">வக்கிரம் (Ret)</label>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <div class="col-6"></div>
                                    <?php endif; ?>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="horo-chart-container">
                                    <div class="rasi-chakra-chart mx-auto shadow-sm">
                                        <?php for($h=1;$h<=12;$h++): ?>
                                            <div class="box-<?php echo $h; ?>" id="abox-<?php echo $h; ?>">
                                                <?php 
                                                $planetsInHouse = getPlanetsInHouse($horo, $h, 'a');
                                                foreach($planetsInHouse as $p) echo "<span>$p</span>";
                                                ?>
                                            </div>
                                        <?php endfor; ?>
                                        <div class="center-box">அம்சம்</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-5">
                        <button type="submit" class="btn btn-primary btn-lg px-5 shadow" style="background-color: #8B0000; border: none; border-radius:30px;">
                            <i class="fas fa-save me-3"></i>Update Jathagam
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

<script>
// Real-time chart update preview
document.querySelectorAll('.rasi-sel').forEach(sel => {
    sel.addEventListener('change', function() {
        // This script would update the chart text locally for instant feedback
        // But for reliability with Tamil text/complex mapping, a refresh after save is standard.
        // I will implement a basic JS updater if requested.
    });
});
</script>

<?php require_once 'inc/footer.php'; ?>
