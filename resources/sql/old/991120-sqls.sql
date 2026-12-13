ALTER TABLE `agents`
DROP
`HoleAddress`;

ALTER TABLE `holes`
    ADD `is_active` BOOLEAN NOT NULL DEFAULT TRUE AFTER `need_refresh`;

ALTER TABLE `holes`
DROP
`adv_telgoya`,
  DROP
`adv_broshor`,
  DROP
`adv_call`,
  DROP
`adv_email`,
  DROP
`adv_live`,
  DROP
`adv_loc`,
  DROP
`adv_sms`,
  DROP
`adv_frind`,
  DROP
`adv_fax`;
