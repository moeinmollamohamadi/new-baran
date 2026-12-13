CREATE TABLE `pest_possibility_history`
(
    `id`          bigint(11) UNSIGNED NOT NULL,
    `hole_id`     bigint(11) NOT NULL,
    `pest_id`     bigint(11) NOT NULL,
    `product_id`  int(11) UNSIGNED NOT NULL,
    `possibility` float(12, 3
) NOT NULL,
  `date` datetime NOT NULL DEFAULT current_timestamp(),
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

UPDATE pest_gdd_history
SET gdd =0
WHERE gdd < 0;

INSERT INTO `grow_level_services` (`id`, `name`, `title`, `enabled`) VALUES (NULL, 'daily_pest_by_gdd_alert', 'هشدار طغیان آفت روزانه', '1'), (NULL, 'weekly_pest_by_gdd_alert', 'هشدار طغیان آفات هفتگی', '1');
INSERT INTO `grow_level_services` (`id`, `name`, `title`, `enabled`) VALUES (NULL, 'daily_pest_report_alert', 'هشدار سابقه آفت روزانه', '1');
