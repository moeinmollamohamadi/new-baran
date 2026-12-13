DELETE
FROM `listrequests`
WHERE (select id from owners where id = listrequests.owid) is null;
