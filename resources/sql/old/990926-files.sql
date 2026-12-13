ALTER TABLE `files`
    ADD `type` VARCHAR(20) NOT NULL DEFAULT 'image' AFTER `driver`;
