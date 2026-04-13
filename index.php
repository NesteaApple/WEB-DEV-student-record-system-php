<?php
// HENRE AIDENRY SALUDO BSIT 3A
session_start();

// ==========================================
// 1. CONFIGURATION & DATABASE CONNECTION
// ==========================================
$db_host = 'localhost';
$db_name = 'school_db';
$db_user = 'root'; // Change if your DB requires a username
$db_pass = '';     // Change if your DB requires a password

$admin_user = 'admin';
$admin_pass = 'password123';

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database Connection Failed! Please make sure you created 'school_db'. Error: " . $e->getMessage());
}

// ==========================================
// 2. AUTHENTICATION LOGIC
// ==========================================
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    header("Location: index.php");
    exit;
}

$login_error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    if ($_POST['username'] === $admin_user && $_POST['password'] === $admin_pass) {
        $_SESSION['logged_in'] = true;
        header("Location: index.php");
        exit;
    } else {
        $login_error = "Invalid username or password!";
    }
}

// ==========================================
// 3. LOGIN VIEW
// ==========================================
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Student Record System</title>
    <style>
        @keyframes fadeInUp {
            0% { opacity: 0; transform: translateY(30px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            margin: 0; height: 100vh; display: flex; justify-content: center; align-items: center; 
            background: linear-gradient(135deg, #c3d5f5 0%, #e0dcf6 50%, #c5e3f6 100%); color: #4a6482;
        }
        .glass-panel {
            background: rgba(255, 255, 255, 0.45); box-shadow: 0 8px 32px 0 rgba(135, 145, 200, 0.3);
            backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
            border-radius: 20px; border: 1px solid rgba(255, 255, 255, 0.6);
            padding: 40px; width: 320px; text-align: center; box-sizing: border-box;
            animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        h2 { margin-top: 0; color: #3b5270; }
        
        input { 
            width: 100%; padding: 12px 15px; margin: 10px 0; border: 1px solid rgba(255, 255, 255, 0.8); 
            border-radius: 12px; background: rgba(255, 255, 255, 0.5); box-sizing: border-box; color: #333;
            outline: none; transition: all 0.3s ease; font-family: inherit; font-size: 14px;
        }
        input:focus { background: rgba(255, 255, 255, 0.9); border-color: #89c4fe; box-shadow: 0 0 10px rgba(137, 196, 254, 0.3); transform: scale(1.02); }
        
        .password-wrapper { position: relative; width: 100%; }
        .password-wrapper input { padding-right: 45px; } 
        .toggle-password {
            position: absolute; right: 15px; top: 50%; transform: translateY(-50%);
            cursor: pointer; color: #66a6ff; display: flex; align-items: center; justify-content: center;
            transition: color 0.3s ease;
        }
        .toggle-password:hover { color: #3b5270; }

        button { 
            width: 100%; padding: 12px; margin-top: 15px; background: linear-gradient(135deg, #7ad2f9 0%, #66a6ff 100%);
            border: none; color: white; font-weight: bold; font-size: 16px; border-radius: 25px; cursor: pointer;
            box-shadow: 0 4px 15px rgba(102, 166, 255, 0.4); transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            box-sizing: border-box;
        }
        button:hover { transform: translateY(-3px) scale(1.02); box-shadow: 0 8px 20px rgba(102, 166, 255, 0.6); }
        button:active { transform: translateY(1px) scale(0.98); }
        .error { color: #ff6b6b; font-size: 0.9em; margin-bottom: 10px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="glass-panel">
        <h2>Welcome Back</h2>
        <?php if ($login_error): ?><div class="error"><?= $login_error ?></div><?php endif; ?>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            
            <div class="password-wrapper">
                <input type="password" name="password" id="pwdInput" placeholder="Password" required>
                <span class="toggle-password" onclick="togglePassword()" title="Show/Hide Password">
                    <svg id="eye-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                        <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                </span>
            </div>

            <button type="submit" name="login">Get Started</button>
        </form>
    </div>

    <script>
        function togglePassword() {
            const pwdInput = document.getElementById('pwdInput');
            const eyeIcon = document.getElementById('eye-icon');
            if (pwdInput.type === 'password') {
                pwdInput.type = 'text';
                eyeIcon.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line>';
            } else {
                pwdInput.type = 'password';
                eyeIcon.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>';
            }
        }
    </script>
</body>
</html>
<?php
    exit;
}

// ==========================================
// 4. CRUD OPERATIONS
// ==========================================
$message = '';
$edit_student = null;
$view_student = null;

if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_student'])) {
        $stmt = $pdo->prepare("INSERT INTO students (name, email, course) VALUES (?, ?, ?)");
        $stmt->execute([$_POST['name'], $_POST['email'], $_POST['course']]);
        $message = "Student added successfully!";
    } elseif (isset($_POST['update_student'])) {
        $stmt = $pdo->prepare("UPDATE students SET name = ?, email = ?, course = ? WHERE id = ?");
        $stmt->execute([$_POST['name'], $_POST['email'], $_POST['course'], $_POST['id']]);
        $message = "Student updated successfully!";
    }
}

if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $edit_student = $stmt->fetch(PDO::FETCH_ASSOC);
}

if (isset($_GET['action']) && $_GET['action'] == 'view' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $view_student = $stmt->fetch(PDO::FETCH_ASSOC);
}

$stmt = $pdo->query("SELECT * FROM students");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Record System</title>
    <style>
        /* GLASSMORPHISM DASHBOARD THEME WITH ANIMATIONS */
        @keyframes fadeInUp {
            0% { opacity: 0; transform: translateY(30px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: linear-gradient(135deg, #c3d5f5 0%, #e0dcf6 50%, #c5e3f6 100%);
            color: #4a6482; margin: 0; padding: 30px 20px; min-height: 100vh;
        }
        .container { max-width: 1000px; margin: auto; }
        
        .glass-panel {
            background: rgba(255, 255, 255, 0.45); box-shadow: 0 8px 32px 0 rgba(135, 145, 200, 0.2);
            backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
            border-radius: 20px; border: 1px solid rgba(255, 255, 255, 0.6);
            padding: 25px; margin-bottom: 25px; box-sizing: border-box;
            opacity: 0; animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        
        .glass-panel:nth-child(1) { animation-delay: 0.1s; }
        .glass-panel:nth-child(2) { animation-delay: 0.2s; }
        .glass-panel:nth-child(3) { animation-delay: 0.3s; }
        .glass-panel:nth-child(4) { animation-delay: 0.4s; }

        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; flex-wrap: wrap; gap: 15px;}
        .header h1 { margin: 0; color: #3b5270; font-size: 28px; }
        .logout-btn { 
            background: rgba(255, 255, 255, 0.5); color: #66a6ff; text-decoration: none; 
            padding: 8px 20px; border-radius: 20px; font-weight: bold; border: 1px solid #fff; transition: all 0.3s ease;
        }
        .logout-btn:hover { background: #66a6ff; color: white; transform: translateY(-2px); box-shadow: 0 4px 10px rgba(102, 166, 255, 0.3); }
        
        .input-group { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
        
        /* UNIFIED INPUT STYLES FOR PERFECT ALIGNMENT */
        input[type="text"], input[type="email"], select { 
            flex: 1; min-width: 200px; 
            padding: 12px 15px; /* Unified padding for all inputs */
            border: 1px solid rgba(255, 255, 255, 0.8); 
            border-radius: 12px; 
            background: rgba(255, 255, 255, 0.6); 
            color: #333; outline: none; transition: all 0.3s ease;
            font-family: inherit; font-size: 14px; margin: 0;
            box-sizing: border-box; /* Forces perfect width matching */
        }
        input[type="text"]:focus, input[type="email"]:focus, select:focus { 
            background: rgba(255, 255, 255, 0.95); border-color: #89c4fe; box-shadow: 0 0 10px rgba(137, 196, 254, 0.3); transform: translateY(-1px); 
        }

        /* CUSTOM GLASSMORPHISM SELECT DROPDOWN */
        select { 
            cursor: pointer; 
            appearance: none; /* Removes the ugly default browser arrow */
            -webkit-appearance: none;
            -moz-appearance: none;
            /* Custom SVG Arrow */
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="%234a6482" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>');
            background-repeat: no-repeat;
            background-position: right 15px center; /* Perfect 15px space from the right edge */
            background-size: 16px;
            padding-right: 40px; /* Prevents text from overlapping the arrow */
        }
        option { background: #e0dcf6; color: #333; }
        
        button.action-submit { 
            padding: 12px 25px; background: linear-gradient(135deg, #7ad2f9 0%, #66a6ff 100%);
            border: none; color: white; font-weight: bold; border-radius: 20px; cursor: pointer;
            box-shadow: 0 4px 15px rgba(102, 166, 255, 0.3); transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            box-sizing: border-box;
        }
        button.action-submit:hover { transform: translateY(-2px) scale(1.02); box-shadow: 0 8px 20px rgba(102, 166, 255, 0.5); }
        button.action-submit:active { transform: translateY(1px) scale(0.98); }
        
        .msg { color: #20a16d; font-weight: bold; margin-bottom: 15px; padding: 10px; background: rgba(32, 161, 109, 0.1); border-radius: 10px; animation: fadeInUp 0.4s ease forwards; }

        table { width: 100%; border-collapse: separate; border-spacing: 0 8px; margin-top: 10px; }
        th, td { padding: 15px; text-align: left; }
        th { color: #66a6ff; font-weight: bold; border-bottom: 2px solid rgba(255,255,255,0.5); }
        tr { background: rgba(255, 255, 255, 0.3); transition: all 0.3s ease; }
        tr:hover { background: rgba(255, 255, 255, 0.7); transform: scale(1.01) translateY(-1px); box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        td:first-child { border-top-left-radius: 12px; border-bottom-left-radius: 12px; }
        td:last-child { border-top-right-radius: 12px; border-bottom-right-radius: 12px; }

        .actions-cell { display: flex; flex-wrap: wrap; gap: 8px; }

        .btn-sm { 
            padding: 6px 12px; text-decoration: none; border-radius: 15px; font-size: 0.85em; 
            font-weight: bold; display: inline-block; box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            transition: all 0.2s ease; cursor: pointer; border: none; font-family: inherit;
        }
        .btn-sm:hover { transform: translateY(-2px); box-shadow: 0 4px 8px rgba(0,0,0,0.1); filter: brightness(0.95); }
        .btn-sm:active { transform: translateY(0); }
        .view { background: #e0f2fe; color: #0284c7; }
        .edit { background: #fef08a; color: #854d0e; }
        .delete { background: #fee2e2; color: #b91c1c; }

        .view-card h3 { margin-top: 0; color: #0284c7; }
        .view-card p { margin: 8px 0; font-size: 16px; }
        .view-card strong { color: #3b5270; }
        .cancel-link { text-decoration: none; color: #66a6ff; font-weight: bold; transition: all 0.2s; padding: 12px 25px; display: inline-block; box-sizing: border-box;}
        .cancel-link:hover { color: #3b5270; transform: translateX(-2px); }

        /* MODAL STYLES */
        .modal-overlay {
            position: fixed; top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(74, 100, 130, 0.2); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);
            display: flex; justify-content: center; align-items: center;
            z-index: 1000; opacity: 0; visibility: hidden; transition: all 0.3s ease;
        }
        .modal-overlay.active { opacity: 1; visibility: visible; }
        .modal-content {
            transform: translateY(30px) scale(0.95); transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            text-align: center; max-width: 400px; width: 90%; margin: 0;
        }
        .modal-overlay.active .modal-content { transform: translateY(0) scale(1); }
        .modal-content h3 { color: #b91c1c; margin-top: 0; font-size: 22px; }
        .modal-actions { margin-top: 25px; display: flex; justify-content: center; gap: 15px; }
        .modal-actions .btn-sm { padding: 10px 20px; font-size: 1em; }

        /* MOBILE RESPONSIVE FIXES */
        @media (max-width: 768px) {
            .input-group { 
                flex-direction: column; 
                align-items: stretch; 
                gap: 12px; 
            }
            .input-group input, .input-group select {
                width: 100%; 
            }
            .input-group button, .cancel-link {
                width: 100%; 
                text-align: center;
                margin-top: 5px;
            }
            .actions-cell { flex-direction: column; align-items: stretch; }
            .btn-sm { text-align: center; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="glass-panel">
        <div class="header">
            <h1>Student Records</h1>
            <a href="index.php?action=logout" class="logout-btn">Logout</a>
        </div>
        <?php if ($message): ?><div class="msg"><?= $message ?></div><?php endif; ?>
    </div>

    <?php if ($view_student): ?>
        <div class="glass-panel view-card">
            <h3>Student Profile</h3>
            <p><strong>ID Number:</strong> <?= htmlspecialchars($view_student['id']) ?></p>
            <p><strong>Full Name:</strong> <?= htmlspecialchars($view_student['name']) ?></p>
            <p><strong>Email Address:</strong> <?= htmlspecialchars($view_student['email']) ?></p>
            <p><strong>Enrolled Course:</strong> <?= htmlspecialchars($view_student['course']) ?></p>
            <br>
            <a href="index.php" class="logout-btn">Close View</a>
        </div>
    <?php endif; ?>

    <div class="glass-panel">
        <h3 style="margin-top:0; color:#3b5270;"><?= $edit_student ? 'Update Student Details' : 'Add New Student' ?></h3>
        <form method="POST" action="index.php">
            <?php if ($edit_student): ?>
                <input type="hidden" name="id" value="<?= $edit_student['id'] ?>">
            <?php endif; ?>
            
            <div class="input-group">
                <input type="text" name="name" placeholder="Full Name" required value="<?= $edit_student ? htmlspecialchars($edit_student['name']) : '' ?>">
                
                <input type="email" name="email" placeholder="Email Address" required value="<?= $edit_student ? htmlspecialchars($edit_student['email']) : '' ?>">
                
                <select name="course" required>
                    <option value="" disabled <?= !$edit_student ? 'selected' : '' ?>>Select Course...</option>
                    <option value="BSIT" <?= ($edit_student && $edit_student['course'] == 'BSIT') ? 'selected' : '' ?>>BSIT</option>
                    <option value="BSMB" <?= ($edit_student && $edit_student['course'] == 'BSMB') ? 'selected' : '' ?>>BSMB</option>
                    <option value="BSFi" <?= ($edit_student && $edit_student['course'] == 'BSFi') ? 'selected' : '' ?>>BSFi</option>
                    <option value="BSA"  <?= ($edit_student && $edit_student['course'] == 'BSA')  ? 'selected' : '' ?>>BSA</option>
                </select>
                
                <?php if ($edit_student): ?>
                    <button type="submit" name="update_student" class="action-submit">Update</button>
                    <a href="index.php" class="cancel-link">Cancel</a>
                <?php else: ?>
                    <button type="submit" name="add_student" class="action-submit">Add Student</button>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="glass-panel" style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Course</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($students) > 0): ?>
                    <?php foreach ($students as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id']) ?></td>
                        <td><strong><?= htmlspecialchars($row['name']) ?></strong></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['course']) ?></td>
                        <td class="actions-cell">
                            <a href="index.php?action=view&id=<?= $row['id'] ?>" class="btn-sm view">View</a>
                            <a href="index.php?action=edit&id=<?= $row['id'] ?>" class="btn-sm edit">Edit</a>
                            <button onclick="openDeleteModal(<?= $row['id'] ?>)" class="btn-sm delete">Delete</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="5" style="text-align:center;">No students found. Add one above!</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal-overlay" id="deleteModal">
    <div class="glass-panel modal-content">
        <h3>Confirm Deletion</h3>
        <p>Are you sure you want to delete this record forever?</p>
        <p style="font-size: 0.9em; color: #4a6482;">This action cannot be undone.</p>
        <div class="modal-actions">
            <button onclick="closeDeleteModal()" class="btn-sm view">Cancel</button>
            <a href="#" id="confirmDeleteBtn" class="btn-sm delete">Yes, Delete</a>
        </div>
    </div>
</div>

<script>
    function openDeleteModal(id) {
        const modal = document.getElementById('deleteModal');
        const confirmBtn = document.getElementById('confirmDeleteBtn');
        confirmBtn.href = 'index.php?action=delete&id=' + id;
        modal.classList.add('active');
    }

    function closeDeleteModal() {
        const modal = document.getElementById('deleteModal');
        modal.classList.remove('active');
    }
    
    window.onclick = function(event) {
        const modal = document.getElementById('deleteModal');
        if (event.target == modal) {
            closeDeleteModal();
        }
    }
</script>

</body>
</html>