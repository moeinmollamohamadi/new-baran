ALTER TABLE `holewinds` ADD `is_api` TINYINT NOT NULL DEFAULT '0' COMMENT 'داده ازapiهست یا از دستگاه ' AFTER `Time`;
ALTER TABLE `holetemps` ADD `is_api` TINYINT NOT NULL DEFAULT '0' COMMENT 'داده ازapiهست یا از دستگاه ' AFTER `Time`;
ALTER TABLE `holerotobats` ADD `is_api` TINYINT NOT NULL DEFAULT '0' COMMENT 'داده ازapiهست یا از دستگاه ' AFTER `Time`;
