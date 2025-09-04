-- phpMyAdmin SQL Dump
-- version 2.11.1.1
-- http://www.phpmyadmin.net
--
-- Servidor: localhost
-- Tiempo de generación: 18-07-2008 a las 15:44:35
-- Versión del servidor: 4.0.27
-- Versión de PHP: 4.4.8


--
-- Base de datos: `montemar`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `actividad`
--

CREATE TABLE `actividad` (
  `id` int(11) NOT NULL auto_increment,
  `hora` time NOT NULL default '00:00:00',
  `fecha` date NOT NULL default '0000-00-00',
  `resumen` varchar(50) NOT NULL default '',
  `texto` text,
  UNIQUE KEY `id` (`id`),
  KEY `fecha` (`hora`)
) TYPE=MyISAM AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alumnos`
--

CREATE TABLE `alumnos` (
  `iden_al` int(8) NOT NULL default '0',
  `apell_al` varchar(25) NOT NULL default '',
  `apmat_al` varchar(25) NOT NULL default '',
  `rut_al` varchar(10) NOT NULL default '0',
  `extran_al` char(1) NOT NULL default '',
  `nomb_al` varchar(25) NOT NULL default '',
  `sexo_al` char(1) NOT NULL default '',
  `matr_al` int(8) NOT NULL default '0',
  `origen_al` varchar(30) NOT NULL default '',
  `fecnac_al` date NOT NULL default '0000-00-00',
  `codcur_al` varchar(8) default '',
  `dire_al` varchar(50) default '',
  `com_al` varchar(5) default '',
  `fono_al` varchar(12) default '',
  `sector_al` varchar(15) default '',
  `diraca_al` varchar(35) default '',
  `comaca_al` varchar(5) default '',
  `fonaca_al` varchar(12) default '',
  `secaca_al` varchar(15) default '',
  `rutpad_al` varchar(10) default '0',
  `nompad_al` varchar(35) default '',
  `ocupad_al` varchar(30) default '',
  `prepad_al` varchar(15) default '',
  `escpad_al` varchar(35) default '',
  `rutmad_al` varchar(10) default '0',
  `nommad_al` varchar(35) default '',
  `ocumad_al` varchar(30) default '',
  `premad_al` varchar(15) default '',
  `escmad_al` varchar(35) default '',
  `rutapo_al` varchar(10) default '0',
  `nomapo_al` varchar(35) default '',
  `ocuapo_al` varchar(30) default '',
  `parapo_al` varchar(35) default '',
  `mailapo_al` varchar(40) default '',
  `rutdep_al` varchar(10) default '0',
  `nomdep_al` varchar(35) default '',
  `ocudep_al` varchar(30) NOT NULL default '',
  `pardep_al` varchar(35) NOT NULL default '',
  `maildep_al` varchar(35) NOT NULL default '',
  `ingdep_al` int(10) default '0',
  `cas2_al` char(1) default '',
  `beca1_al` varchar(30) default '',
  `beca2_al` varchar(30) default '',
  `origindi_al` char(1) NOT NULL default '',
  `becajuna_al` char(1) NOT NULL default '',
  `chisoli_al` char(1) NOT NULL default '',
  `alurepite_al` char(1) NOT NULL default '',
  `aluemba_al` char(1) NOT NULL default '',
  `fecing_al` date NOT NULL default '0000-00-00',
  `fecret_al` date NOT NULL default '0000-00-00',
  `nrolis_al` int(2) NOT NULL default '0',
  `pbeca_al` int(3) NOT NULL default '0',
  `nick_al` varchar(8) NOT NULL default '',
  `contra_al` varchar(8) NOT NULL default '',
  `inasis_al` int(3) NOT NULL default '0',
  `atraso_al` int(3) NOT NULL default '0',
  `mailalu` varchar(50) NOT NULL default '',
  `prom1_al` float(3,1) NOT NULL default '0.0',
  `prom2` float(3,1) NOT NULL default '0.0',
  `cermed_al` int(1) NOT NULL default '0',
  `reli_al` varchar(40) NOT NULL default '',
  `bautizo_al` int(1) NOT NULL default '0',
  `comunion_al` int(1) NOT NULL default '0',
  `confirma_al` int(1) NOT NULL default '0',
  `inte_al` varchar(40) NOT NULL default '',
  `tivi_al` varchar(40) NOT NULL default '',
  `sufa_al` varchar(40) NOT NULL default '',
  `cernac_al` int(1) NOT NULL default '0',
  `cer8ba_al` int(1) NOT NULL default '0',
  `cer1me_al` int(1) NOT NULL default '0',
  `cer2me_al` int(1) NOT NULL default '0',
  `cer3me_al` int(1) NOT NULL default '0',
  `carcol_al` int(1) NOT NULL default '0',
  `foto_al` int(1) NOT NULL default '0',
  `cerper_al` int(1) NOT NULL default '0',
  `alucon_al` int(1) NOT NULL default '0',
  `imagen` varchar(60) NOT NULL default '',
  `promo_al` char(1) NOT NULL default '',
  KEY `iden_al` (`iden_al`),
  KEY `rutapo_al` (`rutapo_al`)
) TYPE=MyISAM;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `anotacion`
--

CREATE TABLE `anotacion` (
  `profano` char(3) NOT NULL default '',
  `aluano` int(8) NOT NULL default '0',
  `fecano` date NOT NULL default '0000-00-00',
  `tipano` int(1) NOT NULL default '0',
  `reano` varchar(45) NOT NULL default '',
  `detano` varchar(200) NOT NULL default '',
  KEY `profano` (`profano`)
) TYPE=MyISAM;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `atrainter`
--

CREATE TABLE `atrainter` (
  `aluatr` int(8) NOT NULL default '0',
  `fecatr` date NOT NULL default '0000-00-00',
  `jusatr` char(1) NOT NULL default '',
  `horatr` int(2) NOT NULL default '0',
  `obsatr` varchar(150) NOT NULL default '',
  KEY `aluatr` (`aluatr`)
) TYPE=MyISAM;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `atrasos`
--

CREATE TABLE `atrasos` (
  `aluatr` int(8) NOT NULL default '0',
  `fecatr` date NOT NULL default '0000-00-00',
  `jusatr` char(1) NOT NULL default '',
  `horatr` int(2) NOT NULL default '0',
  `obsatr` varchar(150) NOT NULL default '',
  KEY `aluatr` (`aluatr`)
) TYPE=MyISAM;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `calendario`
--

CREATE TABLE `calendario` (
  `corr` int(12) NOT NULL auto_increment,
  `curso` varchar(8) NOT NULL default '',
  `asigna` int(6) NOT NULL default '0',
  `fecha` date NOT NULL default '0000-00-00',
  `fecentre` date NOT NULL default '0000-00-00',
  `profe` int(11) NOT NULL default '0',
  `usuario` varchar(8) NOT NULL default '',
  `tipo` int(1) NOT NULL default '0',
  `contenido` text NOT NULL,
  `estado` int(1) NOT NULL default '0',
  PRIMARY KEY  (`corr`)
) TYPE=MyISAM AUTO_INCREMENT=1787 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cambiosem`
--

