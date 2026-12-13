CREATE TABLE `pest_history`
(
    `id`         INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `pest_id`    INT(11) UNSIGNED NOT NULL,
    `owner_id`   INT(11) UNSIGNED NOT NULL,
    `piece_id`   INT(11) UNSIGNED NOT NULL,
    `hole_id`    INT(11) UNSIGNED NOT NULL,
    `location`   POINT    NOT NULL,
    `created_at` DATETIME NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE = InnoDB;

RENAME
TABLE `pest_history` TO `pest_acceptances`;
ALTER TABLE `pest_acceptances` CHANGE `owner_id` `agricul_id` INT (11) UNSIGNED NOT NULL;
ALTER TABLE `pest_acceptances`
    ADD `confirmed_at` DATETIME NULL AFTER `created_at`;
ALTER TABLE `pest_acceptances`
    ADD `acceptor_admin_id` INT(11) UNSIGNED NULL AFTER `agricul_id`;
