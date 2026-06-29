-- Osilion - database schema (structure only, no data)
-- Released as-is. Real user data, emails and payment records are intentionally excluded.
--
-- 1) GAME WORLD schema (one DB per world: a1, a2, it1, ...) - example: it1
-- 2) GLOBAL schema (osilion_users) - shared accounts/players/transactions

-- =====================================================================
-- 1) GAME WORLD SCHEMA  (example world: it1)
-- =====================================================================

CREATE TABLE IF NOT EXISTS `alleanze` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(80) NOT NULL,
  `descrizione` longtext NOT NULL,
  `pAlly` float NOT NULL,
  `posizAlly` int(11) NOT NULL DEFAULT '99999999',
  `player` int(11) NOT NULL,
  `gibli` float NOT NULL,
  `argilla` float NOT NULL,
  `pietra` float NOT NULL,
  `ferro` float NOT NULL,
  `legno` float NOT NULL,
  `t_gibli` float NOT NULL,
  `t_argilla` float NOT NULL,
  `t_legno` float NOT NULL,
  `t_ferro` float NOT NULL,
  `t_pietra` float NOT NULL,
  `ric_id` int(11) NOT NULL,
  `ric_end` int(11) NOT NULL,
  `ric_time` int(11) NOT NULL,
  `imp_coda` tinyint(1) NOT NULL,
  `polvere` float NOT NULL,
  `prod_polvere` float NOT NULL,
  `polvere_lastUpdate` int(11) NOT NULL,
  `end_polvere` int(11) NOT NULL,
  `note` longtext NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=68 ;

