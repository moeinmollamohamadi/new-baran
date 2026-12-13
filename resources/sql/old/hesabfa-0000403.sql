START TRANSACTION;

CREATE TABLE `hesabfa_contacts`
(
    `identification`     bigint(20) UNSIGNED NOT NULL,
    `Id`                 bigint(20) UNSIGNED NOT NULL,
    `Code`               varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
    `Name`               varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
    `Company`            varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `FirstName`          varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `LastName`           varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `ContactType`        int(11) NOT NULL,
    `NationalCode`       varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `EconomicCode`       varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `RegistrationNumber` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `Address`            text COLLATE utf8mb4_unicode_ci         DEFAULT NULL,
    `Country`            varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `City`               varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `State`              varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `PostalCode`         varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `Phone`              varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `Fax`                varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `Mobile`             varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `Email`              varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `ContactEmail`       varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `Website`            varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `RegistrationDate`   datetime                                DEFAULT NULL,
    `Note`               text COLLATE utf8mb4_unicode_ci         DEFAULT NULL,
    `SharePercent`       double(8, 2
) NOT NULL DEFAULT 0.00,
  `Liability` double(8,2) NOT NULL DEFAULT 0.00,
  `Credits` double(14,2) NOT NULL DEFAULT 0.00,
  `ContactCredit` double(14,2) NOT NULL DEFAULT 0.00,
  `IsShareHolder` tinyint(1) NOT NULL DEFAULT 0,
  `IsCustomer` tinyint(1) NOT NULL DEFAULT 0,
  `IsVendor` tinyint(1) NOT NULL DEFAULT 0,
  `Active` tinyint(1) NOT NULL DEFAULT 1,
  `Tag` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `HesabfaKey` bigint(20) NOT NULL,
  `NodeId` bigint(20) NOT NULL,
  `NodeName` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `NodeFamily` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE `hesabfa_invoices`
(
    `identification`         bigint(20) UNSIGNED NOT NULL,
    `Id`                     bigint(20) UNSIGNED NOT NULL,
    `InvoiceType`            int(11) NOT NULL,
    `Number`                 varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
    `Reference`              varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `Date`                   date                                    NOT NULL,
    `DueDate`                date                                    DEFAULT NULL,
    `ContactTitle`           varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
    `ContactCode`            varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
    `Sum`                    int(11) NOT NULL,
    `Payable`                int(11) NOT NULL,
    `Paid`                   int(11) NOT NULL,
    `Rest`                   int(11) NOT NULL,
    `Freight`                int(11) NOT NULL,
    `Note`                   text COLLATE utf8mb4_unicode_ci         DEFAULT NULL,
    `Sent`                   tinyint(1) NOT NULL DEFAULT 0,
    `Returned`               tinyint(1) NOT NULL DEFAULT 0,
    `Status`                 int(11) NOT NULL DEFAULT 0,
    `WarehouseReceiptStatus` int(11) NOT NULL DEFAULT 0,
    `Project`                varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `SalesmanCode`           varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `Tag`                    varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `created_at`             timestamp NULL DEFAULT NULL,
    `updated_at`             timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE `hesabfa_invoice_items`
(
    `id`            bigint(20) UNSIGNED NOT NULL,
    `ItemId`        bigint(20) UNSIGNED NOT NULL,
    `InvoiceId`     bigint(20) UNSIGNED NOT NULL,
    `ItemCode`      varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
    `InvoiceNumber` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
    `RowNumber`     int(11) DEFAULT NULL,
    `Description`   varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
    `Unit`          varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
    `Quantity`      int(11) NOT NULL,
    `UnitPrice`     int(11) NOT NULL,
    `Sum`           int(11) NOT NULL,
    `Discount`      int(11) NOT NULL,
    `Tax`           int(11) NOT NULL,
    `TotalAmount`   int(11) NOT NULL,
    `created_at`    timestamp NULL DEFAULT NULL,
    `updated_at`    timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE `hesabfa_items`
(
    `identification` bigint(20) UNSIGNED NOT NULL,
    `Id`             bigint(20) UNSIGNED NOT NULL,
    `Code`           varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
    `Name`           varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
    `Barcode`        varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `Unit`           varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `Stock`          int(11) NOT NULL DEFAULT 0,
    `ItemType`       int(11) NOT NULL,
    `BuyPrice`       int(11) NOT NULL DEFAULT 0,
    `SellPrice`      int(11) NOT NULL DEFAULT 0,
    `PurchasesTitle` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `SalesTitle`     varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `Active`         tinyint(1) DEFAULT NULL,
    `ProductCode`    int(11) DEFAULT NULL,
    `NodeId`         int(11) DEFAULT NULL,
    `NodeName`       varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `NodeFamily`     varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `Tag`            varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `Description`    text COLLATE utf8mb4_unicode_ci         DEFAULT NULL,
    `created_at`     timestamp NULL DEFAULT NULL,
    `updated_at`     timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


ALTER TABLE `hesabfa_contacts`
    ADD PRIMARY KEY (`identification`),
  ADD UNIQUE KEY `hesabfa_contacts_code_unique` (`Code`);

--
-- Indexes for table `hesabfa_invoices`
--
ALTER TABLE `hesabfa_invoices`
    ADD PRIMARY KEY (`identification`),
  ADD UNIQUE KEY `hesabfa_invoices_number_unique` (`Number`);

--
-- Indexes for table `hesabfa_invoice_items`
--
ALTER TABLE `hesabfa_invoice_items`
    ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hesabfa_items`
--
ALTER TABLE `hesabfa_items`
    ADD PRIMARY KEY (`identification`),
  ADD UNIQUE KEY `hesabfa_items_code_unique` (`Code`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `hesabfa_contacts`
--
ALTER TABLE `hesabfa_contacts`
    MODIFY `identification` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `hesabfa_invoices`
--
ALTER TABLE `hesabfa_invoices`
    MODIFY `identification` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `hesabfa_invoice_items`
--
ALTER TABLE `hesabfa_invoice_items`
    MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `hesabfa_items`
--
ALTER TABLE `hesabfa_items`
    MODIFY `identification` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;
