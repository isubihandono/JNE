/*
Navicat MySQL Data Transfer

Source Server         : developer
Source Server Version : 50719
Source Host           : 192.168.13.251:3306
Source Database       : dbstinven

Target Server Type    : MYSQL
Target Server Version : 50719
File Encoding         : 65001

Date: 2018-01-09 14:26:18
*/

SET FOREIGN_KEY_CHECKS=0;

-- ----------------------------
-- Table structure for `dbcontact`
-- ----------------------------
DROP TABLE IF EXISTS `dbcontact`;
CREATE TABLE `dbcontact` (
  `sContactID` char(7) NOT NULL COMMENT 'CT00001',
  `sVenID` char(7) DEFAULT NULL,
  `sName` varchar(35) NOT NULL,
  `sPosition` varchar(50) DEFAULT NULL,
  `sPhone` mediumtext,
  `sCreateBy` varchar(16) NOT NULL,
  `sUpdateBy` varchar(16) NOT NULL,
  `dModifiedOn` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`sContactID`),
  KEY `FK_dbcontact_dbvendor` (`sVenID`),
  CONSTRAINT `FK_dbcontact_dbvendor` FOREIGN KEY (`sVenID`) REFERENCES `dbvendor` (`sVenID`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of dbcontact
-- ----------------------------

-- ----------------------------
-- Table structure for `dbgroups`
-- ----------------------------
DROP TABLE IF EXISTS `dbgroups`;
CREATE TABLE `dbgroups` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(20) NOT NULL,
  `description` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of dbgroups
-- ----------------------------
INSERT INTO `dbgroups` VALUES ('1', 'ADMIN', 'Administrator');
INSERT INTO `dbgroups` VALUES ('2', 'SYSADMIN', 'System Administrator');
INSERT INTO `dbgroups` VALUES ('3', 'MGT', 'Management');
INSERT INTO `dbgroups` VALUES ('4', 'OPR', 'Operational');

-- ----------------------------
-- Table structure for `dblogin_attempts`
-- ----------------------------
DROP TABLE IF EXISTS `dblogin_attempts`;
CREATE TABLE `dblogin_attempts` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `ip_address` varchar(15) NOT NULL,
  `login` varchar(100) NOT NULL,
  `time` int(11) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of dblogin_attempts
-- ----------------------------
INSERT INTO `dblogin_attempts` VALUES ('15', '192.168.13.254', 'A FERI', '1515396156');
INSERT INTO `dblogin_attempts` VALUES ('16', '192.168.13.254', 'A FERI', '1515396379');
INSERT INTO `dblogin_attempts` VALUES ('17', '192.168.13.254', 'A FERI', '1515407185');
INSERT INTO `dblogin_attempts` VALUES ('18', '192.168.13.254', 'A FERI', '1515407490');
INSERT INTO `dblogin_attempts` VALUES ('19', '192.168.13.254', 'RESA F', '1515460271');
INSERT INTO `dblogin_attempts` VALUES ('25', '192.168.13.86', 'TEST', '1515472817');
INSERT INTO `dblogin_attempts` VALUES ('26', '192.168.13.86', 'TEST', '1515472825');
INSERT INTO `dblogin_attempts` VALUES ('31', '::1', 'admin', '1515480322');

-- ----------------------------
-- Table structure for `dbprinvd`
-- ----------------------------
DROP TABLE IF EXISTS `dbprinvd`;
CREATE TABLE `dbprinvd` (
  `iPRInvIdD` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `iPRInvIdH` bigint(20) unsigned NOT NULL,
  `sInvItem` varchar(100) NOT NULL,
  `iPcs` smallint(5) unsigned NOT NULL,
  `caPrice` decimal(10,2) unsigned NOT NULL,
  PRIMARY KEY (`iPRInvIdD`),
  KEY `FK_dbprinvd_dbprinvh` (`iPRInvIdH`),
  CONSTRAINT `FK_dbprinvd_dbprinvh` FOREIGN KEY (`iPRInvIdH`) REFERENCES `dbprinvh` (`iPRInvIdH`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of dbprinvd
-- ----------------------------

-- ----------------------------
-- Table structure for `dbprinvh`
-- ----------------------------
DROP TABLE IF EXISTS `dbprinvh`;
CREATE TABLE `dbprinvh` (
  `iPRInvIdH` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `sPRInvH` char(22) NOT NULL COMMENT 'PR-JALA/INVDP/YYMM0001',
  `dReqDate` date NOT NULL,
  `iDept` tinyint(3) unsigned NOT NULL,
  `iPrSend` tinyint(1) unsigned NOT NULL COMMENT 'Send To GA or IT',
  `iPrStat` tinyint(1) unsigned NOT NULL DEFAULT '1' COMMENT 'Create, Print, Approved, Rejected',
  `iPrPriority` tinyint(1) unsigned NOT NULL DEFAULT '2',
  `sNotice` mediumtext NOT NULL,
  PRIMARY KEY (`iPRInvIdH`),
  UNIQUE KEY `sPRInvH` (`sPRInvH`),
  KEY `FK_dbprinvh_dbtodept` (`iDept`),
  KEY `FK_dbprinvh_dbtoprsend` (`iPrSend`),
  KEY `FK_dbprinvh_dbtoprstat` (`iPrStat`),
  KEY `FK_dbprinvh_dbtoprpriority` (`iPrPriority`),
  CONSTRAINT `FK_dbprinvh_dbtodept` FOREIGN KEY (`iDept`) REFERENCES `dbtodept` (`iDept`) ON UPDATE CASCADE,
  CONSTRAINT `FK_dbprinvh_dbtoprpriority` FOREIGN KEY (`iPrPriority`) REFERENCES `dbtoprpriority` (`iPrPriority`) ON UPDATE CASCADE,
  CONSTRAINT `FK_dbprinvh_dbtoprsend` FOREIGN KEY (`iPrSend`) REFERENCES `dbtoprsend` (`iPrSend`) ON UPDATE CASCADE,
  CONSTRAINT `FK_dbprinvh_dbtoprstat` FOREIGN KEY (`iPrStat`) REFERENCES `dbtoprstat` (`iPrStat`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of dbprinvh
-- ----------------------------

-- ----------------------------
-- Table structure for `dbtodept`
-- ----------------------------
DROP TABLE IF EXISTS `dbtodept`;
CREATE TABLE `dbtodept` (
  `iDept` tinyint(3) unsigned NOT NULL AUTO_INCREMENT,
  `sDept` varchar(45) NOT NULL,
  PRIMARY KEY (`iDept`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of dbtodept
-- ----------------------------
INSERT INTO `dbtodept` VALUES ('1', 'CUSTOMER SERVICE');
INSERT INTO `dbtodept` VALUES ('2', 'FINANCE & ACCOUNTING');
INSERT INTO `dbtodept` VALUES ('3', 'GENERAL AFFAIR');
INSERT INTO `dbtodept` VALUES ('4', 'HUMAN CAPITAL');
INSERT INTO `dbtodept` VALUES ('5', 'INBOUND');
INSERT INTO `dbtodept` VALUES ('6', 'INFORMATION OF TECHNOLOGY');
INSERT INTO `dbtodept` VALUES ('7', 'KEROHANIAN');
INSERT INTO `dbtodept` VALUES ('8', 'LEGAL');
INSERT INTO `dbtodept` VALUES ('9', 'OUTBOUND');
INSERT INTO `dbtodept` VALUES ('10', 'PEOPLE DEVELOPMENT');
INSERT INTO `dbtodept` VALUES ('11', 'SALES COORPORATE');
INSERT INTO `dbtodept` VALUES ('12', 'SALES RETAIL');

-- ----------------------------
-- Table structure for `dbtoloc`
-- ----------------------------
DROP TABLE IF EXISTS `dbtoloc`;
CREATE TABLE `dbtoloc` (
  `iLoc` tinyint(3) unsigned NOT NULL AUTO_INCREMENT,
  `sLoc` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`iLoc`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of dbtoloc
-- ----------------------------
INSERT INTO `dbtoloc` VALUES ('1', 'STI BANMAS');
INSERT INTO `dbtoloc` VALUES ('2', 'SINAR HATI');
INSERT INTO `dbtoloc` VALUES ('3', 'LEGUTI');
INSERT INTO `dbtoloc` VALUES ('4', 'AKASIA');
INSERT INTO `dbtoloc` VALUES ('5', 'TIGARAKSA');
INSERT INTO `dbtoloc` VALUES ('6', 'CIPONDOH');

-- ----------------------------
-- Table structure for `dbtoprpriority`
-- ----------------------------
DROP TABLE IF EXISTS `dbtoprpriority`;
CREATE TABLE `dbtoprpriority` (
  `iPrPriority` tinyint(3) unsigned NOT NULL AUTO_INCREMENT,
  `sPrPriority` varchar(10) NOT NULL,
  PRIMARY KEY (`iPrPriority`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of dbtoprpriority
-- ----------------------------
INSERT INTO `dbtoprpriority` VALUES ('1', 'URGENT');
INSERT INTO `dbtoprpriority` VALUES ('2', 'NORMAL');
INSERT INTO `dbtoprpriority` VALUES ('3', 'OPTIONAL');

-- ----------------------------
-- Table structure for `dbtoprsend`
-- ----------------------------
DROP TABLE IF EXISTS `dbtoprsend`;
CREATE TABLE `dbtoprsend` (
  `iPrSend` tinyint(3) unsigned NOT NULL AUTO_INCREMENT,
  `sPrSend` varchar(5) NOT NULL,
  PRIMARY KEY (`iPrSend`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of dbtoprsend
-- ----------------------------
INSERT INTO `dbtoprsend` VALUES ('1', 'GA');
INSERT INTO `dbtoprsend` VALUES ('2', 'IT');

-- ----------------------------
-- Table structure for `dbtoprstat`
-- ----------------------------
DROP TABLE IF EXISTS `dbtoprstat`;
CREATE TABLE `dbtoprstat` (
  `iPrStat` tinyint(3) unsigned NOT NULL AUTO_INCREMENT,
  `sPrStat` varchar(15) NOT NULL,
  PRIMARY KEY (`iPrStat`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of dbtoprstat
-- ----------------------------
INSERT INTO `dbtoprstat` VALUES ('1', 'CREATED');
INSERT INTO `dbtoprstat` VALUES ('2', 'PRINT');
INSERT INTO `dbtoprstat` VALUES ('3', 'APPROVED');
INSERT INTO `dbtoprstat` VALUES ('4', 'REJECTED');

-- ----------------------------
-- Table structure for `dbusers`
-- ----------------------------
DROP TABLE IF EXISTS `dbusers`;
CREATE TABLE `dbusers` (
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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of dbusers
-- ----------------------------
INSERT INTO `dbusers` VALUES ('1', 'administrator', '127.0.0.1', '$2y$08$QNItwuYg4AS15X7xz4LRLOyy5MCHtnHaJJBb/vDF5FbuSQ0jWCqnu', '', 'admin@admin.com', '', null, null, null, '1268889823', '1515480794', '1', 'Administrator', '', 'JALA NIAGA ELOK', '0', '9');

-- ----------------------------
-- Table structure for `dbusers_groups`
-- ----------------------------
DROP TABLE IF EXISTS `dbusers_groups`;
CREATE TABLE `dbusers_groups` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `group_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uc_users_groups` (`user_id`,`group_id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of dbusers_groups
-- ----------------------------
INSERT INTO `dbusers_groups` VALUES ('6', '1', '1');
INSERT INTO `dbusers_groups` VALUES ('14', '4', '3');

-- ----------------------------
-- Table structure for `dbvendor`
-- ----------------------------
DROP TABLE IF EXISTS `dbvendor`;
CREATE TABLE `dbvendor` (
  `sVenID` char(7) NOT NULL COMMENT 'VN00001',
  `sCompany` varchar(50) NOT NULL,
  `sAddr` mediumtext,
  `sPhone` varchar(20) DEFAULT NULL,
  `sCreateBy` varchar(16) NOT NULL,
  `sUpdateBy` varchar(16) NOT NULL,
  `dModifiedOn` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`sVenID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of dbvendor
-- ----------------------------