CREATE TABLE `cambiosem` (
  `codicur` char(8) NOT NULL default '',
  `fechcur` int(14) default NULL,
  UNIQUE KEY `codicur` (`codicur`)
) TYPE=MyISAM;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `catelibro`
--

CREATE TABLE `catelibro` (
  `codcat` int(6) NOT NULL auto_increment,
  `decat` varchar(40) NOT NULL default '',
  PRIMARY KEY  (`codcat`),
  KEY `decat` (`decat`)
) TYPE=MyISAM AUTO_INCREMENT=21 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `comunas`
--

CREATE TABLE `comunas` (
  `regcom` varchar(30) default NULL,
  `regprov` varchar(30) default NULL,
  `regcomc` varchar(30) default NULL,
  `recod` varchar(5) default NULL
) TYPE=MyISAM;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `creatxt`
--

CREATE TABLE `creatxt` (
  `codtxt` char(8) NOT NULL default '',
  `fectxt` int(14) default NULL,
  UNIQUE KEY `codtxt` (`codtxt`)
) TYPE=MyISAM;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cursos`
--

CREATE TABLE `cursos` (
  `coden_c` int(4) NOT NULL default '0',
  `nrocur_c` int(1) NOT NULL default '0',
  `letcur_c` char(1) NOT NULL default '',
  `nom_c` varchar(50) NOT NULL default '',
  `deceva_c` varchar(8) NOT NULL default '',
  `decpla_c` varchar(8) NOT NULL default '',
  `prjecu_c` char(3) NOT NULL default '',
  `emite_c` int(1) NOT NULL default '0',
  `vaca_c` int(3) NOT NULL default '0',
  `sececo_c` int(5) NOT NULL default '0',
  `trab1_c` int(4) NOT NULL default '0',
  `trab2_c` int(4) NOT NULL default '0',
  `trab3_c` int(4) NOT NULL default '0',
  KEY `coden_c` (`coden_c`),
  KEY `nrocur_c` (`nrocur_c`),
  KEY `letcur_c` (`letcur_c`)
) TYPE=MyISAM;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `datas`
--

CREATE TABLE `datas` (
  `nrut` int(11) default NULL,
  `dig` char(1) default NULL,
  `app` varchar(255) default NULL,
  `apm` varchar(255) default NULL,
  `nomb` varchar(255) default NULL,
  `sexo` int(1) default NULL,
  `fecnac` date default NULL,
  `comuna` int(11) default NULL,
  `curso` varchar(8) NOT NULL default '',
  KEY `nrut` (`nrut`)
) TYPE=MyISAM;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `decretoeva`
--

CREATE TABLE `decretoeva` (
  `coddeceva` varchar(8) NOT NULL default '',
  `nrodeceva` int(6) NOT NULL default '0',
  `fecdeceva` date NOT NULL default '0000-00-00',
  `tipens1` int(4) NOT NULL default '0',
  `tipens2` int(4) NOT NULL default '0',
  `tipens3` int(4) NOT NULL default '0',
  `tipens4` int(4) NOT NULL default '0',
  `tipens5` int(4) NOT NULL default '0',
  `tipens6` int(4) NOT NULL default '0',
  `tipens7` int(4) NOT NULL default '0',
  `tipens8` int(4) NOT NULL default '0',
  `tipens9` int(4) NOT NULL default '0',
  `tipens10` int(4) NOT NULL default '0',
  `tipens11` int(4) NOT NULL default '0',
  `tipens12` int(4) NOT NULL default '0',
  `detdeceva` varchar(75) NOT NULL default '',
  `tipnivde1` int(2) NOT NULL default '0',
  `tipnivde2` int(2) NOT NULL default '0',
  `tipnivde3` int(2) NOT NULL default '0',
  `tipnivde4` int(2) NOT NULL default '0',
  `tipnivde5` int(2) NOT NULL default '0',
  `tipnivde6` int(2) NOT NULL default '0',
  `tipnivde7` int(2) NOT NULL default '0',
  UNIQUE KEY `coddeceva` (`coddeceva`)
) TYPE=MyISAM;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `desacur`
--

CREATE TABLE `desacur` (
  `codens_dc` int(4) NOT NULL default '0',
  `nrocur_dc` int(1) NOT NULL default '0',
  `letcur_dc` char(1) NOT NULL default '',
  `coddes_dc` char(3) NOT NULL default ''
) TYPE=MyISAM;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `desalum`
--

CREATE TABLE `desalum` (
  `codalu_da` int(8) NOT NULL default '0',
  `semes_da` int(1) NOT NULL default '0',
  `campo11_da` char(1) NOT NULL default '',
  `campo12_da` char(1) NOT NULL default '',
  `campo13_da` char(1) NOT NULL default '',
  `campo14_da` char(1) NOT NULL default '',
  `campo15_da` char(1) NOT NULL default '',
  `campo16_da` char(1) NOT NULL default '',
  `campo17_da` char(1) NOT NULL default '',
  `campo18_da` char(1) NOT NULL default '',
  `campo19_da` char(1) NOT NULL default '',
  `campo20_da` char(1) NOT NULL default '',
  `campo21_da` char(1) NOT NULL default '',
  `campo22_da` char(1) NOT NULL default '',
  `campo23_da` char(1) NOT NULL default '',
  `campo24_da` char(1) NOT NULL default '',
  `campo25_da` char(1) NOT NULL default '',
  `campo26_da` char(1) NOT NULL default '',
  `campo27_da` char(1) NOT NULL default '',
  `campo28_da` char(1) NOT NULL default '',
  `campo29_da` char(1) NOT NULL default '',
  `campo30_da` char(1) NOT NULL default '',
  `campo31_da` char(1) NOT NULL default '',
  `campo32_da` char(1) NOT NULL default '',
  `campo33_da` char(1) NOT NULL default '',
  `campo34_da` char(1) NOT NULL default '',
  `campo35_da` char(1) NOT NULL default '',
  `campo36_da` char(1) NOT NULL default '',
  `campo37_da` char(1) NOT NULL default '',
  `campo38_da` char(1) NOT NULL default '',
  `campo39_da` char(1) NOT NULL default '',
  `campo40_da` char(1) NOT NULL default '',
  `campo41_da` char(1) NOT NULL default '',
  `campo42_da` char(1) NOT NULL default '',
  `campo43_da` char(1) NOT NULL default '',
  `campo44_da` char(1) NOT NULL default '',
  `campo45_da` char(1) NOT NULL default '',
  `campo46_da` char(1) NOT NULL default '',
  `campo47_da` char(1) NOT NULL default '',
  `campo48_da` char(1) NOT NULL default '',
  `campo49_da` char(1) NOT NULL default '',
  `campo50_da` char(1) NOT NULL default '',
  `campo51_da` char(1) NOT NULL default '',
  `campo52_da` char(1) NOT NULL default '',
  `campo53_da` char(1) NOT NULL default '',
  `campo54_da` char(1) NOT NULL default '',
  `campo55_da` char(1) NOT NULL default '',
  `campo56_da` char(1) NOT NULL default '',
  `campo57_da` char(1) NOT NULL default '',
  `campo58_da` char(1) NOT NULL default '',
  `campo59_da` char(1) NOT NULL default '',
  `campo60_da` char(1) NOT NULL default ''
) TYPE=MyISAM;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `desasoci`
--

CREATE TABLE `desasoci` (
  `cod_ds` char(3) NOT NULL default '',
  `deta_ds` varchar(35) NOT NULL default '',
  `area1_ds` varchar(110) NOT NULL default '',
  `objetivo1_ds` varchar(110) NOT NULL default '',
  `campo11_ds` varchar(200) NOT NULL default '',
  `campo12_ds` varchar(200) NOT NULL default '',
  `campo13_ds` varchar(200) NOT NULL default '',
  `campo14_ds` varchar(200) NOT NULL default '',
  `campo15_ds` varchar(200) NOT NULL default '',
  `objetivo11_ds` varchar(110) NOT NULL default '',
  `campo16_ds` varchar(200) NOT NULL default '',
  `campo17_ds` varchar(200) NOT NULL default '',
  `campo18_ds` varchar(200) NOT NULL default '',
  `campo19_ds` varchar(200) NOT NULL default '',
  `campo20_ds` varchar(200) NOT NULL default '',
  `area2_ds` varchar(110) NOT NULL default '',
  `objetivo2_ds` varchar(110) NOT NULL default '',
  `campo21_ds` varchar(200) NOT NULL default '',
  `campo22_ds` varchar(200) NOT NULL default '',
  `campo23_ds` varchar(200) NOT NULL default '',
  `campo24_ds` varchar(200) NOT NULL default '',
  `campo25_ds` varchar(200) NOT NULL default '',
  `objetivo21_ds` varchar(110) NOT NULL default '',
  `campo26_ds` varchar(200) NOT NULL default '',
  `campo27_ds` varchar(200) NOT NULL default '',
  `campo28_ds` varchar(200) NOT NULL default '',
  `campo29_ds` varchar(200) NOT NULL default '',
  `campo30_ds` varchar(200) NOT NULL default '',
  `area3_ds` varchar(110) NOT NULL default '',
  `objetivo3_ds` varchar(110) NOT NULL default '',
  `campo31_ds` varchar(200) NOT NULL default '',
  `campo32_ds` varchar(200) NOT NULL default '',
  `campo33_ds` varchar(200) NOT NULL default '',
  `campo34_ds` varchar(200) NOT NULL default '',
  `campo35_ds` varchar(200) NOT NULL default '',
  `objetivo31_ds` varchar(110) NOT NULL default '',
  `campo36_ds` varchar(200) NOT NULL default '',
  `campo37_ds` varchar(200) NOT NULL default '',
  `campo38_ds` varchar(200) NOT NULL default '',
  `campo39_ds` varchar(200) NOT NULL default '',
  `campo40_ds` varchar(200) NOT NULL default '',
  `area4_ds` varchar(110) NOT NULL default '',
  `objetivo4_ds` varchar(110) NOT NULL default '',
  `campo41_ds` varchar(200) NOT NULL default '',
  `campo42_ds` varchar(200) NOT NULL default '',
  `campo43_ds` varchar(200) NOT NULL default '',
  `campo44_ds` varchar(200) NOT NULL default '',
  `campo45_ds` varchar(200) NOT NULL default '',
  `objetivo41_ds` varchar(110) NOT NULL default '',
  `campo46_ds` varchar(200) NOT NULL default '',
  `campo47_ds` varchar(200) NOT NULL default '',
  `campo48_ds` varchar(200) NOT NULL default '',
  `campo49_ds` varchar(200) NOT NULL default '',
  `campo50_ds` varchar(200) NOT NULL default '',
  `area5_ds` varchar(110) NOT NULL default '',
  `objetivo5_ds` varchar(110) NOT NULL default '',
  `campo51_ds` varchar(200) NOT NULL default '',
  `campo52_ds` varchar(200) NOT NULL default '',
  `campo53_ds` varchar(200) NOT NULL default '',
  `campo54_ds` varchar(200) NOT NULL default '',
  `campo55_ds` varchar(200) NOT NULL default '',
  `objetivo51_ds` varchar(110) NOT NULL default '',
  `campo56_ds` varchar(200) NOT NULL default '',
  `campo57_ds` varchar(200) NOT NULL default '',
  `campo58_ds` varchar(200) NOT NULL default '',
  `campo59_ds` varchar(200) NOT NULL default '',
  `campo60_ds` varchar(200) NOT NULL default '',
  UNIQUE KEY `cod_ds` (`cod_ds`)
) TYPE=MyISAM;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ense`
--

