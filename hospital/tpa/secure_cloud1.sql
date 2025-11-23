-- phpMyAdmin SQL Dump
-- version 3.3.9
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Jan 29, 2019 at 07:41 AM
-- Server version: 5.5.8
-- PHP Version: 5.3.5

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `secure_cloud1`
--

-- --------------------------------------------------------

--
-- Table structure for table `folder`
--

CREATE TABLE IF NOT EXISTS `folder` (
  `ID` int(111) NOT NULL AUTO_INCREMENT,
  `user_id` varchar(111) NOT NULL,
  `folder` varchar(230) NOT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=43 ;

--
-- Dumping data for table `folder`
--

INSERT INTO `folder` (`ID`, `user_id`, `folder`) VALUES
(17, '', 'kushal2'),
(19, '', 'as'),
(20, '', 'xyz'),
(22, '', 'qqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqq'),
(24, '', 'pppppppppppppppppp'),
(25, '', 'zip'),
(27, '', 'xyz1'),
(28, '', 'Docs report'),
(29, '', 'vrun'),
(30, '', 'kkk'),
(31, '', 'jj'),
(32, '', 'xxx'),
(33, '', 'sdf'),
(34, '', 'aaaasss'),
(35, '', 'hello'),
(38, '19', 'aasa'),
(39, '19', 'a s  dss'),
(40, '19', 'old songs'),
(41, '17', 'mydocuments'),
(42, '20', '1');

-- --------------------------------------------------------

--
-- Table structure for table `folder_content`
--

CREATE TABLE IF NOT EXISTS `folder_content` (
  `ID` int(111) NOT NULL AUTO_INCREMENT,
  `Folder_ID` int(111) NOT NULL,
  `content` varchar(1111) NOT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=58 ;

--
-- Dumping data for table `folder_content`
--

INSERT INTO `folder_content` (`ID`, `Folder_ID`, `content`) VALUES
(1, 0, '1.jpg'),
(2, 0, '‰'),
(3, 0, '18'),
(4, 18, 'WELCOME GATE _01.JPG'),
(5, 0, '‰'),
(6, 18, 'WELCOME GATE _01.JPG'),
(7, 18, 'WELCOME GATE _01.JPGrand();'),
(8, 18, 'WELCOME GATE _01.JPG'),
(9, 2, '‰'),
(10, 0, ''),
(11, 0, ''),
(12, 18, '10302014040040WELCOME GATE _01.JPG'),
(13, 18, '10302014040106WELCOME GATE _01.JPG'),
(14, 18, '10302014041614WELCOME GATE _01.JPG'),
(15, 18, '10302014041708WELCOME GATE _01.JPG'),
(16, 23, '10302014041827WELCOME GATE _01.JPG'),
(26, 19, '10302014044127-apache_pb2.png'),
(27, 19, '10302014044158-apache_pb2.png'),
(28, 19, '10302014044241-apache_pb.png'),
(29, 19, '10302014044419-apache_pb.png'),
(30, 19, '10302014051105-apache_pb.png'),
(31, 19, '10302014052429-gram1.zip'),
(32, 25, '10302014052827-apache_pb.gif'),
(33, 20, '10302014054922-gram1.zip'),
(34, 24, '10302014055152-apache_pb.png'),
(35, 15, '10312014050252-devi.png'),
(36, 15, '11012014041948-1.png'),
(37, 22, '11082014043815-ajax-loader.gif'),
(38, 15, '11122014063359-ajax-loader.gif'),
(39, 29, '11122014063417-logohere.jpg'),
(40, 27, '11172014044012-1.png'),
(41, 32, '07022015160526-aswad_joining.docx'),
(42, 17, '12262016063512-get_gmail.php'),
(43, 17, '01062019043742-1064024-200.png'),
(44, 31, '01062019051249-3016767-poster-p-georgia-tech-launches-its-own-crowdfunding-site-for-science-research.jpg'),
(45, 31, '01062019051309-a1.png'),
(46, 34, '01062019051336-a1.png'),
(47, 34, '01062019051342-196255-200.png'),
(48, 28, '01072019051707-3016767-poster-p-georgia-tech-launches-its-own-crowdfunding-site-for-science-research.jpg'),
(49, 28, '01072019051716-a1.png'),
(50, 28, '01072019051752-a1.png'),
(51, 28, '01072019051809-1064024-200.png'),
(52, 35, '01072019051845-3016767-poster-p-georgia-tech-launches-its-own-crowdfunding-site-for-science-research.jpg'),
(53, 39, '01072019054721-a1.png'),
(54, 40, '01072019113752-4c5f398c4e7f9b092176d4f64f26dbcf-700.jpg'),
(55, 40, '01072019113757-Quotation for Website.pdf'),
(56, 40, '01072019114714-15468580282154259367617312580119.jpg'),
(57, 41, '01172019131914-portfolio.png');

-- --------------------------------------------------------

--
-- Table structure for table `register_user`
--

CREATE TABLE IF NOT EXISTS `register_user` (
  `ID` int(111) NOT NULL AUTO_INCREMENT,
  `Staff_Name` varchar(111) NOT NULL,
  `Staff_Surname` varchar(111) NOT NULL,
  `staff_joining` varchar(111) NOT NULL,
  `Staff_Email` varchar(111) NOT NULL,
  `Staff_Password` varchar(111) NOT NULL,
  `type` varchar(111) NOT NULL,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `Staff_Email` (`Staff_Email`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=21 ;

--
-- Dumping data for table `register_user`
--

INSERT INTO `register_user` (`ID`, `Staff_Name`, `Staff_Surname`, `staff_joining`, `Staff_Email`, `Staff_Password`, `type`) VALUES
(17, 'Rahul', 'Shirbhate', '2014-11-28', 'rahul@gmail.com', 'rahul', 'Percentage'),
(18, 'Anurag', 'kk', '2014-11-13', 'kushal4@hotmail.com', 'kkk', 'Salary'),
(19, 'xyz', 'demo', '2015-12-31', 'kush@gmail.com', 'kushal', 'Salary'),
(20, 'Kushal Dhole', 'Dhole', '2019-01-01', 'kushaldhole@hotmail.com', 'asdasd', '');