CREATE TABLE IF NOT EXISTS `all_coda_ricerche` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `idRicerca` int(10) unsigned NOT NULL,
  `idAlleanza` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idUser` (`idAlleanza`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=587 ;

CREATE TABLE IF NOT EXISTS `all_coda_strutture` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `idVillaggio` int(10) unsigned NOT NULL,
  `idStruttura` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idVillaggio` (`idVillaggio`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=2282 ;

CREATE TABLE IF NOT EXISTS `all_diplomazia` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `idAlleanza1` int(11) NOT NULL,
  `idAlleanza2` int(11) NOT NULL,
  `tipo` varchar(20) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=18 ;

CREATE TABLE IF NOT EXISTS `all_inviti` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `idAlleanza` int(11) NOT NULL,
  `idUser` int(11) NOT NULL,
  `data` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=866 ;

CREATE TABLE IF NOT EXISTS `all_ricerche` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `idRicerca` int(10) unsigned NOT NULL,
  `idAlleanza` int(10) unsigned NOT NULL,
  `livello` int(10) unsigned NOT NULL,
  `status` float unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=53 ;

CREATE TABLE IF NOT EXISTS `all_ruoli` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `idAlleanza` int(11) NOT NULL,
  `ruolo` varchar(80) NOT NULL,
  `invita` tinyint(1) NOT NULL,
  `espelli` tinyint(1) NOT NULL,
  `circolari` tinyint(1) NOT NULL,
  `diplomazia` tinyint(1) NOT NULL,
  `gibli` tinyint(1) NOT NULL,
  `poteri` tinyint(1) NOT NULL,
  `ricerche` tinyint(1) NOT NULL,
  `villaggi` tinyint(1) NOT NULL,
  `fondatore` tinyint(1) NOT NULL,
  `iniziale` tinyint(1) NOT NULL,
  `descrizione` tinyint(1) NOT NULL,
  `pallini` tinyint(1) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=235 ;

CREATE TABLE IF NOT EXISTS `caserma` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `idVillaggio` int(10) unsigned NOT NULL,
  `idTruppa` int(10) unsigned NOT NULL,
  `quantita` int(10) unsigned NOT NULL,
  `end` int(10) unsigned NOT NULL,
  `inCoda` tinyint(1) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idVillaggio` (`idVillaggio`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=558228 ;

CREATE TABLE IF NOT EXISTS `caserma_spie` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `idVillaggio` int(11) NOT NULL,
  `quantita` int(11) NOT NULL,
  `end` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=455 ;

CREATE TABLE IF NOT EXISTS `chat` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `time` int(11) NOT NULL,
  `messaggio` longtext NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=68358 ;

CREATE TABLE IF NOT EXISTS `chat_ban` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `idUser` int(11) NOT NULL,
  `end` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=4 ;

CREATE TABLE IF NOT EXISTS `coda_ricerche` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `idVillaggio` int(10) unsigned NOT NULL,
  `idRicerca` int(10) unsigned NOT NULL,
  `idUser` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idVillaggio` (`idVillaggio`),
  KEY `idUser` (`idUser`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=48292 ;

CREATE TABLE IF NOT EXISTS `coda_strutture` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `idVillaggio` int(10) unsigned NOT NULL,
  `idStruttura` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idVillaggio` (`idVillaggio`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=571584 ;

CREATE TABLE IF NOT EXISTS `coordinato` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `idCreatore` int(11) NOT NULL,
  `xDest` int(11) NOT NULL,
  `yDest` int(11) NOT NULL,
  `mission` int(10) NOT NULL,
  `nome` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=577 ;

CREATE TABLE IF NOT EXISTS `coordinato_partec` (
  `idCoordinato` int(11) NOT NULL,
  `idUser` int(11) NOT NULL,
  `idVillaggio` int(11) NOT NULL,
  `troop_array` text NOT NULL,
  PRIMARY KEY (`idCoordinato`,`idUser`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS `coupon` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `codice` varchar(100) NOT NULL,
  `gold` int(11) NOT NULL,
  `da` int(11) NOT NULL,
  `a` int(11) NOT NULL,
  `expired` tinyint(1) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=2 ;

CREATE TABLE IF NOT EXISTS `coupon_user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `idUser` int(11) NOT NULL,
  `idCoupon` int(11) NOT NULL,
  `date` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=121 ;

CREATE TABLE IF NOT EXISTS `cron` (
  `id` bigint(255) unsigned NOT NULL AUTO_INCREMENT,
  `cron` int(10) unsigned NOT NULL,
  `tipologia` smallint(5) unsigned NOT NULL,
  `id_link` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `cron` (`cron`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=2345676 ;

CREATE TABLE IF NOT EXISTS `debug` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `debug` longtext NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=89 ;

CREATE TABLE IF NOT EXISTS `edifici` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `idVillaggio` int(11) NOT NULL,
  `idStruttura` int(11) NOT NULL,
  `status` smallint(6) NOT NULL,
  `livello` smallint(6) NOT NULL,
  `repair` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idStruttura` (`idStruttura`),
  KEY `idVillaggio` (`idVillaggio`),
  KEY `idVillaggio_2` (`idVillaggio`,`idStruttura`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=29569 ;

CREATE TABLE IF NOT EXISTS `faq` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `domanda` longtext NOT NULL,
  `risposta` longtext NOT NULL,
  `idPadre` int(11) NOT NULL,
  `ordine` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=104 ;

CREATE TABLE IF NOT EXISTS `forum` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `idAlleanza` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `def` tinyint(1) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=68 ;

CREATE TABLE IF NOT EXISTS `log` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `testo` longtext NOT NULL,
  `titolo` text NOT NULL,
  `time` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=1375 ;

CREATE TABLE IF NOT EXISTS `log_conversioni` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `idVillaggio` int(11) NOT NULL,
  `time` int(11) NOT NULL,
  `ip` varchar(20) NOT NULL,
  `testo` longtext NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

CREATE TABLE IF NOT EXISTS `log_login` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `idPlayer` int(11) NOT NULL,
  `idUser` int(11) NOT NULL,
  `ip` varchar(16) NOT NULL,
  `info` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `end` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=100952 ;

CREATE TABLE IF NOT EXISTS `log_mem` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `mem` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=9 ;

CREATE TABLE IF NOT EXISTS `log_reminder` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `data` int(11) NOT NULL,
  `idUser` int(11) NOT NULL,
  `type` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=115 ;

CREATE TABLE IF NOT EXISTS `log_truppe` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `idUser` int(10) unsigned NOT NULL,
  `mission` int(10) unsigned NOT NULL,
  `amount` int(10) unsigned NOT NULL,
  `troop_array` text NOT NULL,
  `start` int(10) unsigned NOT NULL,
  `end` int(10) unsigned NOT NULL,
  `s_x` int(10) unsigned NOT NULL,
  `s_y` int(10) unsigned NOT NULL,
  `d_x` int(10) unsigned NOT NULL,
  `d_y` int(10) unsigned NOT NULL,
  `legno` int(10) unsigned NOT NULL,
  `argilla` int(10) unsigned NOT NULL,
  `ferro` int(10) unsigned NOT NULL,
  `pietra` int(10) unsigned NOT NULL,
  `dati` longtext NOT NULL,
  `turno` int(11) NOT NULL,
  `idCoordinato` int(11) NOT NULL,
  `data` int(11) NOT NULL,
  `t_data` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idUser` (`idUser`),
  KEY `s_x` (`s_x`,`s_y`),
  KEY `d_x` (`d_x`,`d_y`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=106379 ;

CREATE TABLE IF NOT EXISTS `mercato` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `v_legno` bigint(20) unsigned NOT NULL DEFAULT '1000',
  `a_legno` bigint(20) unsigned NOT NULL DEFAULT '1000',
  `v_argilla` bigint(20) unsigned NOT NULL DEFAULT '1000',
  `a_argilla` bigint(20) unsigned NOT NULL DEFAULT '1000',
  `v_pietra` bigint(20) unsigned NOT NULL DEFAULT '1000',
  `a_pietra` bigint(20) unsigned NOT NULL DEFAULT '1000',
  `v_ferro` bigint(20) unsigned NOT NULL DEFAULT '1000',
  `a_ferro` bigint(20) unsigned NOT NULL DEFAULT '1000',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=2 ;

CREATE TABLE IF NOT EXISTS `messaggi` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `idSender` int(11) NOT NULL,
  `idTopic` int(11) NOT NULL,
  `time` int(11) NOT NULL,
  `testo` longtext NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=49222 ;

CREATE TABLE IF NOT EXISTS `notify` (
  `idUser` int(11) NOT NULL,
  `idReport` int(11) NOT NULL,
  `idTopic` int(11) NOT NULL,
  `lastRead` int(11) NOT NULL,
  `folder` int(11) NOT NULL,
  PRIMARY KEY (`idUser`,`idReport`,`idTopic`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS `plus` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `idUser` int(11) NOT NULL,
  `tipo` varchar(2) NOT NULL,
  `end` int(11) NOT NULL,
  `info` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=1659 ;

CREATE TABLE IF NOT EXISTS `report` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `testo` longtext NOT NULL,
  `legno` float NOT NULL,
  `ferro` float NOT NULL,
  `argilla` float NOT NULL,
  `pietra` float NOT NULL,
  `capacity` int(11) NOT NULL,
  `numAtt` int(11) NOT NULL,
  `mortiAtt` int(11) NOT NULL,
  `idAttaccante` int(11) NOT NULL,
  `idAttaccanti` longtext NOT NULL,
  `idDifensore` int(11) NOT NULL,
  `idRinforzi` longtext NOT NULL,
  `infoAtt` longtext NOT NULL,
  `infoDif` longtext NOT NULL,
  `infoAll` longtext NOT NULL,
  `idVillDif` int(11) NOT NULL,
  `idVillAtt` int(11) NOT NULL,
  `villAtt` varchar(100) NOT NULL,
  `villDif` varchar(100) NOT NULL,
  `xAtt` int(3) NOT NULL,
  `yAtt` int(3) NOT NULL,
  `xDif` int(3) NOT NULL,
  `yDif` int(3) NOT NULL,
  `tipo` char(1) NOT NULL,
  `titolo` text NOT NULL,
  `time` int(11) NOT NULL,
  `end` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=10881 ;

CREATE TABLE IF NOT EXISTS `ricerche` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `idRicerca` int(10) unsigned NOT NULL,
  `idVillaggio` int(10) unsigned NOT NULL,
  `idUser` int(10) unsigned NOT NULL,
  `livello` int(10) unsigned NOT NULL,
  `status` float unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=3911 ;

CREATE TABLE IF NOT EXISTS `rinforzi` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `idUser` int(10) unsigned NOT NULL,
  `idVillaggio` int(10) unsigned NOT NULL,
  `troop_array` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=3467 ;

CREATE TABLE IF NOT EXISTS `session` (
  `idUser` int(11) NOT NULL,
  `time` int(11) NOT NULL,
  `idLog` int(11) NOT NULL,
  `idPlayer` int(11) NOT NULL,
  PRIMARY KEY (`idUser`,`idPlayer`)
) ENGINE=MEMORY DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS `sitter` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `idUser` int(11) NOT NULL,
  `idPlayer` int(11) NOT NULL,
  `accettato` tinyint(1) NOT NULL,
  `permessi` varchar(255) NOT NULL,
  `lastLogin` int(11) NOT NULL,
  `lastIp` varchar(16) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=380 ;

CREATE TABLE IF NOT EXISTS `spie` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `idUser` int(10) unsigned NOT NULL,
  `s_x` int(10) unsigned NOT NULL,
  `s_y` int(10) unsigned NOT NULL,
  `d_x` int(10) unsigned NOT NULL,
  `d_y` int(10) unsigned NOT NULL,
  `num` int(10) unsigned NOT NULL,
  `mission` varchar(20) NOT NULL,
  `start` int(10) unsigned NOT NULL,
  `end` int(10) unsigned NOT NULL,
  `detMission` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=7939 ;

CREATE TABLE IF NOT EXISTS `stato_spie` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `idUser` int(10) unsigned NOT NULL,
  `x` int(10) unsigned NOT NULL,
  `y` int(10) unsigned NOT NULL,
  `perc` float unsigned NOT NULL,
  `status` int(11) NOT NULL,
  `lastUpdate` varchar(10) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=2018 ;

CREATE TABLE IF NOT EXISTS `topic` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `titolo` varchar(100) NOT NULL,
  `lastMess` int(11) NOT NULL,
  `idLastUser` int(11) NOT NULL,
  `idForum` int(11) NOT NULL,
  `canRead` varchar(100) NOT NULL,
  `numReply` int(5) NOT NULL,
  `idCreatore` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=17601 ;


-- =====================================================================
-- 2) GLOBAL / ACCOUNTS SCHEMA  (osilion_users)
-- =====================================================================

CREATE TABLE IF NOT EXISTS `debug` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `debug` longtext NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=448 ;

CREATE TABLE IF NOT EXISTS `email` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2606 ;

CREATE TABLE IF NOT EXISTS `log` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `testo` text NOT NULL,
  `titolo` text NOT NULL,
  `time` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

CREATE TABLE IF NOT EXISTS `nl_cron_mail` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `titolo` varchar(255) NOT NULL,
  `testo` longtext NOT NULL,
  `idPlayer` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

CREATE TABLE IF NOT EXISTS `paypal_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `time` int(11) NOT NULL,
  `dati` longtext NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=49 ;

CREATE TABLE IF NOT EXISTS `players` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `validato` tinyint(1) NOT NULL,
  `confirm` varchar(10) NOT NULL,
  `lastLogin` int(11) NOT NULL,
  `admin` tinyint(1) NOT NULL,
  `tester` tinyint(1) NOT NULL,
  `supporter` tinyint(1) NOT NULL,
  `nl_info` tinyint(1) NOT NULL DEFAULT '1',
  `nl_server` tinyint(1) NOT NULL DEFAULT '1',
  `new_email` varchar(50) NOT NULL,
  `ref` varchar(255) NOT NULL,
  `register` int(11) NOT NULL,
  `gold` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=1724 ;

CREATE TABLE IF NOT EXISTS `server` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `num` varchar(10) NOT NULL,
  `descrizione` longtext NOT NULL,
  `test` tinyint(1) NOT NULL,
  `multyaccount` tinyint(1) NOT NULL,
  `public_test` tinyint(1) NOT NULL,
  `start` int(11) NOT NULL,
  `ordine` int(11) NOT NULL,
  `versione` varchar(10) NOT NULL,
  `end` tinyint(1) NOT NULL,
  `def` tinyint(1) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=5 ;

CREATE TABLE IF NOT EXISTS `stats_banner` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `banner` varchar(100) NOT NULL,
  `status` varchar(100) NOT NULL,
  `data` int(11) NOT NULL,
  `sid` varchar(100) NOT NULL,
  `idUser` int(11) NOT NULL,
  `ref` varchar(255) NOT NULL,
  `ip` varchar(100) NOT NULL,
  `lastUpdate` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=17952 ;

CREATE TABLE IF NOT EXISTS `stats_iscritti` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `idUser` int(11) NOT NULL,
  `ref` varchar(100) NOT NULL,
  `punti` varchar(10) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2127 ;

CREATE TABLE IF NOT EXISTS `stats_users` (
  `idUser` int(11) NOT NULL,
  `idPlayer` int(11) NOT NULL,
  `lastLogin` int(11) NOT NULL,
  `firstLogin` int(11) NOT NULL,
  `numLogin` int(11) NOT NULL,
  `ref` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

CREATE TABLE IF NOT EXISTS `ticket_msg` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `testo` longtext NOT NULL,
  `sender` int(11) NOT NULL,
  `idTopic` int(11) NOT NULL,
  `data` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=121 ;

CREATE TABLE IF NOT EXISTS `ticket_tipologia` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(255) NOT NULL,
  `adm` varchar(100) NOT NULL,
  `ordine` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=5 ;

CREATE TABLE IF NOT EXISTS `ticket_topic` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `idTipologia` int(11) NOT NULL,
  `userRead` tinyint(1) NOT NULL,
  `adminRead` tinyint(1) NOT NULL,
  `idPlayer` int(11) NOT NULL,
  `server` varchar(3) NOT NULL,
  `email` varchar(255) NOT NULL,
  `data` int(11) NOT NULL,
  `num` int(11) NOT NULL,
  `titolo` varchar(255) NOT NULL,
  `code` varchar(8) NOT NULL,
  `lock_idPlayer` int(11) NOT NULL,
  `lock_date` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=51 ;

CREATE TABLE IF NOT EXISTS `transazioni` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `idUtente` int(10) unsigned NOT NULL,
  `stato` text NOT NULL,
  `prezzo` varchar(20) NOT NULL,
  `dataCreazione` int(10) unsigned NOT NULL,
  `dataConferma` int(10) unsigned NOT NULL,
  `expir` int(11) NOT NULL,
  `dati` longtext NOT NULL,
  `confermata` tinyint(1) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=184 ;

CREATE TABLE IF NOT EXISTS `transazioni_gold` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `idUser` int(11) NOT NULL,
  `idPlayer` int(11) NOT NULL,
  `type` int(11) NOT NULL,
  `rinn` tinyint(1) NOT NULL,
  `server` varchar(100) NOT NULL,
  `time` int(11) NOT NULL,
  `gold_acco` int(11) NOT NULL,
  `gold_serv` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=5911 ;

