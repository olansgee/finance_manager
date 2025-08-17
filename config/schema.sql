-- Database schema for the Core PHP MVC SafeKeeping Application

-- Users Table
-- Stores user account information, including their role.
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fullname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- SafeKeeping Accounts Table
-- Stores the main balance for each user's safekeeping account.
CREATE TABLE `safekeeping_accounts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `balance` decimal(15,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `safekeeping_accounts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Withdrawal Requests Table
-- Stores user requests for withdrawals, which require admin approval.
CREATE TABLE `withdrawal_requests` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `account_id` int(11) NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `account_id` (`account_id`),
  CONSTRAINT `withdrawal_requests_ibfk_1` FOREIGN KEY (`account_id`) REFERENCES `safekeeping_accounts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- SafeKeeping Transactions Table
-- Records all completed deposits and approved withdrawals (a ledger).
CREATE TABLE `safekeeping_transactions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `account_id` int(11) NOT NULL,
  `request_id` int(11) DEFAULT NULL, -- Link to the withdrawal request if applicable
  `type` enum('deposit','withdrawal') NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `account_id` (`account_id`),
  CONSTRAINT `safekeeping_transactions_ibfk_1` FOREIGN KEY (`account_id`) REFERENCES `safekeeping_accounts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed an admin user (optional, for development)
-- IMPORTANT: Replace 'password' with a securely hashed password in a real application.
-- For this project, we will hash it in the registration logic.
-- The password 'admin123' is used here as a placeholder.
INSERT INTO `users` (`fullname`, `email`, `password`, `role`) VALUES
('Admin User', 'admin@example.com', '$2y$10$9j6S9v.xN8X5Y.L3Z3j4kO9p1R5aB6c7D8e9F0g1H2i3J4k5L6m7', 'admin');
