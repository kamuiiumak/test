-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 30, 2026 at 05:53 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `satitschool_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `attendance_date` date NOT NULL,
  `status` enum('Present','Absent','Late','Sick','Leave') DEFAULT 'Present',
  `remark` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `student_id`, `attendance_date`, `status`, `remark`) VALUES
(1, 11, '2026-03-30', 'Present', NULL),
(2, 15, '2026-03-30', 'Absent', NULL),
(3, 18, '2026-03-30', 'Late', NULL),
(4, 19, '2026-03-30', 'Present', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

CREATE TABLE `classes` (
  `id` int(11) NOT NULL,
  `class_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`id`, `class_name`) VALUES
(10, 'ป.1'),
(11, 'ประถมศึกษาปีที่ 1'),
(12, 'ประถมศึกษาปีที่ 2'),
(13, 'ประถมศึกษาปีที่ 3'),
(14, 'ประถมศึกษาปีที่ 4'),
(15, 'ประถมศึกษาปีที่ 5'),
(16, 'ประถมศึกษาปีที่ 6'),
(17, 'มัธยมศึกษาปีที่ 1'),
(18, 'มัธยมศึกษาปีที่ 2'),
(19, 'มัธยมศึกษาปีที่ 3'),
(20, 'มัธยมศึกษาปีที่ 4'),
(21, 'มัธยมศึกษาปีที่ 5'),
(22, 'มัธยมศึกษาปีที่ 6');

-- --------------------------------------------------------

--
-- Table structure for table `classrooms`
--

