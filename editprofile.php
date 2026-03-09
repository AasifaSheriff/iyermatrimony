<?php
require_once __DIR__.'/inc/config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$msg = '';
$msg_type = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $recaptcha_response = $_POST['g-recaptcha-response'] ?? '';
    
    if(!verifyRecaptcha($recaptcha_response)) {
        $msg = "Please complete the reCAPTCHA verification.";
        $msg_type = 'danger';
    } else {
        // ── PRIMARY ──
    $full_name          = trim($_POST['full_name'] ?? '');
    $profile_created_by = trim($_POST['profile_created_by'] ?? 'Self');
    $gender             = trim($_POST['gender'] ?? 'male');
    $marital_status     = trim($_POST['marital_status'] ?? 'unmarried');
    $dob                = trim($_POST['dob'] ?? '');
    $religion           = trim($_POST['religion'] ?? 'Hindu - Iyer');
    $have_children      = trim($_POST['have_children'] ?? 'No');
    $num_children       = trim($_POST['num_children'] ?? '');
    $child_living_with  = trim($_POST['child_living_with'] ?? '');

    // ── FAMILY ──
    $native_place       = trim($_POST['native_place'] ?? '');
    $family_name        = trim($_POST['family_name'] ?? '');
    $father_name        = trim($_POST['father_name'] ?? '');
    $mother_name        = trim($_POST['mother_name'] ?? '');
    $brothers_count     = (int)($_POST['brothers_count'] ?? 0);
    $brothers_married   = (int)($_POST['brothers_married'] ?? 0);
    $sisters_count      = (int)($_POST['sisters_count'] ?? 0);
    $sisters_married    = (int)($_POST['sisters_married'] ?? 0);
    $family_about       = trim($_POST['family_about'] ?? '');

    // ── EDU & CAREER ──
    $education          = trim($_POST['education'] ?? '');
    $occupation         = trim($_POST['occupation'] ?? '');
    $annual_income      = trim($_POST['annual_income'] ?? '');

    // ── ADDRESS ──
    $comm_address1  = trim($_POST['comm_address1'] ?? '');
    $comm_address2  = trim($_POST['comm_address2'] ?? '');
    $comm_country   = trim($_POST['comm_country'] ?? 'India');
    $comm_state     = trim($_POST['comm_state'] ?? '');
    $comm_city      = trim($_POST['comm_city'] ?? '');
    $comm_pincode   = trim($_POST['comm_pincode'] ?? '');
    $perm_address1  = trim($_POST['perm_address1'] ?? '');
    $perm_address2  = trim($_POST['perm_address2'] ?? '');
    $perm_country   = trim($_POST['perm_country'] ?? 'India');
    $perm_state     = trim($_POST['perm_state'] ?? '');
    $perm_city      = trim($_POST['perm_city'] ?? '');
    $perm_pincode   = trim($_POST['perm_pincode'] ?? '');

    // ── PERSONAL ──
    $complexion         = trim($_POST['complexion'] ?? '');
    $height             = trim($_POST['height'] ?? '');
    $weight             = trim($_POST['weight'] ?? '');
    $body_type          = trim($_POST['body_type'] ?? '');
    $special_cases      = trim($_POST['special_cases'] ?? 'None');
    $wearing_spectacles = trim($_POST['wearing_spectacles'] ?? 'No');
    $fav_color          = trim($_POST['fav_color'] ?? '');
    $fav_food           = trim($_POST['fav_food'] ?? '');
    $bio                = trim($_POST['bio'] ?? '');

    // ── PHOTOS ──
    $upload_dir = 'assets/img/uploads/';
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

    $photo1 = $_POST['existing_photo1'] ?? '';
    $photo2 = $_POST['existing_photo2'] ?? '';
    $photo3 = $_POST['existing_photo3'] ?? '';

    $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    foreach ([1, 2, 3] as $n) {
        $key = "photo$n";
        if (!empty($_FILES[$key]['name']) && in_array($_FILES[$key]['type'], $allowed)) {
            $ext  = pathinfo($_FILES[$key]['name'], PATHINFO_EXTENSION);
            $fname = $upload_dir . 'u' . $user_id . '_p' . $n . '_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES[$key]['tmp_name'], $fname)) {
                $$key = $fname;
            }
        }
    }

    $sql = "UPDATE profiles SET
        full_name=?, profile_created_by=?, gender=?, marital_status=?, dob=?, religion=?,
        have_children=?, num_children=?, child_living_with=?,
        native_place=?, family_name=?, father_name=?, mother_name=?,
        brothers_count=?, brothers_married=?, sisters_count=?, sisters_married=?, family_about=?,
        education=?, occupation=?, annual_income=?,
        comm_address1=?, comm_address2=?, comm_country=?, comm_state=?, comm_city=?, comm_pincode=?,
        perm_address1=?, perm_address2=?, perm_country=?, perm_state=?, perm_city=?, perm_pincode=?,
        complexion=?, height=?, weight=?, body_type=?, special_cases=?, wearing_spectacles=?,
        fav_color=?, fav_food=?, bio=?,
        photo1=?, photo2=?, photo3=?
        WHERE user_id=?";

    $stmt = $pdo->prepare($sql);
    if ($stmt->execute([
        $full_name,
        $profile_created_by,
        $gender,
        $marital_status,
        $dob,
        $religion,
        $have_children,
        $num_children,
        $child_living_with,
        $native_place,
        $family_name,
        $father_name,
        $mother_name,
        $brothers_count,
        $brothers_married,
        $sisters_count,
        $sisters_married,
        $family_about,
        $education,
        $occupation,
        $annual_income,
        $comm_address1,
        $comm_address2,
        $comm_country,
        $comm_state,
        $comm_city,
        $comm_pincode,
        $perm_address1,
        $perm_address2,
        $perm_country,
        $perm_state,
        $perm_city,
        $perm_pincode,
        $complexion,
        $height,
        $weight,
        $body_type,
        $special_cases,
        $wearing_spectacles,
        $fav_color,
        $fav_food,
        $bio,
        $photo1,
        $photo2,
        $photo3,
        $user_id
    ])) {
        $msg = "Profile updated successfully!";
        $msg_type = 'success';
    } else {
        $msg = "Error saving profile. Please try again.";
        $msg_type = 'danger';
    }
}
}

