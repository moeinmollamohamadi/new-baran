ALTER TABLE `holes`
    ADD `gif_text` TEXT NULL AFTER `gif_file_id`;
ALTER TABLE `holes` DROP `Gif_File_Name`;