CREATE TABLE `ense` (
  `cod_e` int(4) NOT NULL default '0',
  `det_e` varchar(60) NOT NULL default '',
  `tipmen` int(1) NOT NULL default '0'
) TYPE=MyISAM;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `escolaridad`
--

CREATE TABLE `escolaridad` (
  `codano_es` varchar(4) NOT NULL default '',
  `valor1_es` int(10) NOT NULL default '0',
  `valor2_es` int(10) NOT NULL default '0',
  `valor3_es` int(10) NOT NULL default '0',
  `valor4_es` int(10) NOT NULL default '0',
  `valor5_es` int(10) NOT NULL default '0',
  `valor6_es` int(10) NOT NULL default '0',
  `valor7_es` int(10) NOT NULL default '0',
  `valor8_es` int(10) NOT NULL default '0',
  `valor9_es` int(10) NOT NULL default '0',
  `valor10_es` int(10) NOT NULL default '0',
  `valor11_es` int(10) NOT NULL default '0',
  `valor12_es` int(10) NOT NULL default '0',
  `valor13_es` int(10) NOT NULL default '0',
  `valor14_es` int(10) NOT NULL default '0',
  `valor15_es` int(10) NOT NULL default '0',
  `valor16_es` int(10) NOT NULL default '0',
  `valor17_es` int(10) NOT NULL default '0',
  `valor18_es` int(10) NOT NULL default '0',
  `valor19_es` int(10) NOT NULL default '0',
  `valor20_es` int(10) NOT NULL default '0',
  UNIQUE KEY `codano_es` (`codano_es`)
) TYPE=MyISAM;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estadolibro`
--

CREATE TABLE `estadolibro` (
  `corr` int(6) NOT NULL auto_increment,
  `deta` varchar(150) NOT NULL default '',
  PRIMARY KEY  (`corr`),
  KEY `deta` (`deta`)
) TYPE=MyISAM AUTO_INCREMENT=8 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `examen`
--

CREATE TABLE `examen` (
  `corr` int(12) NOT NULL auto_increment,
  `alu` int(8) NOT NULL default '0',
  `cur` varchar(7) NOT NULL default '',
  `asi` varchar(6) NOT NULL default '',
  PRIMARY KEY  (`corr`),
  KEY `alu` (`alu`),
  KEY `asi` (`asi`)
) TYPE=MyISAM AUTO_INCREMENT=236 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `exime`
--

CREATE TABLE `exime` (
  `aluexi` int(8) NOT NULL default '0',
  `asiexi` int(6) NOT NULL default '0',
  `resexi` int(8) NOT NULL default '0',
  `fecexi` date NOT NULL default '0000-00-00',
  `obsexi` varchar(200) NOT NULL default '',
  KEY `aluatr` (`aluexi`)
) TYPE=MyISAM;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inasistencia`
--

