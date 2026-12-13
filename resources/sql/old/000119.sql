begin
transaction;

DELETE
FROM `listrequests`
WHERE `reqtypeid` is null;
DELETE
FROM `listrequests`
WHERE `owid` is null
   or `hid` is null;
ALTER TABLE `listrequests` CHANGE `reqtypeid` `reqtypeid` INT NOT NULL;
ALTER TABLE `listrequests` CHANGE `owid` `owid` INT NOT NULL, CHANGE `hid` `hid` INT NOT NULL;



commit;
