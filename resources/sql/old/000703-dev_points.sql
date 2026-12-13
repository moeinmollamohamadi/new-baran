ALTER TABLE `dev_points`
DROP
`date`,
  DROP
`time`;

ALTER TABLE `dev_points` CHANGE `hid` `hole_id` BIGINT(11) UNSIGNED NOT NULL;
RENAME
TABLE `dev_points` TO `dew_points`;

ALTER TABLE `dew_points`
    ADD `timestamp` BIGINT UNSIGNED NULL AFTER `value`, ADD INDEX `dew_point_timestamp_index` (`timestamp`);
