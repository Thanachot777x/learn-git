-- ============================================================
-- IT Support Helpdesk (โรงเรียนบ้านครัว ซิเมนต์ไทยสงเคราะห์)
-- Database : it_support
-- Generated: 2026-12-01 17:09:39
-- Tables   : 9
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ------------------------------------------------------------
-- Table structure for table `buildings`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `buildings`;
CREATE TABLE `buildings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table `buildings` (4 rows)
INSERT INTO `buildings` (`id`, `name`, `created_at`) VALUES (1, 'อาคารเรียนหลังที่ 1', '2026-06-14 02:12:02');
INSERT INTO `buildings` (`id`, `name`, `created_at`) VALUES (2, 'อาคารเรียนหลังที่ 2', '2026-06-14 02:12:02');
INSERT INTO `buildings` (`id`, `name`, `created_at`) VALUES (3, 'อาคารเรียนเพื่อนศิลปิน 7', '2026-06-14 02:12:02');
INSERT INTO `buildings` (`id`, `name`, `created_at`) VALUES (4, 'อาคารเอนกประสงค์', '2026-06-14 02:12:02');

-- ------------------------------------------------------------
-- Table structure for table `departments`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `departments`;
CREATE TABLE `departments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table `departments` (12 rows)
INSERT INTO `departments` (`id`, `name`, `created_at`) VALUES (1, 'ภาษาไทย', '2026-06-13 21:09:15');
INSERT INTO `departments` (`id`, `name`, `created_at`) VALUES (2, 'คณิตศาสตร์', '2026-06-13 21:09:15');
INSERT INTO `departments` (`id`, `name`, `created_at`) VALUES (3, 'วิทยาศาสตร์และเทคโนโลยี', '2026-06-13 21:09:15');
INSERT INTO `departments` (`id`, `name`, `created_at`) VALUES (4, 'ภาษาต่างประเทศ', '2026-06-13 21:09:15');
INSERT INTO `departments` (`id`, `name`, `created_at`) VALUES (5, 'สุขศึกษาและพลศึกษา', '2026-06-14 01:39:18');
INSERT INTO `departments` (`id`, `name`, `created_at`) VALUES (8, 'ศิลปะ', '2026-06-29 19:12:08');
INSERT INTO `departments` (`id`, `name`, `created_at`) VALUES (9, 'งานอาคารสถานที่', '2026-10-21 18:42:08');
INSERT INTO `departments` (`id`, `name`, `created_at`) VALUES (10, 'ปฐมวัย', '2026-12-01 17:36:21');
INSERT INTO `departments` (`id`, `name`, `created_at`) VALUES (11, 'สังคมศึกษา ศาสนาและวัฒนธรรม', '2026-12-01 17:36:21');
INSERT INTO `departments` (`id`, `name`, `created_at`) VALUES (12, 'การงานอาชีพ', '2026-12-01 17:36:21');
INSERT INTO `departments` (`id`, `name`, `created_at`) VALUES (13, 'ผู้บริหารสถานศึกษา', '2026-12-01 17:36:21');
INSERT INTO `departments` (`id`, `name`, `created_at`) VALUES (14, 'งานธุรการ', '2026-12-01 17:36:21');

