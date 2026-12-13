CREATE TABLE `pest_reports`
(
    `id`         int(11) UNSIGNED NOT NULL,
    `pest_id`    int(11) UNSIGNED NOT NULL,
    `owner_id`   int(11) UNSIGNED NOT NULL,
    `piece_id`   int(11) UNSIGNED NOT NULL,
    `hole_id`    int(11) UNSIGNED NOT NULL,
    `location`   point    NOT NULL,
    `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

