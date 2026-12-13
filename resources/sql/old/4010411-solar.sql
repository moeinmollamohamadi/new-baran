DROP TABLE `solar`;
DROP TABLE `sahrayi`;

CREATE TABLE `soil_types`
(
    `id`                BIGINT(11) NOT NULL AUTO_INCREMENT,
    `name`              VARCHAR(250) NOT NULL,
    `heatstroke_effect` FLOAT(8, 5
) NOT NULL , `created_at` DATETIME NULL , `updated_at` DATETIME NULL , PRIMARY KEY (`id`)) ENGINE = InnoDB;
ALTER TABLE `soil_types`
    ADD `factor` FLOAT(8,5) NOT NULL DEFAULT '0' AFTER `name`;

INSERT INTO `soil_types` (`id`, `name`, `factor`, `heatstroke_effect`, `created_at`, `updated_at`)
VALUES (NULL, 'شنی', '0.60', '0.400', NULL, NULL);
INSERT INTO `soil_types` (`id`, `name`, `factor`, `heatstroke_effect`, `created_at`, `updated_at`)
VALUES (NULL, 'شني لومي', '0.588', '0.412', NULL, NULL);
INSERT INTO `soil_types` (`id`, `name`, `factor`, `heatstroke_effect`, `created_at`, `updated_at`)
VALUES (NULL, 'لومی شنی', '0.566', '0.434', NULL, NULL);
INSERT INTO `soil_types` (`id`, `name`, `factor`, `heatstroke_effect`, `created_at`, `updated_at`)
VALUES (NULL, 'لومی', '0.544', '0.456', NULL, NULL);
INSERT INTO `soil_types` (`id`, `name`, `factor`, `heatstroke_effect`, `created_at`, `updated_at`)
VALUES (NULL, 'لومی سیلتی', '0.522', '0.478', NULL, NULL);
INSERT INTO `soil_types` (`id`, `name`, `factor`, `heatstroke_effect`, `created_at`, `updated_at`)
VALUES (NULL, 'سیلتی', '0.50', '0.500', NULL, NULL);
INSERT INTO `soil_types` (`id`, `name`, `factor`, `heatstroke_effect`, `created_at`, `updated_at`)
VALUES (NULL, 'لومی رسی', '0.488', '0.512', NULL, NULL);
INSERT INTO `soil_types` (`id`, `name`, `factor`, `heatstroke_effect`, `created_at`, `updated_at`)
VALUES (NULL, 'لومی رسی سیلتی', '0.466', '0.521', NULL, NULL);
INSERT INTO `soil_types` (`id`, `name`, `factor`, `heatstroke_effect`, `created_at`, `updated_at`)
VALUES (NULL, 'رسی شنی', '0.444', '0.534', NULL, NULL);
INSERT INTO `soil_types` (`id`, `name`, `factor`, `heatstroke_effect`, `created_at`, `updated_at`)
VALUES (NULL, 'رسی سیلتی', '0.422', '0.556', NULL, NULL);
INSERT INTO `soil_types` (`id`, `name`, `factor`, `heatstroke_effect`, `created_at`, `updated_at`)
VALUES (NULL, 'رسی', '0.422', '0.600', NULL, NULL);

ALTER TABLE `pieces`
    ADD `soil_type_id` BIGINT(11) NULL AFTER `field`, ADD `soil_name` VARCHAR(250) NULL AFTER `soil_type_id`, ADD `soil_factor` FLOAT(8,5) NULL AFTER `soil_name`, ADD `soil_heatstroke_effect` FLOAT(8,5) NULL AFTER `soil_factor`;