-- ------------------------------------------------------------
-- Table structure for table `device_types`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `device_types`;
CREATE TABLE `device_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `sort_order` int(11) DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table `device_types` (10 rows)
INSERT INTO `device_types` (`id`, `name`, `created_at`, `sort_order`) VALUES (1, 'คอมพิวเตอร์ / โน้ตบุ๊ก', '2026-06-14 02:12:02', 1);
INSERT INTO `device_types` (`id`, `name`, `created_at`, `sort_order`) VALUES (2, 'เครื่องพิมพ์ (Printer / สแกนเนอร์)', '2026-06-14 02:12:02', 2);
INSERT INTO `device_types` (`id`, `name`, `created_at`, `sort_order`) VALUES (3, 'เครือข่าย (Network / Wi-Fi)', '2026-06-14 02:12:02', 3);
INSERT INTO `device_types` (`id`, `name`, `created_at`, `sort_order`) VALUES (5, 'อุปกรณ์ต่อพ่วง (เมาส์ / คีย์บอร์ด / สาย)', '2026-06-14 02:16:36', 5);
INSERT INTO `device_types` (`id`, `name`, `created_at`, `sort_order`) VALUES (6, 'อื่นๆ', '2026-07-23 17:16:22', 99);
INSERT INTO `device_types` (`id`, `name`, `created_at`, `sort_order`) VALUES (7, 'โปรเจคเตอร์ / Smart TV / จอภาพ', '2026-07-23 18:26:46', 4);
INSERT INTO `device_types` (`id`, `name`, `created_at`, `sort_order`) VALUES (8, 'เครื่องเสียง / ไมโครโฟน', '2026-12-01 17:36:21', 6);
INSERT INTO `device_types` (`id`, `name`, `created_at`, `sort_order`) VALUES (9, 'กล้องวงจรปิด (CCTV)', '2026-12-01 17:36:21', 7);
INSERT INTO `device_types` (`id`, `name`, `created_at`, `sort_order`) VALUES (10, 'ระบบงานโรงเรียน (ปพ.5 / สอบออนไลน์)', '2026-12-01 17:36:21', 8);
INSERT INTO `device_types` (`id`, `name`, `created_at`, `sort_order`) VALUES (11, 'ระบบไฟฟ้า / อุปกรณ์อาคารเรียน', '2026-12-01 17:36:21', 9);

-- ------------------------------------------------------------
-- Table structure for table `notifications`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `notifications`;
CREATE TABLE `notifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `ticket_id` int(11) DEFAULT NULL,
  `title` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `is_read` (`is_read`),
  CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table `notifications` (0 rows)

-- ------------------------------------------------------------
-- Table structure for table `notification_settings`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `notification_settings`;
CREATE TABLE `notification_settings` (
  `id` int(11) NOT NULL DEFAULT 1,
  `line_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `line_channel_token` text DEFAULT NULL,
  `line_target_id` varchar(120) DEFAULT NULL,
  `email_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `smtp_host` varchar(150) DEFAULT 'smtp.gmail.com',
  `smtp_port` int(11) NOT NULL DEFAULT 587,
  `smtp_secure` enum('tls','ssl','none') NOT NULL DEFAULT 'tls',
  `smtp_user` varchar(150) DEFAULT NULL,
  `smtp_pass` varchar(255) DEFAULT NULL,
  `smtp_from_name` varchar(150) DEFAULT 'ระบบแจ้งซ่อมไอที โรงเรียนบ้านครัวฯ',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table `notification_settings` (1 rows)
INSERT INTO `notification_settings` (`id`, `line_enabled`, `line_channel_token`, `line_target_id`, `email_enabled`, `smtp_host`, `smtp_port`, `smtp_secure`, `smtp_user`, `smtp_pass`, `smtp_from_name`, `updated_at`) VALUES (1, 0, '', '', 0, 'smtp.gmail.com', 587, 'tls', '', '', 'ระบบแจ้งซ่อมไอที โรงเรียนบ้านครัวฯ', '2026-12-01 19:25:58');

-- ------------------------------------------------------------
-- Table structure for table `positions`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `positions`;
CREATE TABLE `positions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table `positions` (7 rows)
INSERT INTO `positions` (`id`, `name`, `sort_order`, `created_at`) VALUES (1, 'ผู้อำนวยการโรงเรียน', 1, '2026-12-01 18:08:33');
INSERT INTO `positions` (`id`, `name`, `sort_order`, `created_at`) VALUES (2, 'ครูชำนาญการพิเศษ', 2, '2026-12-01 18:08:33');
INSERT INTO `positions` (`id`, `name`, `sort_order`, `created_at`) VALUES (3, 'ครูชำนาญการ', 3, '2026-12-01 18:08:33');
INSERT INTO `positions` (`id`, `name`, `sort_order`, `created_at`) VALUES (4, 'ครู', 4, '2026-12-01 18:08:33');
INSERT INTO `positions` (`id`, `name`, `sort_order`, `created_at`) VALUES (5, 'เจ้าหน้าที่ธุรการ', 5, '2026-12-01 18:08:33');
INSERT INTO `positions` (`id`, `name`, `sort_order`, `created_at`) VALUES (6, 'พี่เลี้ยงเด็กพิการ', 6, '2026-12-01 18:08:33');
INSERT INTO `positions` (`id`, `name`, `sort_order`, `created_at`) VALUES (7, 'นักการภารโรง', 7, '2026-12-01 18:08:33');

-- ------------------------------------------------------------
-- Table structure for table `tickets`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `tickets`;
CREATE TABLE `tickets` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ticket_no` varchar(20) NOT NULL,
  `user_id` int(11) NOT NULL,
  `assigned_to` int(11) DEFAULT NULL,
  `title` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `category` enum('hardware','software','network','other') NOT NULL DEFAULT 'other',
  `device_type_id` int(11) DEFAULT NULL,
  `device_type` varchar(100) DEFAULT NULL,
  `device_name` varchar(100) DEFAULT NULL,
  `serial_no` varchar(100) DEFAULT NULL,
  `priority` enum('low','medium','high','urgent') NOT NULL DEFAULT 'medium',
  `building` varchar(100) DEFAULT NULL,
  `floor` varchar(20) DEFAULT NULL,
  `room` varchar(50) DEFAULT NULL,
  `status` enum('open','in_progress','resolved','closed') NOT NULL DEFAULT 'open',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `building_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ticket_no` (`ticket_no`),
  KEY `user_id` (`user_id`),
  KEY `assigned_to` (`assigned_to`),
  KEY `building_id` (`building_id`),
  CONSTRAINT `tickets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `tickets_ibfk_2` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`),
  CONSTRAINT `tickets_ibfk_3` FOREIGN KEY (`building_id`) REFERENCES `buildings` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table `tickets` (0 rows)

