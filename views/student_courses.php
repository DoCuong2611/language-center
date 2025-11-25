<?php
require_once __DIR__ . '/../modules/student_courses.php';
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Khóa học của tôi - FIT Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/header.css">
    <link rel="stylesheet" href="../assets/dashboard.css">

    <style>
        /* TAB KHÔNG DÙNG JS */
        .tabs { margin-top: 20px; }
        .tabs input { display: none; }
        .tabs label {
            padding: 10px 20px;
            border: 1px solid #ddd;
            cursor: pointer;
            font-weight: 600;
            background: #f5f5f5;
            border-radius: 6px 6px 0 0;
            margin-right: 4px;
        }
        .tabs input:checked + label {
            background: #fff;
            border-bottom: 1px solid white;
        }

        .tab-content {
            display: none;
            border: 1px solid #ddd;
            border-top: none;
            padding: 15px;
            background: #fff;
        }

        #tab1:checked ~ #content1,
        #tab2:checked ~ #content2,
        #tab3:checked ~ #content3,
        #tab4:checked ~ #content4,
        #tab5:checked ~ #content5 {
            display: block;
        }

        /* CARD COURSE */
        .course-card {
            border-radius: 12px;
            padding: 18px;
            background: #fff;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
            margin-bottom: 15px;
            transition: 0.3s ease;
        }
        .course-card:hover {
            box-shadow: 0 4px 16px rgba(0,0,0,0.15);
            transform: translateY(-3px);
        }

        .status-badge {
            font-size: 13px;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 20px;
        }
        .pending { background-color: #fff3cd; color: #856404; }
        .approved { background-color: #d4edda; color: #155724; }
        .rejected { background-color: #f8d7da; color: #721c24; }
        .cancelled { background-color: #e2e3e5; color: #383d41; }
    </style>
</head>
<body>

<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="dashboard-container">
    <?php include __DIR__ . '/../includes/sidebar_student.php'; ?>

    <main class="main-content">
        <div class="container">
            <h2 class="mb-4">Khóa học của tôi</h2>

            <!-- TAB KHÔNG JS -->
            <div class="tabs">
                <input type="radio" name="tab" id="tab1" checked>
                <label for="tab1">Chờ duyệt</label>

                <input type="radio" name="tab" id="tab2">
                <label for="tab2">Đã duyệt</label>

                <input type="radio" name="tab" id="tab3">
                <label for="tab3">Bị từ chối</label>

                <input type="radio" name="tab" id="tab4">
                <label for="tab4">Đã hủy</label>

                <input type="radio" name="tab" id="tab5">
                <label for="tab5">Tất cả</label>

                <!-- =================== TAB 1 =================== -->
                <div id="content1" class="tab-content">
                    <?php if (!empty($pending_courses)): ?>
                        <?php foreach ($pending_courses as $c): ?>
                            <div class="course-card">
                                <div class="d-flex justify-content-between">
                                    <h5><?= htmlspecialchars($c['course_name']) ?></h5>
                                    <span class="status-badge pending">Chờ duyệt</span>
                                </div>
                                <p><?= nl2br(htmlspecialchars($c['description'])) ?></p>
                                <div>Lớp: <?= htmlspecialchars($c['class_name']) ?></div>
                                <div>Giáo viên: <?= htmlspecialchars($c['teacher_name']) ?></div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: echo "<p>Không có khóa học nào.</p>"; endif; ?>
                </div>

                <!-- TAB 2 -->
                <div id="content2" class="tab-content">
                    <?php if (!empty($approved_courses)): ?>
                        <?php foreach ($approved_courses as $c): ?>
                            <div class="course-card">
                                <div class="d-flex justify-content-between">
                                    <h5><?= htmlspecialchars($c['course_name']) ?></h5>
                                    <span class="status-badge approved"><?= htmlspecialchars($c['display_status']) ?></span>
                                </div>
                                <p><?= nl2br(htmlspecialchars($c['description'])) ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php else: echo "<p>Không có khóa học nào.</p>"; endif; ?>
                </div>

                <!-- TAB 3 -->
                <div id="content3" class="tab-content">
                    <?php if (!empty($rejected_courses)): ?>
                        <?php foreach ($rejected_courses as $c): ?>
                            <div class="course-card">
                                <div class="d-flex justify-content-between">
                                    <h5><?= htmlspecialchars($c['course_name']) ?></h5>
                                    <span class="status-badge rejected">Bị từ chối</span>
                                </div>
                                <p><?= nl2br(htmlspecialchars($c['description'])) ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php else: echo "<p>Không có khóa học nào.</p>"; endif; ?>
                </div>

                <!-- TAB 4 -->
                <div id="content4" class="tab-content">
                    <?php if (!empty($cancelled_courses)): ?>
                        <?php foreach ($cancelled_courses as $c): ?>
                            <div class="course-card">
                                <div class="d-flex justify-content-between">
                                    <h5><?= htmlspecialchars($c['course_name']) ?></h5>
                                    <span class="status-badge cancelled">Đã hủy</span>
                                </div>
                                <p><?= nl2br(htmlspecialchars($c['description'])) ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php else: echo "<p>Không có khóa học nào.</p>"; endif; ?>
                </div>

                <!-- TAB 5 (CÓ PHÂN TRANG) -->
                <div id="content5" class="tab-content">
                    <?php include __DIR__ . '/../modules/student_courses_pagination.php'; ?>
                </div>

            </div>
        </div>
    </main>
</div>
</body>
<script>
// Kích hoạt tab dựa trên hash trong URL (ví dụ #tab5)
function activateTabFromHash() {
    var h = window.location.hash || '';
    if (!h) return;
    var id = h.replace('#','');
    var tab = document.getElementById(id);
    if (tab && tab.tagName.toLowerCase() === 'input' && tab.type === 'radio') {
        tab.checked = true;
        // cuộn đến nội dung tab nếu cần
        var contentId = 'content' + id.replace('tab','');
        var contentEl = document.getElementById(contentId);
        if (contentEl) {
            setTimeout(function(){ contentEl.scrollIntoView({behavior: 'smooth', block: 'start'}); }, 50);
        }
    }
}

window.addEventListener('load', activateTabFromHash);
window.addEventListener('hashchange', activateTabFromHash);
</script>
</html>
