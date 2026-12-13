ALTER TABLE `files` CHANGE `address` `address` VARCHAR (191) CHARACTER SET utf8 COLLATE utf8_persian_ci NOT NULL, CHANGE `scope` `scope` VARCHAR (191) CHARACTER SET utf8 COLLATE utf8_persian_ci NULL DEFAULT NULL, CHANGE `driver` `driver` VARCHAR (191) CHARACTER SET utf8 COLLATE utf8_persian_ci NOT NULL, CHANGE `type` `type` VARCHAR (191) CHARACTER SET utf8 COLLATE utf8_persian_ci NOT NULL;
ALTER TABLE `files` DROP `type`;
ALTER TABLE `owners`
    ADD `nafaghe_file_id` BIGINT(11) UNSIGNED NULL AFTER `ScanNafagheAdd`;
