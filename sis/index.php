<?php
session_start();
require_once __DIR__ . '/includes/Database.php';

// ── Bootstrap DB ─────────────────────────────────────────────────────────────
$db = new Database();
$db_error = null;
try {
    $db->connect();
} catch (RuntimeException $e) {
    $db_error = $e->getMessage();
}

// ── Routing ───────────────────────────────────────────────────────────────────
$page = $_GET['page'] ?? 'login';
$valid_pages = ['login', 'forgot_password', 'dashboard', 'reports', 'about',
                'user_management', 'enrollment_tx', 'borrowing_tx', 'payment_tx'];

if (!in_array($page, $valid_pages)) $page = 'login';

// Auth guard
$public_pages = ['login', 'forgot_password', 'about'];
if (!in_array($page, $public_pages) && !isset($_SESSION['logged_in'])) {
    header('Location: index.php?page=login'); exit;
}
// Redirect logged-in user away from login
if ($page === 'login' && isset($_SESSION['logged_in'])) {
    header('Location: index.php?page=dashboard'); exit;
}

// ── POST Handlers ─────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && !$db_error) {
    switch ($_POST['action']) {

        // ── EXPORT EXCEL ─────────────────────────────────────────────────────
        case 'export_excel':
            $report_type = $_POST['report_type'] ?? 'enrollments';
            $data_to_export = [];
            $title = '';
            
            if ($report_type === 'enrollments') {
                $filter_dept = $_POST['filter_dept'] ?? '';
                $filter_sem  = $_POST['filter_sem'] ?? '';
                
                $where = ['1=1'];
                $params = [];
                if ($filter_dept !== '') { $where[] = "d.department_name = ?"; $params[] = $filter_dept; }
                if ($filter_sem !== '') { $where[] = "e.semester = ?"; $params[] = $filter_sem; }
                
                $sql_where = implode(' AND ', $where);
                $data_to_export = $db->fetchAll("
                    SELECT e.enrollment_id AS `Enrollment ID`, 
                           CONCAT(s.first_name, ' ', s.last_name) AS `Student Name`, 
                           d.department_name AS `Department`, 
                           c.course_name AS `Course Enrolled`, 
                           CONCAT(i.first_name, ' ', i.last_name) AS `Instructor Assigned`, 
                           e.semester AS `Semester`
                    FROM enrollments e
                    JOIN students s ON e.student_id = s.student_id
                    JOIN courses c ON e.course_id = c.course_id
                    JOIN departments d ON s.department_id = d.department_id
                    LEFT JOIN instructors i ON e.instructor_id = i.instructor_id
                    WHERE $sql_where
                    ORDER BY e.enrollment_id DESC
                ", $params);
                $title = "Course Enrollments Report";
            } elseif ($report_type === 'borrowings') {
                $filter_status = $_POST['filter_status'] ?? '';
                
                $where = ['1=1'];
                $params = [];
                if ($filter_status !== '') { $where[] = "bb.status = ?"; $params[] = $filter_status; }
                
                $sql_where = implode(' AND ', $where);
                $data_to_export = $db->fetchAll("
                    SELECT bb.borrow_id AS `Borrow ID`,
                           CONCAT(s.first_name, ' ', s.last_name) AS `Student Name`,
                           b.title AS `Book Title`,
                           b.category AS `Book Category`,
                           bb.borrow_date AS `Borrow Date`,
                           bb.due_date AS `Due Date`,
                           IFNULL(bb.return_date, 'Not Returned') AS `Return Date`,
                           bb.status AS `Status`,
                           CONCAT(u.first_name, ' ', u.last_name) AS `Processed By`
                    FROM book_borrowings bb
                    JOIN students s ON bb.student_id = s.student_id
                    JOIN books b ON bb.book_id = b.book_id
                    LEFT JOIN users u ON bb.processed_by = u.user_id
                    WHERE $sql_where
                    ORDER BY bb.borrow_id DESC
                ", $params);
                $title = "Library Book Borrowings Report";
            } elseif ($report_type === 'payments') {
                $filter_method = $_POST['filter_method'] ?? '';
                
                $where = ['1=1'];
                $params = [];
                if ($filter_method !== '') { $where[] = "p.payment_method = ?"; $params[] = $filter_method; }
                
                $sql_where = implode(' AND ', $where);
                $data_to_export = $db->fetchAll("
                    SELECT p.payment_id AS `Payment ID`,
                           p.reference_number AS `Reference Number`,
                           CONCAT(s.first_name, ' ', s.last_name) AS `Student Name`,
                           p.amount AS `Amount`,
                           p.payment_date AS `Payment Date`,
                           p.payment_method AS `Payment Method`,
                           IFNULL(p.remarks, '') AS `Remarks`,
                           CONCAT(u.first_name, ' ', u.last_name) AS `Processed By`
                    FROM payments p
                    JOIN students s ON p.student_id = s.student_id
                    LEFT JOIN users u ON p.processed_by = u.user_id
                    WHERE $sql_where
                    ORDER BY p.payment_id DESC
                ", $params);
                $title = "Tuition & Fee Payments Report";
            }

            $scratch_dir = __DIR__ . '/scratch';
            if (!is_dir($scratch_dir)) {
                mkdir($scratch_dir, 0777, true);
            }
            
            $temp_json = $scratch_dir . '/export_' . uniqid() . '.json';
            $temp_xlsx = $scratch_dir . '/export_' . uniqid() . '.xlsx';
            
            $export_payload = [
                'title' => $title,
                'report_type' => $report_type,
                'user_name' => $_SESSION['name'] ?? 'Admin',
                'user_role' => $_SESSION['role'] ?? 'Administrator',
                'data' => $data_to_export
            ];
            
            file_put_contents($temp_json, json_encode($export_payload, JSON_PRETTY_PRINT));
            
            // Path to python script and logo
            $py_script = __DIR__ . '/scripts/export_excel.py';
            
            // Command line args
            $cmd = "python " . escapeshellarg($py_script) . " " . escapeshellarg($temp_json) . " " . escapeshellarg($temp_xlsx);
            $output = shell_exec($cmd);
            
            if (file_exists($temp_xlsx) && filesize($temp_xlsx) > 0) {
                header('Content-Description: File Transfer');
                header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
                header('Content-Disposition: attachment; filename="' . strtolower(str_replace(' ', '_', $title)) . '_' . date('Ymd_His') . '.xlsx"');
                header('Expires: 0');
                header('Cache-Control: must-revalidate');
                header('Pragma: public');
                header('Content-Length: ' . filesize($temp_xlsx));
                readfile($temp_xlsx);
                
                // Clean up
                @unlink($temp_json);
                @unlink($temp_xlsx);
                exit;
            } else {
                @unlink($temp_json);
                @unlink($temp_xlsx);
                $_SESSION['tx_msg'] = ['type' => 'error', 'text' => 'Failed to generate Excel report. Python Output: ' . htmlspecialchars($output)];
                header('Location: index.php?page=reports&tab=' . $report_type); exit;
            }
            break;

        // ── LOGIN ────────────────────────────────────────────────────────────
        case 'login':
            $uname = trim($_POST['username'] ?? '');
            $pass  = $_POST['password'] ?? '';
            $user  = $db->fetchOne(
                "SELECT * FROM users WHERE username = ? AND status = 'Active'", [$uname]
            );
            if ($user && password_verify($pass, $user['password'])) {
                $_SESSION['logged_in'] = true;
                $_SESSION['user_id']   = $user['user_id'];
                $_SESSION['username']  = $user['username'];
                $_SESSION['name']      = $user['first_name'] . ' ' . $user['last_name'];
                $_SESSION['role']      = $user['role'];
                $_SESSION['email']     = $user['email'];
                header('Location: index.php?page=dashboard'); exit;
            } else {
                $_SESSION['login_error'] = 'Invalid username or password, or account is inactive.';
                header('Location: index.php?page=login'); exit;
            }
            break;

        // ── LOGOUT ───────────────────────────────────────────────────────────
        case 'logout':
            session_destroy();
            header('Location: index.php?page=login'); exit;

        // ── FORGOT PASSWORD ──────────────────────────────────────────────────
        case 'forgot_password':
            $email  = trim($_POST['email'] ?? '');
            $answer = strtolower(trim($_POST['security_answer'] ?? ''));
            $user   = $db->fetchOne("SELECT * FROM users WHERE email = ?", [$email]);
            if ($user && strtolower($user['security_answer']) === $answer) {
                $new_pass = $_POST['new_password'] ?? '';
                $confirm  = $_POST['confirm_password'] ?? '';
                if (strlen($new_pass) < 6) {
                    $_SESSION['reset_error'] = 'New password must be at least 6 characters.';
                } elseif ($new_pass !== $confirm) {
                    $_SESSION['reset_error'] = 'Passwords do not match.';
                } else {
                    $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
                    $db->query("UPDATE users SET password = ? WHERE user_id = ?",
                               [$hashed, $user['user_id']]);
                    $_SESSION['reset_msg'] = 'Password reset successfully! You can now log in.';
                }
            } else {
                $_SESSION['reset_error'] = 'Email or security answer is incorrect.';
            }
            header('Location: index.php?page=forgot_password'); exit;

        // ── ADD USER ─────────────────────────────────────────────────────────
        case 'add_user':
            if ($_SESSION['role'] !== 'Administrator') break;
            $fields = ['username','first_name','last_name','email','role',
                       'security_question','security_answer'];
            $data = [];
            foreach ($fields as $f) $data[$f] = trim($_POST[$f] ?? '');
            $data['password'] = password_hash($_POST['password'] ?? 'changeme', PASSWORD_DEFAULT);
            $data['status']   = 'Active';
            try {
                $db->query(
                    "INSERT INTO users (username,password,first_name,last_name,email,role,
                      status,security_question,security_answer)
                     VALUES (?,?,?,?,?,?,?,?,?)",
                    [$data['username'],$data['password'],$data['first_name'],$data['last_name'],
                     $data['email'],$data['role'],$data['status'],
                     $data['security_question'],$data['security_answer']]
                );
                $_SESSION['um_msg'] = ['type'=>'success','text'=>'User added successfully.'];
            } catch (Exception $e) {
                $_SESSION['um_msg'] = ['type'=>'error','text'=>'Error: ' . $e->getMessage()];
            }
            header('Location: index.php?page=user_management'); exit;

        // ── UPDATE USER ───────────────────────────────────────────────────────
        case 'update_user':
            if ($_SESSION['role'] !== 'Administrator') break;
            $uid = (int)($_POST['user_id'] ?? 0);
            $first = trim($_POST['first_name'] ?? '');
            $last  = trim($_POST['last_name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $role  = trim($_POST['role'] ?? 'Staff');
            $sq    = trim($_POST['security_question'] ?? '');
            $sa    = trim($_POST['security_answer'] ?? '');
            $new_pass = $_POST['new_password'] ?? '';

            try {
                if ($new_pass !== '') {
                    $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
                    $db->query(
                        "UPDATE users SET first_name=?,last_name=?,email=?,role=?,
                          security_question=?,security_answer=?,password=? WHERE user_id=?",
                        [$first,$last,$email,$role,$sq,$sa,$hashed,$uid]
                    );
                } else {
                    $db->query(
                        "UPDATE users SET first_name=?,last_name=?,email=?,role=?,
                          security_question=?,security_answer=? WHERE user_id=?",
                        [$first,$last,$email,$role,$sq,$sa,$uid]
                    );
                }
                // Update session if editing self
                if ($uid === (int)$_SESSION['user_id']) {
                    $_SESSION['name']  = "$first $last";
                    $_SESSION['email'] = $email;
                    $_SESSION['role']  = $role;
                }
                $_SESSION['um_msg'] = ['type'=>'success','text'=>'User updated successfully.'];
            } catch (Exception $e) {
                $_SESSION['um_msg'] = ['type'=>'error','text'=>'Error: ' . $e->getMessage()];
            }
            header('Location: index.php?page=user_management'); exit;

        // ── TOGGLE STATUS ─────────────────────────────────────────────────────
        case 'toggle_status':
            if ($_SESSION['role'] !== 'Administrator') break;
            $uid    = (int)($_POST['user_id'] ?? 0);
            $status = $_POST['new_status'] ?? 'Active';
            // Prevent locking out self
            if ($uid === (int)$_SESSION['user_id']) {
                $_SESSION['um_msg'] = ['type'=>'error','text'=>'You cannot deactivate your own account.'];
            } else {
                $db->query("UPDATE users SET status=? WHERE user_id=?", [$status, $uid]);
                $_SESSION['um_msg'] = ['type'=>'success','text'=>"Account set to $status."];
            }
            header('Location: index.php?page=user_management'); exit;

        // ── DELETE USER ───────────────────────────────────────────────────────
        case 'delete_user':
            if ($_SESSION['role'] !== 'Administrator') break;
            $uid = (int)($_POST['user_id'] ?? 0);
            if ($uid === (int)$_SESSION['user_id']) {
                $_SESSION['um_msg'] = ['type'=>'error','text'=>'You cannot delete your own account.'];
            } else {
                $db->query("DELETE FROM users WHERE user_id=?", [$uid]);
                $_SESSION['um_msg'] = ['type'=>'success','text'=>'User deleted.'];
            }
            header('Location: index.php?page=user_management'); exit;

        // ── ADD ENROLLMENT ───────────────────────────────────────────────────
        case 'add_enrollment':
            $sid  = (int)($_POST['student_id'] ?? 0);
            $cid  = (int)($_POST['course_id'] ?? 0);
            $iid  = (int)($_POST['instructor_id'] ?? 0);
            $sem  = trim($_POST['semester'] ?? '');
            try {
                $exists = $db->fetchOne(
                    "SELECT 1 FROM enrollments WHERE student_id = ? AND course_id = ? AND semester = ?",
                    [$sid, $cid, $sem]
                );
                if ($exists) {
                    $_SESSION['tx_msg'] = ['type' => 'error', 'text' => 'Student is already enrolled in this course for this semester.'];
                } else {
                    $db->query(
                        "INSERT INTO enrollments (student_id, course_id, instructor_id, semester) VALUES (?, ?, ?, ?)",
                        [$sid, $cid, $iid, $sem]
                    );
                    $_SESSION['tx_msg'] = ['type' => 'success', 'text' => 'Enrollment transaction processed successfully.'];
                }
            } catch (Exception $e) {
                $_SESSION['tx_msg'] = ['type' => 'error', 'text' => 'Error: ' . $e->getMessage()];
            }
            header('Location: index.php?page=enrollment_tx'); exit;

        // ── DELETE ENROLLMENT ────────────────────────────────────────────────
        case 'delete_enrollment':
            if ($_SESSION['role'] !== 'Administrator') break;
            $eid = (int)($_POST['enrollment_id'] ?? 0);
            try {
                $db->query("DELETE FROM enrollments WHERE enrollment_id = ?", [$eid]);
                $_SESSION['tx_msg'] = ['type' => 'success', 'text' => 'Enrollment record deleted.'];
            } catch (Exception $e) {
                $_SESSION['tx_msg'] = ['type' => 'error', 'text' => 'Error: ' . $e->getMessage()];
            }
            header('Location: index.php?page=enrollment_tx'); exit;

        // ── BORROW BOOK ──────────────────────────────────────────────────────
        case 'borrow_book':
            $sid  = (int)($_POST['student_id'] ?? 0);
            $bid  = (int)($_POST['book_id'] ?? 0);
            $bdate = trim($_POST['borrow_date'] ?? date('Y-m-d'));
            $ddate = trim($_POST['due_date'] ?? date('Y-m-d', strtotime('+14 days')));
            $uid   = (int)$_SESSION['user_id'];
            try {
                $book = $db->fetchOne("SELECT available_copies FROM books WHERE book_id = ?", [$bid]);
                if (!$book) {
                    $_SESSION['tx_msg'] = ['type' => 'error', 'text' => 'Book not found.'];
                } elseif ($book['available_copies'] <= 0) {
                    $_SESSION['tx_msg'] = ['type' => 'error', 'text' => 'No copies available for borrowing.'];
                } else {
                    $db->query("UPDATE books SET available_copies = available_copies - 1 WHERE book_id = ?", [$bid]);
                    $db->query(
                        "INSERT INTO book_borrowings (student_id, book_id, borrow_date, due_date, status, processed_by) VALUES (?, ?, ?, ?, 'Borrowed', ?)",
                        [$sid, $bid, $bdate, $ddate, $uid]
                    );
                    $_SESSION['tx_msg'] = ['type' => 'success', 'text' => 'Book borrowing transaction processed successfully.'];
                }
            } catch (Exception $e) {
                $_SESSION['tx_msg'] = ['type' => 'error', 'text' => 'Error: ' . $e->getMessage()];
            }
            header('Location: index.php?page=borrowing_tx'); exit;

        // ── RETURN BOOK ──────────────────────────────────────────────────────
        case 'return_book':
            $brid = (int)($_POST['borrow_id'] ?? 0);
            $rdate = trim($_POST['return_date'] ?? date('Y-m-d'));
            try {
                $borrow = $db->fetchOne("SELECT book_id, status FROM book_borrowings WHERE borrow_id = ?", [$brid]);
                if (!$borrow) {
                    $_SESSION['tx_msg'] = ['type' => 'error', 'text' => 'Borrow record not found.'];
                } elseif ($borrow['status'] === 'Returned') {
                    $_SESSION['tx_msg'] = ['type' => 'error', 'text' => 'Book has already been returned.'];
                } else {
                    $db->query("UPDATE books SET available_copies = available_copies + 1 WHERE book_id = ?", [$borrow['book_id']]);
                    $db->query("UPDATE book_borrowings SET return_date = ?, status = 'Returned' WHERE borrow_id = ?", [$rdate, $brid]);
                    $_SESSION['tx_msg'] = ['type' => 'success', 'text' => 'Book returned successfully.'];
                }
            } catch (Exception $e) {
                $_SESSION['tx_msg'] = ['type' => 'error', 'text' => 'Error: ' . $e->getMessage()];
            }
            header('Location: index.php?page=borrowing_tx'); exit;

        // ── DELETE BORROWING ──────────────────────────────────────────────────
        case 'delete_borrowing':
            if ($_SESSION['role'] !== 'Administrator') break;
            $brid = (int)($_POST['borrow_id'] ?? 0);
            try {
                $borrow = $db->fetchOne("SELECT book_id, status FROM book_borrowings WHERE borrow_id = ?", [$brid]);
                if ($borrow && $borrow['status'] === 'Borrowed') {
                    $db->query("UPDATE books SET available_copies = available_copies + 1 WHERE book_id = ?", [$borrow['book_id']]);
                }
                $db->query("DELETE FROM book_borrowings WHERE borrow_id = ?", [$brid]);
                $_SESSION['tx_msg'] = ['type' => 'success', 'text' => 'Borrowing record deleted.'];
            } catch (Exception $e) {
                $_SESSION['tx_msg'] = ['type' => 'error', 'text' => 'Error: ' . $e->getMessage()];
            }
            header('Location: index.php?page=borrowing_tx'); exit;

        // ── ADD PAYMENT ──────────────────────────────────────────────────────
        case 'add_payment':
            $sid  = (int)($_POST['student_id'] ?? 0);
            $amt  = (float)($_POST['amount'] ?? 0);
            $pdate = trim($_POST['payment_date'] ?? date('Y-m-d'));
            $pmeth = trim($_POST['payment_method'] ?? 'Cash');
            $ref   = trim($_POST['reference_number'] ?? '');
            $rem   = trim($_POST['remarks'] ?? '');
            $uid   = (int)$_SESSION['user_id'];
            try {
                $exists = $db->fetchOne("SELECT 1 FROM payments WHERE reference_number = ?", [$ref]);
                if ($exists) {
                    $_SESSION['tx_msg'] = ['type' => 'error', 'text' => 'Reference number already exists.'];
                } else {
                    $db->query(
                        "INSERT INTO payments (student_id, amount, payment_date, payment_method, reference_number, remarks, processed_by) VALUES (?, ?, ?, ?, ?, ?, ?)",
                        [$sid, $amt, $pdate, $pmeth, $ref, $rem, $uid]
                    );
                    $_SESSION['tx_msg'] = ['type' => 'success', 'text' => 'Payment transaction processed successfully.'];
                }
            } catch (Exception $e) {
                $_SESSION['tx_msg'] = ['type' => 'error', 'text' => 'Error: ' . $e->getMessage()];
            }
            header('Location: index.php?page=payment_tx'); exit;

        // ── UPDATE PAYMENT ───────────────────────────────────────────────────
        case 'update_payment':
            $pid   = (int)($_POST['payment_id'] ?? 0);
            $sid   = (int)($_POST['student_id'] ?? 0);
            $amt   = (float)($_POST['amount'] ?? 0);
            $pdate = trim($_POST['payment_date'] ?? date('Y-m-d'));
            $pmeth = trim($_POST['payment_method'] ?? 'Cash');
            $ref   = trim($_POST['reference_number'] ?? '');
            $rem   = trim($_POST['remarks'] ?? '');
            try {
                $exists = $db->fetchOne("SELECT 1 FROM payments WHERE reference_number = ? AND payment_id != ?", [$ref, $pid]);
                if ($exists) {
                    $_SESSION['tx_msg'] = ['type' => 'error', 'text' => 'Reference number already exists.'];
                } else {
                    $db->query(
                        "UPDATE payments SET student_id = ?, amount = ?, payment_date = ?, payment_method = ?, reference_number = ?, remarks = ? WHERE payment_id = ?",
                        [$sid, $amt, $pdate, $pmeth, $ref, $rem, $pid]
                    );
                    $_SESSION['tx_msg'] = ['type' => 'success', 'text' => 'Payment transaction updated successfully.'];
                }
            } catch (Exception $e) {
                $_SESSION['tx_msg'] = ['type' => 'error', 'text' => 'Error: ' . $e->getMessage()];
            }
            header('Location: index.php?page=payment_tx'); exit;

        // ── DELETE PAYMENT ───────────────────────────────────────────────────
        case 'delete_payment':
            if ($_SESSION['role'] !== 'Administrator') break;
            $pid = (int)($_POST['payment_id'] ?? 0);
            try {
                $db->query("DELETE FROM payments WHERE payment_id = ?", [$pid]);
                $_SESSION['tx_msg'] = ['type' => 'success', 'text' => 'Payment record deleted.'];
            } catch (Exception $e) {
                $_SESSION['tx_msg'] = ['type' => 'error', 'text' => 'Error: ' . $e->getMessage()];
            }
            header('Location: index.php?page=payment_tx'); exit;
    }
}

// ── Data for pages (from MySQL) ───────────────────────────────────────────────
$students    = [];
$departments = [];
$courses     = [];
$instructors = [];

if (!$db_error) {
    try {
        $students = $db->fetchAll(
            "SELECT s.student_id AS id,
                    CONCAT(s.first_name,' ',s.last_name) AS name,
                    d.department_name AS dept,
                    c.course_name AS course,
                    e.semester,
                    s.birtdate AS bdate
             FROM students s
             JOIN departments d ON s.department_id = d.department_id
             JOIN enrollments  e ON e.student_id   = s.student_id
             JOIN courses      c ON c.course_id     = e.course_id"
        );
        $departments = array_column(
            $db->fetchAll("SELECT department_name FROM departments ORDER BY department_name"), 
            'department_name'
        );
        $courses = array_column(
            $db->fetchAll("SELECT course_name FROM courses ORDER BY course_name"),
            'course_name'
        );
        $instructors = $db->fetchAll(
            "SELECT CONCAT(i.first_name,' ',i.last_name) AS name,
                    d.department_name AS dept
             FROM instructors i
             JOIN departments d ON i.department_id = d.department_id"
        );
    } catch (Exception $e) {
        $db_error = $e->getMessage();
    }
}

// ── Render ────────────────────────────────────────────────────────────────────
include 'includes/header.php';
include "includes/page_{$page}.php";
include 'includes/footer.php';
