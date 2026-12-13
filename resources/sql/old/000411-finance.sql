begin
transaction;

CREATE TABLE `invoice_items`
(
    `id`         INT(11) UNSIGNED NOT NULL,
    `user_id`    INT(11) UNSIGNED NOT NULL,
    `invoice_id` INT(11) UNSIGNED NULL,
    `item_id`    INT UNSIGNED NULL,
    `title`      VARCHAR(255) NOT NULL,
    `unit`       VARCHAR(255) NOT NULL,
    `quantity`   INT(11) NOT NULL,
    `unit_price` INT(11) NOT NULL,
    `discount`   INT(11) NOT NULL,
    `tax`        INT(11) NOT NULL,
    `created_at` DATETIME     NOT NULL,
    `updated_at` DATETIME     NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE = InnoDB;

ALTER TABLE `invoice_items`
    ADD `type` INT NOT NULL AFTER `item_id`;

CREATE TABLE `invoices`
(
    `id`         INT(11) UNSIGNED NOT NULL,
    `user_id`    INT(11) UNSIGNED NOT NULL,
    `status`     INT      NOT NULL,
    `freight`    INT(11) NOT NULL DEFAULT '0',
    `payable`    INT(11) NOT NULL,
    `rest`       INT(11) NOT NULL,
    `paid`       INT(11) NOT NULL DEFAULT '0',
    `note`       TEXT NULL,
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE = InnoDB;

CREATE TABLE `items`
(
    `id`         INT(11) UNSIGNED NOT NULL,
    `title`      VARCHAR(255) NOT NULL,
    `unit`       VARCHAR(255) NOT NULL,
    `buy_rice`   INT(11) NOT NULL,
    `sale_price` INT(11) NOT NULL,
    `quantity`   INT(11) NOT NULL DEFAULT '0',
    `created_at` DATETIME     NOT NULL,
    `updated_at` DATETIME     NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE = InnoDB;

LTER
TABLE `items` ADD `discount` FLOAT(3,2) NOT NULL DEFAULT '0' AFTER `updated_at`, ADD `tax` FLOAT(3,2) NOT NULL DEFAULT '0' AFTER `discount`;

INSERT INTO `items` (`id`, `title`, `unit`, `buy_rice`, `sale_price`, `quantity`, `created_at`, `updated_at`,
                     `discount`, `tax`)
VALUES ('1', 'ثبت توصیه', 'عدد', '20000', '0', '0', '2021-07-02 13:47:28.000000', '2021-07-02 13:47:28.000000', '0.00',
        '0.00'),
       ('2', 'ثبت آموزش', 'عدد', '50000', '0', '0', '2021-07-02 13:47:28.000000', '2021-07-02 13:47:28.000000', '0.00',
        '0.00');
INSERT INTO `items` (`id`, `title`, `unit`, `buy_rice`, `sale_price`, `quantity`, `created_at`, `updated_at`,
                     `discount`, `tax`)
VALUES ('3', 'ثبت پیش بینی تخصصی', 'عدد', '30000', '0', '0', '2021-07-02 13:49:21.000000', '2021-07-02 13:49:21.000000',
        '0.00', '0.00'),
       ('4', 'ثبت پیش بینی عمومی', 'عدد', '30000', '0', '0', '2021-07-02 13:49:21.000000', '2021-07-02 13:49:21.000000',
        '0.00', '0.00');

ALTER TABLE `items` CHANGE `id` `id` INT (11) UNSIGNED NOT NULL AUTO_INCREMENT;
ALTER TABLE `invoice_items` CHANGE `id` `id` INT (11) UNSIGNED NOT NULL AUTO_INCREMENT;
ALTER TABLE `invoices` CHANGE `id` `id` INT (11) UNSIGNED NOT NULL AUTO_INCREMENT;

ALTER TABLE `items` CHANGE `buy_rice` `buy_price` INT (11) NOT NULL;

DROP TABLE `hesabfa_contacts`, `hesabfa_invoices`, `hesabfa_invoice_items`, `hesabfa_items`, `local_hesabfa_invoice_items`;

commit;
