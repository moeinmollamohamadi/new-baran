




CREATE TABLE `baran`.`grow_level_services` (`id` INT NOT NULL AUTO_INCREMENT , `name` VARCHAR(255) NOT NULL , `title` VARCHAR(255) NOT NULL , `enabled` BOOLEAN NOT NULL DEFAULT TRUE , PRIMARY KEY (`id`)) ENGINE = InnoDB;

INSERT INTO `grow_level_services` (`id`, `name`, `title`, `enabled`) VALUES (NULL, 'weekly_low_temp_frostbite_forecast', 'پیش بینی سرمازدگی بهاره هفتگی', '1');
INSERT INTO `grow_level_services` (`id`, `name`, `title`, `enabled`) VALUES (NULL, 'daily_low_temp_frostbite_forecast', 'پیش بینی سرمازدگی روزانه', '1');
INSERT INTO `grow_level_services` (`id`, `name`, `title`, `enabled`) VALUES (NULL, 'daily_low_temp_frostbite_damage_forecast', 'پیش بینی خسارت سرمازدگی روزانه', '1');

INSERT INTO `grow_level_services` (`id`, `name`, `title`, `enabled`) VALUES (NULL, 'daily_empirical_frostbite_forecast', 'پیش بینی سرمازدگی تجربی روزانه', '1');
INSERT INTO `grow_level_services` (`id`, `name`, `title`, `enabled`) VALUES (NULL, 'daily_empirical_heatstroke_forecast', 'پیش بینی گرمازدگی تجربی روزانه', '1');


