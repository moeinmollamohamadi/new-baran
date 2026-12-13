DELETE
FROM `bargh_ticket`
WHERE 1;
ALTER TABLE `bargh_ticket` CHANGE `from_date` `from_date` DATETIME NULL DEFAULT NULL, CHANGE `to_date` `to_date` DATETIME NULL DEFAULT NULL;
ALTER TABLE `bargh_ticket` CHANGE `payment_deadline` `payment_deadline` DATETIME NULL DEFAULT NULL COMMENT 'مهلت پرداخت';
