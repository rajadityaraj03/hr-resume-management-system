-- Users table
CREATE TABLE `users` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('super_admin', 'hr_admin', 'viewer') DEFAULT 'viewer',
  `first_name` VARCHAR(50),
  `last_name` VARCHAR(50),
  `phone` VARCHAR(20),
  `status` TINYINT(1) DEFAULT 1,
  `last_login` DATETIME,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
);

-- Staff/Employees table
CREATE TABLE `staff` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `employee_id` VARCHAR(20) UNIQUE,
  `first_name` VARCHAR(50) NOT NULL,
  `last_name` VARCHAR(50) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(20),
  `department` VARCHAR(100),
  `position` VARCHAR(100),
  `hire_date` DATE,
  `salary` DECIMAL(10,2),
  `address` TEXT,
  `city` VARCHAR(50),
  `state` VARCHAR(50),
  `zip_code` VARCHAR(20),
  `country` VARCHAR(50),
  `status` ENUM('active', 'inactive', 'terminated') DEFAULT 'active',
  `created_by` INT(11),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  FOREIGN KEY (`created_by`) REFERENCES `users`(`id`)
);

-- Resumes table
CREATE TABLE `resumes` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `staff_id` INT(11) NOT NULL,
  `file_name` VARCHAR(255) NOT NULL,
  `original_name` VARCHAR(255) NOT NULL,
  `file_path` VARCHAR(500) NOT NULL,
  `file_size` INT(11),
  `file_type` VARCHAR(100),
  `uploaded_by` INT(11),
  `upload_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`staff_id`) REFERENCES `staff`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`uploaded_by`) REFERENCES `users`(`id`)
);

-- Insert default super admin
INSERT INTO `users` (`username`, `email`, `password`, `role`, `first_name`, `last_name`, `status`) 
VALUES (
  'superadmin',
  'admin@adminpanel.com',
  '$2y$10$YourHashedPasswordHere', -- Change this to actual hashed password
  'super_admin',
  'Super',
  'Admin',
  1
);

-- Default password: Admin@123 (you need to hash it using password_hash())