CREATE TABLE `inasistencia` (
  `aluina` int(8) NOT NULL default '0',
  `fecina` date NOT NULL default '0000-00-00',
  `jusina` char(1) NOT NULL default '',
  `obsina` varchar(150) NOT NULL default ''
) TYPE=MyISAM;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `intitu`
--

CREATE TABLE `intitu` (
  `unico1` char(1) NOT NULL default '',
  `rbd` int(6) NOT NULL default '0',
  `drbd` int(1) NOT NULL default '0',
  `nomb1` varchar(50) NOT NULL default '',
  `dire1` varchar(40) NOT NULL default '',
  `cdad1` varchar(25) NOT NULL default '',
  `cmna1` varchar(25) NOT NULL default '',
  `region1` int(2) NOT NULL default '0',
  `areag1` char(1) NOT NULL default '',
  `fono1` varchar(10) NOT NULL default '',
  `celul1` varchar(10) NOT NULL default '',
  `mailes1` varchar(35) NOT NULL default '',
  `depen1` char(1) NOT NULL default '',
  `resnom1` int(10) NOT NULL default '0',
  `fecrnom1` date NOT NULL default '0000-00-00',
  `letcur1` char(2) NOT NULL default '',
  `numcur1` int(5) NOT NULL default '0',
  `nrodoc1` int(6) NOT NULL default '0',
  `fecdoc1` date NOT NULL default '0000-00-00',
  `nrosem1` int(1) NOT NULL default '0',
  `seme1` int(1) NOT NULL default '0',
  `fecsem1` date NOT NULL default '0000-00-00',
  `fecsem2` date NOT NULL default '0000-00-00',
  `fecsem3` date NOT NULL default '0000-00-00',
  `encac` varchar(50) NOT NULL default '',
  `fecacta` date NOT NULL default '0000-00-00',
  `appatd1` varchar(25) NOT NULL default '',
  `apmatd1` varchar(25) NOT NULL default '',
  `nomd1` varchar(30) NOT NULL default '',
  `rutdir1` varchar(10) NOT NULL default '',
  `tipense1` int(4) NOT NULL default '0',
  `tipense2` int(4) NOT NULL default '0',
  `tipense3` int(4) NOT NULL default '0',
  `tipense4` int(4) NOT NULL default '0',
  `tipense5` int(4) NOT NULL default '0',
  `tipense6` int(4) NOT NULL default '0',
  `tipense7` int(4) NOT NULL default '0',
  `tipense8` int(4) NOT NULL default '0',
  `nomsos` varchar(60) NOT NULL default '',
  `rutsos` varchar(10) NOT NULL default '',
  `parsos` varchar(25) NOT NULL default '',
  `marsos` varchar(25) NOT NULL default '',
  `norsos` varchar(30) NOT NULL default '',
  `rursos` varchar(10) NOT NULL default '',
  `fecin1` date NOT NULL default '0000-00-00',
  `fecin2` date NOT NULL default '0000-00-00',
  `fecin3` date NOT NULL default '0000-00-00',
  `fecfin1` date NOT NULL default '0000-00-00',
  `fecfin2` date NOT NULL default '0000-00-00',
  `fecfin3` date NOT NULL default '0000-00-00',
  UNIQUE KEY `unico1` (`unico1`)
) TYPE=MyISAM;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `libro`
--

CREATE TABLE `libro` (
  `codcurl` varchar(7) NOT NULL default '',
  `codalul` varchar(8) NOT NULL default '',
  `codsubsl` varchar(6) NOT NULL default '',
  `nrosubl` int(2) NOT NULL default '0',
  `porsubl` float(7,4) NOT NULL default '0.0000',
  `prusintl` float(7,4) NOT NULL default '0.0000',
  `subsemel` varchar(6) NOT NULL default '',
  `codprol` char(3) NOT NULL default '',
  `nomalul` varchar(50) NOT NULL default '',
  `nrolis` int(2) NOT NULL default '0',
  `minota` int(2) NOT NULL default '0',
  `nota1` float(3,1) NOT NULL default '0.0',
  `nota2` float(3,1) NOT NULL default '0.0',
  `nota3` float(3,1) NOT NULL default '0.0',
  `nota4` float(3,1) NOT NULL default '0.0',
  `nota5` float(3,1) NOT NULL default '0.0',
  `nota6` float(3,1) NOT NULL default '0.0',
  `nota7` float(3,1) NOT NULL default '0.0',
  `nota8` float(3,1) NOT NULL default '0.0',
  `nota9` float(3,1) NOT NULL default '0.0',
  `nota0` float(3,1) NOT NULL default '0.0',
  `nota1s` float(3,1) NOT NULL default '0.0',
  `prm1` float(3,1) NOT NULL default '0.0',
  `prm1sub` float(3,1) NOT NULL default '0.0',
  `nota21` float(3,1) NOT NULL default '0.0',
  `nota22` float(3,1) NOT NULL default '0.0',
  `nota23` float(3,1) NOT NULL default '0.0',
  `nota24` float(3,1) NOT NULL default '0.0',
  `nota25` float(3,1) NOT NULL default '0.0',
  `nota26` float(3,1) NOT NULL default '0.0',
  `nota27` float(3,1) NOT NULL default '0.0',
  `nota28` float(3,1) NOT NULL default '0.0',
  `nota29` float(3,1) NOT NULL default '0.0',
  `nota20` float(3,1) NOT NULL default '0.0',
  `nota2s` float(3,1) NOT NULL default '0.0',
  `prm2` float(3,1) NOT NULL default '0.0',
  `prm2sub` float(3,1) NOT NULL default '0.0',
  `nota31` float(3,1) NOT NULL default '0.0',
  `nota32` float(3,1) NOT NULL default '0.0',
  `nota33` float(3,1) NOT NULL default '0.0',
  `nota34` float(3,1) NOT NULL default '0.0',
  `nota35` float(3,1) NOT NULL default '0.0',
  `nota36` float(3,1) NOT NULL default '0.0',
  `nota37` float(3,1) NOT NULL default '0.0',
  `nota38` float(3,1) NOT NULL default '0.0',
  `nota39` float(3,1) NOT NULL default '0.0',
  `nota30` float(3,1) NOT NULL default '0.0',
  `nota3s` float(3,1) NOT NULL default '0.0',
  `prm3` float(3,1) NOT NULL default '0.0',
  `prm3sub` float(3,1) NOT NULL default '0.0',
  `pran` float(3,1) NOT NULL default '0.0',
  KEY `codcurl` (`codcurl`),
  KEY `codalul` (`codalul`),
  KEY `codsubsl` (`codsubsl`),
  KEY `nrosubl` (`nrosubl`)
) TYPE=MyISAM;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `libros`
--

