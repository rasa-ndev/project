-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 17, 2024 at 03:57 PM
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
-- Database: `pro2`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointment`
--

CREATE TABLE `appointment` (
  `App_id` int(50) NOT NULL,
  `App_detail` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `App_date` date NOT NULL,
  `App_time` time NOT NULL,
  `App_status` varchar(50) NOT NULL,
  `U_id` int(20) NOT NULL,
  `Cus_id` int(20) NOT NULL,
  `Prot_id` int(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointment`
--

INSERT INTO `appointment` (`App_id`, `App_detail`, `App_date`, `App_time`, `App_status`, `U_id`, `Cus_id`, `Prot_id`) VALUES
(54, ' นัด', '2024-10-07', '16:30:00', 'สำเร็จ', 49, 27, 64);

-- --------------------------------------------------------

--
-- Table structure for table `clinic`
--

CREATE TABLE `clinic` (
  `C_id` varchar(20) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `C_name` varchar(20) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `C_pic` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `C_address` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `C_phone` varchar(10) NOT NULL,
  `C_email` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `C_own` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `U_id` int(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `clinic`
--

INSERT INTO `clinic` (`C_id`, `C_name`, `C_pic`, `C_address`, `C_phone`, `C_email`, `C_own`, `U_id`) VALUES
('12566975', 'Clinic ABC', 'Clinic Abc.png', 'อ.เมือง จังหวัดมหาสารคาม ', '0623365555', 'clinicABC@gmail.com', 'คุณทรัพย์ทวี โชคชัยวิวัฒน์', 52);

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `Cus_id` int(20) NOT NULL,
  `Cus_fname` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `Cus_lname` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `Cus_address` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `Cus_sex` varchar(15) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `Cus_pic` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `Cus_date` date NOT NULL,
  `Cus_phone` varchar(10) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `Cus_blood` varchar(10) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `Cus_disease` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `Cus_allergic` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `Cus_weight` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `Cus_height` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `Cus_detail` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`Cus_id`, `Cus_fname`, `Cus_lname`, `Cus_address`, `Cus_sex`, `Cus_pic`, `Cus_date`, `Cus_phone`, `Cus_blood`, `Cus_disease`, `Cus_allergic`, `Cus_weight`, `Cus_height`, `Cus_detail`) VALUES
(26, 'ณภัทร', 'วงศ์เกียรติ', 'บ้านดงดี ต.สมหวัง อ.เมือง มหาสารคาม', 'ชาย', 'IgHCrT.png', '2024-10-01', '0655988471', '', 'ไม่มี', 'ไม่มี', '60', '175', 'ไม่มี'),
(27, 'ปรางทิพย์', 'วัฒนศิริ', 'บ้านดอกไม้ ต.สมหวัง อ.เมือง มหาสารคาม', 'หญิง', '2.png', '2024-10-11', '0623658829', '', 'ไม่มี', 'ไม่มี', '50', '159', 'ไม่มี'),
(28, 'ญาณิศา', 'ศิริกุล', 'ต.สมหวัง อ.เมือง มหาสารคาม', 'หญิง', '4.png', '2024-10-02', '0655988471', 'O', 'ไม่มี', 'ไม่มี', '50', '165', 'ไม่มี');

-- --------------------------------------------------------

--
-- Table structure for table `dismat`
--

CREATE TABLE `dismat` (
  `Dmat_id` int(11) NOT NULL,
  `Dmat_qty` int(11) DEFAULT NULL,
  `Dmat_date` datetime NOT NULL DEFAULT current_timestamp(),
  `Dmat_totalp` decimal(10,0) NOT NULL,
  `Mat_id` int(50) NOT NULL,
  `remat_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `dismat`
--

INSERT INTO `dismat` (`Dmat_id`, `Dmat_qty`, `Dmat_date`, `Dmat_totalp`, `Mat_id`, `remat_id`) VALUES
(40, 5, '2024-10-10 09:20:03', 250, 1001, 26),
(41, 3, '2024-10-10 09:20:03', 150, 1002, 26),
(42, 2, '2024-10-11 10:27:42', 100, 1001, 27);

-- --------------------------------------------------------

--
-- Table structure for table `dismed`
--

CREATE TABLE `dismed` (
  `Dmed_id` int(11) NOT NULL,
  `Dmed_qty` int(11) DEFAULT NULL,
  `Dmed_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `Med_id` int(50) NOT NULL,
  `remed_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `dismed`
--

INSERT INTO `dismed` (`Dmed_id`, `Dmed_qty`, `Dmed_date`, `Med_id`, `remed_id`) VALUES
(50, 2, '2024-10-10 02:09:45', 12002, 29),
(51, 5, '2024-10-10 02:09:45', 13005, 29),
(52, 3, '2024-10-10 02:09:45', 14012, 29),
(53, 5, '2024-10-10 02:10:13', 13005, 30);

-- --------------------------------------------------------

--
-- Table structure for table `material`
--

CREATE TABLE `material` (
  `Mat_id` int(50) NOT NULL,
  `Mat_name` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `Mat_date` datetime(6) NOT NULL,
  `Mat_type` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `Mat_detail` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `Mat_qty` int(100) NOT NULL,
  `Mat_price` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `material`
--

INSERT INTO `material` (`Mat_id`, `Mat_name`, `Mat_date`, `Mat_type`, `Mat_detail`, `Mat_qty`, `Mat_price`) VALUES
(1001, 'เข็มฉีดยา', '2025-06-20 13:00:00.883000', 'วัสดุฉีดยาและดูแลแผล', 'ใช้สำหรับการฉีดยา เช่น โบท็อกซ์ ฟิลเลอร์ และยาสลายไขมัน', 55, 50),
(1002, 'ผ้าก็อต (Gauze)', '2025-02-06 13:17:49.000000', 'วัสดุฉีดยาและดูแลแผล', 'ใช้ในการทำแผล เช็ดเลือด ปิดแผล\r\n', 7, 50),
(1003, 'พลาสเตอร์ปิดแผล (Band-Aid)', '2025-09-19 10:00:00.186000', 'วัสดุฉีดยาและดูแลแผล', 'ใช้ปิดแผลเล็ก ๆ เพื่อป้องกันการสัมผัสสิ่งสกปรก', 32, 20),
(1102, 'ถุงมือแพทย์ (Medical Gloves)', '2024-10-30 13:17:49.000000', 'อุปกรณ์ป้องกันการติดเชื้อ', 'ใช้เพื่อป้องกันการแพร่เชื้อระหว่างแพทย์และผู้ป่วย', 32, 50);

-- --------------------------------------------------------

--
-- Table structure for table `medicine`
--

CREATE TABLE `medicine` (
  `Med_id` int(50) NOT NULL,
  `Med_name` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `Med_detail` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `Med_qty` int(100) NOT NULL,
  `Med_price` double NOT NULL,
  `Med_brand` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `Med_lot` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `Med_exp` date NOT NULL,
  `Tmed_id` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medicine`
--

INSERT INTO `medicine` (`Med_id`, `Med_name`, `Med_detail`, `Med_qty`, `Med_price`, `Med_brand`, `Med_lot`, `Med_exp`, `Tmed_id`) VALUES
(12002, 'Anti-Inflammatory', 'ลดการอักเสบบรรเทาอาการปวด ลดบวมหลังการทำหัตถการ', 52, 300, 'Aqualyx', '2', '2025-02-18', 5),
(13001, 'Dermal Fillers', 'เติมเต็มร่องลึกใบหน้า ริมฝีปาก ร่องแก้ม', 88, 250, 'Juvederm', '1', '2025-02-15', 8),
(13005, 'Glutathione', 'ฉีดเพื่อให้ผิวขาวกระจ่างใส ลดจุดด่างดำ', 68, 120, 'Tationil', '1', '2025-01-03', 8),
(14012, 'Mesotherapy', 'บำรุงผิวลดความหมองคล้ำ ลดริ้วรอย', 76, 360, 'Jalupro', '2', '2025-07-30', 7),
(14020, 'Hyaluronic', 'ช่วยลดจุดดางดำ ผิวเรียบเนียน', 98, 200, 'sere', '2', '2024-10-30', 7),
(15011, 'Benzoyl', 'ฆ่าเชื้อเเบคทรีเรีย ช่วยลดสิว', 50, 350, 'Clearasil', '2', '2025-06-30', 9),
(15030, 'Salicylic Acid', 'ช่วยผลัดเซลล์ผิว ลดการอุดตันรูขุมขน และลดการอักเสบ', 150, 200, 'Lidocaine', '2', '2025-04-30', 9);

-- --------------------------------------------------------

--
-- Table structure for table `payitem`
--

CREATE TABLE `payitem` (
  `Payi_id` int(11) NOT NULL,
  `Cus_id` int(20) NOT NULL,
  `Prot_id` int(11) DEFAULT NULL,
  `Pay_id` int(11) DEFAULT NULL,
  `Payi_status` varchar(20) NOT NULL,
  `price` decimal(10,0) NOT NULL,
  `Treat_id` int(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `Pay_id` int(11) NOT NULL,
  `Pay_pam` decimal(10,2) DEFAULT NULL,
  `Pay_total` decimal(10,2) DEFAULT NULL,
  `Pay_method` varchar(50) NOT NULL,
  `Pay_dati` datetime NOT NULL,
  `Pay_item` varchar(100) DEFAULT NULL,
  `Pay_price` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `prescriptionlist`
--

CREATE TABLE `prescriptionlist` (
  `Prel_id` int(11) NOT NULL,
  `Prel_name` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `Prel_qty` int(100) NOT NULL,
  `Prel_price` decimal(50,0) NOT NULL,
  `Pre_id` int(11) NOT NULL,
  `Med_id` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prescriptionlist`
--

INSERT INTO `prescriptionlist` (`Prel_id`, `Prel_name`, `Prel_qty`, `Prel_price`, `Pre_id`, `Med_id`) VALUES
(166, 'Dermal Fillers', 1, 250, 123, 13001),
(167, 'Glutathione', 1, 120, 123, 13005);

-- --------------------------------------------------------

--
-- Table structure for table `prescriptions`
--

CREATE TABLE `prescriptions` (
  `Pre_id` int(11) NOT NULL,
  `Pre_totalp` decimal(10,2) DEFAULT NULL,
  `Pre_date` date NOT NULL,
  `Prot_name` varchar(100) NOT NULL,
  `Cus_id` int(20) NOT NULL,
  `Treat_id` int(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `prescriptions`
--

INSERT INTO `prescriptions` (`Pre_id`, `Pre_totalp`, `Pre_date`, `Prot_name`, `Cus_id`, `Treat_id`) VALUES
(123, 370.00, '2024-10-10', 'คอร์สผลัดเซลล์ผิวด้วย Retinol', 27, 86);

-- --------------------------------------------------------

--
-- Table structure for table `program`
--

CREATE TABLE `program` (
  `Pro_id` int(20) NOT NULL,
  `Pro_name` varchar(100) NOT NULL,
  `Pro_type` varchar(100) NOT NULL,
  `Pro_price` decimal(20,0) NOT NULL,
  `Pro_round` varchar(50) NOT NULL,
  `Pro_detail` varchar(100) NOT NULL,
  `Pro_datestart` date NOT NULL,
  `Pro_dateend` date NOT NULL,
  `Pro_med` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `program`
--

INSERT INTO `program` (`Pro_id`, `Pro_name`, `Pro_type`, `Pro_price`, `Pro_round`, `Pro_detail`, `Pro_datestart`, `Pro_dateend`, `Pro_med`) VALUES
(28, 'คอร์สผลัดเซลล์ผิวด้วย Retinol', 'คอร์ส', 4900, '3 ครั้ง', 'ลดเลือนริ้วรอยและจุดด่างดำ กระตุ้นการสร้างเซลล์ผิวใหม่', '2024-10-01', '2024-10-31', 'Hyaluronic Acid'),
(31, 'มาร์กหน้า', 'การรักษาปกติ', 490, '1 ครั้ง', 'ฟื้นฟูและบำรุงผิว', '0000-00-00', '0000-00-00', 'Salicylic Acid'),
(32, 'คอร์สสยบใต้ตาคล้ำ', 'คอร์ส', 2990, '3 ครั้ง', 'ใต้ตาดูอิ่มฟูขึ้น ดูกระจ่างใส', '2024-09-01', '2024-10-31', 'การเติมฟิลเลอร์'),
(33, 'คอร์สวิตามินล้างพิษ', 'คอร์ส', 990, '2 ครั้ง', 'ขจัดสารพิษในตับ กระตุ้นภูมิคุ้มกัน', '2024-10-01', '2024-10-31', 'nac B+'),
(34, 'pico เลเซอร์', 'การรักษาปกติ', 1990, '1 ครั้ง', 'กระตุ้นการสร้างคอลลาเจน ลดฝ้ากระแดด', '0000-00-00', '0000-00-00', 'ไม่ใช้'),
(35, 'คอร์ส  fat แก้ม', 'คอร์ส', 6990, '2 ครั้ง', 'ปรับรูปหน้าให้ดูวีขึ้น', '2024-10-01', '2024-10-31', 'L-carnitine');

-- --------------------------------------------------------

--
-- Table structure for table `programtreat`
--

CREATE TABLE `programtreat` (
  `Prot_id` int(20) NOT NULL,
  `Prot_date` date NOT NULL,
  `Prot_status` varchar(100) NOT NULL,
  `Prot_name` varchar(100) DEFAULT NULL,
  `Prot_type` varchar(100) DEFAULT NULL,
  `Prot_price` decimal(10,2) DEFAULT NULL,
  `Prot_detail` text DEFAULT NULL,
  `Prot_durat` int(11) DEFAULT NULL,
  `Cus_id` int(50) NOT NULL,
  `U_id` int(50) NOT NULL,
  `Pro_id` int(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `programtreat`
--

INSERT INTO `programtreat` (`Prot_id`, `Prot_date`, `Prot_status`, `Prot_name`, `Prot_type`, `Prot_price`, `Prot_detail`, `Prot_durat`, `Cus_id`, `U_id`, `Pro_id`) VALUES
(64, '2024-10-07', 'ดำเนินการอยู่', 'คอร์สผลัดเซลล์ผิวด้วย Retinol', 'คอร์ส', 4900.00, 'ลดเลือนริ้วรอยและจุดด่างดำ กระตุ้นการสร้างเซลล์ผิวใหม่', 3, 27, 49, 28),
(65, '2024-10-07', 'ดำเนินการอยู่', 'คอร์ส  fat แก้ม', 'คอร์ส', 6990.00, 'ปรับรูปหน้าให้ดูวีขึ้น', 2, 28, 49, 35),
(66, '2024-10-07', 'ดำเนินการอยู่', 'คอร์สสยบใต้ตาคล้ำ', 'คอร์ส', 2990.00, 'ใต้ตาดูอิ่มฟูขึ้น ดูกระจ่างใส', 3, 26, 49, 32);

-- --------------------------------------------------------

--
-- Table structure for table `requisition_mat`
--

CREATE TABLE `requisition_mat` (
  `remat_id` int(11) NOT NULL,
  `remat_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `remat_totalp` decimal(10,0) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `requisition_mat`
--

INSERT INTO `requisition_mat` (`remat_id`, `remat_date`, `remat_totalp`) VALUES
(26, '2024-10-10 07:20:03', 400),
(27, '2024-10-11 03:27:43', 100);

-- --------------------------------------------------------

--
-- Table structure for table `requisition_med`
--

CREATE TABLE `requisition_med` (
  `remed_id` int(11) NOT NULL,
  `remed_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `requisition_med`
--

INSERT INTO `requisition_med` (`remed_id`, `remed_date`) VALUES
(29, '2024-10-10 02:09:45'),
(30, '2024-10-10 02:10:13'),
(31, '2024-10-10 02:15:45'),
(32, '2024-10-10 02:18:26'),
(33, '2024-10-10 02:20:58'),
(34, '2024-10-10 22:18:32'),
(35, '2024-10-11 03:26:51');

-- --------------------------------------------------------

--
-- Table structure for table `role`
--

CREATE TABLE `role` (
  `Role_id` varchar(15) NOT NULL,
  `Role_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `role`
--

INSERT INTO `role` (`Role_id`, `Role_name`) VALUES
('1', 'แพทย์'),
('2', 'เจ้าหน้าที่คลินิก'),
('3', 'แอดมิน');

-- --------------------------------------------------------

--
-- Table structure for table `treatments`
--

CREATE TABLE `treatments` (
  `Treat_id` int(50) NOT NULL,
  `Treat_details` varchar(255) NOT NULL,
  `Treat_date` date NOT NULL,
  `Treat_pica` varchar(255) NOT NULL,
  `Treat_picb` varchar(255) NOT NULL,
  `Treat_choice` varchar(10) NOT NULL,
  `Treat_results` varchar(255) NOT NULL,
  `Cus_id` int(50) NOT NULL,
  `U_id` int(50) NOT NULL,
  `Prot_id` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `treatments`
--

INSERT INTO `treatments` (`Treat_id`, `Treat_details`, `Treat_date`, `Treat_pica`, `Treat_picb`, `Treat_choice`, `Treat_results`, `Cus_id`, `U_id`, `Prot_id`) VALUES
(86, 'ppa', '2024-10-10', 'after.png', 'befor.png', 'รับยา ', 'ผิวหน้าฟื้นบำรุงง่าย', 27, 49, 64);

-- --------------------------------------------------------

--
-- Table structure for table `typemed`
--

CREATE TABLE `typemed` (
  `Tmed_id` int(50) NOT NULL,
  `Tmed_type` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `typemed`
--

INSERT INTO `typemed` (`Tmed_id`, `Tmed_type`) VALUES
(5, 'ยาต้านการอักเสบ'),
(6, 'ยาสลายไขมัน'),
(7, 'ยาลดเลือนริ้วรอย'),
(8, 'ยาบำรุงและฟื้นฟูสภาพผิว'),
(9, 'ยารักษาสิว'),
(10, 'ยาชา');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `U_id` int(15) NOT NULL,
  `U_fname` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `U_lname` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `U_lic` int(20) NOT NULL,
  `Username` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `Password` varchar(20) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `U_phone` varchar(10) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `U_email` varchar(20) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `U_address` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `U_birth` varchar(15) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `U_sex` varchar(10) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `U_pic` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `Role_id` varchar(15) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`U_id`, `U_fname`, `U_lname`, `U_lic`, `Username`, `Password`, `U_phone`, `U_email`, `U_address`, `U_birth`, `U_sex`, `U_pic`, `Role_id`) VALUES
(49, 'นพคุณ', 'มิ่งมงคล', 18522, 'nopakun22', '001001', '0655988471', 'wong11@gmail.com', 'ต.นาดี อ.เมือง มหาสารคาม', '20/12/1992', 'ชาย', '64aec56e110ca.jpg', '1'),
(50, 'อรนุช', 'มาสี', 0, 'ora22', '123456', '0655988471', 'wong11@gmail.com', 'ต.นาดี อ.เมือง มหาสารคาม', '08/9/2000', 'หญิง', 'Mai-5.png', '2'),
(52, 'admin', '-', 0, 'admin', '112233', '0', '0', '0', '0', '0', '0', '3'),
(53, 'ธนวัฒน์', 'วงศ์สุวรรณ', 16056, 'thana99', '100100', '0886233354', 'thanawat99@gmail.com', 'ต.สมหวัง อ.เมือง จ.ขอนแก่น', '02/04/1992', 'ชาย', '64aec56e110ca.jpg', '1');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointment`
--
ALTER TABLE `appointment`
  ADD PRIMARY KEY (`App_id`),
  ADD KEY `Cus_id` (`Cus_id`),
  ADD KEY `U_id` (`U_id`),
  ADD KEY `Prot_id` (`Prot_id`);

--
-- Indexes for table `clinic`
--
ALTER TABLE `clinic`
  ADD PRIMARY KEY (`C_id`),
  ADD KEY `U_id` (`U_id`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`Cus_id`);

--
-- Indexes for table `dismat`
--
ALTER TABLE `dismat`
  ADD PRIMARY KEY (`Dmat_id`),
  ADD KEY `Mat_id` (`Mat_id`),
  ADD KEY `remat_id` (`remat_id`);

--
-- Indexes for table `dismed`
--
ALTER TABLE `dismed`
  ADD PRIMARY KEY (`Dmed_id`),
  ADD KEY `Med_id` (`Med_id`),
  ADD KEY `remed_id` (`remed_id`);

--
-- Indexes for table `material`
--
ALTER TABLE `material`
  ADD PRIMARY KEY (`Mat_id`);

--
-- Indexes for table `medicine`
--
ALTER TABLE `medicine`
  ADD PRIMARY KEY (`Med_id`),
  ADD KEY `Tmed_id` (`Tmed_id`);

--
-- Indexes for table `payitem`
--
ALTER TABLE `payitem`
  ADD PRIMARY KEY (`Payi_id`),
  ADD KEY `Pay_id` (`Pay_id`),
  ADD KEY `Prot_id` (`Prot_id`),
  ADD KEY `Cus_id` (`Cus_id`),
  ADD KEY `Treat_id` (`Treat_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`Pay_id`);

--
-- Indexes for table `prescriptionlist`
--
ALTER TABLE `prescriptionlist`
  ADD PRIMARY KEY (`Prel_id`),
  ADD KEY `Med_id` (`Med_id`),
  ADD KEY `Pre_id` (`Pre_id`);

--
-- Indexes for table `prescriptions`
--
ALTER TABLE `prescriptions`
  ADD PRIMARY KEY (`Pre_id`),
  ADD KEY `Cus_id` (`Cus_id`),
  ADD KEY `Treat_id` (`Treat_id`);

--
-- Indexes for table `program`
--
ALTER TABLE `program`
  ADD PRIMARY KEY (`Pro_id`);

--
-- Indexes for table `programtreat`
--
ALTER TABLE `programtreat`
  ADD PRIMARY KEY (`Prot_id`),
  ADD KEY `Cus_id` (`Cus_id`),
  ADD KEY `U_id` (`U_id`),
  ADD KEY `Pro_id` (`Pro_id`);

--
-- Indexes for table `requisition_mat`
--
ALTER TABLE `requisition_mat`
  ADD PRIMARY KEY (`remat_id`);

--
-- Indexes for table `requisition_med`
--
ALTER TABLE `requisition_med`
  ADD PRIMARY KEY (`remed_id`);

--
-- Indexes for table `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`Role_id`);

--
-- Indexes for table `treatments`
--
ALTER TABLE `treatments`
  ADD PRIMARY KEY (`Treat_id`),
  ADD KEY `Cus_id` (`Cus_id`),
  ADD KEY `U_id` (`U_id`),
  ADD KEY `Prot_id` (`Prot_id`);

--
-- Indexes for table `typemed`
--
ALTER TABLE `typemed`
  ADD PRIMARY KEY (`Tmed_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`U_id`),
  ADD KEY `Role_id` (`Role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointment`
--
ALTER TABLE `appointment`
  MODIFY `App_id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `Cus_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `dismat`
--
ALTER TABLE `dismat`
  MODIFY `Dmat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `dismed`
--
ALTER TABLE `dismed`
  MODIFY `Dmed_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `payitem`
--
ALTER TABLE `payitem`
  MODIFY `Payi_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `Pay_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- AUTO_INCREMENT for table `prescriptionlist`
--
ALTER TABLE `prescriptionlist`
  MODIFY `Prel_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=168;

--
-- AUTO_INCREMENT for table `prescriptions`
--
ALTER TABLE `prescriptions`
  MODIFY `Pre_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=124;

--
-- AUTO_INCREMENT for table `program`
--
ALTER TABLE `program`
  MODIFY `Pro_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `programtreat`
--
ALTER TABLE `programtreat`
  MODIFY `Prot_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `requisition_mat`
--
ALTER TABLE `requisition_mat`
  MODIFY `remat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `requisition_med`
--
ALTER TABLE `requisition_med`
  MODIFY `remed_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `treatments`
--
ALTER TABLE `treatments`
  MODIFY `Treat_id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=87;

--
-- AUTO_INCREMENT for table `typemed`
--
ALTER TABLE `typemed`
  MODIFY `Tmed_id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `U_id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointment`
--
ALTER TABLE `appointment`
  ADD CONSTRAINT `appointment_ibfk_1` FOREIGN KEY (`Cus_id`) REFERENCES `customer` (`Cus_id`),
  ADD CONSTRAINT `appointment_ibfk_2` FOREIGN KEY (`U_id`) REFERENCES `user` (`U_id`),
  ADD CONSTRAINT `appointment_ibfk_3` FOREIGN KEY (`Prot_id`) REFERENCES `programtreat` (`Prot_id`);

--
-- Constraints for table `clinic`
--
ALTER TABLE `clinic`
  ADD CONSTRAINT `clinic_ibfk_1` FOREIGN KEY (`U_id`) REFERENCES `user` (`U_id`);

--
-- Constraints for table `dismat`
--
ALTER TABLE `dismat`
  ADD CONSTRAINT `dismat_ibfk_1` FOREIGN KEY (`Mat_id`) REFERENCES `material` (`Mat_id`),
  ADD CONSTRAINT `dismat_ibfk_2` FOREIGN KEY (`remat_id`) REFERENCES `requisition_mat` (`remat_id`);

--
-- Constraints for table `dismed`
--
ALTER TABLE `dismed`
  ADD CONSTRAINT `dismed_ibfk_1` FOREIGN KEY (`Med_id`) REFERENCES `medicine` (`Med_id`),
  ADD CONSTRAINT `dismed_ibfk_2` FOREIGN KEY (`remed_id`) REFERENCES `requisition_med` (`remed_id`);

--
-- Constraints for table `medicine`
--
ALTER TABLE `medicine`
  ADD CONSTRAINT `medicine_ibfk_1` FOREIGN KEY (`Tmed_id`) REFERENCES `typemed` (`Tmed_id`);

--
-- Constraints for table `payitem`
--
ALTER TABLE `payitem`
  ADD CONSTRAINT `payitem_ibfk_1` FOREIGN KEY (`Pay_id`) REFERENCES `payments` (`Pay_id`),
  ADD CONSTRAINT `payitem_ibfk_2` FOREIGN KEY (`Prot_id`) REFERENCES `programtreat` (`Prot_id`),
  ADD CONSTRAINT `payitem_ibfk_3` FOREIGN KEY (`Cus_id`) REFERENCES `customer` (`Cus_id`),
  ADD CONSTRAINT `payitem_ibfk_4` FOREIGN KEY (`Treat_id`) REFERENCES `treatments` (`Treat_id`);

--
-- Constraints for table `prescriptionlist`
--
ALTER TABLE `prescriptionlist`
  ADD CONSTRAINT `prescriptionlist_ibfk_1` FOREIGN KEY (`Med_id`) REFERENCES `medicine` (`Med_id`),
  ADD CONSTRAINT `prescriptionlist_ibfk_2` FOREIGN KEY (`Pre_id`) REFERENCES `prescriptions` (`Pre_id`);

--
-- Constraints for table `prescriptions`
--
ALTER TABLE `prescriptions`
  ADD CONSTRAINT `prescriptions_ibfk_1` FOREIGN KEY (`Cus_id`) REFERENCES `customer` (`Cus_id`),
  ADD CONSTRAINT `prescriptions_ibfk_3` FOREIGN KEY (`Treat_id`) REFERENCES `treatments` (`Treat_id`);

--
-- Constraints for table `programtreat`
--
ALTER TABLE `programtreat`
  ADD CONSTRAINT `programtreat_ibfk_1` FOREIGN KEY (`Cus_id`) REFERENCES `customer` (`Cus_id`),
  ADD CONSTRAINT `programtreat_ibfk_3` FOREIGN KEY (`U_id`) REFERENCES `user` (`U_id`),
  ADD CONSTRAINT `programtreat_ibfk_4` FOREIGN KEY (`Pro_id`) REFERENCES `program` (`Pro_id`);

--
-- Constraints for table `treatments`
--
ALTER TABLE `treatments`
  ADD CONSTRAINT `treatments_ibfk_2` FOREIGN KEY (`Cus_id`) REFERENCES `customer` (`Cus_id`),
  ADD CONSTRAINT `treatments_ibfk_3` FOREIGN KEY (`U_id`) REFERENCES `user` (`U_id`),
  ADD CONSTRAINT `treatments_ibfk_4` FOREIGN KEY (`Prot_id`) REFERENCES `programtreat` (`Prot_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
