ALTER TABLE `advice_owner_accept`
    ADD `like` TINYINT NOT NULL DEFAULT '1' AFTER `advice_id`;
ALTER TABLE `forecast_public_owner_accept`
    ADD `like` TINYINT NOT NULL DEFAULT '1' AFTER `forecast_p_id`;
ALTER TABLE `forecast_technical_owner_accept`
    ADD `like` TINYINT NULL DEFAULT '1' AFTER `forecast_t_id`;