CREATE TABLE `libros` (
  `corr` int(10) NOT NULL auto_increment,
  `codlib` varchar(10) NOT NULL default '',
  `codold` varchar(10) NOT NULL default '',
  `copia` int(3) NOT NULL default '0',
  `titlib` varchar(180) NOT NULL default '',
  `autlib` varchar(100) NOT NULL default '',
  `editlib` varchar(100) NOT NULL default '',
  `tipolibro` int(6) NOT NULL default '0',
  `ubilibro` int(6) NOT NULL default '0',
  `curso` varchar(8) NOT NULL default '',
  `deslib` text NOT NULL,
  `catlib` int(6) NOT NULL default '0',
  `temlib` int(6) NOT NULL default '0',
  `diapre` int(3) NOT NULL default '0',
  `estado` int(6) NOT NULL default '0',
  `fecing` date NOT NULL default '0000-00-00',
  `codusu` int(8) NOT NULL default '0',
  `rutusu` varchar(10) NOT NULL default '',
  `dias` int(3) NOT NULL default '0',
  `tipusu` int(1) NOT NULL default '0',
  `fecmov` date NOT NULL default '0000-00-00',
  `horamov` time NOT NULL default '00:00:00',
  `fecdev` date NOT NULL default '0000-00-00',
  `prelib` int(8) NOT NULL default '0',
  PRIMARY KEY  (`corr`),
  UNIQUE KEY `codlib` (`codlib`),
  KEY `rutusu` (`rutusu`),
  KEY `titlib` (`titlib`),
  KEY `deslib` (`curso`)
) TYPE=MyISAM AUTO_INCREMENT=12175 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `movilibro`
--

CREATE TABLE `movilibro` (
  `rutusu_ml` varchar(10) NOT NULL default '',
  `codlib_ml` varchar(10) NOT NULL default '',
  `fecpre_ml` date NOT NULL default '0000-00-00',
  `horapre_ml` time NOT NULL default '00:00:00',
  `fecdev_ml` date NOT NULL default '0000-00-00',
  `diapre_ml` int(2) NOT NULL default '0',
  `obspre_ml` varchar(50) NOT NULL default '',
  KEY `rutusu_ml` (`rutusu_ml`),
  KEY `codlib_ml` (`codlib_ml`)
) TYPE=MyISAM;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `niveles`
--

CREATE TABLE `niveles` (
  `cod_nivel` int(4) NOT NULL default '0',
  `grado` int(2) NOT NULL default '0',
  `nivel` int(2) NOT NULL default '0',
  `descrip` varchar(30) NOT NULL default '',
  `desc_nivel` varchar(15) NOT NULL default '',
  KEY `cod_nivel` (`cod_nivel`),
  KEY `nivel` (`nivel`)
) TYPE=MyISAM;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `noticias`
--

CREATE TABLE `noticias` (
  `corr` int(11) NOT NULL auto_increment,
  `tit` text NOT NULL,
  `deta` text NOT NULL,
  `ima` varchar(80) NOT NULL default '',
  `fecha` datetime NOT NULL default '0000-00-00 00:00:00',
  `fechaini` date NOT NULL default '0000-00-00',
  `fechater` date NOT NULL default '0000-00-00',
  `pagi` int(1) NOT NULL default '0',
  `ema` int(1) NOT NULL default '0',
  `apod` int(1) NOT NULL default '0',
  `profe` int(1) NOT NULL default '0',
  PRIMARY KEY  (`corr`)
) TYPE=MyISAM AUTO_INCREMENT=42 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `notienvio`
--

CREATE TABLE `notienvio` (
  `corr` int(11) NOT NULL auto_increment,
  `apo` varchar(8) NOT NULL default '',
  `alu` int(8) NOT NULL default '0',
  `noti` int(6) NOT NULL default '0',
  `familia` int(1) NOT NULL default '0',
  `alumno` int(1) NOT NULL default '0',
  `email` int(1) NOT NULL default '0',
  `print` int(1) NOT NULL default '0',
  `fecha` date NOT NULL default '0000-00-00',
  `hora` time NOT NULL default '00:00:00',
  `viofecha` date NOT NULL default '0000-00-00',
  `viohora` time NOT NULL default '00:00:00',
  PRIMARY KEY  (`corr`),
  KEY `apo` (`apo`),
  KEY `noti` (`noti`)
) TYPE=MyISAM AUTO_INCREMENT=250 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `notivis`
--

CREATE TABLE `notivis` (
  `corr` int(20) NOT NULL auto_increment,
  `corrnot` int(11) NOT NULL default '0',
  `usuario` varchar(8) NOT NULL default '',
  `tipo` char(1) NOT NULL default '0',
  `fecha` date NOT NULL default '0000-00-00',
  `hora` time NOT NULL default '00:00:00',
  `more` int(1) NOT NULL default '0',
  PRIMARY KEY  (`corr`),
  KEY `corrnot` (`corrnot`,`usuario`,`fecha`)
) TYPE=MyISAM AUTO_INCREMENT=482 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `nroalumno`
--