CREATE TABLE `classrooms` (
  `id` int(11) NOT NULL,
  `room_name` varchar(50) NOT NULL,
  `building` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `classrooms`
--

INSERT INTO `classrooms` (`id`, `room_name`, `building`) VALUES
(1, '121', 'Building 1'),
(3, '12', 'Building 2'),
(4, 'ห้อง 001', 'อาคารสร้อยชมพู'),
(5, 'ห้อง 002', 'อาคารสร้อยชมพู'),
(6, 'ห้อง 003', 'อาคารสร้อยชมพู'),
(7, 'ห้อง 004', 'อาคารสร้อยชมพู'),
(8, 'ห้อง 005', 'อาคารสร้อยชมพู'),
(9, 'ห้อง 006', 'อาคารสร้อยชมพู'),
(10, 'ห้อง 007', 'อาคารสร้อยชมพู'),
(11, 'ห้อง 008', 'อาคารสร้อยชมพู'),
(12, 'ห้อง 009', 'อาคารสร้อยชมพู'),
(13, 'ห้อง 010', 'อาคารสร้อยชมพู'),
(14, 'ห้อง 011', 'อาคารสร้อยชมพู'),
(15, 'ห้อง 012', 'อาคารสร้อยชมพู');

-- --------------------------------------------------------

--
-- Table structure for table `grades`
--

CREATE TABLE `grades` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `semester` varchar(10) NOT NULL,
  `midterm_score` decimal(5,2) DEFAULT 0.00,
  `final_score` decimal(5,2) DEFAULT 0.00,
  `work_score` decimal(5,2) DEFAULT 0.00,
  `total_score` decimal(5,2) DEFAULT 0.00,
  `grade` varchar(5) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `grades`
--

INSERT INTO `grades` (`id`, `student_id`, `subject_id`, `semester`, `midterm_score`, `final_score`, `work_score`, `total_score`, `grade`) VALUES
(1, 11, 11, '1/2566', 25.00, 32.00, 25.00, 82.00, '4.0'),
(4, 15, 11, '1/2566', 10.00, 10.00, 10.00, 30.00, '0.0');

-- --------------------------------------------------------

--
-- Table structure for table `schedules`
--

CREATE TABLE `schedules` (
  `id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `day_of_week` enum('Monday','Tuesday','Wednesday','Thursday','Friday') NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `schedules`
--

INSERT INTO `schedules` (`id`, `teacher_id`, `subject_id`, `class_id`, `room_id`, `day_of_week`, `start_time`, `end_time`) VALUES
(1, 6, 7, 10, 3, 'Monday', '08:30:00', '09:30:00');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `student_id` varchar(20) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `birthdate` date DEFAULT NULL,
  `class_id` int(11) DEFAULT NULL,
  `profile_picture` varchar(255) DEFAULT NULL,
  `parent_name` varchar(100) DEFAULT NULL,
  `parent_phone` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `user_id`, `student_id`, `fullname`, `birthdate`, `class_id`, `profile_picture`, `parent_name`, `parent_phone`) VALUES
(1, 3, '66001', 'Manee Jaidee', '2015-01-01', 1, '', 'Somsak Jaidee', '0998887777'),
(2, 9, 'S00001', 'กิตติพงษ์ ใจดี', '2018-03-30', 16, NULL, 'ผู้ปกครอง กิตติพงษ์ ใจดี', '089-372-1118'),
(3, 10, 'S00002', 'จารุวรรณ มานะชัย', '2017-03-30', 16, NULL, 'ผู้ปกครอง จารุวรรณ มานะชัย', '089-389-1739'),
(4, 11, 'S00003', 'ชลธิชา พูนผล', '2016-03-30', 14, NULL, 'ผู้ปกครอง ชลธิชา พูนผล', '089-245-3003'),
(5, 12, 'S00004', 'ณัฐพล มีโชค', '2009-03-30', 18, NULL, 'ผู้ปกครอง ณัฐพล มีโชค', '089-126-2208'),
(6, 13, 'S00005', 'ทศพล มานะชัย', '2011-03-30', 21, NULL, 'ผู้ปกครอง ทศพล มานะชัย', '089-365-6243'),
(7, 14, 'S00006', 'นพดล สมหวัง', '2009-03-30', 13, NULL, 'ผู้ปกครอง นพดล สมหวัง', '089-913-2197'),
(8, 15, 'S00007', 'บุญส่ง พูนผล', '2019-03-30', 22, NULL, 'ผู้ปกครอง บุญส่ง พูนผล', '089-799-7390'),
(9, 16, 'S00008', 'ปาริชาติ มีโชค', '2018-03-30', 14, NULL, 'ผู้ปกครอง ปาริชาติ มีโชค', '089-317-8318'),
(10, 17, 'S00009', 'พรชัย มานะชัย', '2009-03-30', 18, NULL, 'ผู้ปกครอง พรชัย มานะชัย', '089-208-5517'),
(11, 18, 'S00010', 'รัตนา ขยันเรียน', '2018-03-30', 10, NULL, 'ผู้ปกครอง รัตนา ขยันเรียน', '089-104-6453'),
(12, 19, 'S00011', 'วรวุฒิ พูนผล', '2018-03-30', 12, NULL, 'ผู้ปกครอง วรวุฒิ พูนผล', '089-270-3055'),
(13, 20, 'S00012', 'ศิริรัตน์ มานะชัย', '2016-03-30', 18, NULL, 'ผู้ปกครอง ศิริรัตน์ มานะชัย', '089-805-3135'),
(14, 21, 'S00013', 'อพินยา รักสงบ', '2011-03-30', 14, NULL, 'ผู้ปกครอง อพินยา รักสงบ', '089-506-1154'),
(15, 22, 'S00014', 'เบญจมาศ รักสงบ', '2009-03-30', 10, NULL, 'ผู้ปกครอง เบญจมาศ รักสงบ', '089-999-8536'),
(16, 23, 'S00015', 'เพ็ญศรี ใจดี', '2014-03-30', 16, NULL, 'ผู้ปกครอง เพ็ญศรี ใจดี', '089-990-4433'),
(17, 24, 'S00016', 'ไพโรจน์ พูนผล', '2016-03-30', 11, NULL, 'ผู้ปกครอง ไพโรจน์ พูนผล', '089-338-2829'),
(18, 25, 'S00017', 'วิรุฬ ใจดี', '2012-03-30', 10, NULL, 'ผู้ปกครอง วิรุฬ ใจดี', '089-519-7846'),
(19, 26, 'S00018', 'กมลฉัตร มีโชค', '2019-03-30', 10, NULL, 'ผู้ปกครอง กมลฉัตร มีโชค', '089-271-1411'),
(20, 27, 'S00019', 'ธีรพล ฉลาดล้ำ', '2016-03-30', 19, NULL, 'ผู้ปกครอง ธีรพล ฉลาดล้ำ', '089-151-8568'),
(21, 28, 'S00020', 'ยุพดี ศิริพร', '2008-03-30', 19, NULL, 'ผู้ปกครอง ยุพดี ศิริพร', '089-984-6898');

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `id` int(11) NOT NULL,
  `subject_code` varchar(20) NOT NULL,
  `subject_name` varchar(100) NOT NULL,
  `credits` decimal(3,1) DEFAULT 0.0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`id`, `subject_code`, `subject_name`, `credits`) VALUES
(1, 'TH11101', 'Thai Language 1', 1.0),
(2, 'TH101', 'ภาษาไทย 1', 1.5),
(3, 'MA101', 'คณิตศาสตร์ 1', 1.5),
(4, 'SC101', 'วิทยาศาสตร์ 1', 1.5),
(5, 'EN101', 'ภาษาอังกฤษ 1', 1.5),
(6, 'SO101', 'สังคมศึกษา 1', 1.0),
(7, 'AR101', 'ศิลปะ 1', 0.5),
(8, 'MU101', 'ดนตรี 1', 0.5),
(9, 'PE101', 'พลศึกษา 1', 0.5),
(10, 'IT101', 'เทคโนโลยีสารสนเทศ 1', 1.0),
(11, 'HI101', 'ประวัติศาสตร์ 1', 0.5);

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `teacher_id` varchar(20) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `line_id` varchar(50) DEFAULT NULL,
  `profile_picture` varchar(255) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`id`, `user_id`, `teacher_id`, `fullname`, `phone`, `line_id`, `profile_picture`, `department`) VALUES
(1, 2, 'T001', 'Somchai Jaidee', '0812345678', 'dev_somchai', '', 'วิทยาศาสตร์'),
(3, 5, 'T002', 'สมศรี มีความรู้', '081-222-2222', 'somsri_line', NULL, 'ภาษาไทย'),
(4, 6, 'T003', 'เก่งกาจ ฉลาดล้ำ', '081-333-3333', 'keng_line', NULL, 'วิทยาศาสตร์'),
(5, 7, 'T004', 'นารี มีชัย', '081-444-4444', 'naree_line', NULL, 'ภาษาอังกฤษ'),
(6, 8, 'T005', 'อำนาจ วาสนา', '081-555-5555', 'amnat_line', NULL, 'สังคมศึกษา');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','teacher','student') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$gTwRQBHAMXgqqFs7RtxC1uiom3PyV02/B6QquhzrSvPoMU0bh0/mO', 'admin', '2026-03-30 13:14:43'),
(2, 'T001', '$2y$10$k2nDvD5vBbiGNuPTUwEh1ev8IIuZmAe0FS/6f1d8aJCq8vPMXHlvW', 'teacher', '2026-03-30 14:04:23'),
(3, '66001', '$2y$10$k2nDvD5vBbiGNuPTUwEh1ev8IIuZmAe0FS/6f1d8aJCq8vPMXHlvW', 'student', '2026-03-30 14:09:36'),
(5, 'T002', '$2y$10$k2nDvD5vBbiGNuPTUwEh1ev8IIuZmAe0FS/6f1d8aJCq8vPMXHlvW', 'teacher', '2026-03-30 14:28:50'),
(6, 'T003', '$2y$10$k2nDvD5vBbiGNuPTUwEh1ev8IIuZmAe0FS/6f1d8aJCq8vPMXHlvW', 'teacher', '2026-03-30 14:28:50'),
(7, 'T004', '$2y$10$k2nDvD5vBbiGNuPTUwEh1ev8IIuZmAe0FS/6f1d8aJCq8vPMXHlvW', 'teacher', '2026-03-30 14:28:50'),
(8, 'T005', '$2y$10$k2nDvD5vBbiGNuPTUwEh1ev8IIuZmAe0FS/6f1d8aJCq8vPMXHlvW', 'teacher', '2026-03-30 14:28:50'),
(9, 'S00001', '$2y$10$k2nDvD5vBbiGNuPTUwEh1ev8IIuZmAe0FS/6f1d8aJCq8vPMXHlvW', 'student', '2026-03-30 14:28:50'),
(10, 'S00002', '$2y$10$k2nDvD5vBbiGNuPTUwEh1ev8IIuZmAe0FS/6f1d8aJCq8vPMXHlvW', 'student', '2026-03-30 14:28:50'),
(11, 'S00003', '$2y$10$k2nDvD5vBbiGNuPTUwEh1ev8IIuZmAe0FS/6f1d8aJCq8vPMXHlvW', 'student', '2026-03-30 14:28:50'),
(12, 'S00004', '$2y$10$k2nDvD5vBbiGNuPTUwEh1ev8IIuZmAe0FS/6f1d8aJCq8vPMXHlvW', 'student', '2026-03-30 14:28:50'),
(13, 'S00005', '$2y$10$k2nDvD5vBbiGNuPTUwEh1ev8IIuZmAe0FS/6f1d8aJCq8vPMXHlvW', 'student', '2026-03-30 14:28:50'),
(14, 'S00006', '$2y$10$k2nDvD5vBbiGNuPTUwEh1ev8IIuZmAe0FS/6f1d8aJCq8vPMXHlvW', 'student', '2026-03-30 14:28:50'),
(15, 'S00007', '$2y$10$k2nDvD5vBbiGNuPTUwEh1ev8IIuZmAe0FS/6f1d8aJCq8vPMXHlvW', 'student', '2026-03-30 14:28:50'),
(16, 'S00008', '$2y$10$k2nDvD5vBbiGNuPTUwEh1ev8IIuZmAe0FS/6f1d8aJCq8vPMXHlvW', 'student', '2026-03-30 14:28:50'),
(17, 'S00009', '$2y$10$k2nDvD5vBbiGNuPTUwEh1ev8IIuZmAe0FS/6f1d8aJCq8vPMXHlvW', 'student', '2026-03-30 14:28:50'),
(18, 'S00010', '$2y$10$k2nDvD5vBbiGNuPTUwEh1ev8IIuZmAe0FS/6f1d8aJCq8vPMXHlvW', 'student', '2026-03-30 14:28:50'),
(19, 'S00011', '$2y$10$k2nDvD5vBbiGNuPTUwEh1ev8IIuZmAe0FS/6f1d8aJCq8vPMXHlvW', 'student', '2026-03-30 14:28:50'),
(20, 'S00012', '$2y$10$k2nDvD5vBbiGNuPTUwEh1ev8IIuZmAe0FS/6f1d8aJCq8vPMXHlvW', 'student', '2026-03-30 14:28:50'),
(21, 'S00013', '$2y$10$k2nDvD5vBbiGNuPTUwEh1ev8IIuZmAe0FS/6f1d8aJCq8vPMXHlvW', 'student', '2026-03-30 14:28:50'),
(22, 'S00014', '$2y$10$k2nDvD5vBbiGNuPTUwEh1ev8IIuZmAe0FS/6f1d8aJCq8vPMXHlvW', 'student', '2026-03-30 14:28:50'),
(23, 'S00015', '$2y$10$k2nDvD5vBbiGNuPTUwEh1ev8IIuZmAe0FS/6f1d8aJCq8vPMXHlvW', 'student', '2026-03-30 14:28:50'),
(24, 'S00016', '$2y$10$k2nDvD5vBbiGNuPTUwEh1ev8IIuZmAe0FS/6f1d8aJCq8vPMXHlvW', 'student', '2026-03-30 14:28:50'),
(25, 'S00017', '$2y$10$k2nDvD5vBbiGNuPTUwEh1ev8IIuZmAe0FS/6f1d8aJCq8vPMXHlvW', 'student', '2026-03-30 14:28:50'),
(26, 'S00018', '$2y$10$k2nDvD5vBbiGNuPTUwEh1ev8IIuZmAe0FS/6f1d8aJCq8vPMXHlvW', 'student', '2026-03-30 14:28:50'),
(27, 'S00019', '$2y$10$k2nDvD5vBbiGNuPTUwEh1ev8IIuZmAe0FS/6f1d8aJCq8vPMXHlvW', 'student', '2026-03-30 14:28:50'),
(28, 'S00020', '$2y$10$k2nDvD5vBbiGNuPTUwEh1ev8IIuZmAe0FS/6f1d8aJCq8vPMXHlvW', 'student', '2026-03-30 14:28:50');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`,`attendance_date`);

--
-- Indexes for table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `class_name` (`class_name`);

--
-- Indexes for table `classrooms`
--
ALTER TABLE `classrooms`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `room_name` (`room_name`);

--
-- Indexes for table `grades`
--
ALTER TABLE `grades`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`,`subject_id`,`semester`),
  ADD KEY `subject_id` (`subject_id`);

--
-- Indexes for table `schedules`
--
ALTER TABLE `schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `teacher_id` (`teacher_id`),
  ADD KEY `subject_id` (`subject_id`),
  ADD KEY `class_id` (`class_id`),
  ADD KEY `room_id` (`room_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `subject_code` (`subject_code`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `teacher_id` (`teacher_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `classes`
--
ALTER TABLE `classes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `classrooms`
--
ALTER TABLE `classrooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `grades`
--
ALTER TABLE `grades`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `schedules`
--
ALTER TABLE `schedules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `subjects`
--
ALTER TABLE `subjects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `grades`
--
ALTER TABLE `grades`
  ADD CONSTRAINT `grades_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `grades_ibfk_2` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `schedules`
--
ALTER TABLE `schedules`
  ADD CONSTRAINT `schedules_ibfk_1` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `schedules_ibfk_2` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `schedules_ibfk_3` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `schedules_ibfk_4` FOREIGN KEY (`room_id`) REFERENCES `classrooms` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `teachers`
--
ALTER TABLE `teachers`
  ADD CONSTRAINT `teachers_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
