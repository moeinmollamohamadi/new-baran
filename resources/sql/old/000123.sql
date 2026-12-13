begin
transaction ;

UPDATE `agriculs`
SET `created_at` = NULL
WHERE `agriculs`.`id` = 1;
ALTER TABLE `agriculs`
    ADD `township_id` BIGINT(11) NOT NULL DEFAULT '0' AFTER `Ostan`;

commit;