CREATE TABLE `nroalumno` (
  `cod_na` int(1) NOT NULL default '0',
  `correl_na` int(8) NOT NULL default '0',
  UNIQUE KEY `cod_na` (`cod_na`)
) TYPE=MyISAM;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `observa`
--

CREATE TABLE `observa` (
  `codalu` varchar(8) NOT NULL default '',
  `observa` text NOT NULL,
  KEY `codalu` (`codalu`)
) TYPE=MyISAM;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pagalum`
--

CREATE TABLE `pagalum` (
  `alupag` int(8) NOT NULL default '0',
  `tippag` char(3) NOT NULL default '',
  `menpag` int(1) NOT NULL default '0',
  `valpag` int(8) NOT NULL default '0',
  `inipag` int(2) NOT NULL default '0',
  KEY `alupag` (`alupag`),
  KEY `tippag` (`tippag`)
) TYPE=MyISAM;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pagoalu`
--

CREATE TABLE `pagoalu` (
  `alupa` int(8) NOT NULL default '0',
  `tpapa` char(3) NOT NULL default '0',
  `codpag` char(3) NOT NULL default '',
  `inipa` int(2) NOT NULL default '0',
  `ini03pa` int(1) NOT NULL default '0',
  `val03pa` int(10) NOT NULL default '0',
  `pag03pa` int(10) NOT NULL default '0',
  `ini04pa` int(1) NOT NULL default '0',
  `val04pa` int(10) NOT NULL default '0',
  `pag04pa` int(10) NOT NULL default '0',
  `ini05pa` int(1) NOT NULL default '0',
  `val05pa` int(10) NOT NULL default '0',
  `pag05pa` int(10) NOT NULL default '0',
  `ini06pa` int(1) NOT NULL default '0',
  `val06pa` int(10) NOT NULL default '0',
  `pag06pa` int(10) NOT NULL default '0',
  `ini07pa` int(1) NOT NULL default '0',
  `val07pa` int(10) NOT NULL default '0',
  `pag07pa` int(10) NOT NULL default '0',
  `ini08pa` int(1) NOT NULL default '0',
  `val08pa` int(10) NOT NULL default '0',
  `pag08pa` int(10) NOT NULL default '0',
  `ini09pa` int(1) NOT NULL default '0',
  `val09pa` int(10) NOT NULL default '0',
  `pag09pa` int(10) NOT NULL default '0',
  `ini10pa` int(1) NOT NULL default '0',
  `val10pa` int(10) NOT NULL default '0',
  `pag10pa` int(10) NOT NULL default '0',
  `ini11pa` int(1) NOT NULL default '0',
  `val11pa` int(10) NOT NULL default '0',
  `pag11pa` int(10) NOT NULL default '0',
  `ini12pa` int(1) NOT NULL default '0',
  `val12pa` int(10) NOT NULL default '0',
  `pag12pa` int(10) NOT NULL default '0',
  KEY `alupa` (`alupa`),
  KEY `tpapa` (`tpapa`)
) TYPE=MyISAM;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pagosdia`
--

CREATE TABLE `pagosdia` (
  `nropgd` int(10) NOT NULL default '0',
  `tpnpgd` int(1) NOT NULL default '0',
  `fecpgd` date NOT NULL default '0000-00-00',
  `despd` int(3) NOT NULL default '0',
  `vmepgd` int(10) NOT NULL default '0',
  `tmepgd` int(10) NOT NULL default '0',
  `canpgd` int(2) NOT NULL default '0',
  `respgd` int(10) NOT NULL default '0',
  `alupgd` int(8) NOT NULL default '0',
  `estpgd` int(1) NOT NULL default '0',
  `codm1` char(3) NOT NULL default '',
  `codm2` char(3) NOT NULL default '',
  `codm3` char(3) NOT NULL default '',
  `codm4` char(3) NOT NULL default '',
  `mamed` int(10) NOT NULL default '0',
  `dermed` int(10) NOT NULL default '0',
  `derbas` int(10) NOT NULL default '0',
  `tpes` int(1) NOT NULL default '0',
  `detpag` text NOT NULL,
  KEY `nropgd` (`nropgd`),
  KEY `tpnpgd` (`tpnpgd`)
) TYPE=MyISAM;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `parametro`
--

CREATE TABLE `parametro` (
  `ano_cod` int(1) NOT NULL default '0',
  `ano_par` int(4) NOT NULL default '0',
  `nrosii` int(10) NOT NULL default '0',
  `nroint` int(10) NOT NULL default '0',
  `matr` int(10) NOT NULL default '0',
  `calu` int(8) NOT NULL default '0',
  UNIQUE KEY `ano_cod` (`ano_cod`)
) TYPE=MyISAM;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `planprog`
--

CREATE TABLE `planprog` (
  `codplapro` varchar(8) NOT NULL default '',
  `decplapro` int(6) NOT NULL default '0',
  `fecplapro` date NOT NULL default '0000-00-00',
  `tipenspp1` int(4) NOT NULL default '0',
  `tipenspp2` int(4) NOT NULL default '0',
  `tipenspp3` int(4) NOT NULL default '0',
  `tipenspp4` int(4) NOT NULL default '0',
  `tipenspp5` int(4) NOT NULL default '0',
  `tipenspp6` int(4) NOT NULL default '0',
  `tipenspp7` int(4) NOT NULL default '0',
  `tipenspp8` int(4) NOT NULL default '0',
  `tipenspp9` int(4) NOT NULL default '0',
  `tipenspp10` int(4) NOT NULL default '0',
  `detpp` varchar(75) NOT NULL default '',
  `tipnivpp1` int(2) NOT NULL default '0',
  `tipnivpp2` int(2) NOT NULL default '0',
  `tipnivpp3` int(2) NOT NULL default '0',
  `tipnivpp4` int(2) NOT NULL default '0',
  `cierrepp` int(1) NOT NULL default '0',
  UNIQUE KEY `codplapro` (`codplapro`)
) TYPE=MyISAM;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `profesor`
--

CREATE TABLE `profesor` (
  `cod_pr` char(3) NOT NULL default '',
  `tipo` int(1) NOT NULL default '0',
  `nom_pr` varchar(25) NOT NULL default '',
  `appat_pr` varchar(25) NOT NULL default '',
  `apmat_pr` varchar(25) NOT NULL default '',
  `rut_pr` varchar(10) NOT NULL default '0',
  `tit_pr` varchar(40) NOT NULL default '',
  `imagen` varchar(150) NOT NULL default '',
  UNIQUE KEY `cod_pr` (`cod_pr`)
) TYPE=MyISAM;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `prueba`
--

CREATE TABLE `prueba` (
  `codcurp` varchar(7) NOT NULL default '',
  `codsubsp` int(6) NOT NULL default '0',
  `nrosubs` int(2) NOT NULL default '0',
  `porsubs` float(7,4) NOT NULL default '0.0000',
  `prusint` float(7,4) NOT NULL default '0.0000',
  `subseme` varchar(6) NOT NULL default '',
  `codprop` char(3) NOT NULL default '',
  `minota` int(2) NOT NULL default '0',
  `ind1` char(1) NOT NULL default '',
  `ind2` char(1) NOT NULL default '',
  `ind3` char(1) NOT NULL default '',
  `ind4` char(1) NOT NULL default '',
  `ind5` char(1) NOT NULL default '',
  `ind6` char(1) NOT NULL default '',
  `ind7` char(1) NOT NULL default '',
  `ind8` char(1) NOT NULL default '',
  `ind9` char(1) NOT NULL default '',
  `ind0` char(1) NOT NULL default '',
  `fecp1` date NOT NULL default '0000-00-00',
  `fecp2` date NOT NULL default '0000-00-00',
  `fecp3` date NOT NULL default '0000-00-00',
  `fecp4` date NOT NULL default '0000-00-00',
  `fecp5` date NOT NULL default '0000-00-00',
  `fecp6` date NOT NULL default '0000-00-00',
  `fecp7` date NOT NULL default '0000-00-00',
  `fecp8` date NOT NULL default '0000-00-00',
  `fecp9` date NOT NULL default '0000-00-00',
  `fecp0` date NOT NULL default '0000-00-00',
  `fecp1s` date NOT NULL default '0000-00-00',
  `ind21` char(1) NOT NULL default '',
  `ind22` char(1) NOT NULL default '',
  `ind23` char(1) NOT NULL default '',
  `ind24` char(1) NOT NULL default '',
  `ind25` char(1) NOT NULL default '',
  `ind26` char(1) NOT NULL default '',
  `ind27` char(1) NOT NULL default '',
  `ind28` char(1) NOT NULL default '',
  `ind29` char(1) NOT NULL default '',
  `ind20` char(1) NOT NULL default '',
  `fecp21` date NOT NULL default '0000-00-00',
  `fecp22` date NOT NULL default '0000-00-00',
  `fecp23` date NOT NULL default '0000-00-00',
  `fecp24` date NOT NULL default '0000-00-00',
  `fecp25` date NOT NULL default '0000-00-00',
  `fecp26` date NOT NULL default '0000-00-00',
  `fecp27` date NOT NULL default '0000-00-00',
  `fecp28` date NOT NULL default '0000-00-00',
  `fecp29` date NOT NULL default '0000-00-00',
  `fecp20` date NOT NULL default '0000-00-00',
  `fecp2s` date NOT NULL default '0000-00-00',
  `ind31` char(1) NOT NULL default '',
  `ind32` char(1) NOT NULL default '',
  `ind33` char(1) NOT NULL default '',
  `ind34` char(1) NOT NULL default '',
  `ind35` char(1) NOT NULL default '',
  `ind36` char(1) NOT NULL default '',
  `ind37` char(1) NOT NULL default '',
  `ind38` char(1) NOT NULL default '',
  `ind39` char(1) NOT NULL default '',
  `ind30` char(1) NOT NULL default '',
  `fecp31` date NOT NULL default '0000-00-00',
  `fecp32` date NOT NULL default '0000-00-00',
  `fecp33` date NOT NULL default '0000-00-00',
  `fecp34` date NOT NULL default '0000-00-00',
  `fecp35` date NOT NULL default '0000-00-00',
  `fecp36` date NOT NULL default '0000-00-00',
  `fecp37` date NOT NULL default '0000-00-00',
  `fecp38` date NOT NULL default '0000-00-00',
  `fecp39` date NOT NULL default '0000-00-00',
  `fecp30` date NOT NULL default '0000-00-00',
  `fecp3s` date NOT NULL default '0000-00-00',
  `des11` varchar(60) NOT NULL default '',
  `des12` varchar(60) NOT NULL default '',
  `des13` varchar(60) NOT NULL default '',
  `des14` varchar(60) NOT NULL default '',
  `des15` varchar(60) NOT NULL default '',
  `des16` varchar(60) NOT NULL default '',
  `des17` varchar(60) NOT NULL default '',
  `des18` varchar(60) NOT NULL default '',
  `des19` varchar(60) NOT NULL default '',
  `des10` varchar(60) NOT NULL default '',
  `des21` varchar(60) NOT NULL default '',
  `des22` varchar(60) NOT NULL default '',
  `des23` varchar(60) NOT NULL default '',
  `des24` varchar(60) NOT NULL default '',
  `des25` varchar(60) NOT NULL default '',
  `des26` varchar(60) NOT NULL default '',
  `des27` varchar(60) NOT NULL default '',
  `des28` varchar(60) NOT NULL default '',
  `des29` varchar(60) NOT NULL default '',
  `des20` varchar(60) NOT NULL default '',
  `des31` varchar(60) NOT NULL default '',
  `des32` varchar(60) NOT NULL default '',
  `des33` varchar(60) NOT NULL default '',
  `des34` varchar(60) NOT NULL default '',
  `des35` varchar(60) NOT NULL default '',
  `des36` varchar(60) NOT NULL default '',
  `des37` varchar(60) NOT NULL default '',
  `des38` varchar(60) NOT NULL default '',
  `des39` varchar(60) NOT NULL default '',
  `des30` varchar(60) NOT NULL default '',
  KEY `codcurp` (`codcurp`),
  KEY `codsubsp` (`codsubsp`),
  KEY `nrosubs` (`nrosubs`)
) TYPE=MyISAM;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pruecierre`
--

