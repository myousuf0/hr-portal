CREATE TABLE IF NOT EXISTS `sales` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `month` TINYINT NOT NULL,
  `year` INT NOT NULL,
  `dollar_amount` DECIMAL(12,2) NOT NULL DEFAULT 0,
  `commission_rate` DECIMAL(5,2) NOT NULL DEFAULT 0,
  `commission_earned` DECIMAL(12,2) NOT NULL DEFAULT 0,
  `submitted_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_sales_user_month` (`user_id`,`month`,`year`),
  CONSTRAINT `fk_sales_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO `settings` (`key`,`value`) VALUES ('sales_commission_percent','10')
  ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);