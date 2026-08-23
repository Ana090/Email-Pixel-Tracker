<?php
require 'config.php';

// 1. استعلام لجلب الإحصائيات مجمعة (لمعرفة عدد المرات لكل إيميل)
$query = "SELECT email_id, COUNT(*) AS open_count, MIN(opened_at) AS first_opened, MAX(opened_at) AS last_opened
          FROM email_tracking
          GROUP BY email_id
          ORDER BY last_opened DESC";
$stmt = $pdo->query($query);
$summary = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 2. استعلام لجلب سجل آخر 50 عملية فتح بالتفصيل
$log_query = "SELECT * FROM email_tracking ORDER BY opened_at DESC LIMIT 50";
$log_stmt = $pdo->query($log_query);
$logs = $log_stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة تتبع الإيميلات - إمداد</title>
    <!-- تضمين Bootstrap لتصميم احترافي وسريع -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f6f9; }
        .container { margin-top: 40px; }
        .badge-count { font-size: 1.1em; padding: 8px 12px; }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="mb-4 text-center text-primary">  لوحة متابعة قراءة السير الذاتية والإيميلات</h2>

         <div class="card mb-5 shadow-sm border-0">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">  ملخص التفاعل: كم مرة تم فتح الإيميل؟</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover m-0">
                        <thead class="table-light">
                            <tr>
                                <th>معرف الشخص / الشركة</th>
                                <th>عدد مرات الفتح</th>
                                <th>أول مرة اتفتح</th>
                                <th>آخر مرة اتفتح</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($summary as $row): ?>
                            <tr>
                                <td class="align-middle"><strong><?= htmlspecialchars($row['email_id']) ?></strong></td>
                                <td class="align-middle">
                                    <span class="badge bg-success badge-count">
                                        <?= $row['open_count'] ?> مرات
                                    </span>
                                </td>
                                <td class="align-middle text-muted"><?= $row['first_opened'] ?></td>
                                <td class="align-middle fw-bold text-danger"><?= $row['last_opened'] ?></td>
                            </tr>
                            <?php endforeach; ?>
                            
                            <?php if(empty($summary)): ?>
                            <tr><td colspan="4" class="text-center py-4">لم يتم فتح أي إيميل حتى الآن.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- القسم الثاني: سجل الزيارات المفصل -->
        <div class="card shadow-sm border-0 mb-5">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0">🕵️ سجل الزيارات الأخير (آخر 50 عملية فتح)</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-bordered m-0">
                        <thead class="table-light">
                            <tr>
                                <th>الإيميل</th>
                                <th>وقت الفتح الدقيق</th>
                                <th>عنوان IP</th>
                                <th>نظام التشغيل والمتصفح (User Agent)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($logs as $log): ?>
                            <tr>
                                <td><?= htmlspecialchars($log['email_id']) ?></td>
                                <td><?= $log['opened_at'] ?></td>
                                <td><span class="badge bg-info text-dark"><?= $log['ip_address'] ?></span></td>
                                <td><small class="text-muted"><?= htmlspecialchars($log['user_agent']) ?></small></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>