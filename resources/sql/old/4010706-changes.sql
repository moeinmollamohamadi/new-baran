RENAME
TABLE `items` TO `system_invoice_items`;
ALTER TABLE `users` DROP `last_login`;
ALTER TABLE `users`
    ADD `hesabfa_code` VARCHAR(255) NULL AFTER `notifications_config`;
ALTER TABLE `invoices`
    ADD `hesabfa_code` VARCHAR(255) NULL AFTER `user_id`;
ALTER TABLE `invoice_items`
    ADD `item_type` INT NOT NULL DEFAULT '1' AFTER `type`;
ALTER TABLE `system_invoice_items` CHANGE `sale_price` `sell_price` INT (11) NOT NULL;
ALTER TABLE `system_invoice_items`
    ADD `item_type` INT NOT NULL DEFAULT '1' AFTER `id`;
ALTER TABLE `invoice_items`
    ADD `hesabfa_code` VARCHAR(255) NULL AFTER `item_id`;
ALTER TABLE `invoices` CHANGE `hesabfa_code` `hesabfa_number` VARCHAR (255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL;
ALTER TABLE `invoices`
    ADD `type` INT NOT NULL AFTER `hesabfa_number`;
ALTER TABLE `invoices`
    ADD `hesabfa_id` INT(20) NOT NULL AFTER `user_id`;
ALTER TABLE `system_invoice_items`
    ADD `hesabfa_code` VARCHAR(255) NULL AFTER `id`;