// ── FETCH CURRENT DATA ──
$stmt = $pdo->prepare("SELECT * FROM profiles WHERE user_id = ?");
$stmt->execute([$user_id]);
$p = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$p) $p = []; // Safety fallback

function v($p, $key, $default = '')
{
    return htmlspecialchars($p[$key] ?? $default);
}
function sel($p, $key, $val, $default = '')
{
    return ($p[$key] ?? $default) === $val ? 'selected' : '';
}

require_once 'inc/header.php';
?>

<style>
    /* Tab Styling */
    .ep-tabs {
        display: flex;
        gap: 4px;
        flex-wrap: wrap;
        border-bottom: 2px solid #dee2e6;
        margin-bottom: 24px;
    }

    .ep-tab-btn {
        padding: 10px 20px;
        background: none;
        border: none;
        border-bottom: 3px solid transparent;
        font-weight: 600;
        color: #666;
        cursor: pointer;
        margin-bottom: -2px;
        transition: all .25s;
        font-size: .92rem;
        border-radius: 6px 6px 0 0;
    }

    .ep-tab-btn:hover {
        color: #8B0000;
        background: #fff5f5;
    }

    .ep-tab-btn.active {
        color: #8B0000;
        border-bottom-color: #8B0000;
        background: white;
    }

    .ep-tab-pane {
        display: none;
    }

    .ep-tab-pane.active {
        display: block;
        animation: fadeIn .3s ease;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(6px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Form row */
    .form-label {
        font-weight: 600;
        font-size: .88rem;
        color: #444;
        margin-bottom: 4px;
    }

    .section-heading {
        color: #8B0000;
        font-weight: 700;
        font-size: 1rem;
        border-bottom: 1px solid #f0f0f0;
        padding-bottom: 8px;
        margin: 20px 0 16px;
    }
</style>

<div class="container pb-5 pt-4">
    <div class="dashboard-layout">
        <div class="dashboard-sidebar-wrapper">
            <?php require_once 'inc/sidebar.php'; ?>
        </div>

        <div class="dashboard-content">
            <div class="bg-white rounded-3 shadow-sm p-4">

                <div class="d-flex justify-content-end mb-4">
                    <a href="viewprofile.php" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-eye me-1"></i> View Profile
                    </a>
                </div>

                <?php if ($msg): ?>
                    <div class="alert alert-<?php echo $msg_type; ?> alert-dismissible" role="alert">
                        <?php echo $msg; ?>
                        <button type="button" class="btn-close" onclick="this.parentElement.remove()"></button>
                    </div>
                <?php endif; ?>

                <!-- Tab Navigation -->
                <div class="ep-tabs" id="epTabNav">
                    <button class="ep-tab-btn active" data-tab="primary"><i class="fas fa-user me-1"></i> Primary</button>
                    <button class="ep-tab-btn" data-tab="family"><i class="fas fa-home me-1"></i> Family</button>
                    <button class="ep-tab-btn" data-tab="edu"><i class="fas fa-graduation-cap me-1"></i> Edu & Career</button>
                    <button class="ep-tab-btn" data-tab="address"><i class="fas fa-map-marker-alt me-1"></i> Address</button>
                    <button class="ep-tab-btn" data-tab="personal"><i class="fas fa-palette me-1"></i> Personal & Photo</button>
                </div>

                <form method="POST" action="editprofile.php" enctype="multipart/form-data" id="editProfileForm">

                    <!-- ══════════ TAB 1: PRIMARY ══════════ -->
                    <div class="ep-tab-pane active" id="tab-primary">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Bride/Groom Name *</label>
                                <input type="text" name="full_name" class="form-control" value="<?php echo v($p, 'full_name'); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Profile Created By</label>
                                <select name="profile_created_by" class="form-select">
                                    <option value="Self" <?php echo sel($p, 'profile_created_by', 'Self', 'Self'); ?>>Self</option>
                                    <option value="Parent" <?php echo sel($p, 'profile_created_by', 'Parent'); ?>>Parent</option>
                                    <option value="Sibling" <?php echo sel($p, 'profile_created_by', 'Sibling'); ?>>Sibling</option>
                                    <option value="Friend" <?php echo sel($p, 'profile_created_by', 'Friend'); ?>>Friend</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Gender</label>
                                <select name="gender" class="form-select">
                                    <option value="male" <?php echo sel($p, 'gender', 'male', 'male'); ?>>Male</option>
                                    <option value="female" <?php echo sel($p, 'gender', 'female'); ?>>Female</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Marital Status</label>
                                <select name="marital_status" class="form-select">
                                    <option value="unmarried" <?php echo sel($p, 'marital_status', 'unmarried', 'unmarried'); ?>>Bachelor/Maiden</option>
                                    <option value="divorced" <?php echo sel($p, 'marital_status', 'divorced'); ?>>Divorced</option>
                                    <option value="widowed" <?php echo sel($p, 'marital_status', 'widowed'); ?>>Widowed</option>
                                    <option value="separated" <?php echo sel($p, 'marital_status', 'separated'); ?>>Separated</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Date of Birth *</label>
                                <input type="date" name="dob" class="form-control" value="<?php echo v($p, 'dob'); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Religion</label>
                                <input type="text" name="religion" class="form-control" value="<?php echo v($p, 'religion', 'Hindu - Iyer'); ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Have Children</label>
                                <select name="have_children" class="form-select">
                                    <option value="No" <?php echo sel($p, 'have_children', 'No', 'No'); ?>>No</option>
                                    <option value="Yes" <?php echo sel($p, 'have_children', 'Yes'); ?>>Yes</option>
                                    <option value="-" <?php echo sel($p, 'have_children', '-'); ?>>—</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Number of Child</label>
                                <input type="text" name="num_children" class="form-control" value="<?php echo v($p, 'num_children', 'None'); ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Child Living With</label>
                                <input type="text" name="child_living_with" class="form-control" value="<?php echo v($p, 'child_living_with', 'N/A'); ?>">
                            </div>
                        </div>
                    </div>

                    <!-- ══════════ TAB 2: FAMILY ══════════ -->
                    <div class="ep-tab-pane" id="tab-family">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Native Place</label>
                                <input type="text" name="native_place" class="form-control" value="<?php echo v($p, 'native_place'); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">House / Family Name</label>
                                <input type="text" name="family_name" class="form-control" value="<?php echo v($p, 'family_name'); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Father's Name</label>
                                <input type="text" name="father_name" class="form-control" value="<?php echo v($p, 'father_name'); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Mother's Name</label>
                                <input type="text" name="mother_name" class="form-control" value="<?php echo v($p, 'mother_name'); ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">No. of Brothers</label>
                                <input type="number" name="brothers_count" class="form-control" min="0" value="<?php echo v($p, 'brothers_count', '0'); ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Brothers Married</label>
                                <input type="number" name="brothers_married" class="form-control" min="0" value="<?php echo v($p, 'brothers_married', '0'); ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">No. of Sisters</label>
                                <input type="number" name="sisters_count" class="form-control" min="0" value="<?php echo v($p, 'sisters_count', '0'); ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Sisters Married</label>
                                <input type="number" name="sisters_married" class="form-control" min="0" value="<?php echo v($p, 'sisters_married', '0'); ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label">About Your Family</label>
                                <textarea name="family_about" class="form-control" rows="4"><?php echo v($p, 'family_about'); ?></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- ══════════ TAB 3: EDU & CAREER ══════════ -->
                    <div class="ep-tab-pane" id="tab-edu">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Highest Education</label>
                                <input type="text" name="education" class="form-control" value="<?php echo v($p, 'education'); ?>" placeholder="e.g. B.E, M.B.B.S, M.B.A">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Occupation</label>
                                <input type="text" name="occupation" class="form-control" value="<?php echo v($p, 'occupation'); ?>" placeholder="e.g. Software Engineer, Doctor">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Annual Income (₹)</label>
                                <input type="text" name="annual_income" class="form-control" value="<?php echo v($p, 'annual_income', '0'); ?>" placeholder="e.g. 500000">
                            </div>
                        </div>
                    </div>

                    <!-- ══════════ TAB 4: ADDRESS ══════════ -->
                    <div class="ep-tab-pane" id="tab-address">
                        <div class="row g-3">
                            <div class="col-12">
                                <p class="section-heading"><i class="fas fa-envelope me-2"></i>Communication Address</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Address Line 1</label>
                                <input type="text" name="comm_address1" class="form-control" value="<?php echo v($p, 'comm_address1'); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Address Line 2</label>
                                <input type="text" name="comm_address2" class="form-control" value="<?php echo v($p, 'comm_address2'); ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Country</label>
                                <input type="text" name="comm_country" class="form-control" value="<?php echo v($p, 'comm_country', 'India'); ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">State</label>
                                <input type="text" name="comm_state" class="form-control" value="<?php echo v($p, 'comm_state'); ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">City</label>
                                <input type="text" name="comm_city" class="form-control" value="<?php echo v($p, 'comm_city'); ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Pincode</label>
                                <input type="text" name="comm_pincode" class="form-control" value="<?php echo v($p, 'comm_pincode'); ?>" maxlength="6">
                            </div>

                            <div class="col-12 mt-3">
                                <p class="section-heading"><i class="fas fa-home me-2"></i>Permanent Address</p>
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="sameAsComm">
                                    <label class="form-check-label" for="sameAsComm">Same as Communication Address</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Address Line 1</label>
                                <input type="text" name="perm_address1" class="form-control" value="<?php echo v($p, 'perm_address1'); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Address Line 2</label>
                                <input type="text" name="perm_address2" class="form-control" value="<?php echo v($p, 'perm_address2'); ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Country</label>
                                <input type="text" name="perm_country" class="form-control" value="<?php echo v($p, 'perm_country', 'India'); ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">State</label>
                                <input type="text" name="perm_state" class="form-control" value="<?php echo v($p, 'perm_state'); ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">City</label>
                                <input type="text" name="perm_city" class="form-control" value="<?php echo v($p, 'perm_city'); ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Pincode</label>
                                <input type="text" name="perm_pincode" class="form-control" value="<?php echo v($p, 'perm_pincode'); ?>" maxlength="6">
                            </div>
                        </div>
                    </div>

                    <!-- ══════════ TAB 5: PERSONAL & PHOTO ══════════ -->
                    <div class="ep-tab-pane" id="tab-personal">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Complexion</label>
                                <select name="complexion" class="form-select">
                                    <?php foreach (['Very Fair', 'Fair', 'Wheatish', 'Wheatish Brown', 'Dark'] as $c): ?>
                                        <option value="<?php echo $c; ?>" <?php echo sel($p, 'complexion', $c); ?>><?php echo $c; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Height</label>
                                <input type="text" name="height" class="form-control" value="<?php echo v($p, 'height'); ?>" placeholder="e.g. 5'6&quot;">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Weight (kg)</label>
                                <input type="text" name="weight" class="form-control" value="<?php echo v($p, 'weight'); ?>" placeholder="e.g. 55">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Body Type</label>
                                <select name="body_type" class="form-select">
                                    <?php foreach (['Slim', 'Average', 'Athletic', 'Heavy'] as $bt): ?>
                                        <option value="<?php echo $bt; ?>" <?php echo sel($p, 'body_type', $bt); ?>><?php echo $bt; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Special Cases</label>
                                <input type="text" name="special_cases" class="form-control" value="<?php echo v($p, 'special_cases', 'None'); ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Wearing Spectacles</label>
                                <select name="wearing_spectacles" class="form-select">
                                    <option value="No" <?php echo sel($p, 'wearing_spectacles', 'No', 'No'); ?>>No</option>
                                    <option value="Yes" <?php echo sel($p, 'wearing_spectacles', 'Yes'); ?>>Yes</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Favourite Colour</label>
                                <input type="text" name="fav_color" class="form-control" value="<?php echo v($p, 'fav_color'); ?>" placeholder="e.g. Blue">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Favourite Food</label>
                                <input type="text" name="fav_food" class="form-control" value="<?php echo v($p, 'fav_food'); ?>" placeholder="e.g. South Indian">
                            </div>
                            <div class="col-12">
                                <label class="form-label">About Yourself (Bio / Hobbies)</label>
                                <textarea name="bio" class="form-control" rows="4" placeholder="Write a brief about yourself..."><?php echo v($p, 'bio'); ?></textarea>
                            </div>

                            <!-- Photo Uploads -->
                            <div class="col-12 mt-3">
                                <p class="section-heading"><i class="fas fa-camera me-2"></i>Profile Photos (Max 3)</p>
                            </div>

                            <input type="hidden" name="existing_photo1" value="<?php echo v($p, 'photo1'); ?>">
                            <input type="hidden" name="existing_photo2" value="<?php echo v($p, 'photo2'); ?>">
                            <input type="hidden" name="existing_photo3" value="<?php echo v($p, 'photo3'); ?>">

                            <?php foreach ([['photo1', 'Main Photo'], ['photo2', 'Photo 2'], ['photo3', 'Photo 3']] as [$key, $label]): ?>
                                <div class="col-md-4">
                                    <div class="border rounded p-3 text-center" style="border-style: dashed !important;">
                                        <?php if (!empty($p[$key])): ?>
                                            <img src="<?php echo htmlspecialchars($p[$key]); ?>" style="width:100%; height:120px; object-fit:cover; border-radius:6px; margin-bottom:8px;">
                                        <?php else: ?>
                                            <div style="height:120px; display:flex; align-items:center; justify-content:center; color:#ccc; margin-bottom:8px;">
                                                <i class="fas fa-camera" style="font-size:2rem;"></i>
                                            </div>
                                        <?php endif; ?>
                                        <label class="form-label"><?php echo $label; ?></label>
                                        <input type="file" name="<?php echo $key; ?>" class="form-control form-control-sm" accept="image/*">
                                        <?php if (!empty($p[$key])): ?>
                                            <small class="text-success"><i class="fas fa-check-circle me-1"></i>Photo uploaded</small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- reCAPTCHA -->
                    <div class="form-group mb-3">
                        <div class="g-recaptcha" data-sitekey="<?php echo RECAPTCHA_SITE_KEY; ?>"></div>
                    </div>

                    <!-- ══════════ SAVE BUTTON ══════════ -->
                    <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center">
                        <a href="viewprofile.php" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary px-5">
                            <i class="fas fa-save me-2"></i>Save All Changes
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Native tab switching (no Bootstrap JS dependency)
    document.querySelectorAll('.ep-tab-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.ep-tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.ep-tab-pane').forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            document.getElementById('tab-' + this.dataset.tab).classList.add('active');
        });
    });

    // "Same as Communication Address" checkbox
    document.getElementById('sameAsComm').addEventListener('change', function() {
        if (this.checked) {
            document.querySelector('[name=perm_address1]').value = document.querySelector('[name=comm_address1]').value;
            document.querySelector('[name=perm_address2]').value = document.querySelector('[name=comm_address2]').value;
            document.querySelector('[name=perm_country]').value = document.querySelector('[name=comm_country]').value;
            document.querySelector('[name=perm_state]').value = document.querySelector('[name=comm_state]').value;
            document.querySelector('[name=perm_city]').value = document.querySelector('[name=comm_city]').value;
            document.querySelector('[name=perm_pincode]').value = document.querySelector('[name=comm_pincode]').value;
        }
    });

    // Photo preview before upload
    document.querySelectorAll('input[type=file][accept]').forEach(function(inp) {
        inp.addEventListener('change', function() {
            const file = this.files[0];
            if (!file) return;
            const reader = new FileReader();
            const container = this.closest('.border');
            reader.onload = function(e) {
                let img = container.querySelector('img');
                if (!img) {
                    img = document.createElement('img');
                    img.style.cssText = 'width:100%; height:120px; object-fit:cover; border-radius:6px; margin-bottom:8px;';
                    container.prepend(img);
                }
                img.src = e.target.result;
            };
            reader.readAsDataURL(file);
        });
    });
</script>

<?php require_once 'inc/footer.php'; ?>