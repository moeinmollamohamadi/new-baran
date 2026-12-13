ALTER TABLE `agents` CHANGE `Name_Lname` `Name_Lname` VARCHAR (255) CHARACTER SET utf8 COLLATE utf8_persian_ci NOT NULL, CHANGE `Mobile` `Mobile` VARCHAR (255) CHARACTER SET utf8 COLLATE utf8_persian_ci NOT NULL, CHANGE `IsActive` `is_active` TINYINT NOT NULL DEFAULT '1';


ALTER TABLE `agents`
DROP
`HashedPass`,
  DROP
`Salt`;
