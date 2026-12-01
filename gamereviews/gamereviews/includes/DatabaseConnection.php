<?php
/**
 * DatabaseConnection.php
 * ----------------------
 * Self-healing PDO Connection with Multi-Users, RBAC and Post-Moderation Auto-Migration
 */

$host     = 'localhost';
$dbname   = 'gamereviews_db';
$user     = 'root';
$password = ''; 

try {
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, $user, $password, $options);

    // Verify if users table exists and has sample accounts
    $stmt = $pdo->query("SHOW TABLES LIKE 'users'");
    $needInit = false;
    if ($stmt->rowCount() == 0) {
        $needInit = true;
    } else {
        $checkUsers = $pdo->query("SELECT COUNT(*) FROM `users`")->fetchColumn();
        if ($checkUsers < 4) {
            $needInit = true;
        }
    }

    if ($needInit) {
        $pdo->exec("
            DROP TABLE IF EXISTS `reviews`;
            DROP TABLE IF EXISTS `categories`;
            DROP TABLE IF EXISTS `users`;

            CREATE TABLE `users` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `username` VARCHAR(50) NOT NULL UNIQUE,
                `email` VARCHAR(150) NOT NULL UNIQUE,
                `password` VARCHAR(255) NOT NULL,
                `role` ENUM('admin', 'reviewer') DEFAULT 'reviewer',
                `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

            CREATE TABLE `categories` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `name` VARCHAR(50) NOT NULL UNIQUE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

            CREATE TABLE IF NOT EXISTS `contact_messages` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `name` VARCHAR(100) NOT NULL,
                `email` VARCHAR(150) NOT NULL,
                `subject` VARCHAR(200) NOT NULL,
                `message` TEXT NOT NULL,
                `status` ENUM('unread', 'read') NOT NULL DEFAULT 'unread',
                `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

            CREATE TABLE `reviews` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `title` VARCHAR(200) NOT NULL,
                `review_text` TEXT NOT NULL,
                `rating` TINYINT NOT NULL CHECK (`rating` BETWEEN 1 AND 10),
                `image` VARCHAR(255) DEFAULT 'default_game.jpg',
                `user_id` INT NOT NULL,
                `category_id` INT NOT NULL,
                `status` ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'approved',
                `rejection_reason` VARCHAR(255) DEFAULT NULL,
                `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                CONSTRAINT `fk_reviews_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
                CONSTRAINT `fk_reviews_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

            -- 5 Distinct Users: 1 Super Admin and 4 Active Reviewers
            INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`) VALUES
            (1, 'admin', 'admin@gamereviews.local', '$2y$10$wT8K8U1h9Z7rQ.V1K9Y6E.rX0yN0lQ7f3L1mZ6A7n2B1j8X5k3Y0G', 'admin'),
            (2, 'alex_mercer', 'alex@gamereviews.local', '$2y$10$wT8K8U1h9Z7rQ.V1K9Y6E.rX0yN0lQ7f3L1mZ6A7n2B1j8X5k3Y0G', 'reviewer'),
            (3, 'sarah_connor', 'sarah@gamereviews.local', '$2y$10$wT8K8U1h9Z7rQ.V1K9Y6E.rX0yN0lQ7f3L1mZ6A7n2B1j8X5k3Y0G', 'reviewer'),
            (4, 'david_miller', 'david@gamereviews.local', '$2y$10$wT8K8U1h9Z7rQ.V1K9Y6E.rX0yN0lQ7f3L1mZ6A7n2B1j8X5k3Y0G', 'reviewer'),
            (5, 'elena_rostova', 'elena@gamereviews.local', '$2y$10$wT8K8U1h9Z7rQ.V1K9Y6E.rX0yN0lQ7f3L1mZ6A7n2B1j8X5k3Y0G', 'reviewer');

            INSERT INTO `categories` (`id`, `name`) VALUES
            (1, 'Action / Adventure'),
            (2, 'Role-Playing (RPG)'),
            (3, 'Strategy'),
            (4, 'Racing / Sports'),
            (5, 'Survival Horror'),
            (6, 'First-Person Shooter (FPS)'),
            (7, 'Simulation & Sandbox');

            -- Reviews authored by different users
            INSERT INTO `reviews` (`id`, `title`, `review_text`, `rating`, `image`, `user_id`, `category_id`, `status`, `rejection_reason`, `created_at`) VALUES
            (1, 'Elden Ring: Shadow of the Erdtree', 'An extraordinary expansion that redefines open-world level design. From the challenging boss battles to the haunting atmospheric music, the Realm of Shadow delivers an unforgettable gaming adventure for Soulsborne enthusiasts.', 10, 'default_game.jpg', 2, 2, 'approved', NULL, '2026-09-15 10:30:00'),
            (2, 'Cyberpunk 2077: Phantom Liberty', 'Night City shines brighter than ever in this espionage thriller. With the overhauled 2.0 skill tree, intense dogfights in Dogtown, and phenomenal acting from Idris Elba, it stands as a triumphant comeback.', 9, 'default_game.jpg', 3, 2, 'approved', NULL, '2026-09-18 14:15:00'),
            (3, 'Resident Evil 4 Remake', 'Capcom delivers a masterclass in modernizing survival horror. The tense resource management, reimagined parry mechanics with the combat knife, and polished visuals preserve the classic charm while modernizing combat.', 9, 'default_game.jpg', 4, 5, 'approved', NULL, '2026-09-22 09:45:00'),
            (4, 'Hades II', 'Supergiant Games strikes gold again. Melinoe offers a completely fresh, spell-casting combat style that feels distinct from Zagreus. The Greek mythology lore, vibrant art direction, and endless replay value make it an instant hit.', 9, 'default_game.jpg', 5, 1, 'approved', NULL, '2026-10-02 16:20:00'),
            (5, 'Forza Horizon 5', 'The definitive arcade racing experience set in gorgeous, diverse Mexico. The responsive vehicle handling, massive car roster, and seamless multiplayer convoy system make every drive exhilarating.', 8, 'default_game.jpg', 3, 4, 'approved', NULL, '2026-10-10 11:00:00'),
            (6, 'Black Myth: Wukong', 'A breathtaking journey inspired by Journey to the West. Visuals built in Unreal Engine 5 are stunning, boss fights are challenging, and combat feels impactful with the Ruyi Jingu Bang staff stances.', 9, 'default_game.jpg', 2, 1, 'approved', NULL, '2026-10-12 15:40:00'),
            (7, 'Silent Hill 2 Remake', 'Bloober Team delivered beyond all expectations. The psychological tension, foggy streets of Silent Hill, and emotional soundtrack pay deep respect to the original while feeling terrifying.', 10, 'default_game.jpg', 3, 5, 'pending', NULL, '2026-10-28 10:04:00'),
            (8, 'Grand Theft Auto VI', 'Rockstar Games promises to set new standards for open-world games with Vice City. However, the game is not yet released for official review.', 7, 'default_game.jpg', 2, 1, 'rejected', 'The game has not been officially released yet. Please submit your review after the official commercial launch.', '2026-10-27 18:00:00'),
            (9, 'DOOM Eternal', 'An exhilarating masterclass in high-octane combat chess. id Software elevates the shooter genre with fluid double-dashing, aerial maneuvers, and intense resource cycling between glory kills, flame belch, and the chainsaw. Mick Gordon\'s industrial soundtrack elevates every arena encounter into pure adrenaline.', 10, 'default_game.jpg', 4, 6, 'approved', NULL, '2026-10-15 14:20:00'),
            (10, 'Half-Life: Alyx', 'Valve sets the benchmark for narrative-driven virtual reality. The tactile physics-based gravity gloves, nail-biting stealth sequences against the blind creature Jeff, and hyper-detailed City 17 alleys create an unparalleled level of atmospheric immersion that every modern VR shooter aspires to.', 10, 'default_game.jpg', 3, 6, 'approved', NULL, '2026-10-18 09:15:00'),
            (11, 'Titanfall 2', 'Widely celebrated for one of the most inventive single-player campaigns in first-person shooter history. The time-shifting mechanic in the Effect and Cause mission and the heartfelt camaraderie between pilot Jack Cooper and Vanguard Titan BT-7274 deliver unforgettable emotional and gameplay highs.', 9, 'default_game.jpg', 5, 6, 'pending', NULL, '2026-10-28 11:15:00'),
            (12, 'Civilization VI', 'Firaxis Games masterfully revitalizes the 4X turn-based strategy formula with unstacked city districts and dynamic environmental diplomacy. Balancing scientific innovation, cultural heritage, and military might across millennia delivers the quintessential just-one-more-turn addiction.', 9, 'default_game.jpg', 2, 3, 'approved', NULL, '2026-10-20 16:45:00'),
            (13, 'Total War: Warhammer III', 'The sheer scale of the Immortal Empires campaign sets a high watermark for real-time tactical battles combined with empire management. Leading monstrous daemon legions and coordinating complex battlefield maneuvers against grand armies offers hundreds of hours of deep tactical satisfaction.', 8, 'default_game.jpg', 4, 3, 'approved', NULL, '2026-10-22 13:10:00'),
            (14, 'Microsoft Flight Simulator', 'A monumental engineering achievement driven by real-time meteorological satellite telemetry and Azure cloud rendering. Navigating light aircraft through authentic cloud formations and touching down on hand-crafted international runways provides an unmatched Zen-like simulation experience.', 9, 'default_game.jpg', 5, 7, 'approved', NULL, '2026-10-24 10:00:00'),
            (15, 'Cities: Skylines', 'The reigning champion of modern municipal simulators. Overcoming intricate highway traffic bottlenecks, managing district taxation, and upgrading water and power grids reward thoughtful planning and provide endless creative satisfaction.', 9, 'default_game.jpg', 3, 7, 'approved', NULL, '2026-10-25 15:30:00');

            CREATE TABLE IF NOT EXISTS `contact_messages` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `name` VARCHAR(100) NOT NULL,
                `email` VARCHAR(150) NOT NULL,
                `subject` VARCHAR(200) NOT NULL,
                `message` TEXT NOT NULL,
                `status` ENUM('unread', 'read') NOT NULL DEFAULT 'unread',
                `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

            INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `status`, `created_at`) VALUES
            (1, 'Alex Mercer', 'alex@gamereviews.local', 'Question about review scoring criteria', 'Hi Admin, could you clarify whether graphics performance and bug stability should be factored into the overall 1-10 rating score? Thanks!', 'unread', '2026-10-28 10:35:27'),
            (2, 'Sarah Connor', 'sarah@gamereviews.local', 'Submission guideline question regarding horror games', 'Dear Administrator, are survival horror remakes eligible for game of the year critique awards on the platform? Thank you.', 'unread', '2026-10-28 10:40:01');
        ");
    } else {
        // Auto-migration: check if 'status' column exists
        $colCheck = $pdo->query("SHOW COLUMNS FROM `reviews` LIKE 'status'")->fetch();
        if (!$colCheck) {
            $pdo->exec("ALTER TABLE `reviews` 
                        ADD COLUMN `status` ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'approved' AFTER `category_id`,
                        ADD COLUMN `rejection_reason` VARCHAR(255) DEFAULT NULL AFTER `status`");
        }

        $pdo->exec("CREATE TABLE IF NOT EXISTS `contact_messages` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `name` VARCHAR(100) NOT NULL,
            `email` VARCHAR(150) NOT NULL,
            `subject` VARCHAR(200) NOT NULL,
            `message` TEXT NOT NULL,
            `status` ENUM('unread', 'read') NOT NULL DEFAULT 'unread',
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

        // Ensure categories 6 and 7 exist
        $pdo->exec("INSERT IGNORE INTO `categories` (`id`, `name`) VALUES
            (6, 'First-Person Shooter (FPS)'),
            (7, 'Simulation & Sandbox');");
    }
} catch (PDOException $e) {
    $title = "Database Error";
    $output = "<h2>Database Service Unavailable</h2><p>" . htmlspecialchars($e->getMessage()) . "</p>";
    include __DIR__ . '/../templates/layout.html.php';
    exit();
}
