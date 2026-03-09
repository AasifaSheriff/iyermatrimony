<?php
require_once __DIR__.'/inc/config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$current_user_id = $_SESSION['user_id'];
$target_id = isset($_GET['id']) ? (int)$_GET['id'] : $current_user_id;
$is_own_profile = ($target_id === $current_user_id);

// Fetch profile + horoscope + email in one query
$stmt = $pdo->prepare("
    SELECT p.*, h.*, u.email 
    FROM profiles p 
    LEFT JOIN horoscopes h ON p.user_id = h.user_id 
    LEFT JOIN users u ON u.id = p.user_id
    WHERE p.user_id = ?
");
$stmt->execute([$target_id]);
$profile = $stmt->fetch();

// Helper: safe display
function show($val, $fallback = '—')
{
    $v = htmlspecialchars(trim((string)$val));
    return ($v === '' || $v === '0') ? $fallback : $v;
}

require_once 'inc/header.php';
?>
<style>
    .profile-section {
        background: white;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        padding: 28px;
        margin-bottom: 22px;
    }

    .section-title {
        color: var(--primary);
        font-size: 1rem;
        font-weight: 700;
        border-bottom: 2px solid #f0f0f0;
        padding-bottom: 8px;
        margin-bottom: 16px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .detail-row {
        display: flex;
        margin-bottom: 14px;
        font-size: 0.95rem;
        line-height: 1.4;
    }

    .detail-label {
        width: 45%;
        font-weight: 600;
        color: #555;
        flex-shrink: 0;
        padding-right: 15px;
    }

    .detail-label::after {
        content: ':';
        float: right;
    }

    .detail-value {
        color: #111;
        font-weight: 400;
        flex: 1;
    }

    .profile-photo {
        width: 130px;
        height: 130px;
        object-fit: cover;
        border-radius: var(--radius);
        border: 2px solid #e0e0e0;
        margin-right: 12px;
        margin-bottom: 8px;
    }

    .profile-id-badge {
        background: linear-gradient(135deg, var(--primary), var(--primary-light));
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
    }
</style>

<div class="container pb-4">
    <div class="dashboard-layout mt-4">
        <div class="dashboard-sidebar-wrapper">
            <?php require_once 'inc/sidebar.php'; ?>
        </div>
        <div class="dashboard-content">

            <!-- Header Bar -->
            <div class="profile-section" style="padding: 20px 28px;">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                    <div>
                        <h3 style="margin: 0; color: var(--primary);">
                            <?php echo strtoupper(show($profile['full_name'], 'Your Name')); ?>
                        </h3>
                        <span class="profile-id-badge mt-2 d-inline-block">
                            IYM/<?php echo str_pad($target_id, 4, '0', STR_PAD_LEFT); ?>
                        </span>
                    </div>
                    <div>
                        <?php if ($is_own_profile): ?>
                            <a href="editprofile.php" class="btn btn-primary">
                                <i class="fas fa-edit" style="margin-right:6px;"></i> Edit Profile
                            </a>
                        <?php else: ?>
                            <div style="display: flex; gap: 10px;">
                                <form action="connections.php" method="POST">
                                    <input type="hidden" name="connect_id" value="<?php echo $target_id; ?>">
                                    <button type="submit" class="btn btn-primary"><i class="fas fa-heart"></i> Connect</button>
                                </form>
                                <button class="btn btn-outline-danger block-btn" data-id="<?php echo $target_id; ?>">
                                    <i class="fas fa-ban"></i> Block
                                </button>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Row 1: Primary + Family -->
            <div class="row" style="margin: 0 -8px;">
                <div class="col-md-6" style="padding: 0 8px;">
                    <div class="profile-section">
                        <div class="section-title"><i class="fas fa-user" style="margin-right:6px;"></i> Primary Details</div>
                        <div class="detail-row"><span class="detail-label">Bride/Groom</span><span class="detail-value fw-bold text-uppercase"><?php echo show($profile['full_name']); ?></span></div>
                        <div class="detail-row"><span class="detail-label">Profile Created By</span><span class="detail-value"><?php echo show($profile['profile_created_by'], 'Self'); ?></span></div>
                        <div class="detail-row"><span class="detail-label">Gender</span><span class="detail-value"><?php echo ucfirst(show($profile['gender'])); ?></span></div>
                        <div class="detail-row"><span class="detail-label">Marital Status</span><span class="detail-value"><?php echo ucfirst(show($profile['marital_status'])); ?></span></div>
                        <div class="detail-row"><span class="detail-label">Date of Birth</span><span class="detail-value"><?php echo (!empty($profile['dob']) && $profile['dob'] !== '0000-00-00') ? date('d M Y', strtotime($profile['dob'])) : '—'; ?></span></div>
                        <div class="detail-row"><span class="detail-label">Religion</span><span class="detail-value"><?php echo show($profile['religion'], 'Hindu - Iyer'); ?></span></div>
                        <div class="detail-row"><span class="detail-label">Have Children</span><span class="detail-value"><?php echo show($profile['have_children'], 'No'); ?></span></div>
                        <div class="detail-row"><span class="detail-label">Number of Child</span><span class="detail-value"><?php echo show($profile['num_children'], '—'); ?></span></div>
                        <div class="detail-row"><span class="detail-label">Child Living With</span><span class="detail-value"><?php echo show($profile['child_living_with'], '—'); ?></span></div>
                        <div class="detail-row"><span class="detail-label">Phone</span><span class="detail-value"><?php echo show($profile['phone']); ?></span></div>
                        <div class="detail-row"><span class="detail-label">Email</span><span class="detail-value"><?php echo show($profile['email']); ?></span></div>
                    </div>
                </div>

                <div class="col-md-6" style="padding: 0 8px;">
                    <div class="profile-section">
                        <div class="section-title"><i class="fas fa-home" style="margin-right:6px;"></i> Family Details</div>
                        <div class="detail-row"><span class="detail-label">Native Place</span><span class="detail-value"><?php echo show($profile['native_place']); ?></span></div>
                        <div class="detail-row"><span class="detail-label">House / Family Name</span><span class="detail-value text-uppercase"><?php echo show($profile['family_name']); ?></span></div>
                        <div class="detail-row"><span class="detail-label">Father's Name</span><span class="detail-value text-uppercase"><?php echo show($profile['father_name']); ?></span></div>
                        <div class="detail-row"><span class="detail-label">Mother's Name</span><span class="detail-value text-uppercase"><?php echo show($profile['mother_name']); ?></span></div>
                        <div class="detail-row"><span class="detail-label">No. of Brothers</span><span class="detail-value"><?php echo show($profile['brothers_count'], '0'); ?></span></div>
                        <div class="detail-row"><span class="detail-label">Brothers Married</span><span class="detail-value"><?php echo show($profile['brothers_married'], '0'); ?></span></div>
                        <div class="detail-row"><span class="detail-label">No. of Sisters</span><span class="detail-value"><?php echo show($profile['sisters_count'], '0'); ?></span></div>
                        <div class="detail-row"><span class="detail-label">Sisters Married</span><span class="detail-value"><?php echo show($profile['sisters_married'], '0'); ?></span></div>
                        <?php if (!empty($profile['family_about'])): ?>
                            <div style="margin-top:8px;">
                                <span style="font-weight:500; color:#666;">About Family</span>
                                <p style="margin-top:6px; color:#222; font-size:0.9rem;"><?php echo nl2br(htmlspecialchars($profile['family_about'])); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Row 2: Education + Address -->
            <div class="row" style="margin: 0 -8px;">
                <div class="col-md-6" style="padding: 0 8px;">
                    <div class="profile-section">
                        <div class="section-title"><i class="fas fa-graduation-cap" style="margin-right:6px;"></i> Education & Career</div>
                        <div class="detail-row"><span class="detail-label">Education</span><span class="detail-value"><?php echo show($profile['education']); ?></span></div>
                        <div class="detail-row"><span class="detail-label">Occupation</span><span class="detail-value"><?php echo show($profile['occupation']); ?></span></div>
                        <div class="detail-row"><span class="detail-label">Annual Income</span><span class="detail-value"><?php echo 'Rs. ' . show($profile['annual_income'], '0'); ?></span></div>
                    </div>

                    <div class="profile-section">
                        <div class="section-title"><i class="fas fa-palette" style="margin-right:6px;"></i> Personal Details</div>
                        <div class="detail-row"><span class="detail-label">Complexion</span><span class="detail-value"><?php echo show($profile['complexion']); ?></span></div>
                        <div class="detail-row"><span class="detail-label">Height</span><span class="detail-value"><?php echo show($profile['height']); ?></span></div>
                        <div class="detail-row"><span class="detail-label">Weight</span><span class="detail-value"><?php echo show($profile['weight']); ?></span></div>
                        <div class="detail-row"><span class="detail-label">Body Type</span><span class="detail-value"><?php echo show($profile['body_type']); ?></span></div>
                        <div class="detail-row"><span class="detail-label">Special Cases</span><span class="detail-value"><?php echo show($profile['special_cases'], 'None'); ?></span></div>
                        <div class="detail-row"><span class="detail-label">Wearing Spectacles</span><span class="detail-value"><?php echo show($profile['wearing_spectacles'], 'No'); ?></span></div>
                        <div class="detail-row"><span class="detail-label">Favourite Colour</span><span class="detail-value"><?php echo show($profile['fav_color']); ?></span></div>
                        <div class="detail-row"><span class="detail-label">Favourite Food</span><span class="detail-value"><?php echo show($profile['fav_food']); ?></span></div>
                        <?php if (!empty($profile['bio'])): ?>
                            <div style="margin-top:8px;">
                                <span style="font-weight:500; color:#666;">About Yourself</span>
                                <p style="margin-top:6px; color:#222; font-size:0.9rem;"><?php echo nl2br(htmlspecialchars($profile['bio'])); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-md-6" style="padding: 0 8px;">
                    <div class="profile-section">
                        <div class="section-title"><i class="fas fa-map-marker-alt" style="margin-right:6px;"></i> Address Details</div>
                        <p style="color:var(--secondary); font-weight:600; font-size:0.88rem; margin-bottom:10px;">Communication Address</p>
                        <div class="detail-row"><span class="detail-label">Address1</span><span class="detail-value"><?php echo show($profile['comm_address1']); ?></span></div>
                        <div class="detail-row"><span class="detail-label">Address2</span><span class="detail-value"><?php echo show($profile['comm_address2']); ?></span></div>
                        <div class="detail-row"><span class="detail-label">Country</span><span class="detail-value"><?php echo show($profile['comm_country'], 'India'); ?></span></div>
                        <div class="detail-row"><span class="detail-label">State</span><span class="detail-value"><?php echo show($profile['comm_state']); ?></span></div>
                        <div class="detail-row"><span class="detail-label">City</span><span class="detail-value"><?php echo show($profile['comm_city']); ?></span></div>
                        <div class="detail-row"><span class="detail-label">Pincode</span><span class="detail-value"><?php echo show($profile['comm_pincode']); ?></span></div>

                        <p style="color:var(--secondary); font-weight:600; font-size:0.88rem; margin-bottom:10px; margin-top:16px;">Permanent Address</p>
                        <div class="detail-row"><span class="detail-label">Address1</span><span class="detail-value"><?php echo show($profile['perm_address1']); ?></span></div>
                        <div class="detail-row"><span class="detail-label">Address2</span><span class="detail-value"><?php echo show($profile['perm_address2']); ?></span></div>
                        <div class="detail-row"><span class="detail-label">Country</span><span class="detail-value"><?php echo show($profile['perm_country'], 'India'); ?></span></div>
                        <div class="detail-row"><span class="detail-label">State</span><span class="detail-value"><?php echo show($profile['perm_state']); ?></span></div>
                        <div class="detail-row"><span class="detail-label">City</span><span class="detail-value"><?php echo show($profile['perm_city']); ?></span></div>
                        <div class="detail-row"><span class="detail-label">Pincode</span><span class="detail-value"><?php echo show($profile['perm_pincode']); ?></span></div>
                    </div>
                </div>
            </div>

            <!-- Row 3: Jathagam Details -->
            <div class="profile-section">
                <div class="section-title"><i class="fas fa-star-of-david" style="margin-right:6px;"></i> Jathagam Details</div>
                <?php if (!empty($profile['rasi'])): ?>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="detail-row"><span class="detail-label">Rasi</span><span class="detail-value"><?php echo show($profile['rasi']); ?></span></div>
                            <div class="detail-row"><span class="detail-label">Natchathiram</span><span class="detail-value"><?php echo show($profile['nakshatra']); ?></span></div>
                            <div class="detail-row"><span class="detail-label">Gothram</span><span class="detail-value"><?php echo show($profile['gothram']); ?></span></div>
                        </div>
                        <div class="col-md-4">
                            <div class="detail-row"><span class="detail-label">Patham</span><span class="detail-value"><?php echo show($profile['patham'], '1'); ?></span></div>
                            <div class="detail-row"><span class="detail-label">Manglik/Dosham</span>
                                <span class="detail-value">
                                    <?php
                                    $d = $profile['dosham'] ?? 'no';
                                    $badge_col = ($d === 'yes') ? '#dc3545' : (($d === "don't know") ? '#ffc107' : '#28a745');
                                    echo "<span style='background:$badge_col; color:white; padding:2px 10px; border-radius:10px; font-size:0.8rem;'>" . ucfirst($d) . "</span>";
                                    ?>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4 text-center d-flex align-items-center justify-content-center">
                            <a href="horoscope.php?id=<?php echo $user_id; ?>" class="btn btn-secondary">
                                <i class="fas fa-om me-2"></i> View Full Horoscope Charts
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <div style="padding: 20px; text-align: center;">
                        <i class="fas fa-star-of-david" style="font-size: 2rem; color: #ddd; display: block; margin-bottom: 10px;"></i>
                        <p class="text-muted">Jathagam (horoscope) details not filled yet.</p>
                        <a href="jathagam.php" class="btn btn-primary btn-sm">Add Jathagam</a>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Row 4: Photos -->
            <div class="profile-section">
                <div class="section-title"><i class="fas fa-camera" style="margin-right:6px;"></i> Photos</div>
                <div style="display: flex; flex-wrap: wrap; gap: 16px;">
                    <?php
                    $photos = [
                        ['photo1', 'Main Photo'],
                        ['photo2', 'Photo 2'],
                        ['photo3', 'Photo 3']
                    ];
                    foreach ($photos as [$key, $label]):
                        $src = !empty($profile[$key]) ? $profile[$key] : null;
                    ?>
                        <div style="text-align: center;">
                            <?php if ($src): ?>
                                <img src="<?php echo htmlspecialchars($src); ?>" alt="<?php echo $label; ?>" class="profile-photo">
                            <?php else: ?>
                                <div style="width:130px; height:130px; background:#f0f0f0; border-radius:var(--radius); display:flex; align-items:center; justify-content:center; border:2px dashed #ddd; margin-right:12px; margin-bottom:8px;">
                                    <i class="fas fa-user" style="font-size:2rem; color:#ccc;"></i>
                                </div>
                            <?php endif; ?>
                            <p style="font-size:0.8rem; color:#999; margin-top:4px;"><?php echo $label; ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
                <a href="editprofile.php" class="btn btn-primary btn-sm mt-2">
                    <i class="fas fa-upload" style="margin-right:5px;"></i> Upload / Change Photos
                </a>
            </div>

        </div>
    </div>
</div>
<?php require_once 'inc/footer.php'; ?>