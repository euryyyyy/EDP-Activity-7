<?php
/**
 * Database update script
 */
require_once __DIR__ . '/includes/Database.php';

$db = new Database();
try {
    $pdo = $db->connect();
    echo "Connected successfully to database.\n";

    // 1. Create tables
    echo "Creating 'books' table...\n";
    $db->query("CREATE TABLE IF NOT EXISTS `books` (
      `book_id` int(11) NOT NULL AUTO_INCREMENT,
      `title` varchar(255) NOT NULL,
      `author` varchar(150) NOT NULL,
      `isbn` varchar(50) DEFAULT NULL,
      `category` varchar(100) NOT NULL,
      `total_copies` int(11) DEFAULT 1,
      `available_copies` int(11) DEFAULT 1,
      PRIMARY KEY (`book_id`),
      UNIQUE KEY `isbn` (`isbn`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;");

    echo "Creating 'book_borrowings' table...\n";
    $db->query("CREATE TABLE IF NOT EXISTS `book_borrowings` (
      `borrow_id` int(11) NOT NULL AUTO_INCREMENT,
      `student_id` int(11) NOT NULL,
      `book_id` int(11) NOT NULL,
      `borrow_date` date NOT NULL,
      `due_date` date NOT NULL,
      `return_date` date DEFAULT NULL,
      `status` enum('Borrowed','Returned','Overdue') DEFAULT 'Borrowed',
      `processed_by` int(11) DEFAULT NULL,
      PRIMARY KEY (`borrow_id`),
      KEY `student_id` (`student_id`),
      KEY `book_id` (`book_id`),
      KEY `processed_by` (`processed_by`),
      CONSTRAINT `book_borrowings_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE,
      CONSTRAINT `book_borrowings_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`book_id`) ON DELETE CASCADE,
      CONSTRAINT `book_borrowings_ibfk_3` FOREIGN KEY (`processed_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;");

    echo "Creating 'payments' table...\n";
    $db->query("CREATE TABLE IF NOT EXISTS `payments` (
      `payment_id` int(11) NOT NULL AUTO_INCREMENT,
      `student_id` int(11) NOT NULL,
      `amount` decimal(10,2) NOT NULL,
      `payment_date` date NOT NULL,
      `payment_method` varchar(50) NOT NULL,
      `reference_number` varchar(100) NOT NULL,
      `remarks` varchar(255) DEFAULT NULL,
      `processed_by` int(11) DEFAULT NULL,
      PRIMARY KEY (`payment_id`),
      UNIQUE KEY `reference_number` (`reference_number`),
      KEY `student_id` (`student_id`),
      KEY `processed_by` (`processed_by`),
      CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE,
      CONSTRAINT `payments_ibfk_2` FOREIGN KEY (`processed_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;");

    // 2. Insert dummy data (check if already exists first)
    $bookCount = $db->fetchOne("SELECT COUNT(*) as cnt FROM books")['cnt'];
    if ($bookCount == 0) {
        echo "Inserting dummy books...\n";
        $db->query("INSERT INTO `books` (`book_id`, `title`, `author`, `isbn`, `category`, `total_copies`, `available_copies`) VALUES
        (1, 'Introduction to Algorithms', 'Thomas H. Cormen', '978-0262033848', 'Computer Science', 5, 4),
        (2, 'Clean Code', 'Robert C. Martin', '978-0132350884', 'Computer Science', 4, 3),
        (3, 'The Great Gatsby', 'F. Scott Fitzgerald', '978-0743273565', 'Literature', 3, 3),
        (4, 'Principles of Economics', 'N. Gregory Mankiw', '978-1305155922', 'Economics', 2, 1),
        (5, 'Gray\'s Anatomy', 'Henry Gray', '978-0443066849', 'Medicine', 2, 2)");
    }

    $borrowCount = $db->fetchOne("SELECT COUNT(*) as cnt FROM book_borrowings")['cnt'];
    if ($borrowCount == 0) {
        echo "Inserting dummy borrowings...\n";
        $db->query("INSERT INTO `book_borrowings` (`student_id`, `book_id`, `borrow_date`, `due_date`, `return_date`, `status`, `processed_by`) VALUES
        (1, 1, '2026-05-01', '2026-05-15', '2026-05-14', 'Returned', 1),
        (2, 2, '2026-05-10', '2026-05-24', NULL, 'Borrowed', 1),
        (3, 4, '2026-05-12', '2026-05-26', NULL, 'Borrowed', 1),
        (4, 1, '2026-04-15', '2026-04-29', NULL, 'Overdue', 1),
        (5, 3, '2026-05-15', '2026-05-29', NULL, 'Borrowed', 1)");
    }

    $paymentCount = $db->fetchOne("SELECT COUNT(*) as cnt FROM payments")['cnt'];
    if ($paymentCount == 0) {
        echo "Inserting dummy payments...\n";
        $db->query("INSERT INTO `payments` (`student_id`, `amount`, `payment_date`, `payment_method`, `reference_number`, `remarks`, `processed_by`) VALUES
        (1, 15000.00, '2026-05-02', 'Bank Transfer', 'TXN-98230491', 'Tuition downpayment 1st Sem', 1),
        (2, 5000.00, '2026-05-05', 'GCash', 'TXN-28394012', 'Laboratory fee', 1),
        (3, 12000.00, '2026-05-10', 'Cash', 'TXN-48301923', 'Tuition installment', 1),
        (4, 3000.00, '2026-05-15', 'Credit Card', 'TXN-58392019', 'Library fines and library card fee', 1),
        (5, 15000.00, '2026-05-20', 'GCash', 'TXN-68291039', 'Full tuition payment', 1)");
    }

    echo "Database structure updated successfully!\n";

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
