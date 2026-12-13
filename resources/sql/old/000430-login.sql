transaction
begin;

ALTER TABLE `users`
DROP
`password_owner`,
  DROP
`password_admin`,
  DROP
`password_api`;

commit;