CREATE TABLE `pruecierre` (
  `corr` int(6) NOT NULL auto_increment,
  `curso` varchar(7) NOT NULL default '',
  `subs` int(6) NOT NULL default '0',
  `nmro` int(6) NOT NULL default '0',
  `fecpru` date NOT NULL default '0000-00-00',
  `fecha` datetime NOT NULL default '0000-00-00 00:00:00',
  `coe2` int(1) NOT NULL default '0',
  `sem` int(1) NOT NULL default '0',
  KEY `corr` (`corr`)
) TYPE=MyISAM AUTO_INCREMENT=3846 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pruefech`
--

CREATE TABLE `pruefech` (
  `corr` int(6) NOT NULL auto_increment,
  `curso` varchar(7) NOT NULL default '',
  `subs` int(6) NOT NULL default '0',
  `nmro` int(6) NOT NULL default '0',
  `fecha` int(16) NOT NULL default '0',
  `sem` int(1) NOT NULL default '0',
  KEY `corr` (`corr`)
) TYPE=MyISAM AUTO_INCREMENT=4626 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `prusintesis`
--

CREATE TABLE `prusintesis` (
  `codprsi` int(1) NOT NULL default '0',
  `feciniprsi` date NOT NULL default '0000-00-00',
  `fecfinprsi` date NOT NULL default '0000-00-00',
  UNIQUE KEY `codprsi` (`codprsi`)
) TYPE=MyISAM;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sectoreco`
--