-- ------------------------------------------------------------
-- Table structure for table `ticket_updates`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `ticket_updates`;
CREATE TABLE `ticket_updates` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ticket_id` int(11) NOT NULL,
  `updated_by` int(11) NOT NULL,
  `old_status` enum('open','in_progress','resolved','closed') DEFAULT NULL,
  `new_status` enum('open','in_progress','resolved','closed') DEFAULT NULL,
  `note` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `image` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ticket_id` (`ticket_id`),
  KEY `updated_by` (`updated_by`),
  CONSTRAINT `ticket_updates_ibfk_1` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`),
  CONSTRAINT `ticket_updates_ibfk_2` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table `ticket_updates` (0 rows)

-- ------------------------------------------------------------
-- Table structure for table `users`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `line_user_id` varchar(64) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `role` enum('teacher','technician','admin') NOT NULL DEFAULT 'teacher',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `department_id` int(11) DEFAULT NULL,
  `position_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  KEY `department_id` (`department_id`),
  CONSTRAINT `users_ibfk_1` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table `users` (22 rows)
INSERT INTO `users` (`id`, `username`, `password`, `fullname`, `email`, `phone`, `avatar`, `line_user_id`, `department`, `role`, `status`, `created_at`, `department_id`, `position_id`) VALUES (2, 'admin', '$2y$10$KQCG29mCHsAJcS8gRagz3uyqwfGeXtRpShl28hAyUdMi/uWLElxZ.', 'Thanachot', 'admin@company.com', '0924378057', NULL, NULL, 'วิทยาศาสตร์และเทคโนโลยี', 'admin', 'active', '2026-07-02 16:39:07', 3, NULL);
INSERT INTO `users` (`id`, `username`, `password`, `fullname`, `email`, `phone`, `avatar`, `line_user_id`, `department`, `role`, `status`, `created_at`, `department_id`, `position_id`) VALUES (3, 'kritsada', '$2y$10$k17MNMTi.JjS3wutuXgKIOxhhPHdYKk/UAvTeQoeHxczHC.ilOyTa', 'kritsada', 'pp@gmail.com', '', NULL, NULL, '', 'admin', 'active', '2026-07-02 16:45:18', NULL, NULL);
INSERT INTO `users` (`id`, `username`, `password`, `fullname`, `email`, `phone`, `avatar`, `line_user_id`, `department`, `role`, `status`, `created_at`, `department_id`, `position_id`) VALUES (11, 'tech01', '$2y$10$4tSsUB9097OCjJa3g4Hpy.JnfE3MBknmTfKbosnCGg8smYazQoIzi', 'ธนโชติ', 'basthanachot07@gmail.com', '0924378057', NULL, NULL, 'งานอาคารสถานที่', 'technician', 'active', '2026-10-21 18:49:21', 9, NULL);
INSERT INTO `users` (`id`, `username`, `password`, `fullname`, `email`, `phone`, `avatar`, `line_user_id`, `department`, `role`, `status`, `created_at`, `department_id`, `position_id`) VALUES (12, 'tech02', '$2y$10$t00SvuLbzvEJBAO5Jtj7CuObDxqRU3j7IWd1Rb2zHsY4caz.Dlj8O', 'kritsada', 'kritsada.tech@company.com', '', NULL, NULL, 'งานอาคารสถานที่', 'technician', 'active', '2026-11-29 14:35:41', 9, NULL);
INSERT INTO `users` (`id`, `username`, `password`, `fullname`, `email`, `phone`, `avatar`, `line_user_id`, `department`, `role`, `status`, `created_at`, `department_id`, `position_id`) VALUES (13, 't01', '$2y$10$emAl9CGwlfAJ1mSmQkzb2.DgTQLcuiBhjk2kPi/aT1Sl8u5.Ds5pO', 'นายกิตติศักดิ์ ประเสริฐ', NULL, NULL, 'assets/img/avatars/t01.jpg', NULL, 'ผู้บริหารสถานศึกษา', 'teacher', 'active', '2026-12-01 18:35:40', 13, 1);
INSERT INTO `users` (`id`, `username`, `password`, `fullname`, `email`, `phone`, `avatar`, `line_user_id`, `department`, `role`, `status`, `created_at`, `department_id`, `position_id`) VALUES (14, 't02', '$2y$10$emAl9CGwlfAJ1mSmQkzb2.DgTQLcuiBhjk2kPi/aT1Sl8u5.Ds5pO', 'นางปภินพิทย์ ฟันเฟื่องฟู', NULL, NULL, 'assets/img/avatars/t02.jpg', NULL, 'ปฐมวัย', 'teacher', 'active', '2026-12-01 18:35:40', 10, 2);
INSERT INTO `users` (`id`, `username`, `password`, `fullname`, `email`, `phone`, `avatar`, `line_user_id`, `department`, `role`, `status`, `created_at`, `department_id`, `position_id`) VALUES (15, 't03', '$2y$10$emAl9CGwlfAJ1mSmQkzb2.DgTQLcuiBhjk2kPi/aT1Sl8u5.Ds5pO', 'นางสาววิชชุลดา นุตภิบาล', NULL, NULL, 'assets/img/avatars/t03.jpg', NULL, 'ปฐมวัย', 'teacher', 'active', '2026-12-01 18:35:40', 10, 4);
INSERT INTO `users` (`id`, `username`, `password`, `fullname`, `email`, `phone`, `avatar`, `line_user_id`, `department`, `role`, `status`, `created_at`, `department_id`, `position_id`) VALUES (16, 't04', '$2y$10$emAl9CGwlfAJ1mSmQkzb2.DgTQLcuiBhjk2kPi/aT1Sl8u5.Ds5pO', 'นางกาญจนา รอดเดชา', NULL, NULL, 'assets/img/avatars/t04.jpg', NULL, 'ภาษาไทย', 'teacher', 'active', '2026-12-01 18:35:40', 1, 2);
INSERT INTO `users` (`id`, `username`, `password`, `fullname`, `email`, `phone`, `avatar`, `line_user_id`, `department`, `role`, `status`, `created_at`, `department_id`, `position_id`) VALUES (17, 't05', '$2y$10$emAl9CGwlfAJ1mSmQkzb2.DgTQLcuiBhjk2kPi/aT1Sl8u5.Ds5pO', 'นางสาวทัศนีย์ กวางทอง', NULL, NULL, 'assets/img/avatars/t05.jpg', NULL, 'ภาษาไทย', 'teacher', 'active', '2026-12-01 18:35:40', 1, 3);
INSERT INTO `users` (`id`, `username`, `password`, `fullname`, `email`, `phone`, `avatar`, `line_user_id`, `department`, `role`, `status`, `created_at`, `department_id`, `position_id`) VALUES (18, 't06', '$2y$10$emAl9CGwlfAJ1mSmQkzb2.DgTQLcuiBhjk2kPi/aT1Sl8u5.Ds5pO', 'นางสาวณัฐชา ทิพย์ประเสริฐ', NULL, NULL, 'assets/img/avatars/t06.jpg', NULL, 'ภาษาไทย', 'teacher', 'active', '2026-12-01 18:35:40', 1, 4);
INSERT INTO `users` (`id`, `username`, `password`, `fullname`, `email`, `phone`, `avatar`, `line_user_id`, `department`, `role`, `status`, `created_at`, `department_id`, `position_id`) VALUES (19, 't07', '$2y$10$emAl9CGwlfAJ1mSmQkzb2.DgTQLcuiBhjk2kPi/aT1Sl8u5.Ds5pO', 'นางธนภร ทรัพย์คร้าม', NULL, NULL, 'assets/img/avatars/t07.jpg', NULL, 'คณิตศาสตร์', 'teacher', 'active', '2026-12-01 18:35:40', 2, 4);
INSERT INTO `users` (`id`, `username`, `password`, `fullname`, `email`, `phone`, `avatar`, `line_user_id`, `department`, `role`, `status`, `created_at`, `department_id`, `position_id`) VALUES (20, 't08', '$2y$10$emAl9CGwlfAJ1mSmQkzb2.DgTQLcuiBhjk2kPi/aT1Sl8u5.Ds5pO', 'นางสาวนิภาวรรณ ชูวงษ์', NULL, NULL, 'assets/img/avatars/t08.jpg', NULL, 'คณิตศาสตร์', 'teacher', 'active', '2026-12-01 18:35:40', 2, 3);
INSERT INTO `users` (`id`, `username`, `password`, `fullname`, `email`, `phone`, `avatar`, `line_user_id`, `department`, `role`, `status`, `created_at`, `department_id`, `position_id`) VALUES (21, 't09', '$2y$10$emAl9CGwlfAJ1mSmQkzb2.DgTQLcuiBhjk2kPi/aT1Sl8u5.Ds5pO', 'นายธันฐกรณ์ เฉลิมวัฒน์', NULL, NULL, 'assets/img/avatars/t09.jpg', NULL, 'วิทยาศาสตร์และเทคโนโลยี', 'teacher', 'active', '2026-12-01 18:35:40', 3, 3);
INSERT INTO `users` (`id`, `username`, `password`, `fullname`, `email`, `phone`, `avatar`, `line_user_id`, `department`, `role`, `status`, `created_at`, `department_id`, `position_id`) VALUES (22, 't10', '$2y$10$emAl9CGwlfAJ1mSmQkzb2.DgTQLcuiBhjk2kPi/aT1Sl8u5.Ds5pO', 'นายนิรัน สังขมาน', NULL, NULL, 'assets/img/avatars/t10.jpg', NULL, 'สังคมศึกษา ศาสนาและวัฒนธรรม', 'teacher', 'active', '2026-12-01 18:35:40', 11, 3);
INSERT INTO `users` (`id`, `username`, `password`, `fullname`, `email`, `phone`, `avatar`, `line_user_id`, `department`, `role`, `status`, `created_at`, `department_id`, `position_id`) VALUES (23, 't11', '$2y$10$emAl9CGwlfAJ1mSmQkzb2.DgTQLcuiBhjk2kPi/aT1Sl8u5.Ds5pO', 'นายธนชาต เจริญสุข', NULL, NULL, 'assets/img/avatars/t11.jpg', NULL, 'สังคมศึกษา ศาสนาและวัฒนธรรม', 'teacher', 'active', '2026-12-01 18:35:40', 11, 4);
INSERT INTO `users` (`id`, `username`, `password`, `fullname`, `email`, `phone`, `avatar`, `line_user_id`, `department`, `role`, `status`, `created_at`, `department_id`, `position_id`) VALUES (24, 't12', '$2y$10$emAl9CGwlfAJ1mSmQkzb2.DgTQLcuiBhjk2kPi/aT1Sl8u5.Ds5pO', 'นายวีรยุทธ สมณะ', NULL, NULL, 'assets/img/avatars/t12.jpg', NULL, 'สุขศึกษาและพลศึกษา', 'teacher', 'active', '2026-12-01 18:35:40', 5, 3);
INSERT INTO `users` (`id`, `username`, `password`, `fullname`, `email`, `phone`, `avatar`, `line_user_id`, `department`, `role`, `status`, `created_at`, `department_id`, `position_id`) VALUES (25, 't13', '$2y$10$emAl9CGwlfAJ1mSmQkzb2.DgTQLcuiBhjk2kPi/aT1Sl8u5.Ds5pO', 'นางสาวณัฎฐิยากรณ์ อัคราภิรมย์', NULL, NULL, 'assets/img/avatars/t13.jpg', NULL, 'สุขศึกษาและพลศึกษา', 'teacher', 'active', '2026-12-01 18:35:40', 5, 6);
INSERT INTO `users` (`id`, `username`, `password`, `fullname`, `email`, `phone`, `avatar`, `line_user_id`, `department`, `role`, `status`, `created_at`, `department_id`, `position_id`) VALUES (26, 't14', '$2y$10$emAl9CGwlfAJ1mSmQkzb2.DgTQLcuiBhjk2kPi/aT1Sl8u5.Ds5pO', 'นายนรรถพงษ์ ทิมฉิม', NULL, NULL, 'assets/img/avatars/t14.jpg', NULL, 'ศิลปะ', 'teacher', 'active', '2026-12-01 18:35:40', 8, 4);
INSERT INTO `users` (`id`, `username`, `password`, `fullname`, `email`, `phone`, `avatar`, `line_user_id`, `department`, `role`, `status`, `created_at`, `department_id`, `position_id`) VALUES (27, 't15', '$2y$10$emAl9CGwlfAJ1mSmQkzb2.DgTQLcuiBhjk2kPi/aT1Sl8u5.Ds5pO', 'นางพิมล แสวงศิริผล', NULL, NULL, 'assets/img/avatars/t15.jpg', NULL, 'การงานอาชีพ', 'teacher', 'active', '2026-12-01 18:35:40', 12, 2);
INSERT INTO `users` (`id`, `username`, `password`, `fullname`, `email`, `phone`, `avatar`, `line_user_id`, `department`, `role`, `status`, `created_at`, `department_id`, `position_id`) VALUES (28, 't16', '$2y$10$emAl9CGwlfAJ1mSmQkzb2.DgTQLcuiBhjk2kPi/aT1Sl8u5.Ds5pO', 'นางสาววรรณี โตสกุล', NULL, NULL, 'assets/img/avatars/t16.jpg', NULL, 'ภาษาต่างประเทศ', 'teacher', 'active', '2026-12-01 18:35:40', 4, 4);
INSERT INTO `users` (`id`, `username`, `password`, `fullname`, `email`, `phone`, `avatar`, `line_user_id`, `department`, `role`, `status`, `created_at`, `department_id`, `position_id`) VALUES (29, 't17', '$2y$10$emAl9CGwlfAJ1mSmQkzb2.DgTQLcuiBhjk2kPi/aT1Sl8u5.Ds5pO', 'นางสาวกมลชนก เรียนประเสริฐ', NULL, NULL, 'assets/img/avatars/t17.jpg', NULL, 'งานธุรการ', 'teacher', 'active', '2026-12-01 18:35:40', 14, 5);
INSERT INTO `users` (`id`, `username`, `password`, `fullname`, `email`, `phone`, `avatar`, `line_user_id`, `department`, `role`, `status`, `created_at`, `department_id`, `position_id`) VALUES (30, 't18', '$2y$10$emAl9CGwlfAJ1mSmQkzb2.DgTQLcuiBhjk2kPi/aT1Sl8u5.Ds5pO', 'นายเกียรติศักดิ์ พันธุ์พุฒ', NULL, NULL, 'assets/img/avatars/t18.jpg', NULL, 'งานอาคารสถานที่', 'teacher', 'active', '2026-12-01 18:35:40', 9, 7);

SET FOREIGN_KEY_CHECKS = 1;
-- Schema export complete: 56 rows in 9 tables
