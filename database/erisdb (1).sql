-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 18, 2026 at 07:34 PM
-- Server version: 8.0.46
-- PHP Version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `erisdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_12_11_000001_add_company_approval_and_settings', 1),
(5, '2026_12_11_194102_add_status_to_tblapplicants_table', 1),
(6, '2026_12_12_121842_add_details_to_tbljob_table', 2),
(7, '2026_12_13_064757_create_tbllocation_table', 3),
(8, '2026_12_13_065919_add_starttime_and_deadline_to_tbljob_table', 3),
(9, '2026_12_13_071231_create_tblevent_table', 3),
(10, '2026_12_13_192911_add_location_id_and_logo_to_tblcompany_table', 4),
(11, '2026_12_14_070707_add_detailed_profile_fields_to_tblapplicants_table', 5),
(12, '2026_12_14_080335_add_apply_options_and_cover_letter', 5),
(13, '2026_12_18_191345_add_fee_and_contact_to_tblevent_table', 6);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint UNSIGNED NOT NULL,
  `key` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES
(1, 'auto_accept_companies', '0', '2026-12-11 13:42:04', '2026-12-11 13:42:04');

-- --------------------------------------------------------

--
-- Table structure for table `tblapplicants`
--

CREATE TABLE `tblapplicants` (
  `APPLICANTID` int NOT NULL,
  `FNAME` varchar(90) NOT NULL,
  `LNAME` varchar(90) NOT NULL,
  `FATHER_NAME` varchar(120) DEFAULT NULL,
  `MOTHER_NAME` varchar(120) DEFAULT NULL,
  `MNAME` varchar(90) NOT NULL,
  `ADDRESS` varchar(255) NOT NULL,
  `PERMANENT_ADDRESS` varchar(255) DEFAULT NULL,
  `SEX` varchar(11) NOT NULL,
  `CIVILSTATUS` varchar(30) NOT NULL,
  `RELIGION` varchar(60) DEFAULT NULL,
  `BLOOD_GROUP` varchar(10) DEFAULT NULL,
  `NATIONALITY` varchar(80) DEFAULT NULL,
  `BIRTHDATE` date NOT NULL,
  `BIRTHPLACE` varchar(255) NOT NULL,
  `AGE` int NOT NULL,
  `USERNAME` varchar(90) NOT NULL,
  `PASS` varchar(90) NOT NULL,
  `EMAILADDRESS` varchar(90) NOT NULL,
  `CONTACTNO` varchar(90) NOT NULL,
  `EMERGENCY_CONTACT_NAME` varchar(120) DEFAULT NULL,
  `EMERGENCY_CONTACT_NO` varchar(50) DEFAULT NULL,
  `DEGREE` text NOT NULL,
  `EDUCATION_HISTORY` longtext,
  `SKILLS` text,
  `EXPERIENCE_SUMMARY` text,
  `PORTFOLIO_URL` varchar(255) DEFAULT NULL,
  `APPLICANTPHOTO` varchar(255) NOT NULL,
  `NATIONALID` varchar(255) NOT NULL,
  `APPLICANTSTATUS` varchar(20) NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblapplicants`
--

