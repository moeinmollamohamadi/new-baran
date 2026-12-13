CREATE TABLE `local_hesabfa_invoice_items`
(
    `Id`          bigint(20) UNSIGNED NOT NULL,
    `InvoiceType` int(11) NOT NULL,
    `ItemCode`    varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
    `ContactCode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
    `Description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
    `Unit`        varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
    `Quantity`    int(11) NOT NULL,
    `UnitPrice`   int(11) NOT NULL,
    `Sum`         int(11) NOT NULL,
    `Discount`    int(11) NOT NULL,
    `Tax`         int(11) NOT NULL,
    `created_at`  timestamp NULL DEFAULT NULL,
    `updated_at`  timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `local_hesabfa_invoice_items`
    ADD PRIMARY KEY (`Id`);
