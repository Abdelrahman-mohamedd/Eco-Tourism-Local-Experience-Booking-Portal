<?php
// المسار: views/guide-profile.php
session_start();

// إعدادات الاتصال بقاعدة البيانات
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "ecotourisem"; 

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// جلب الـ ID من السيشن (غيرناها لـ userId عشان تمشي مع نظامك)
$user_id = $_SESSION['userId'] ?? 1;

// الاستعلام بيجيب كل بيانات الجايد من الجدول اللي في الصورة + اسم اليوزر
$sql = "SELECT g.*, u.name FROM guides g JOIN users u ON g.user_id = u.id WHERE g.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("<div style='text-align:center; margin-top:50px; font-family:sans-serif;'><h3>Profile not found!</h3><p>Please complete your setup first.</p> <a href='../auth/guide_setup.php'>Go to Setup</a></div>");
}

$guideData = $result->fetch_assoc();

// تحويل اللغات لمصفوفة عشان نعرضها كـ Badges (بناءً على عمود languages)
$langsArray = array_filter(array_map('trim', explode(",", $guideData['languages'])));

// البحث عن صورة اليوزر في الفولدر (لأن الصورة مش متسجلة كاسم في الجدول اللي بعته)
$profile_img = "https://via.placeholder.com/150/2d5a27/ffffff?text=No+Image"; 
$extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
foreach($extensions as $ext) {
    if(file_exists("../Uploads/Profiles/" . time() . "_user_" . $user_id . "." . $ext)) { // حاولت أطابقها مع نظام الرفع بتاعك
        // للتبسيط هنبحث عن أي صورة بتبدأ بـ id اليوزر لو كنت بتسميها كدة
    }
    // بما إنك بتسيف الصورة بـ time() في الكود القديم، الأفضل تقرأها كالتالي
    // لو مفيش مسار واضح، هنعتمد على ملف موجود مؤقتاً
    if(file_exists("../Uploads/Profiles/user_" . $user_id . "." . $ext)) {
        $profile_img = "../Uploads/Profiles/user_" . $user_id . "." . $ext . "?t=" . time(); 
        break;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($guideData['name']); ?> - TerraNova Profile</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-green: #2d5a27;
            --light-green: #4e9344;
            --bg-gray: #f4f7f6;
        }
        body { background-color: var(--bg-gray); font-family: 'DM Sans', sans-serif; }
        
        .navbar { background: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .nav-logo { display: flex; align-items: center; gap: 8px; font-family: 'Playfair Display', serif; font-size: 24px; color: var(--primary-green); font-weight: bold;}
        .nav-logo span { color: var(--light-green); }
        .nav-links { list-style: none; display: flex; gap: 20px; margin: 0; padding: 0; }
        .nav-links a { text-decoration: none; color: #333; font-weight: 500; transition: 0.3s; }
        .nav-links a:hover, .nav-links a.active { color: var(--primary-green); font-weight: bold; }

        .profile-container { max-width: 800px; margin: 50px auto; }
        .profile-header-card { background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .profile-cover { height: 180px; background: linear-gradient(135deg, var(--primary-green), var(--light-green)); }
        
        .profile-avatar-wrapper { text-align: center; margin-top: -90px; }
        .profile-avatar { width: 180px; height: 180px; border-radius: 50%; border: 6px solid white; object-fit: cover; box-shadow: 0 5px 15px rgba(0,0,0,0.1); background: white; }
        
        .guide-name { color: var(--primary-green); font-weight: 700; font-size: 28px; margin-top: 15px; font-family: 'Playfair Display', serif; }
        
        .stats-badge { background: #eef5ee; color: var(--primary-green); padding: 8px 20px; border-radius: 50px; font-weight: 700; display: inline-block; margin-top: 5px; font-size: 14px; }
        
        .info-section { padding: 40px; }
        .section-title { color: var(--primary-green); font-weight: 700; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-bottom: 20px; font-size: 20px; }
        
        .lang-badge { background: var(--light-green); color: white; padding: 6px 18px; border-radius: 8px; margin-right: 8px; margin-bottom: 8px; display: inline-block; font-size: 14px; font-weight: 500; }
        .bio-text { line-height: 1.8; color: #555; font-size: 16px; }

        /* ستايل المربعات الإحصائية الجديدة */
        .stat-box { background: #f9f9f9; padding: 15px; border-radius: 12px; text-align: center; border: 1px solid #eee; }
        .stat-box h6 { color: #777; font-size: 13px; margin-bottom: 5px; text-transform: uppercase; letter-spacing: 1px;}
        .stat-box h4 { color: var(--primary-green); font-weight: bold; margin: 0; }
    </style>
</head>
<body>

<nav class="navbar shadow-sm">
    <div class="nav-logo">
      <div class="logo-icon">🌿</div>
      <span class="logo-text">Terra<span>Nova</span></span>
    </div>
    <ul class="nav-links">
      <li><a href="home.php">Home</a></li>
      <li><a href="tour-details.php">Tours</a></li>
      <li><a href="../user/booking.php">Booking</a></li>
      <li><a href="guide-profile.php" class="active">Profile</a></li>
    </ul>
</nav>

<div class="container profile-container mb-5">
    <div class="profile-header-card">
        <div class="profile-cover"></div>
        
        <div class="profile-avatar-wrapper">
            <img src="<?php echo htmlspecialchars($profile_img); ?>" alt="Guide Avatar" class="profile-avatar">
            <h1 class="guide-name">
                <?php echo htmlspecialchars($guideData['name']); ?>
                <!-- علامة التوثيق (verification_status) -->
                <?php if($guideData['verification_status'] === 'verified'): ?>
                    <span title="Verified Guide" style="color: #1da1f2; font-size: 24px;">✔️</span>
                <?php endif; ?>
            </h1>
            
            <div class="stats-badge">
                <!-- التواجد (is_available) -->
                <?php if($guideData['is_available'] == 1): ?>
                    <span style="color: #28a745;">🟢 Available</span>
                <?php else: ?>
                    <span style="color: #dc3545;">🔴 Unavailable</span>
                <?php endif; ?>
                &nbsp;|&nbsp; 
                <!-- البادج (badges) -->
                🏆 <?php echo htmlspecialchars($guideData['badges']); ?> &nbsp;|&nbsp; 
                <!-- التقييم (rating) -->
                ⭐ <?php echo number_format($guideData['rating'], 2); ?>
            </div>
        </div>

        <div class="info-section">
            
            <!-- المربعات الإحصائية بناءً على أعمدة الجدول -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="stat-box">
                        <h6>Experience</h6>
                        <h4><?php echo htmlspecialchars($guideData['years_of_experience']); ?> Years</h4>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-box">
                        <h6>Commission Rate</h6>
                        <!-- تحويل 0.15 إلى 15% -->
                        <h4><?php echo (floatval($guideData['commission_rate']) * 100); ?>%</h4>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-box">
                        <h6>Strike Count</h6>
                        <!-- عرض عدد المخالفات (strike_count) -->
                        <h4 style="color: <?php echo ($guideData['strike_count'] > 0) ? '#dc3545' : 'var(--primary-green)'; ?>;">
                            <?php echo htmlspecialchars($guideData['strike_count']); ?>
                        </h4>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- البايو (bio) -->
                <div class="col-md-12 mb-4">
                    <h5 class="section-title">About Me</h5>
                    <p class="bio-text">
                        <?php echo nl2br(htmlspecialchars($guideData['bio'])); ?>
                    </p>
                </div>

                <!-- اللغات (languages) -->
                <div class="col-md-12">
                    <h5 class="section-title">Languages Spoken</h5>
                    <div class="d-flex flex-wrap">
                        <?php if(!empty($langsArray)): ?>
                            <?php foreach($langsArray as $lang): ?>
                                <span class="lang-badge"><?php echo htmlspecialchars($lang); ?></span>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <span class="text-muted">No languages specified.</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-5">
                <a href="../auth/guide_setup.php" class="btn btn-outline-success px-4 py-2" style="border-radius: 10px; font-weight: bold;">Edit Profile Information</a>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>