CREATE TABLE `sectoreco` (
  `codse` int(3) NOT NULL default '0',
  `detse` varchar(45) NOT NULL default '',
  `codee` int(2) NOT NULL default '0',
  `codes` int(5) NOT NULL default '0',
  `detes` varchar(45) NOT NULL default ''
) TYPE=MyISAM;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `subscur`
--

CREATE TABLE `subscur` (
  `codte_sc` int(4) NOT NULL default '0',
  `nrocu_sc` int(1) NOT NULL default '0',
  `letcu_sc` char(1) NOT NULL default '',
  `codss_sc` varchar(6) NOT NULL default '',
  `obliga_sc` int(1) NOT NULL default '0',
  `infpro_sc` int(1) NOT NULL default '0',
  `asorel_sc` int(1) NOT NULL default '0',
  `numcon_sc` int(1) NOT NULL default '0',
  `gendif_sc` int(1) NOT NULL default '0',
  `proje_sc` char(3) NOT NULL default '',
  KEY `codss_sc` (`codss_sc`,`nrocu_sc`)
) TYPE=MyISAM;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `subsecplan`
--

CREATE TABLE `subsecplan` (
  `corord` int(2) NOT NULL default '0',
  `codpp` varchar(8) NOT NULL default '',
  `codnivel` int(2) NOT NULL default '0',
  `codss` varchar(6) NOT NULL default '',
  `subsobli` int(1) NOT NULL default '0',
  `subsinpro` int(1) NOT NULL default '0',
  `subsasorel` int(1) NOT NULL default '0',
  `subsnumcon` int(1) NOT NULL default '0',
  `subsgerdif` int(1) NOT NULL default '0'
) TYPE=MyISAM;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `subsectores`
--

CREATE TABLE `subsectores` (
  `codsubs` int(6) default NULL,
  `nomsubs` text,
  KEY `codsubs` (`codsubs`)
) TYPE=MyISAM;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `subsesta`
--

CREATE TABLE `subsesta` (
  `codsubs` int(6) default NULL,
  `nomsubs` text,
  KEY `codsubs` (`codsubs`)
) TYPE=MyISAM;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `temalibro`
--

CREATE TABLE `temalibro` (
  `codtem` int(6) NOT NULL auto_increment,
  `destem` varchar(150) NOT NULL default '',
  PRIMARY KEY  (`codtem`),
  KEY `deta` (`destem`)
) TYPE=MyISAM AUTO_INCREMENT=109 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipoense`
--

CREATE TABLE `tipoense` (
  `cotien` int(4) NOT NULL default '0',
  `estien` int(1) NOT NULL default '0',
  `restien` int(6) NOT NULL default '0',
  `fecreste` date NOT NULL default '0000-00-00',
  `resciete` int(6) NOT NULL default '0',
  `fecresci` date NOT NULL default '0000-00-00',
  `centpadr` int(1) NOT NULL default '0',
  `persjur` int(1) NOT NULL default '0',
  `nrogrdif` int(6) NOT NULL default '0',
  `hinima` time NOT NULL default '00:00:00',
  `hfinma` time NOT NULL default '00:00:00',
  `hinita` time NOT NULL default '00:00:00',
  `hfinta` time NOT NULL default '00:00:00',
  `hinimt` time NOT NULL default '00:00:00',
  `hfinmt` time NOT NULL default '00:00:00',
  `hinive` time NOT NULL default '00:00:00',
  `hfinve` time NOT NULL default '00:00:00'
) TYPE=MyISAM;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipolibro`
--

CREATE TABLE `tipolibro` (
  `corr` int(6) NOT NULL auto_increment,
  `deta` varchar(150) NOT NULL default '',
  PRIMARY KEY  (`corr`),
  KEY `deta` (`deta`)
) TYPE=MyISAM AUTO_INCREMENT=11 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipopago`
--

CREATE TABLE `tipopago` (
  `codtp` char(3) NOT NULL default '',
  `destp` varchar(40) NOT NULL default '',
  `nomgr` int(1) NOT NULL default '0',
  `menstp` int(1) NOT NULL default '0',
  `tiptp` int(1) NOT NULL default '0',
  `pagtp` int(1) NOT NULL default '0',
  `valtp` int(8) NOT NULL default '0',
  `grupo` char(3) NOT NULL default '',
  UNIQUE KEY `codtp` (`codtp`)
) TYPE=MyISAM;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ubicalibro`
--

CREATE TABLE `ubicalibro` (
  `corr` int(6) NOT NULL auto_increment,
  `deta` varchar(150) NOT NULL default '',
  PRIMARY KEY  (`corr`),
  KEY `deta` (`deta`)
) TYPE=MyISAM AUTO_INCREMENT=238 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `iden` varchar(8) NOT NULL default '0',
  `nomb` varchar(40) NOT NULL default '',
  `pasw` varchar(5) NOT NULL default '0',
  `coordi` char(1) NOT NULL default '',
  `tipo` char(1) NOT NULL default '',
  `codpro` char(3) NOT NULL default '',
  `rutusu` varchar(10) NOT NULL default '',
  `caraca` varchar(35) NOT NULL default '',
  `mailaca` varchar(40) NOT NULL default '',
  `bloqueo` int(1) NOT NULL default '0',
  `fecha` date NOT NULL default '0000-00-00',
  `hora` time NOT NULL default '00:00:00',
  `valida` int(1) NOT NULL default '0',
  UNIQUE KEY `iden` (`iden`),
  KEY `mailaca` (`mailaca`),
  KEY `pasw` (`pasw`),
  FULLTEXT KEY `nomb` (`nomb`)
) TYPE=MyISAM;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usutrafo`
--

CREATE TABLE `usutrafo` (
  `corr` int(20) NOT NULL auto_increment,
  `usu` varchar(8) NOT NULL default '',
  `tipo` int(1) NOT NULL default '0',
  `nom` varchar(40) NOT NULL default '',
  `ip` varchar(20) NOT NULL default '',
  `fecha` int(14) NOT NULL default '0',
  `fecreal` datetime NOT NULL default '0000-00-00 00:00:00',
  `crac` int(3) NOT NULL default '0',
  `fecact` date NOT NULL default '0000-00-00',
  PRIMARY KEY  (`corr`)
) TYPE=MyISAM AUTO_INCREMENT=17719 ;
