ALTER TABLE `holes`
    ADD `township_id` INT(11) NULL AFTER `City`;
ALTER TABLE `holes`
    ADD `video_file_id` INT(11) NOT NULL DEFAULT '0' AFTER `Video_Metric_File_Name`;

