-- --------------------------------------------------------
-- Host:                         localhost
-- Server version:               10.1.16-MariaDB - mariadb.org binary distribution
-- Server OS:                    Win32
-- HeidiSQL Version:             9.4.0.5125
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;


-- Dumping database structure for dbcuctrl
CREATE DATABASE IF NOT EXISTS `dbcuctrl` /*!40100 DEFAULT CHARACTER SET utf8 */;
USE `dbcuctrl`;

-- Dumping structure for table dbcuctrl.dbgroups
CREATE TABLE IF NOT EXISTS `dbgroups` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(20) NOT NULL,
  `description` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8;

-- Dumping data for table dbcuctrl.dbgroups: ~3 rows (approximately)
/*!40000 ALTER TABLE `dbgroups` DISABLE KEYS */;
INSERT INTO `dbgroups` (`id`, `name`, `description`) VALUES
	(1, 'ADMIN', 'Administrator'),
	(2, 'CS', 'Customer Service'),
	(3, 'OPR', 'Operational');
/*!40000 ALTER TABLE `dbgroups` ENABLE KEYS */;

-- Dumping structure for table dbcuctrl.dbinfosource
CREATE TABLE IF NOT EXISTS `dbinfosource` (
  `iSource` tinyint(3) unsigned NOT NULL AUTO_INCREMENT,
  `sSource` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`iSource`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8;

-- Dumping data for table dbcuctrl.dbinfosource: ~4 rows (approximately)
/*!40000 ALTER TABLE `dbinfosource` DISABLE KEYS */;
INSERT INTO `dbinfosource` (`iSource`, `sSource`) VALUES
	(1, 'Email'),
	(2, 'Phone'),
	(3, 'SMS'),
	(4, 'Whatsapp'),
	(5, 'Social Media');
/*!40000 ALTER TABLE `dbinfosource` ENABLE KEYS */;

-- Dumping structure for table dbcuctrl.dblogin_attempts
CREATE TABLE IF NOT EXISTS `dblogin_attempts` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `ip_address` varchar(15) NOT NULL,
  `login` varchar(100) NOT NULL,
  `time` int(11) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Dumping data for table dbcuctrl.dblogin_attempts: ~0 rows (approximately)
/*!40000 ALTER TABLE `dblogin_attempts` DISABLE KEYS */;
/*!40000 ALTER TABLE `dblogin_attempts` ENABLE KEYS */;

-- Dumping structure for table dbcuctrl.dbmstcourier
CREATE TABLE IF NOT EXISTS `dbmstcourier` (
  `pID` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `sCr_ID` varchar(10) NOT NULL,
  `sCr_Name` varchar(50) NOT NULL,
  `iAct` tinyint(3) unsigned NOT NULL DEFAULT '1',
  PRIMARY KEY (`pID`),
  UNIQUE KEY `sCr_ID` (`sCr_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;

-- Dumping data for table dbcuctrl.dbmstcourier: ~2 rows (approximately)
/*!40000 ALTER TABLE `dbmstcourier` DISABLE KEYS */;
INSERT INTO `dbmstcourier` (`pID`, `sCr_ID`, `sCr_Name`, `iAct`) VALUES
	(1, 'TGR100', 'SUPARMAN', 1),
	(2, 'TGR101', 'BUDI', 1);
/*!40000 ALTER TABLE `dbmstcourier` ENABLE KEYS */;

-- Dumping structure for table dbcuctrl.dbstatresp
CREATE TABLE IF NOT EXISTS `dbstatresp` (
  `iStatResp` tinyint(3) unsigned NOT NULL AUTO_INCREMENT,
  `sStatResp` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`iStatResp`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8;

-- Dumping data for table dbcuctrl.dbstatresp: ~6 rows (approximately)
/*!40000 ALTER TABLE `dbstatresp` DISABLE KEYS */;
INSERT INTO `dbstatresp` (`iStatResp`, `sStatResp`) VALUES
	(1, 'Manipulations'),
	(2, 'Entrust'),
	(3, 'Wrong Delivery'),
	(4, 'Shipper Fault'),
	(5, 'Partial Lost'),
	(6, 'Totally Lost'),
	(7, 'Damage');
/*!40000 ALTER TABLE `dbstatresp` ENABLE KEYS */;

-- Dumping structure for table dbcuctrl.dbtoloc
CREATE TABLE IF NOT EXISTS `dbtoloc` (
  `iLoc` tinyint(3) unsigned NOT NULL AUTO_INCREMENT,
  `sLoc` varchar(20) NOT NULL,
  PRIMARY KEY (`iLoc`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8;

-- Dumping data for table dbcuctrl.dbtoloc: ~6 rows (approximately)
/*!40000 ALTER TABLE `dbtoloc` DISABLE KEYS */;
INSERT INTO `dbtoloc` (`iLoc`, `sLoc`) VALUES
	(1, 'STI BANMAS'),
	(2, 'SINAR HATI'),
	(3, 'LEGUTI'),
	(4, 'AKASIA'),
	(5, 'TIGARAKSA'),
	(6, 'CILEDUG'),
	(7, 'CIMONE');
/*!40000 ALTER TABLE `dbtoloc` ENABLE KEYS */;

-- Dumping structure for table dbcuctrl.dbtorec
CREATE TABLE IF NOT EXISTS `dbtorec` (
  `iRec` tinyint(3) unsigned NOT NULL AUTO_INCREMENT,
  `sRec` varchar(45) NOT NULL DEFAULT '0',
  PRIMARY KEY (`iRec`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8;

-- Dumping data for table dbcuctrl.dbtorec: ~29 rows (approximately)
/*!40000 ALTER TABLE `dbtorec` DISABLE KEYS */;
INSERT INTO `dbtorec` (`iRec`, `sRec`) VALUES
	(1, 'BA (BAD ADDRESS)'),
	(2, 'D01 (DIRI SENDIRI)'),
	(3, 'D02 (SEKRETARIS/RESEPSIONIS)'),
	(4, 'D03 (REKAN KERJA/PEGAWAI)'),
	(5, 'D04 (SATPAM/SECURITY)'),
	(6, 'D05 (MAILROOM)'),
	(7, 'D06 (ORANG SERUMAH)'),
	(8, 'D07 (PEMBANTU)'),
	(9, 'D08 (PEMILIK KOS/ASRAMA)'),
	(10, 'D09 (SUAMI/ISTRI)'),
	(11, 'D10 (YANG DIBERI KUASA)'),
	(12, 'DL (DELIVERY)'),
	(13, 'MV (MOVE)'),
	(14, 'RD (RE-DELIVERY)'),
	(15, 'CU (CONSIGNEE UNKNOWN)'),
	(16, 'CW (CLOSE FOR WEEKEND)'),
	(17, 'CL (CLOSED)'),
	(18, 'NTH (NOT ON TOWN OR HOME)'),
	(19, 'TS (TAKE SELF)'),
	(20, 'U1 (ALAMAT TIDAK JELAS)'),
	(21, 'U2 (PENERIMA TIDAK DIKENAL)'),
	(22, 'U3 (PINDAH ALAMAT)'),
	(23, 'U4 (MENINGGAL)'),
	(24, 'U5 (RUMAH KOSONG)'),
	(25, 'CLL (ON CALL)'),
	(26, 'U6 (DITOLAK)'),
	(27, 'U7 ()'),
	(28, 'U8 (RUMAH INI TIDAK DIHUNI)'),
	(29, 'A11 (LAIN-LAIN)'),
	(30, 'A00 (PAKET DIANTAR ULANG)');
/*!40000 ALTER TABLE `dbtorec` ENABLE KEYS */;

-- Dumping structure for table dbcuctrl.dbtosrv
CREATE TABLE IF NOT EXISTS `dbtosrv` (
  `iSrv` tinyint(3) unsigned NOT NULL AUTO_INCREMENT,
  `sSrv` varchar(10) NOT NULL,
  PRIMARY KEY (`iSrv`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8;

-- Dumping data for table dbcuctrl.dbtosrv: ~4 rows (approximately)
/*!40000 ALTER TABLE `dbtosrv` DISABLE KEYS */;
INSERT INTO `dbtosrv` (`iSrv`, `sSrv`) VALUES
	(1, 'SS'),
	(2, 'YES'),
	(3, 'REG'),
	(4, 'CTC');
/*!40000 ALTER TABLE `dbtosrv` ENABLE KEYS */;

-- Dumping structure for table dbcuctrl.dbtotrigger
CREATE TABLE IF NOT EXISTS `dbtotrigger` (
  `iTrigger` tinyint(3) unsigned NOT NULL AUTO_INCREMENT,
  `sTrigger` varchar(20) NOT NULL,
  PRIMARY KEY (`iTrigger`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8;

-- Dumping data for table dbcuctrl.dbtotrigger: ~2 rows (approximately)
/*!40000 ALTER TABLE `dbtotrigger` DISABLE KEYS */;
INSERT INTO `dbtotrigger` (`iTrigger`, `sTrigger`) VALUES
	(1, 'CUSTOMERS'),
	(2, 'AGENS'),
	(3, 'BRANCHS');
/*!40000 ALTER TABLE `dbtotrigger` ENABLE KEYS */;

-- Dumping structure for table dbcuctrl.dbtraceaction
CREATE TABLE IF NOT EXISTS `dbtraceaction` (
  `iActionID` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `sConnote` varchar(30) NOT NULL,
  `sAction` mediumtext NOT NULL,
  `dAction` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `sUser` varchar(16) NOT NULL,
  `iGroup` int(10) unsigned NOT NULL,
  `iHub` tinyint(3) unsigned NOT NULL,
  PRIMARY KEY (`iActionID`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8;

-- Dumping data for table dbcuctrl.dbtraceaction: ~8 rows (approximately)
/*!40000 ALTER TABLE `dbtraceaction` DISABLE KEYS */;
INSERT INTO `dbtraceaction` (`iActionID`, `sConnote`, `sAction`, `dAction`, `sUser`, `iGroup`, `iHub`) VALUES
	(1, '993884984', 'MOHON SEGERA DI ANTAR', '2017-10-10 01:02:50', 'administrator', 1, 7),
	(2, '993884984', 'dsfsdfafqa', '2017-10-10 02:22:22', 'administrator', 1, 7),
	(3, '993884984', 'SEKALI LAGI !!! MOHON SEGERA DIANTAR.. BUKTI SUDAH JELAS', '2017-10-10 03:19:00', 'administrator', 1, 7),
	(4, '993884984', 'test', '2017-10-10 03:20:13', 'administrator', 1, 7),
	(5, '993884984', 'TEST 2', '2017-10-10 03:22:45', 'administrator', 1, 7),
	(6, '993884984', 'INI TERUS JADI PANTAUAN', '2017-10-10 03:27:09', 'administrator', 1, 7),
	(7, '993884984', 'iNI SEMUA BUKTINYA', '2017-10-10 03:30:40', 'administrator', 1, 7),
	(8, '993884984', 'dfwadfawsdfasdfawdfwdf', '2017-10-10 03:48:15', 'administrator', 1, 7);
/*!40000 ALTER TABLE `dbtraceaction` ENABLE KEYS */;

-- Dumping structure for table dbcuctrl.dbtraceactionf
CREATE TABLE IF NOT EXISTS `dbtraceactionf` (
  `pID_Files` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `iActionID` bigint(20) unsigned NOT NULL DEFAULT '0',
  `sFileName` varchar(255) NOT NULL,
  `sToken` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`pID_Files`),
  KEY `FK_dbtraceactionf_dbtraceaction` (`iActionID`),
  CONSTRAINT `FK_dbtraceactionf_dbtraceaction` FOREIGN KEY (`iActionID`) REFERENCES `dbtraceaction` (`iActionID`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8;

-- Dumping data for table dbcuctrl.dbtraceactionf: ~11 rows (approximately)
/*!40000 ALTER TABLE `dbtraceactionf` DISABLE KEYS */;
INSERT INTO `dbtraceactionf` (`pID_Files`, `iActionID`, `sFileName`, `sToken`) VALUES
	(1, 1, 'e1317e79e203726a28cd985835c67525.jpg', NULL),
	(2, 1, '6b608ae336b4615d04f17d6f1de31128.jpg', NULL),
	(3, 4, '85afef54abc9736fedb8f09de1488ce1.jpg', NULL),
	(4, 5, '0c2aa5d932b95f5a3b7227d44f551c69.jpg', NULL),
	(5, 6, '5c123715f09c6b2bb48d8733581649bf.png', NULL),
	(6, 7, '8341c1ac9b15f93fa24d9ae16e653734.jpg', NULL),
	(7, 7, '1a0995344f01c0240d4961a6126b0350.jpg', NULL),
	(8, 7, 'cec53153b703f0c0bd7cb9a9d9d5b46a.jpg', NULL),
	(9, 7, '5002c1dd874d9703c01dfddc37025cf4.jpg', NULL),
	(10, 7, '302a91a818a99f600e764a815168c225.jpg', NULL),
	(11, 7, '67f4ee7743ad92bf6b5e57120be63715.png', NULL);
/*!40000 ALTER TABLE `dbtraceactionf` ENABLE KEYS */;

-- Dumping structure for table dbcuctrl.dbtracequeue
CREATE TABLE IF NOT EXISTS `dbtracequeue` (
  `pID` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `sConnote` varchar(30) NOT NULL,
  `dDate` date NOT NULL,
  `iSource` tinyint(3) unsigned NOT NULL,
  `sName` varchar(45) NOT NULL,
  `sNotice` varchar(100) DEFAULT NULL,
  `sAddress` text,
  `iTrigger` tinyint(3) unsigned NOT NULL,
  `dInbound` date NOT NULL,
  `iRec` tinyint(3) unsigned NOT NULL,
  `sRecName` varchar(45) NOT NULL,
  `sOrigin` varchar(8) NOT NULL,
  `iSrv` tinyint(3) unsigned NOT NULL,
  `iWg` smallint(5) unsigned NOT NULL,
  `iPcs` smallint(5) unsigned NOT NULL,
  `sContents` varchar(100) DEFAULT NULL,
  `sCourier` varchar(100) NOT NULL,
  `iHub` tinyint(3) unsigned NOT NULL,
  `iCase` tinyint(3) unsigned NOT NULL,
  `sCreated` varchar(16) NOT NULL,
  `sLastUpdate` varchar(16) NOT NULL,
  `iGroup` int(10) unsigned NOT NULL,
  `dUpdateAt` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `iTrStat` tinyint(3) unsigned NOT NULL DEFAULT '1',
  `iStatResp` tinyint(3) unsigned NOT NULL DEFAULT '0',
  `sRespNotice` mediumtext,
  PRIMARY KEY (`pID`),
  KEY `FK_dbtracequeue_dbinfosource` (`iSource`),
  KEY `FK_dbtracequeue_dbtotrigger` (`iTrigger`),
  KEY `FK_dbtracequeue_dbtorec` (`iRec`),
  KEY `FK_dbtracequeue_dbtosrv` (`iSrv`),
  KEY `FK_dbtracequeue_dbtoloc` (`iHub`),
  KEY `FK_dbtracequeue_dbtracestat` (`iTrStat`),
  FULLTEXT KEY `sCreated` (`sCreated`),
  CONSTRAINT `FK_dbtracequeue_dbinfosource` FOREIGN KEY (`iSource`) REFERENCES `dbinfosource` (`iSource`),
  CONSTRAINT `FK_dbtracequeue_dbtoloc` FOREIGN KEY (`iHub`) REFERENCES `dbtoloc` (`iLoc`) ON UPDATE CASCADE,
  CONSTRAINT `FK_dbtracequeue_dbtorec` FOREIGN KEY (`iRec`) REFERENCES `dbtorec` (`iRec`) ON UPDATE CASCADE,
  CONSTRAINT `FK_dbtracequeue_dbtosrv` FOREIGN KEY (`iSrv`) REFERENCES `dbtosrv` (`iSrv`) ON UPDATE CASCADE,
  CONSTRAINT `FK_dbtracequeue_dbtotrigger` FOREIGN KEY (`iTrigger`) REFERENCES `dbtotrigger` (`iTrigger`),
  CONSTRAINT `FK_dbtracequeue_dbtracestat` FOREIGN KEY (`iTrStat`) REFERENCES `dbtracestat` (`iTrStat`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;

-- Dumping data for table dbcuctrl.dbtracequeue: ~1 rows (approximately)
/*!40000 ALTER TABLE `dbtracequeue` DISABLE KEYS */;
INSERT INTO `dbtracequeue` (`pID`, `sConnote`, `dDate`, `iSource`, `sName`, `sNotice`, `sAddress`, `iTrigger`, `dInbound`, `iRec`, `sRecName`, `sOrigin`, `iSrv`, `iWg`, `iPcs`, `sContents`, `sCourier`, `iHub`, `iCase`, `sCreated`, `sLastUpdate`, `iGroup`, `dUpdateAt`, `iTrStat`, `iStatResp`, `sRespNotice`) VALUES
	(1, '993884984', '2017-10-10', 3, 'EKO', NULL, 'JL SEMAR NO 3', 1, '2017-09-07', 2, 'EKO', 'SUB1000', 2, 5, 1, 'BUKU', 'TGR101', 3, 1, 'administrator', 'administrator', 1, '0000-00-00 00:00:00', 0, 2, 'pojadsofsdpfjPDIfj');
/*!40000 ALTER TABLE `dbtracequeue` ENABLE KEYS */;

-- Dumping structure for table dbcuctrl.dbtracestat
CREATE TABLE IF NOT EXISTS `dbtracestat` (
  `iTrStat` tinyint(3) unsigned NOT NULL,
  `sTrStat` varchar(10) NOT NULL,
  PRIMARY KEY (`iTrStat`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Dumping data for table dbcuctrl.dbtracestat: ~2 rows (approximately)
/*!40000 ALTER TABLE `dbtracestat` DISABLE KEYS */;
INSERT INTO `dbtracestat` (`iTrStat`, `sTrStat`) VALUES
	(0, 'CLOSED'),
	(1, 'ON PROSES');
/*!40000 ALTER TABLE `dbtracestat` ENABLE KEYS */;

-- Dumping structure for table dbcuctrl.dbusers
CREATE TABLE IF NOT EXISTS `dbusers` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(16) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `password` varchar(255) NOT NULL,
  `salt` varchar(255) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `activation_code` varchar(40) DEFAULT NULL,
  `forgotten_password_code` varchar(40) DEFAULT NULL,
  `forgotten_password_time` int(11) DEFAULT NULL,
  `remember_code` varchar(40) DEFAULT NULL,
  `created_on` int(11) NOT NULL,
  `last_login` int(11) DEFAULT NULL,
  `active` int(11) DEFAULT NULL,
  `first_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) DEFAULT NULL,
  `company` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `iLoc` tinyint(3) unsigned DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8;

-- Dumping data for table dbcuctrl.dbusers: ~4 rows (approximately)
/*!40000 ALTER TABLE `dbusers` DISABLE KEYS */;
INSERT INTO `dbusers` (`id`, `username`, `ip_address`, `password`, `salt`, `email`, `activation_code`, `forgotten_password_code`, `forgotten_password_time`, `remember_code`, `created_on`, `last_login`, `active`, `first_name`, `last_name`, `company`, `phone`, `iLoc`) VALUES
	(1, 'administrator', '127.0.0.1', '$2a$07$SeBknntpZror9uyftVopmu61qg0ms8Qv1yV6FG.kQOSM.9QhmTo36', '', 'admin@admin.com', '', NULL, NULL, NULL, 1268889823, 1507582460, 1, 'Admin', 'istrator', 'ADMIN', '0', 7),
	(2, 'cs1', '127.0.0.1', '$2a$07$SeBknntpZror9uyftVopmu61qg0ms8Qv1yV6FG.kQOSM.9QhmTo36', '', 'admin@admin.com', '', NULL, NULL, NULL, 1268889823, 1505762357, 1, 'Customer', 'Service1', 'CS1', '0', 7),
	(3, 'SUNARDI', '::1', '$2y$08$3xsLyk/Hi/UE18R6qwtpz.N7XUT4FjlZkONNd80OssuR9rd4jvNNW', NULL, 'SUNARDI@jneshipctrl.com', NULL, NULL, NULL, NULL, 1506191344, 1506271933, 1, 'SUNARDI', NULL, NULL, NULL, 3),
	(4, 'rahmat', '::1', '$2y$08$Risc9ZQyQm2azKx1hdJHCO5rAT7vKJGp.3jaqsQzGCSRdo0eIq7eS', NULL, 'rahmat@jneshipctrl.com', NULL, NULL, NULL, NULL, 1506271728, 1506273623, 1, 'rahmat subekti', NULL, NULL, NULL, 3);
/*!40000 ALTER TABLE `dbusers` ENABLE KEYS */;

-- Dumping structure for table dbcuctrl.dbusers_groups
CREATE TABLE IF NOT EXISTS `dbusers_groups` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `group_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uc_users_groups` (`user_id`,`group_id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8;

-- Dumping data for table dbcuctrl.dbusers_groups: ~4 rows (approximately)
/*!40000 ALTER TABLE `dbusers_groups` DISABLE KEYS */;
INSERT INTO `dbusers_groups` (`id`, `user_id`, `group_id`) VALUES
	(1, 1, 1),
	(2, 2, 2),
	(8, 3, 2),
	(10, 4, 3);
/*!40000 ALTER TABLE `dbusers_groups` ENABLE KEYS */;

-- Dumping structure for function dbcuctrl.get_statcount
DELIMITER //
CREATE DEFINER=`root`@`localhost` FUNCTION `get_statcount`(
	`pdDate1` DATE,
	`pdDate2` DATE,
	`piStatResp` INT,
	`pHub` TINYINT


) RETURNS int(11)
    COMMENT 'Get Status Count'
BEGIN
DECLARE res int;

select count(sConnote) into res  from dbtracequeue
WHERE 
(ddate between pdDate1 AND pdDate2) AND
(iStatResp = piStatResp) AND (iHUB = pHub)
GROUP BY iHub, iStatResp;

return res;
END//
DELIMITER ;

/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IF(@OLD_FOREIGN_KEY_CHECKS IS NULL, 1, @OLD_FOREIGN_KEY_CHECKS) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
