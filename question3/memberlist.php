    <?php 
    ob_start();
    $host = getenv('DB_HOST') ?: 'db';
    $dbname = getenv('DB_NAME') ?: 'member_db';
    $username = getenv('DB_USER') ?: 'root';
    $password = getenv('DB_PASSWORD') ?: 'rootpassword';
    

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }catch(PDOException $e) {
        die("เชื่อมต่อฐานข้อมูลไม่สำเร็จ: " . $e->getMessage());
    }   

    $createTable = "CREATE TABLE IF NOT EXISTS members (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(20) NOT NULL,
        firstname VARCHAR(100) NOT NULL,
        lastname VARCHAR(100) NOT NULL,
        birthdate DATE NOT NULL,
        sex VARCHAR(10) NOT NULL,
        about_me TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($createTable);

    $message = '';

    if (isset($_POST['add'])) {
        $stmt = $pdo->prepare("INSERT INTO members (title, firstname, lastname, birthdate, sex, about_me) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST['title'], 
            $_POST['firstname'], 
            $_POST['lastname'], 
            $_POST['birthdate'], 
            $_POST['sex'], 
            $_POST['about_me']
        ]);
        $message = '<div class="alert alert-success">เพิ่มข้อมูลสำเร็จ</div>';
    }

    if (isset($_POST['update'])) {
        $stmt = $pdo->prepare("UPDATE members SET title=?, firstname=?, lastname=?, birthdate=?, sex=?, about_me=? WHERE id=?");
        $stmt->execute([
            $_POST['title'], 
            $_POST['firstname'], 
            $_POST['lastname'], 
            $_POST['birthdate'], 
            $_POST['sex'], 
            $_POST['about_me'], 
            $_POST['id']
        ]);
        $message = '<div class="alert alert-info">แก้ไขข้อมูลสำเร็จ</div>';
    }

    if (isset($_GET['delete'])) {
        $stmt = $pdo->prepare("DELETE FROM members WHERE id=?");
        $stmt->execute([$_GET['delete']]);
        $_SESSION['message'] = '<div class="alert alert-danger">ลบข้อมูลสำเร็จ</div>';
        header("Location: memberlist.php");
        exit;
    } 
    
    $editData = null;
    if (isset($_GET['edit'])) {
        $stmt = $pdo->prepare("SELECT * FROM members WHERE id=?");
        $stmt->execute([$_GET['edit']]);
        $editData = $stmt->fetch(PDO::FETCH_ASSOC);
    }

    $stmt = $pdo->query("SELECT * FROM members ORDER BY id ASC");
    $members = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>
    <!DOCTYPE html>
    <html lang="th">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>ระบบจัดการข้อมูลสมาชิก</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
        <style>
        * {
            font-family: 'TH Sarabun New', sans-serif;
            font-size: 16px;
        }

        body {
            background-color: #f8f9fa;
            padding: 20px 0;
        }

        .card {
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1,
        h2,
        h3,
        h4,
        h5 {
            font-family: 'TH Sarabun New', sans-serif;
        }

        .btn {
            font-size: 16px;
        }
        </style>
    </head>

    <body>
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h1 class="text-center mb-4"><i class="bi bi-people-fill"></i> ระบบจัดการข้อมูลสมาชิก</h1>
                    <?php echo $message; ?>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-4 col-md-12 mb-4">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <i class="bi bi-<?php echo $editData ? 'pencil-square' : 'plus-circle'; ?>"></i>
                                <?php echo $editData ? 'แก้ไขข้อมูลสมาชิก' : 'เพิ่มสมาชิกใหม่'; ?>
                            </h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="">
                                <?php if ($editData): ?>
                                <input type="hidden" name="id" value="<?php echo $editData['id']; ?>">
                                <?php endif; ?>

                                <div class="mb-3">
                                    <label class="form-label">คำนำหน้า <span class="text-danger">*</span></label>
                                    <select class="form-select" name="title" required>
                                        <option value="">-- เลือกคำนำหน้า --</option>
                                        <option value="นาย"
                                            <?php echo ($editData['title'] ?? '') == 'นาย' ? 'selected' : ''; ?>>นาย
                                        </option>
                                        <option value="นาง"
                                            <?php echo ($editData['title'] ?? '') == 'นาง' ? 'selected' : ''; ?>>นาง
                                        </option>
                                        <option value="นางสาว"
                                            <?php echo ($editData['title'] ?? '') == 'นางสาว' ? 'selected' : ''; ?>>
                                            นางสาว
                                        </option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">ชื่อ <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="firstname"
                                        value="<?php echo $editData['firstname'] ?? ''; ?>" placeholder="กรอกชื่อ"
                                        required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">นามสกุล <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="lastname"
                                        value="<?php echo $editData['lastname'] ?? ''; ?>" placeholder="กรอกนามสกุล"
                                        required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">วันเกิด <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" name="birthdate"
                                        value="<?php echo $editData['birthdate'] ?? ''; ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label d-block">เพศ <span class="text-danger">*</span></label>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="sex" id="male" value="ชาย"
                                            <?php echo ($editData['sex'] ?? '') == 'ชาย' ? 'checked' : ''; ?> required>
                                        <label class="form-check-label" for="male">ชาย</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="sex" id="female" value="หญิง"
                                            <?php echo ($editData['sex'] ?? '') == 'หญิง' ? 'checked' : ''; ?> required>
                                        <label class="form-check-label" for="female">หญิง</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="sex" id="other" value="อื่นๆ"
                                            <?php echo ($editData['sex'] ?? '') == 'อื่นๆ' ? 'checked' : ''; ?>
                                            required>
                                        <label class="form-check-label" for="other">อื่นๆ</label>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">เกี่ยวกับฉัน</label>
                                    <textarea class="form-control" name="about_me" rows="4"
                                        placeholder="เขียนเกี่ยวกับตัวคุณ..."><?php echo $editData['about_me'] ?? ''; ?></textarea>
                                </div>

                                <div class="d-grid gap-2">
                                    <?php if ($editData): ?>
                                    <button type="submit" name="update" class="btn btn-warning">
                                        <i class="bi bi-save"></i> บันทึกการแก้ไข
                                    </button>
                                    <a href="memberlist.php" class="btn btn-secondary">
                                        <i class="bi bi-x-circle"></i> ยกเลิก
                                    </a>
                                    <?php else: ?>
                                    <button type="submit" name="add" class="btn btn-primary">
                                        <i class="bi bi-plus-circle"></i> เพิ่มสมาชิก
                                    </button>
                                    <?php endif; ?>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8 col-md-12">
                    <div class="card">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0"><i class="bi bi-list-ul"></i> รายชื่อสมาชิก (<?php echo count($members); ?>
                                คน)
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>ลำดับ</th>
                                            <th>คำนำหน้า</th>
                                            <th>ชื่อ-นามสกุล</th>
                                            <th>วันเกิด</th>
                                            <th>เพศ</th>
                                            <th>เกี่ยวกับฉัน</th>
                                            <th class="text-center">จัดการ</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (count($members) > 0): ?>
                                        <?php foreach ($members as $index => $member): ?>
                                        <tr>
                                            <td><?php echo $index + 1; ?></td>
                                            <td><?php echo htmlspecialchars($member['title']); ?></td>
                                            <td><?php echo htmlspecialchars($member['firstname'] . ' ' . $member['lastname']); ?>
                                            </td>
                                            <td><?php echo date('d/m/Y', strtotime($member['birthdate'])); ?></td>
                                            <td><?php echo htmlspecialchars($member['sex']); ?></td>
                                            <td><?php echo htmlspecialchars(substr($member['about_me'], 0, 30)) . (strlen($member['about_me']) > 30 ? '...' : ''); ?>
                                            </td>
                                            <td class="text-center">
                                                <a href="?edit=<?php echo $member['id']; ?>"
                                                    class="btn btn-sm btn-warning">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="?delete=<?php echo $member['id']; ?>"
                                                    class="btn btn-sm btn-danger"
                                                    onclick="return confirm('คุณต้องการลบข้อมูลนี้หรือไม่?')">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                        <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center">ยังไม่มีข้อมูลสมาชิก</td>
                                        </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>

    </html>