INSERT INTO `tblapplicants` (`APPLICANTID`, `FNAME`, `LNAME`, `FATHER_NAME`, `MOTHER_NAME`, `MNAME`, `ADDRESS`, `PERMANENT_ADDRESS`, `SEX`, `CIVILSTATUS`, `RELIGION`, `BLOOD_GROUP`, `NATIONALITY`, `BIRTHDATE`, `BIRTHPLACE`, `AGE`, `USERNAME`, `PASS`, `EMAILADDRESS`, `CONTACTNO`, `EMERGENCY_CONTACT_NAME`, `EMERGENCY_CONTACT_NO`, `DEGREE`, `EDUCATION_HISTORY`, `SKILLS`, `EXPERIENCE_SUMMARY`, `PORTFOLIO_URL`, `APPLICANTPHOTO`, `NATIONALID`, `APPLICANTSTATUS`) VALUES
(2018013, 'Kim', 'Domingo', NULL, NULL, 'Enoe', 'Kab City', NULL, 'Female', 'none', NULL, NULL, NULL, '1991-01-01', 'Kab Citys', 27, 'kim', 'a6312121e15caec74845b7ba5af23330d52d4ac0', 'kim@y.com', '5415456', NULL, NULL, 'BSAC', NULL, NULL, NULL, NULL, 'photos/RobloxScreenShot20180406_203758793.png', '', 'active'),
(2018014, 'Jake', 'Zyrus', NULL, NULL, 'Ilmba', 'Kab City', NULL, 'Female', 'none', NULL, NULL, NULL, '1993-01-16', 'Kab City', 25, 'jake', 'c8d99c2f7cd5f432c163abcd422672b9f77550bb', 'jake@y.com', '14655623123123', NULL, NULL, 'BSIT', NULL, NULL, NULL, NULL, '', '', 'active'),
(2018015, 'Janry', 'Tan', NULL, NULL, 'Lim', 'brgy 1 Kab City', NULL, 'Female', 'Single', NULL, NULL, NULL, '1992-01-30', 'Kab City', 26, 'janry', '1dd4efc811372cd1efe855981a8863d10ddde1ca', 'jan@gmail.com', '0234234', NULL, NULL, 'BSIT', NULL, NULL, NULL, NULL, '', '', 'active'),
(2018016, 'test', 'test', NULL, NULL, '', 'test', NULL, 'Male', 'Single', NULL, NULL, NULL, '2000-01-01', '', 26, 'test', '$2y$12$KqVk5APAYcRPmbBPJliNeePhfF7z6ShO1b7tFtAoey/hIEAQ1TaaK', 'test@test.com', 'test', NULL, NULL, 'test', NULL, NULL, NULL, NULL, '', 'test', 'active'),
(2018017, 'test', 'test', NULL, NULL, '', 'test', NULL, 'Male', 'Single', NULL, NULL, NULL, '2015-01-01', '', 11, 'test123', '$2y$12$VioJFCahscLqB.DGBhAWlOnPaIr7Ad/sa9RY7i3suq3BGJlxW2MbC', 'test@gmail.com', '123', NULL, NULL, 'test', NULL, NULL, NULL, NULL, '', '', 'active'),
(2018018, 'Wajio', 'Tausif', NULL, NULL, '', 'Dhaka', NULL, 'Male', 'Single', NULL, NULL, NULL, '2000-01-01', '', 26, 'wajio', '$2y$12$8VhFxx06IGSJGqocFrSCJOpmBgNfERm8MOit9n.CtUkXYvbtcX35O', 'twajio@gmail.com', '111111111', NULL, NULL, 'cse', '[]', NULL, NULL, NULL, '', '', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `tblattachmentfile`
--

CREATE TABLE `tblattachmentfile` (
  `ID` int NOT NULL,
  `FILEID` varchar(30) DEFAULT NULL,
  `JOBID` int NOT NULL,
  `FILE_NAME` varchar(90) NOT NULL,
  `FILE_LOCATION` varchar(255) NOT NULL,
  `USERATTACHMENTID` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblattachmentfile`
--

INSERT INTO `tblattachmentfile` (`ID`, `FILEID`, `JOBID`, `FILE_NAME`, `FILE_LOCATION`, `USERATTACHMENTID`) VALUES
(2, '2147483647', 2, 'Resume', 'photos/27052018124027PLATENO FE95483.docx', 2018013),
(3, NULL, 5, 'BOGMC_KL72ATNP.pdf', 'storage/cv/O2nxgn7sq4ALsyfLny8YshEeQ6c5jqKPnUgPwza1.pdf', 2018016),
(4, NULL, 5, 'BOGMC_KL72ATNP.pdf', 'storage/cv/omGJFZJfuZJHzLPfcxdzNUvjj5i6D2yT6z1dswxN.pdf', 2018016),
(5, NULL, 5, 'khatian-rs-263.pdf', 'storage/cv/B1oRctSh5mgeoSIjBSwrPhZTbPmkkgT9WT3KvJvd.pdf', 2018017);

-- --------------------------------------------------------

--
-- Table structure for table `tblautonumbers`
--

CREATE TABLE `tblautonumbers` (
  `AUTOID` int NOT NULL,
  `AUTOSTART` varchar(30) NOT NULL,
  `AUTOEND` int NOT NULL,
  `AUTOINC` int NOT NULL,
  `AUTOKEY` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblautonumbers`
--

INSERT INTO `tblautonumbers` (`AUTOID`, `AUTOSTART`, `AUTOEND`, `AUTOINC`, `AUTOKEY`) VALUES
(1, '02983', 7, 1, 'userid'),
(2, '000', 78, 1, 'employeeid'),
(3, '0', 16, 1, 'APPLICANT'),
(4, '69125', 29, 1, 'FILEID');

-- --------------------------------------------------------

--
-- Table structure for table `tblcategory`
--

CREATE TABLE `tblcategory` (
  `CATEGORYID` int NOT NULL,
  `CATEGORY` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblcategory`
--

INSERT INTO `tblcategory` (`CATEGORYID`, `CATEGORY`) VALUES
(10, 'Technology'),
(11, 'Managerial'),
(12, 'Engineer'),
(13, 'IT'),
(14, 'Civil Engineer'),
(15, 'HR'),
(23, 'Sales'),
(24, 'Banking'),
(25, 'Finance'),
(26, 'BPO'),
(27, 'Degital Marketing'),
(28, 'Shipping');

-- --------------------------------------------------------

--
-- Table structure for table `tblcompany`
--

CREATE TABLE `tblcompany` (
  `COMPANYID` int NOT NULL,
  `COMPANYNAME` varchar(90) NOT NULL,
  `COMPANYADDRESS` varchar(90) NOT NULL,
  `LOCATIONID` int UNSIGNED DEFAULT NULL,
  `COMPANYCONTACTNO` varchar(30) NOT NULL,
  `COMPANYEMAIL` varchar(150) DEFAULT NULL,
  `COMPANYPASSWORD` varchar(255) DEFAULT NULL,
  `COMPANYSTATUS` varchar(30) NOT NULL DEFAULT 'pending',
  `COMPANYMISSION` text NOT NULL,
  `COMPANYLOGO` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblcompany`
--

INSERT INTO `tblcompany` (`COMPANYID`, `COMPANYNAME`, `COMPANYADDRESS`, `LOCATIONID`, `COMPANYCONTACTNO`, `COMPANYEMAIL`, `COMPANYPASSWORD`, `COMPANYSTATUS`, `COMPANYMISSION`, `COMPANYLOGO`, `created_at`, `updated_at`) VALUES
(1, 'ICON', 'dhaka', NULL, '0171926117', NULL, NULL, '', '', NULL, NULL, NULL),
(2, 'URC', 'Bry Camugao', NULL, '023654', NULL, NULL, '', 'weqwe', NULL, NULL, NULL),
(3, 'Copreros', 'Mabinay\'s', NULL, '035656', NULL, NULL, '', '', NULL, NULL, NULL),
(4, 'Quest', 'Kabankalan City', NULL, '23165', NULL, NULL, '', '', NULL, NULL, NULL),
(6, 'Palacios Company', 'Kabankalan City', NULL, '0625656899', NULL, NULL, '', '', NULL, NULL, NULL),
(7, 'IT Company', 'Kabankalan City', NULL, '04564123', NULL, NULL, '', '', NULL, NULL, NULL),
(9, 'Test', 'test', NULL, 'test', 'test@gmail.com', '$2y$12$M2L/64.wG17Erxy.p4x/OuO4tvmmK5aITGPEi5XAU/f/zxy8nUH1K', 'active', 'test', NULL, NULL, NULL),
(10, 'test 2', 'test', NULL, '123456', 'test1@gmail.com', '$2y$12$J42.L28gKw5ahviKSqlykOnJMuXc.7BFpsDA0IVB9DF9S8I3fF57u', 'active', 'test', NULL, NULL, NULL),
(11, 'company', 'company', NULL, 'company', 'company@gmail.com', '$2y$12$PmedFSz5vmktVhPvR/B8OeEwvcXuBlgun6lBns44WyGqcJkPpykEi', 'active', '', NULL, NULL, NULL),
(12, 'wajio company', 'Dhaka', 1, '123', 'testtest@gmail.com', '$2y$12$pheHUgN//7L9SsitrZLf4e3VMNq66xIaY0nUYW8yPicMxafA.WIwy', 'active', '', 'storage/companies/r1MHhYaZTtWiigO9rBhqbMw0qdpuBg2CzZ6Q0to2.jpg', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tblemployees`
--

CREATE TABLE `tblemployees` (
  `INCID` int NOT NULL,
  `EMPLOYEEID` varchar(30) NOT NULL,
  `FNAME` varchar(50) NOT NULL,
  `LNAME` varchar(50) NOT NULL,
  `MNAME` varchar(50) NOT NULL,
  `ADDRESS` varchar(90) NOT NULL,
  `BIRTHDATE` date NOT NULL,
  `BIRTHPLACE` varchar(90) NOT NULL,
  `AGE` int NOT NULL,
  `SEX` varchar(30) NOT NULL,
  `CIVILSTATUS` varchar(30) NOT NULL,
  `TELNO` varchar(40) NOT NULL,
  `EMP_EMAILADDRESS` varchar(90) NOT NULL,
  `CELLNO` varchar(30) NOT NULL,
  `POSITION` varchar(50) NOT NULL,
  `WORKSTATS` varchar(90) NOT NULL,
  `EMPPHOTO` varchar(255) NOT NULL,
  `EMPUSERNAME` varchar(90) NOT NULL,
  `EMPPASSWORD` varchar(125) NOT NULL,
  `DATEHIRED` date NOT NULL,
  `COMPANYID` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblemployees`
--

INSERT INTO `tblemployees` (`INCID`, `EMPLOYEEID`, `FNAME`, `LNAME`, `MNAME`, `ADDRESS`, `BIRTHDATE`, `BIRTHPLACE`, `AGE`, `SEX`, `CIVILSTATUS`, `TELNO`, `EMP_EMAILADDRESS`, `CELLNO`, `POSITION`, `WORKSTATS`, `EMPPHOTO`, `EMPUSERNAME`, `EMPPASSWORD`, `DATEHIRED`, `COMPANYID`) VALUES
(76, '2018001', 'Chambe', 'Narciso', 'Captain', 'mabinay', '1992-01-23', 'Mabinay', 26, 'Male', 'Married', '032656', 'chambe@yahoo.com', '', 'Fuel Tender', '', '', '2018001', 'f3593fd40c55c33d1788309d4137e82f5eab0dea', '2018-05-23', 2);

-- --------------------------------------------------------

--
-- Table structure for table `tblevent`
--

CREATE TABLE `tblevent` (
  `EVENTID` int UNSIGNED NOT NULL,
  `TITLE` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `CATEGORY` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Job Circular',
  `SUMMARY` varchar(300) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `DESCRIPTION` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `IMAGE_PATH` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `LOCATION` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `IS_FREE` tinyint(1) NOT NULL DEFAULT '1',
  `FEE` int UNSIGNED DEFAULT NULL,
  `CONTACT` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `EVENT_DATE` datetime DEFAULT NULL,
  `END_DATE` datetime DEFAULT NULL,
  `STATUS` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `CREATED_AT` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tblevent`
--

INSERT INTO `tblevent` (`EVENTID`, `TITLE`, `CATEGORY`, `SUMMARY`, `DESCRIPTION`, `IMAGE_PATH`, `LOCATION`, `IS_FREE`, `FEE`, `CONTACT`, `EVENT_DATE`, `END_DATE`, `STATUS`, `CREATED_AT`) VALUES
(1, 'ERIS National Tech Career Fair 2027', 'Job Fair', 'Meet 30+ leading tech employers, attend live CV review clinics, and interview on-site for software, data, and design roles.', 'Join us at the ERIS National Tech Career Fair 2027 to connect directly with hiring managers from top technology companies across Bangladesh.\r\n\r\nHighlights:\r\n- On-spot interviews for Full-Stack, Backend, UI/UX, and QA positions\r\n- Live CV & portfolio review booths powered by ERIS career mentors\r\n- Technical career talks and networking sessions\r\n\r\nWhat to bring:\r\n- Printed or digital copy of your ERIS CV\r\n- Portfolio / GitHub links for developer roles', 'storage/events/Jws8xPABwm6rNKEQP1KxTSNIH6K6Nb8WfhRonnHU.jpg', 'BICC, Agargaon, Dhaka', 1, NULL, NULL, '2027-01-25 10:00:00', '2027-01-26 17:00:00', 'active', '2026-12-18 19:04:21');

-- --------------------------------------------------------

--
-- Table structure for table `tblfeedback`
--

CREATE TABLE `tblfeedback` (
  `FEEDBACKID` int NOT NULL,
  `APPLICANTID` int NOT NULL,
  `REGISTRATIONID` int NOT NULL,
  `FEEDBACK` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tbljob`
--

CREATE TABLE `tbljob` (
  `JOBID` int NOT NULL,
  `COMPANYID` int NOT NULL,
  `CATEGORY` varchar(250) NOT NULL,
  `OCCUPATIONTITLE` varchar(90) NOT NULL,
  `REQ_NO_EMPLOYEES` int NOT NULL,
  `SALARIES` double NOT NULL,
  `LOCATION` varchar(255) NOT NULL DEFAULT '',
  `IS_NEGOTIABLE` tinyint(1) NOT NULL DEFAULT '0',
  `EXPERIENCE` varchar(255) NOT NULL DEFAULT '',
  `AGE_MIN` tinyint UNSIGNED DEFAULT NULL,
  `AGE_MAX` tinyint UNSIGNED DEFAULT NULL,
  `DURATION_EMPLOYEMENT` varchar(90) NOT NULL,
  `QUALIFICATION_WORKEXPERIENCE` text NOT NULL,
  `JOBDESCRIPTION` text NOT NULL,
  `PREFEREDSEX` varchar(30) NOT NULL,
  `SECTOR_VACANCY` text NOT NULL,
  `JOBSTATUS` varchar(90) NOT NULL,
  `ALLOW_PORTAL_APPLY` tinyint(1) NOT NULL DEFAULT '1',
  `APPLY_URL` varchar(500) DEFAULT NULL,
  `APPLY_EMAIL` varchar(150) DEFAULT NULL,
  `DATEPOSTED` datetime NOT NULL,
  `STARTTIME` datetime DEFAULT NULL,
  `DEADLINE` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbljob`
--

INSERT INTO `tbljob` (`JOBID`, `COMPANYID`, `CATEGORY`, `OCCUPATIONTITLE`, `REQ_NO_EMPLOYEES`, `SALARIES`, `LOCATION`, `IS_NEGOTIABLE`, `EXPERIENCE`, `AGE_MIN`, `AGE_MAX`, `DURATION_EMPLOYEMENT`, `QUALIFICATION_WORKEXPERIENCE`, `JOBDESCRIPTION`, `PREFEREDSEX`, `SECTOR_VACANCY`, `JOBSTATUS`, `ALLOW_PORTAL_APPLY`, `APPLY_URL`, `APPLY_EMAIL`, `DATEPOSTED`, `STARTTIME`, `DEADLINE`) VALUES
(1, 2, 'Technology', 'ISD', 6, 15000, '', 0, '', NULL, NULL, 'jan 30', 'Two year Experience', 'We are looking for bachelor of science in information technology.\r\nasdasdasd', 'Male/Female', 'yes', 'active', 1, NULL, NULL, '2018-05-20 00:00:00', NULL, NULL),
(2, 2, 'Technology', 'Accounting', 1, 15000, '', 0, '', NULL, NULL, 'may 20', 'Two years Experience', 'We are looking for bachelor of science in Acountancy', 'Female', 'yes', 'active', 1, NULL, NULL, '2018-05-20 02:33:00', NULL, NULL),
(3, 7, 'Civil Engineer', 'test', 12, 20000, '', 0, '', NULL, NULL, '12', 'test', 'test', 'Male', 'test', 'active', 1, NULL, NULL, '2026-11-23 08:11:00', NULL, NULL),
(4, 6, 'IT', 'Support', 12, 30000, '', 0, '', NULL, NULL, '12', 'test', 'efef', 'Female', 'efefse', 'active', 1, NULL, NULL, '2026-11-23 08:13:00', NULL, NULL),
(5, 11, 'Banking', 'free', 5, 20000, 'Dakha', 1, '2', 20, 25, 'Full-time', 'free', 'free', 'Male/Female', 'free', 'active', 1, NULL, NULL, '2026-12-12 12:12:18', '2026-12-01 18:11:00', '2026-12-31 18:11:00'),
(6, 12, 'Banking', 'test', 1, 10000, 'Dakha', 0, '2', NULL, NULL, 'Full-time', 'test', 'test', 'Male', '', 'active', 1, NULL, NULL, '2026-12-13 19:18:32', '2026-12-01 01:18:00', '2026-12-31 01:18:00');

-- --------------------------------------------------------

--
-- Table structure for table `tbljobregistration`
--

CREATE TABLE `tbljobregistration` (
  `REGISTRATIONID` int NOT NULL,
  `COMPANYID` int NOT NULL,
  `JOBID` int NOT NULL,
  `APPLICANTID` int NOT NULL,
  `APPLICANT` varchar(90) NOT NULL,
  `REGISTRATIONDATE` date NOT NULL,
  `REMARKS` varchar(255) NOT NULL DEFAULT 'Pending',
  `COVER_LETTER` longtext,
  `FILEID` varchar(30) DEFAULT NULL,
  `PENDINGAPPLICATION` tinyint(1) NOT NULL DEFAULT '1',
  `HVIEW` tinyint(1) NOT NULL DEFAULT '1',
  `DATETIMEAPPROVED` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbljobregistration`
--

INSERT INTO `tbljobregistration` (`REGISTRATIONID`, `COMPANYID`, `JOBID`, `APPLICANTID`, `APPLICANT`, `REGISTRATIONDATE`, `REMARKS`, `COVER_LETTER`, `FILEID`, `PENDINGAPPLICATION`, `HVIEW`, `DATETIMEAPPROVED`) VALUES
(1, 2, 2, 2018013, 'Kim Domingo', '2018-05-27', 'Ive seen your work and its really interesting', NULL, '2147483647', 0, 1, '2018-05-26 16:13:01'),
(2, 2, 2, 2018015, 'Janry Tan', '2018-05-26', 'aasd', NULL, '2147483647', 0, 0, '2018-05-28 14:14:45'),
(3, 11, 5, 2018016, 'test test', '2026-12-12', 'Application declined', NULL, '4', 0, 1, '1970-01-01 00:00:00'),
(4, 11, 5, 2018017, 'test test', '2026-12-13', 'Approved for interview', NULL, '5', 0, 1, '2026-12-13 19:15:20');

-- --------------------------------------------------------

--
-- Table structure for table `tbllocation`
--

CREATE TABLE `tbllocation` (
  `LOCATIONID` int UNSIGNED NOT NULL,
  `LOCATION` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `STATUS` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbllocation`
--

INSERT INTO `tbllocation` (`LOCATIONID`, `LOCATION`, `STATUS`) VALUES
(1, 'Dakha', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `tblusers`
--

CREATE TABLE `tblusers` (
  `USERID` varchar(30) NOT NULL,
  `FULLNAME` varchar(40) NOT NULL,
  `USERNAME` varchar(90) NOT NULL,
  `PASS` varchar(90) NOT NULL,
  `ROLE` varchar(30) NOT NULL,
  `PICLOCATION` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblusers`
--

INSERT INTO `tblusers` (`USERID`, `FULLNAME`, `USERNAME`, `PASS`, `ROLE`, `PICLOCATION`) VALUES
('00018', 'JANO ', 'janobe', 'd033e22ae348aeb5660fc2140aec35850c4da997', 'Administrator', 'photos/Koala.jpg'),
('00019', 'Administrator', 'admin', '$2y$12$O61QcMOoF2T2mPNuybTQq.OzFa.CPMfg8GVCh6tkMAtfBzc7gxXBe', 'Administrator', ''),
('2018001', 'Chambe Narciso', 'Narciso', 'f3593fd40c55c33d1788309d4137e82f5eab0dea', 'Employee', '');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `key` (`key`);

--
-- Indexes for table `tblapplicants`
--
ALTER TABLE `tblapplicants`
  ADD PRIMARY KEY (`APPLICANTID`);

--
-- Indexes for table `tblattachmentfile`
--
ALTER TABLE `tblattachmentfile`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `tblautonumbers`
--
ALTER TABLE `tblautonumbers`
  ADD PRIMARY KEY (`AUTOID`);

--
-- Indexes for table `tblcategory`
--
ALTER TABLE `tblcategory`
  ADD PRIMARY KEY (`CATEGORYID`);

--
-- Indexes for table `tblcompany`
--
ALTER TABLE `tblcompany`
  ADD PRIMARY KEY (`COMPANYID`),
  ADD UNIQUE KEY `COMPANYEMAIL` (`COMPANYEMAIL`);

--
-- Indexes for table `tblemployees`
--
ALTER TABLE `tblemployees`
  ADD PRIMARY KEY (`INCID`),
  ADD UNIQUE KEY `EMPLOYEEID` (`EMPLOYEEID`);

--
-- Indexes for table `tblevent`
--
ALTER TABLE `tblevent`
  ADD PRIMARY KEY (`EVENTID`);

--
-- Indexes for table `tblfeedback`
--
ALTER TABLE `tblfeedback`
  ADD PRIMARY KEY (`FEEDBACKID`);

--
-- Indexes for table `tbljob`
--
ALTER TABLE `tbljob`
  ADD PRIMARY KEY (`JOBID`);

--
-- Indexes for table `tbljobregistration`
--
ALTER TABLE `tbljobregistration`
  ADD PRIMARY KEY (`REGISTRATIONID`);

--
-- Indexes for table `tbllocation`
--
ALTER TABLE `tbllocation`
  ADD PRIMARY KEY (`LOCATIONID`),
  ADD UNIQUE KEY `tbllocation_location_unique` (`LOCATION`);

--
-- Indexes for table `tblusers`
--
ALTER TABLE `tblusers`
  ADD PRIMARY KEY (`USERID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tblapplicants`
--
ALTER TABLE `tblapplicants`
  MODIFY `APPLICANTID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2018019;

--
-- AUTO_INCREMENT for table `tblattachmentfile`
--
ALTER TABLE `tblattachmentfile`
  MODIFY `ID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tblautonumbers`
--
ALTER TABLE `tblautonumbers`
  MODIFY `AUTOID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tblcategory`
--
ALTER TABLE `tblcategory`
  MODIFY `CATEGORYID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `tblcompany`
--
ALTER TABLE `tblcompany`
  MODIFY `COMPANYID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tblemployees`
--
ALTER TABLE `tblemployees`
  MODIFY `INCID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- AUTO_INCREMENT for table `tblevent`
--
ALTER TABLE `tblevent`
  MODIFY `EVENTID` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tblfeedback`
--
ALTER TABLE `tblfeedback`
  MODIFY `FEEDBACKID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbljob`
--
ALTER TABLE `tbljob`
  MODIFY `JOBID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbljobregistration`
--
ALTER TABLE `tbljobregistration`
  MODIFY `REGISTRATIONID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbllocation`
--
ALTER TABLE `tbllocation`
  MODIFY `LOCATIONID` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
