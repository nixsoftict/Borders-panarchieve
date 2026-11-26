-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 26, 2026 at 05:02 AM
-- Server version: 11.4.13-MariaDB-cll-lve-log
-- PHP Version: 8.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `borderslite_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `adminuser`
--

CREATE TABLE `adminuser` (
  `id` int(11) NOT NULL,
  `fname` varchar(250) NOT NULL,
  `uname` varchar(250) NOT NULL,
  `pwd` varchar(250) NOT NULL,
  `level` varchar(250) NOT NULL,
  `edate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `africaannouncecomments`
--

CREATE TABLE `africaannouncecomments` (
  `id` int(11) NOT NULL,
  `bid` varchar(50) NOT NULL,
  `commentin` varchar(500) NOT NULL,
  `fname` varchar(200) NOT NULL,
  `mail` varchar(50) DEFAULT NULL,
  `adate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `africaannouncement`
--

CREATE TABLE `africaannouncement` (
  `ID` int(11) NOT NULL,
  `name` varchar(250) NOT NULL,
  `Title` varchar(250) NOT NULL,
  `describ` longtext NOT NULL,
  `details` longtext NOT NULL,
  `url` text NOT NULL,
  `img` text NOT NULL,
  `Date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `africachapterchildren`
--

CREATE TABLE `africachapterchildren` (
  `id` int(250) NOT NULL,
  `author` varchar(250) NOT NULL,
  `publisher` varchar(250) NOT NULL,
  `illustrator` text NOT NULL,
  `editor` text NOT NULL,
  `level` text NOT NULL,
  `isb10` varchar(250) NOT NULL,
  `isb13` varchar(250) NOT NULL,
  `isbn` varchar(250) NOT NULL,
  `language` varchar(250) NOT NULL,
  `title` varchar(250) NOT NULL,
  `url` text NOT NULL,
  `aff_link` varchar(100) NOT NULL,
  `describ` longtext NOT NULL,
  `details` longtext NOT NULL,
  `img` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  `sidetext` text DEFAULT NULL,
  `promotionalvideo` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `africachapterchildrencomment`
--

CREATE TABLE `africachapterchildrencomment` (
  `id` int(11) NOT NULL,
  `bid` varchar(50) NOT NULL,
  `commentin` varchar(500) NOT NULL,
  `fname` varchar(200) NOT NULL,
  `mail` varchar(50) DEFAULT NULL,
  `adate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ambassador`
--

CREATE TABLE `ambassador` (
  `id` int(250) NOT NULL,
  `name` varchar(250) NOT NULL,
  `title` varchar(250) NOT NULL,
  `describ` longtext NOT NULL,
  `details` longtext NOT NULL,
  `url` text NOT NULL,
  `img` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  `paudio` varchar(300) NOT NULL,
  `pdetail` text NOT NULL,
  `sidetext` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `amcomments`
--

CREATE TABLE `amcomments` (
  `id` int(11) NOT NULL,
  `bid` varchar(50) NOT NULL,
  `commentin` text NOT NULL,
  `fname` varchar(200) NOT NULL,
  `mail` varchar(50) DEFAULT NULL,
  `adate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `announcement`
--

CREATE TABLE `announcement` (
  `id` int(250) NOT NULL,
  `title` varchar(250) NOT NULL,
  `url` text NOT NULL,
  `aff_link` varchar(100) NOT NULL,
  `describ` longtext NOT NULL,
  `details` longtext NOT NULL,
  `img` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  `sidetext` text DEFAULT NULL,
  `promotionalvideo` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `announcementcomment`
--

CREATE TABLE `announcementcomment` (
  `id` int(11) NOT NULL,
  `bid` varchar(50) NOT NULL,
  `commentin` varchar(500) NOT NULL,
  `fname` varchar(200) NOT NULL,
  `mail` varchar(50) DEFAULT NULL,
  `adate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `author`
--

CREATE TABLE `author` (
  `id` int(250) NOT NULL,
  `name` varchar(250) NOT NULL,
  `url` varchar(250) NOT NULL,
  `img` text NOT NULL,
  `pdetail` longtext NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bcomments`
--

CREATE TABLE `bcomments` (
  `id` int(11) NOT NULL,
  `bid` int(50) NOT NULL,
  `commentin` text NOT NULL,
  `fname` varchar(200) NOT NULL,
  `mail` varchar(50) DEFAULT NULL,
  `adate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `book`
--

CREATE TABLE `book` (
  `id` int(250) NOT NULL,
  `name` varchar(250) NOT NULL,
  `title` varchar(250) NOT NULL,
  `publisher` varchar(250) DEFAULT NULL,
  `details` longtext DEFAULT NULL,
  `reviewed` varchar(250) DEFAULT 'Olatoun Williams',
  `author` varchar(250) NOT NULL,
  `url` text DEFAULT NULL,
  `img` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  `paudio` varchar(300) DEFAULT NULL,
  `pdetails` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bookfair`
--

CREATE TABLE `bookfair` (
  `id` int(250) NOT NULL,
  `name` varchar(250) NOT NULL,
  `title` varchar(250) NOT NULL,
  `publisher` varchar(250) DEFAULT NULL,
  `details` longtext DEFAULT NULL,
  `reviewed` varchar(250) DEFAULT 'Olatoun Williams',
  `author` varchar(250) NOT NULL,
  `url` text DEFAULT NULL,
  `img` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  `paudio` varchar(300) DEFAULT NULL,
  `pdetails` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bookfaircomment`
--

CREATE TABLE `bookfaircomment` (
  `id` int(11) NOT NULL,
  `bid` int(50) NOT NULL,
  `commentin` varchar(500) NOT NULL,
  `fname` varchar(200) NOT NULL,
  `mail` varchar(50) DEFAULT NULL,
  `adate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `borderlinks`
--

CREATE TABLE `borderlinks` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `descriptions` varchar(1000) NOT NULL,
  `website` varchar(200) NOT NULL,
  `facebook` varchar(200) NOT NULL,
  `twitter` varchar(200) DEFAULT NULL,
  `edate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bordersvideo`
--

CREATE TABLE `bordersvideo` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `videolink` varchar(100) NOT NULL,
  `describ` longtext NOT NULL,
  `edate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `CelebratingWomen`
--

CREATE TABLE `CelebratingWomen` (
  `id` int(250) NOT NULL,
  `name` varchar(250) NOT NULL,
  `title` varchar(250) NOT NULL,
  `describ` longtext NOT NULL,
  `details` longtext NOT NULL,
  `url` text NOT NULL,
  `img` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  `paudio` varchar(300) NOT NULL,
  `pdetail` text NOT NULL,
  `sidetext` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `christian`
--

CREATE TABLE `christian` (
  `id` int(250) NOT NULL,
  `name` varchar(250) NOT NULL,
  `title` varchar(250) NOT NULL,
  `publisher` varchar(250) DEFAULT NULL,
  `details` longtext DEFAULT NULL,
  `reviewed` varchar(250) DEFAULT 'Olatoun Williams',
  `author` varchar(250) NOT NULL,
  `url` text DEFAULT NULL,
  `img` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  `paudio` varchar(300) DEFAULT NULL,
  `pdetails` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `crcomments`
--

CREATE TABLE `crcomments` (
  `id` int(11) NOT NULL,
  `bid` int(50) NOT NULL,
  `commentin` varchar(500) NOT NULL,
  `fname` varchar(200) NOT NULL,
  `mail` varchar(50) DEFAULT NULL,
  `adate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ecomments`
--

CREATE TABLE `ecomments` (
  `id` int(11) NOT NULL,
  `bid` int(50) NOT NULL,
  `commentin` text NOT NULL,
  `fname` varchar(200) NOT NULL,
  `mail` varchar(50) DEFAULT NULL,
  `adate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Event`
--

CREATE TABLE `Event` (
  `ID` int(11) NOT NULL,
  `name` varchar(250) NOT NULL,
  `Title` varchar(250) NOT NULL,
  `describ` longtext NOT NULL,
  `details` longtext NOT NULL,
  `url` text NOT NULL,
  `img` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `features`
--

CREATE TABLE `features` (
  `id` int(250) NOT NULL,
  `name` varchar(250) NOT NULL,
  `title` varchar(250) NOT NULL,
  `publisher` varchar(250) DEFAULT NULL,
  `details` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `reviewed` varchar(250) DEFAULT 'Olatoun Williams',
  `author` varchar(250) NOT NULL,
  `url` text DEFAULT NULL,
  `img` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  `paudio` varchar(300) DEFAULT NULL,
  `pdetails` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `fecomments`
--

CREATE TABLE `fecomments` (
  `id` int(11) NOT NULL,
  `bid` int(50) NOT NULL,
  `commentin` varchar(500) NOT NULL,
  `fname` varchar(200) NOT NULL,
  `mail` varchar(50) DEFAULT NULL,
  `adate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `small` varchar(250) NOT NULL,
  `big` varchar(250) NOT NULL,
  `edate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `caption` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `globalinterview`
--

CREATE TABLE `globalinterview` (
  `id` int(250) NOT NULL,
  `name` varchar(250) NOT NULL,
  `title` varchar(250) NOT NULL,
  `describ` longtext NOT NULL,
  `details` longtext NOT NULL,
  `url` text NOT NULL,
  `img` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  `interviewee` text NOT NULL,
  `interviewer` text NOT NULL,
  `sidetext` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `globalreview`
--

CREATE TABLE `globalreview` (
  `id` int(250) NOT NULL,
  `name` varchar(250) NOT NULL,
  `title` varchar(250) NOT NULL,
  `publisher` varchar(250) DEFAULT NULL,
  `details` longtext DEFAULT NULL,
  `reviewed` varchar(250) DEFAULT 'Olatoun Williams',
  `author` varchar(250) NOT NULL,
  `url` text DEFAULT NULL,
  `img` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  `paudio` varchar(300) DEFAULT NULL,
  `pdetails` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `health`
--

CREATE TABLE `health` (
  `id` int(250) NOT NULL,
  `name` varchar(250) NOT NULL,
  `title` varchar(250) NOT NULL,
  `publisher` varchar(250) DEFAULT NULL,
  `details` longtext DEFAULT NULL,
  `reviewed` varchar(250) DEFAULT 'Olatoun Williams',
  `author` varchar(250) NOT NULL,
  `url` text DEFAULT NULL,
  `img` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  `paudio` varchar(300) DEFAULT NULL,
  `pdetails` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hecomments`
--

CREATE TABLE `hecomments` (
  `id` int(11) NOT NULL,
  `bid` int(50) NOT NULL,
  `commentin` varchar(500) NOT NULL,
  `fname` varchar(200) NOT NULL,
  `mail` varchar(50) DEFAULT NULL,
  `adate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `icomments`
--

CREATE TABLE `icomments` (
  `id` int(11) NOT NULL,
  `bid` varchar(50) NOT NULL,
  `commentin` text NOT NULL,
  `fname` varchar(200) NOT NULL,
  `mail` varchar(50) DEFAULT NULL,
  `adate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `interview`
--

CREATE TABLE `interview` (
  `id` int(250) NOT NULL,
  `name` varchar(250) NOT NULL,
  `title` varchar(250) NOT NULL,
  `describ` longtext NOT NULL,
  `details` longtext NOT NULL,
  `url` text NOT NULL,
  `img` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  `paudio` varchar(300) NOT NULL,
  `pdetail` text NOT NULL,
  `sidetext` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `interview2`
--

CREATE TABLE `interview2` (
  `id` int(250) NOT NULL,
  `name` varchar(250) NOT NULL,
  `title` varchar(250) NOT NULL,
  `describ` longtext NOT NULL,
  `details` longtext NOT NULL,
  `url` text NOT NULL,
  `img` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  `paudio` varchar(300) NOT NULL,
  `pdetail` text NOT NULL,
  `sidetext` tinytext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `newsletter_signups`
--

CREATE TABLE `newsletter_signups` (
  `id` int(11) NOT NULL,
  `name` text NOT NULL,
  `email` text NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pcomments`
--

CREATE TABLE `pcomments` (
  `id` int(11) NOT NULL,
  `bid` varchar(50) NOT NULL,
  `commentin` varchar(500) NOT NULL,
  `fname` varchar(200) NOT NULL,
  `mail` varchar(50) DEFAULT NULL,
  `adate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Publishing`
--

CREATE TABLE `Publishing` (
  `ID` int(250) NOT NULL,
  `Name` varchar(250) NOT NULL DEFAULT 'Uploaded by <b>Olatoun Williams</b>',
  `Title` varchar(250) NOT NULL,
  `url` text NOT NULL,
  `img` text NOT NULL,
  `Date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `scomments`
--

CREATE TABLE `scomments` (
  `id` int(11) NOT NULL,
  `bid` varchar(50) NOT NULL,
  `commentin` text NOT NULL,
  `fname` varchar(200) NOT NULL,
  `mail` varchar(50) DEFAULT NULL,
  `adate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sdgafricomments`
--

CREATE TABLE `sdgafricomments` (
  `id` int(11) NOT NULL,
  `bid` varchar(50) NOT NULL,
  `commentin` varchar(500) NOT NULL,
  `fname` varchar(200) NOT NULL,
  `mail` varchar(50) DEFAULT NULL,
  `adate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sdgarticle`
--

CREATE TABLE `sdgarticle` (
  `id` int(250) NOT NULL,
  `name` varchar(250) NOT NULL,
  `title` varchar(250) NOT NULL,
  `publisher` varchar(250) DEFAULT NULL,
  `details` longtext DEFAULT NULL,
  `reviewed` varchar(250) DEFAULT 'Olatoun Williams',
  `author` varchar(250) NOT NULL,
  `url` text DEFAULT NULL,
  `img` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  `paudio` varchar(300) DEFAULT NULL,
  `pdetails` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sdgarticlecomments`
--

CREATE TABLE `sdgarticlecomments` (
  `id` int(11) NOT NULL,
  `bid` int(50) NOT NULL,
  `commentin` text NOT NULL,
  `fname` varchar(200) NOT NULL,
  `mail` varchar(50) DEFAULT NULL,
  `adate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sdgchildren`
--

CREATE TABLE `sdgchildren` (
  `id` int(250) NOT NULL,
  `author` varchar(250) NOT NULL,
  `publisher` varchar(250) NOT NULL,
  `illustrator` text NOT NULL,
  `editor` text NOT NULL,
  `level` text NOT NULL,
  `isb10` varchar(250) NOT NULL,
  `isb13` varchar(250) NOT NULL,
  `isbn` varchar(250) NOT NULL,
  `language` varchar(250) NOT NULL,
  `title` varchar(250) NOT NULL,
  `url` text NOT NULL,
  `aff_link` varchar(100) NOT NULL,
  `describ` longtext NOT NULL,
  `details` longtext NOT NULL,
  `img` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  `sidetext` text DEFAULT NULL,
  `promotionalvideo` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sdgcomment`
--

CREATE TABLE `sdgcomment` (
  `id` int(11) NOT NULL,
  `bid` varchar(50) NOT NULL,
  `commentin` varchar(500) NOT NULL,
  `fname` varchar(200) NOT NULL,
  `mail` varchar(50) DEFAULT NULL,
  `adate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sdginterview`
--

CREATE TABLE `sdginterview` (
  `id` int(250) NOT NULL,
  `name` varchar(250) NOT NULL,
  `title` varchar(250) NOT NULL,
  `describ` longtext NOT NULL,
  `details` longtext NOT NULL,
  `url` text NOT NULL,
  `author` varchar(250) NOT NULL,
  `img` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  `paudio` varchar(300) NOT NULL,
  `pdetail` text NOT NULL,
  `sidetext` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sdgstudio`
--

CREATE TABLE `sdgstudio` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `videolink` varchar(100) NOT NULL,
  `describ` longtext NOT NULL,
  `edate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `shortstories`
--

CREATE TABLE `shortstories` (
  `id` int(250) NOT NULL,
  `name` varchar(250) NOT NULL,
  `title` varchar(250) NOT NULL,
  `describ` longtext NOT NULL,
  `details` longtext NOT NULL,
  `url` text NOT NULL,
  `img` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  `paudio` varchar(300) NOT NULL,
  `pdetail` text NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `storiesproject`
--

CREATE TABLE `storiesproject` (
  `id` int(250) NOT NULL,
  `author` varchar(250) NOT NULL,
  `age` varchar(250) NOT NULL,
  `country` text NOT NULL,
  `school` text NOT NULL,
  `level` text NOT NULL,
  `isb10` varchar(250) NOT NULL,
  `isb13` varchar(250) NOT NULL,
  `isbn` varchar(250) NOT NULL,
  `language` varchar(250) NOT NULL,
  `title` varchar(250) NOT NULL,
  `url` text NOT NULL,
  `aff_link` varchar(100) NOT NULL,
  `describ` longtext NOT NULL,
  `details` longtext NOT NULL,
  `img` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  `sidetext` text DEFAULT NULL,
  `promotionalvideo` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `storiesprojectcomment`
--

CREATE TABLE `storiesprojectcomment` (
  `id` int(11) NOT NULL,
  `bid` varchar(50) NOT NULL,
  `commentin` varchar(500) NOT NULL,
  `fname` varchar(200) NOT NULL,
  `mail` varchar(50) DEFAULT NULL,
  `adate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `wcomments`
--

CREATE TABLE `wcomments` (
  `id` int(11) NOT NULL,
  `bid` varchar(50) NOT NULL,
  `commentin` varchar(500) NOT NULL,
  `fname` varchar(200) NOT NULL,
  `mail` varchar(50) DEFAULT NULL,
  `adate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `wkcomments`
--

CREATE TABLE `wkcomments` (
  `id` int(11) NOT NULL,
  `bid` int(50) NOT NULL,
  `commentin` varchar(500) NOT NULL,
  `fname` varchar(200) NOT NULL,
  `mail` varchar(50) DEFAULT NULL,
  `adate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `workshops`
--

CREATE TABLE `workshops` (
  `id` int(250) NOT NULL,
  `name` varchar(250) NOT NULL,
  `title` varchar(250) NOT NULL,
  `publisher` varchar(250) DEFAULT NULL,
  `details` longtext DEFAULT NULL,
  `reviewed` varchar(250) DEFAULT 'Olatoun Williams',
  `author` varchar(250) NOT NULL,
  `url` text DEFAULT NULL,
  `img` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  `paudio` varchar(300) DEFAULT NULL,
  `pdetails` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `worldcomments`
--

CREATE TABLE `worldcomments` (
  `id` int(11) NOT NULL,
  `bid` varchar(50) NOT NULL,
  `commentin` varchar(500) NOT NULL,
  `fname` varchar(200) NOT NULL,
  `mail` varchar(50) DEFAULT NULL,
  `adate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `worldprojects`
--

CREATE TABLE `worldprojects` (
  `id` int(250) NOT NULL,
  `name` varchar(250) NOT NULL,
  `title` varchar(250) NOT NULL,
  `describ` longtext NOT NULL,
  `details` longtext NOT NULL,
  `url` text NOT NULL,
  `img` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  `paudio` varchar(300) NOT NULL,
  `pdetail` text NOT NULL,
  `sidetext` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adminuser`
--
ALTER TABLE `adminuser`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `africaannouncecomments`
--
ALTER TABLE `africaannouncecomments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `africaannouncement`
--
ALTER TABLE `africaannouncement`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `africachapterchildren`
--
ALTER TABLE `africachapterchildren`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `africachapterchildrencomment`
--
ALTER TABLE `africachapterchildrencomment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ambassador`
--
ALTER TABLE `ambassador`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `amcomments`
--
ALTER TABLE `amcomments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `announcement`
--
ALTER TABLE `announcement`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `announcementcomment`
--
ALTER TABLE `announcementcomment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `author`
--
ALTER TABLE `author`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id` (`id`);

--
-- Indexes for table `bcomments`
--
ALTER TABLE `bcomments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `book`
--
ALTER TABLE `book`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id` (`id`);

--
-- Indexes for table `bookfair`
--
ALTER TABLE `bookfair`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `bookfaircomment`
--
ALTER TABLE `bookfaircomment`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `borderlinks`
--
ALTER TABLE `borderlinks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bordersvideo`
--
ALTER TABLE `bordersvideo`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `CelebratingWomen`
--
ALTER TABLE `CelebratingWomen`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `christian`
--
ALTER TABLE `christian`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `crcomments`
--
ALTER TABLE `crcomments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `ecomments`
--
ALTER TABLE `ecomments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `Event`
--
ALTER TABLE `Event`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `features`
--
ALTER TABLE `features`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `globalinterview`
--
ALTER TABLE `globalinterview`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `globalreview`
--
ALTER TABLE `globalreview`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id` (`id`);

--
-- Indexes for table `icomments`
--
ALTER TABLE `icomments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `interview`
--
ALTER TABLE `interview`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `interview2`
--
ALTER TABLE `interview2`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `newsletter_signups`
--
ALTER TABLE `newsletter_signups`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pcomments`
--
ALTER TABLE `pcomments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `Publishing`
--
ALTER TABLE `Publishing`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `scomments`
--
ALTER TABLE `scomments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `sdgafricomments`
--
ALTER TABLE `sdgafricomments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `sdgarticle`
--
ALTER TABLE `sdgarticle`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `sdgarticlecomments`
--
ALTER TABLE `sdgarticlecomments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `sdgchildren`
--
ALTER TABLE `sdgchildren`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sdgcomment`
--
ALTER TABLE `sdgcomment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sdginterview`
--
ALTER TABLE `sdginterview`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sdgstudio`
--
ALTER TABLE `sdgstudio`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `shortstories`
--
ALTER TABLE `shortstories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id` (`id`),
  ADD KEY `name` (`name`),
  ADD KEY `title` (`title`),
  ADD KEY `id_2` (`id`),
  ADD KEY `name_2` (`name`),
  ADD KEY `title_2` (`title`),
  ADD KEY `paudio` (`paudio`),
  ADD KEY `date` (`date`);

--
-- Indexes for table `storiesproject`
--
ALTER TABLE `storiesproject`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `storiesprojectcomment`
--
ALTER TABLE `storiesprojectcomment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `workshops`
--
ALTER TABLE `workshops`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `worldcomments`
--
ALTER TABLE `worldcomments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `worldprojects`
--
ALTER TABLE `worldprojects`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adminuser`
--
ALTER TABLE `adminuser`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `africaannouncement`
--
ALTER TABLE `africaannouncement`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ambassador`
--
ALTER TABLE `ambassador`
  MODIFY `id` int(250) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `amcomments`
--
ALTER TABLE `amcomments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `author`
--
ALTER TABLE `author`
  MODIFY `id` int(250) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bcomments`
--
ALTER TABLE `bcomments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `book`
--
ALTER TABLE `book`
  MODIFY `id` int(250) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bookfair`
--
ALTER TABLE `bookfair`
  MODIFY `id` int(250) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bookfaircomment`
--
ALTER TABLE `bookfaircomment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `borderlinks`
--
ALTER TABLE `borderlinks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bordersvideo`
--
ALTER TABLE `bordersvideo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `christian`
--
ALTER TABLE `christian`
  MODIFY `id` int(250) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `crcomments`
--
ALTER TABLE `crcomments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ecomments`
--
ALTER TABLE `ecomments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Event`
--
ALTER TABLE `Event`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `features`
--
ALTER TABLE `features`
  MODIFY `id` int(250) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `globalinterview`
--
ALTER TABLE `globalinterview`
  MODIFY `id` int(250) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `globalreview`
--
ALTER TABLE `globalreview`
  MODIFY `id` int(250) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `icomments`
--
ALTER TABLE `icomments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `interview`
--
ALTER TABLE `interview`
  MODIFY `id` int(250) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `interview2`
--
ALTER TABLE `interview2`
  MODIFY `id` int(250) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `newsletter_signups`
--
ALTER TABLE `newsletter_signups`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pcomments`
--
ALTER TABLE `pcomments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Publishing`
--
ALTER TABLE `Publishing`
  MODIFY `ID` int(250) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `scomments`
--
ALTER TABLE `scomments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sdgafricomments`
--
ALTER TABLE `sdgafricomments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sdgarticle`
--
ALTER TABLE `sdgarticle`
  MODIFY `id` int(250) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sdgarticlecomments`
--
ALTER TABLE `sdgarticlecomments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sdginterview`
--
ALTER TABLE `sdginterview`
  MODIFY `id` int(250) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sdgstudio`
--
ALTER TABLE `sdgstudio`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `shortstories`
--
ALTER TABLE `shortstories`
  MODIFY `id` int(250) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `storiesproject`
--
ALTER TABLE `storiesproject`
  MODIFY `id` int(250) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `workshops`
--
ALTER TABLE `workshops`
  MODIFY `id` int(250) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `worldcomments`
--
ALTER TABLE `worldcomments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `worldprojects`
--
ALTER TABLE `worldprojects`
  MODIFY `id` int(250) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
