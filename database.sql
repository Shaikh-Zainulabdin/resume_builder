

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";



-- Table structure for table `resumes`
--

CREATE TABLE `resumes` (
  `id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `education` text NOT NULL,
  `experience` text DEFAULT NULL,
  `skills` text NOT NULL,
  `template_id` int(11) DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `hobbies` text DEFAULT NULL,
  `address` text DEFAULT NULL,
  `job_title` varchar(255) DEFAULT NULL,
  `internships` text DEFAULT NULL,
  `projects` text DEFAULT NULL,
  `languages_spoken` text DEFAULT NULL,
  `linkedin_profile` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `resumes`
--

INSERT INTO `resumes` (`id`, `full_name`, `email`, `phone`, `education`, `experience`, `skills`, `template_id`, `profile_image`, `created_at`, `hobbies`, `address`, `job_title`, `internships`, `projects`, `languages_spoken`, `linkedin_profile`) VALUES
(1, 'Zainul abdin Shaikh', 'shaikhzainulabdin1@gmail.com', '08169075975', 'Diploma ', '1 year ', 'php', 2, NULL, '2025-03-19 14:57:52', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(2, 'Zainul abdin Shaikh', 'shaikhzainulabdin1@gmail.com', '08169075975', 'abc', 'xyz', 'php', 1, NULL, '2025-03-19 14:58:28', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(3, 'Zainul abdin Shaikh', 'shaikhzainulabdin1@gmail.com', '08169075975', 'jkl', 'kl', 'php', 2, NULL, '2025-03-19 15:04:41', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(4, 'Zainul abdin Shaikh', 'shaikhzainulabdin1@gmail.com', '08169075975', 'jjj', 'njk', 'jj', 2, NULL, '2025-03-19 15:06:25', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(5, 'jsw', 'shaikhzainulabdin1@gmail.com', 'hh', 'fjf', 'jfwif', 'ji', 2, NULL, '2025-03-19 15:09:56', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(6, 'Zainul abdin Shaikh', 'shaikhzainulabdin1@gmail.com', '08169075975', 'aefw', 'dsf', 'fw', 0, NULL, '2025-03-19 15:12:47', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(7, 'Zainul abdin Shaikh', 'shaikhzainulabdin1@gmail.com', '08169075975', 'ert', 'ert', 'ert', 2, NULL, '2025-03-20 01:16:44', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(8, 'Zainulabdin Shaikh ', 'shaikhzainulabdin1@gmail.com', '08169075975', 'Diploma in Computer Engineering at Vidyalankar Polytechnic ', '45 days Internship at Secure Cyber Future ', 'Software Testing ', 1, NULL, '2025-03-20 01:27:06', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(9, 'Zainul abdin Shaikh', 'shaikhzainulabdin1@gmail.com', '08169075975', 'e', 'qde', 'ffsf', 1, '1742558027_WIN_20241226_16_22_32_Pro.jpg', '2025-03-21 11:53:47', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(10, 'Zainul abdin Shaikh', 'shaikhzainulabdin1@gmail.com', '08169075975', 'vidyalanakr polytechnc ', '0', '0', 1, '1742558837_WIN_20241226_16_22_32_Pro.jpg', '2025-03-21 12:07:17', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(11, 'Zainul abdin Shaikh', 'shaikhzainulabdin1@gmail.com', '08169075975', 'vidyalnkar polytechnic ', '0', '0', 2, '1742558875_WIN_20241226_16_22_32_Pro.jpg', '2025-03-21 12:07:55', 'games ', NULL, NULL, NULL, NULL, NULL, NULL),
(12, 'Zainul abdin Shaikh', 'shaikhzainulabdin1@gmail.com', '08169075975', 'lkj', 'hgh', 'gjgj', 1, '1742560061_WIN_20241226_16_22_32_Pro.jpg', '2025-03-21 12:27:41', 'gjgj', NULL, NULL, NULL, NULL, NULL, NULL),
(13, 'Zainul abdin Shaikh', 'shaikhzainulabdin1@gmail.com', '08169075975', 'xyz', 'abc', 'lmn', 2, '1742560455_WIN_20241226_16_22_32_Pro.jpg', '2025-03-21 12:34:15', '0', NULL, NULL, NULL, NULL, NULL, NULL),
(14, 'Zainul abdin Shaikh', 'shaikhzainulabdin1@gmail.com', '08169075975', 'zain ', '0', '0', 1, '1742560718_1742560455_WIN_20241226_16_22_32_Pro.jpg', '2025-03-21 12:38:38', '0', NULL, NULL, NULL, NULL, NULL, NULL),
(15, 'Zainul abdin Shaikh', 'shaikhzainulabdin1@gmail.com', '08169075975', 'zain ', '0', '0', 3, '1742560755_1742560455_WIN_20241226_16_22_32_Pro.jpg', '2025-03-21 12:39:15', '0', NULL, NULL, NULL, NULL, NULL, NULL),
(16, 'Zainul abdin Shaikh', 'shaikhzainulabdin1@gmail.com', '08169075975', 'zain ', '0', '0', 2, '1742560779_1742560455_WIN_20241226_16_22_32_Pro.jpg', '2025-03-21 12:39:39', '0', NULL, NULL, NULL, NULL, NULL, NULL),
(17, 'Zainul abdin Shaikh ', 'shaikhzainulabdin1@gmail.com', '8169075975', 'Diploma in Computer Engineering ', 'Fresher ', 'php developer \r\nSoftware tester \r\nCyber security analyst ', 1, '1742682212_me.jpg', '2025-03-22 22:23:32', 'Cricket \r\nReading Books ', '4th floor ,, Mandvi Police Quarter, Mohd ali road, Mumbai-400003', 'Software Developer , Cyber Security analyst ', '45 days internship at Secure Cyber future ', 'Resume builder ', 'English \r\n Hindi\r\n Urdu \r\nMarathi ', ''),
(18, 'Zainul abdin Shaikh', 'shaikhzainulabdin1@gmail.com', '08169075975', 'sss', 's', 'hjhh', 1, '1742682587_me.jpg', '2025-03-22 22:29:47', '', 'ww', 'hfjh', 'hjjhj', 'hjh', 'hh', ''),
(19, 'Zainul abdin Shaikh', 'shaikhzainulabdin1@gmail.com', '08169075975', 'student ', '0', '0', 1, '1742729517_me.jpg', '2025-03-23 11:31:57', 'no', 'ww', 'software', 'not done', 'php', 'englihs', ''),
(20, 'Zainul abdin Shaikh', 'shaikhzainulabdin1@gmail.com', '08169075975', 'student ', '0', '0', 1, '1742730444_me.jpg', '2025-03-23 11:47:24', 'no', 'ww', 'software', 'not done', 'php', 'englihs', ''),
(21, 'Zainul abdin Shaikh', 'shaikhzainulabdin1@gmail.com', '8169075975', 'Diploma in Computer Engineering', 'NULL', 'Web development \r\nsecurity analyst \r\nFinding Vulnerabilities ', 1, '1742730977_me.jpg', '2025-03-23 11:56:17', 'Reading books ', '4th floor, Mandvi police quarter b wing \r\nMohd ali road \r\nMumbai-400003', 'Software Developer , Cyber Security analyst ', '45 days Internship at Secure cyber future ', 'Resume_builder \r\n', 'English \r\nHindi \r\nMarathi', ''),
(22, 'Rozina Shaikh', 'rozinaa@gmail.com', '96076120337', 'Diploma in Computer Engineering.', 'Mern, Full-stack developer.', 'Oracle, HTML, python, database, ', 1, '1742961420_me.jpg', '2025-03-26 03:57:00', 'travelling, cooking', 'Zain ke dil main', '', '', '', '', ''),
(23, 'Rozina Shaikh', 'rozinaa@gmail.com', '96076120337', 'Diploma in Computer Engineering.', 'Mern, Full-stack developer.', 'Oracle, HTML, python, database, ', 1, '1742961478_me.jpg', '2025-03-26 03:57:58', 'travelling, cooking', 'Zain ke dil main', 'Software Developer , Cyber Security analyst ', '45 days internship at VocalsLocal', 'Resume builder', 'english, hindi ', ''),
(24, 'Zainul abdin Shaikh', 'shaikhzainulabdin1@gmail.com', '08169075975', 'Diploma in Computer Engineering ', 'none ', 'php', 1, '1742964892_me.jpg', '2025-03-26 04:54:52', 'reading', 'ww', 'Software Developer , Cyber Security analyst ', 'internship at SCF', 'RESUME BUILDER', 'English , Hindi', ''),
(25, 'Zainul abdin Shaikh', 'shaikhzainulabdin1@gmail.com', '08169075975', 'xyz', 'null', 'nn', 1, '1743001046_me.jpg', '2025-03-26 14:57:26', '', '', '', '', '', '', ''),
(26, 'Zainul abdin Shaikh', 'shaikhzainulabdin1@gmail.com', '08169075975', 'sscc', 'd', 'a', 1, '1743001176_me.jpg', '2025-03-26 14:59:36', '', 'ww', '', '', '', '', ''),
(27, 'cq', 'shaikhzainulabdin1@gmail.com', '08169075975', 'wdd', 'wdwqd', 'dqdq', NULL, '1743181655_me.jpg', '2025-03-28 17:07:35', '', 'ww', '', '', '', '', ''),
(28, 'cq', 'shaikhzainulabdin1@gmail.com', '08169075975', 'wdd', 'wdwqd', 'dqdq', NULL, '1743182341_me.jpg', '2025-03-28 17:19:01', '', 'ww', '', '', '', '', ''),
(29, 'fee', 'shaikhzainulabdin1@gmail.com', '8169075975', 'e', 'e', 'e', NULL, '1743182611_me.jpg', '2025-03-28 17:23:31', 'e', 'e', 'e', '', '', '', ''),
(30, 'Zainul abdin Shaikh', 'shaikhzainulabdin1@gmail.com', '+918169075975', 'vsvdg', 'dfgd', 'fdg', NULL, '1743194387_me.jpg', '2025-03-28 20:39:47', 'gfg', 'ww', 'Software Developer , Cyber Security analyst ', 'grdg', 'gfdgdf', 'fd', 'fgd'),
(31, 'Zainul abdin Shaikh', 'shaikhzainulabdin1@gmail.com', '+918169075975', 'vsvdg', 'dfgd', 'fdg', NULL, '1743194978_me.jpg', '2025-03-28 20:49:38', 'gfg', 'ww', 'Software Developer , Cyber Security analyst ', 'grdg', 'gfdgdf', 'fd', 'fgd'),
(32, 'Zainul abdin Shaikh', 'zain@gmail.com', '+918169075975', 's', 's', 's', NULL, '', '2025-03-28 20:50:36', 's', 'ww', 'Software Developer', 's', 's', 's', 's'),
(33, 'Zainul abdin Shaikh', 'zain@gmail.com', '+918169075975', 's', 's', 's', NULL, '', '2025-03-28 20:59:48', 's', 'ww', 'Software Developer', 's', 's', 's', 's'),
(34, 'Zainul abdin Shaikh', 'zs119443@gmail.com', '+918169075975', 'dfdgdgd', 'ggfhfh', 'hfhfh', NULL, '1743195725_me.jpg', '2025-03-28 21:02:05', 'ghfhf', 'ww', 'hfjh', 'hfhh', 'fhf', 'fghf', ''),
(35, 'Zainul abdin Shaikh', 'shaikhzainulabdin1@gmail.com', '+918169075975', 'wfsdfsffgsfs', 'ddfdgdgdfg', 'gfffffffffd', NULL, '', '2025-03-28 21:14:32', 'dddddddddddddddddddddddddd', 'ww', 'Software Developer , Cyber Security analyst ', 'dfgdfgdgdg', 'ddddddddddddddddddddddd', 'dddddddddddddddddddddddd', 'dddddddddddddddddddddddd'),
(36, 'Zainul abdin Shaikh', 'shaikhzainulabdin1@gmail.com', '+918169075975', 'Diploma in Computer Engineering (VP 2022-2025)\r\n85%', 'Worked as an Intern under Great Cyber Security Professionals', 'PHP\r\nMySQL\r\nPython \r\nHTML \r\nCSS', NULL, '1743196951_me.jpg', '2025-03-28 21:22:31', 'Photography \r\nChess', '4th floor/ B wing \r\nMandvi Police Quarters\r\nMohd Ali Road \r\nMumbai-400003  ', 'Software Developer , Cyber Security analyst ', '45 days Internship at Secure Cyber Future (SCF)', 'E-Commerce Website \r\nResume Builder \r\nHotel Management System ', 'English \r\nHindi \r\nUrdu \r\nMarathi', ''),
(37, 'Zainul abdin Shaikh', 'shaikhzainulabdin1@gmail.com', '+918169075975', 'rggdhf', 'chfh', 'drgdge', NULL, '', '2025-03-28 21:26:00', '', 'wwfgrdgbdhddgdggdgfhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhfffffffffffffffffffffffffffffff', 'Software Developer', '', '', '', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `resumes`
--
ALTER TABLE `resumes`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `resumes`
--
ALTER TABLE `resumes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
