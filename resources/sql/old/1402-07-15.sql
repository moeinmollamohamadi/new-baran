ALTER TABLE `agriculs` CHANGE `center_code` `center_code` VARCHAR(200) CHARACTER SET utf8 COLLATE utf8_persian_ci NULL DEFAULT NULL;
UPDATE `agriculs` SET `center_code`=Null WHERE 1;