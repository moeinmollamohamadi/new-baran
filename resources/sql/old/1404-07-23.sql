UPDATE `setting_notifications`
SET
    `title` = 'نیاز آبی',
    `type` = 'warning',
    `push_at` = 'now',
    `sms_at` = 'now',
    `call_at` = '14:00:00',
    `push_at_default` = 'now',
    `sms_at_default` = 'now',
    `call_at_default` = '14:00:00'
WHERE `code` = '2001';
UPDATE `setting_notifications`
SET
    `title` = 'نوبت آبیاری',
    `type` = 'warning',
    `push_at` = 'now',
    `sms_at` = 'now',
    `call_at` = '19:00:00',
    `push_at_default` = 'now',
    `sms_at_default` = 'now',
    `call_at_default` = '19:00:00'
WHERE `code` = '2002';
-- ===============================
-- Update existing notifications (2003–2017)
-- ===============================

UPDATE `setting_notifications`
SET
    `title` = 'تقسیم حق ابه',
    `type` = 'info',
    `push_at` = 'now',
    `sms_at` = 'now',
    `call_at` = NULL,
    `push_at_default` = 'now',
    `sms_at_default` = 'now',
    `call_at_default` = NULL,
    `disabled` = 0
WHERE `code` = '2003';

UPDATE `setting_notifications`
SET
    `title` = 'بهترین زمان آبیاری',
    `type` = 'info',
    `push_at` = 'now',
    `sms_at` = 'now',
    `call_at` = NULL,
    `push_at_default` = 'now',
    `sms_at_default` = 'now',
    `call_at_default` = NULL,
    `disabled` = 0
WHERE `code` = '2004';

UPDATE `setting_notifications`
SET
    `title` = 'انتظار محصول',
    `type` = 'info',
    `push_at` = 'now',
    `sms_at` = 'now',
    `call_at` = NULL,
    `push_at_default` = 'now',
    `sms_at_default` = 'now',
    `call_at_default` = NULL,
    `disabled` = 0
WHERE `code` = '2006';

UPDATE `setting_notifications`
SET
    `title` = 'گزارش هفتگی',
    `type` = 'info',
    `push_at` = 'now',
    `sms_at` = 'now',
    `call_at` = NULL,
    `push_at_default` = 'now',
    `sms_at_default` = 'now',
    `call_at_default` = NULL,
    `disabled` = 0
WHERE `code` = '2008';

UPDATE `setting_notifications`
SET
    `title` = 'هشدار سرمازدگی',
    `type` = 'warning',
    `push_at` = 'now',
    `sms_at` = 'now',
    `call_at` = '00:30:00',
    `push_at_default` = 'now',
    `sms_at_default` = 'now',
    `call_at_default` = '00:30:00',
    `disabled` = 0
WHERE `code` = '2009';

UPDATE `setting_notifications`
SET
    `title` = 'پیش بینی سرمازدگی',
    `type` = 'warning',
    `push_at` = 'now',
    `sms_at` = 'now',
    `call_at` = '20:30:00',
    `push_at_default` = 'now',
    `sms_at_default` = 'now',
    `call_at_default` = '20:30:00',
    `disabled` = 0
WHERE `code` = '2010';

UPDATE `setting_notifications`
SET
    `title` = 'پیش بینی سرمازدگی هوش مصنوعی',
    `type` = 'warning',
    `push_at` = 'now',
    `sms_at` = 'now',
    `call_at` = NULL,
    `push_at_default` = 'now',
    `sms_at_default` = 'now',
    `call_at_default` = NULL,
    `disabled` = 0
WHERE `code` = '2011';

UPDATE `setting_notifications`
SET
    `title` = 'هشدار خسارت سرمازدگی 10 %',
    `type` = 'warning',
    `push_at` = 'now',
    `sms_at` = 'now',
    `call_at` = NULL,
    `push_at_default` = 'now',
    `sms_at_default` = 'now',
    `call_at_default` = NULL,
    `disabled` = 0
WHERE `code` = '2012';

UPDATE `setting_notifications`
SET
    `title` = 'هشدار خسارت سرمازدگی 70 %',
    `type` = 'warning',
    `push_at` = 'now',
    `sms_at` = 'now',
    `call_at` = NULL,
    `push_at_default` = 'now',
    `sms_at_default` = 'now',
    `call_at_default` = NULL,
    `disabled` = 0
WHERE `code` = '2013';

UPDATE `setting_notifications`
SET
    `title` = 'نیاز سرمایی زیر 0',
    `type` = 'info',
    `push_at` = 'now',
    `sms_at` = 'now',
    `call_at` = NULL,
    `push_at_default` = 'now',
    `sms_at_default` = 'now',
    `call_at_default` = NULL,
    `disabled` = 0
WHERE `code` = '2014';

UPDATE `setting_notifications`
SET
    `title` = 'هشدار کمبود نیاز سرمایی',
    `type` = 'warning',
    `push_at` = 'now',
    `sms_at` = 'now',
    `call_at` = NULL,
    `push_at_default` = 'now',
    `sms_at_default` = 'now',
    `call_at_default` = NULL,
    `disabled` = 0
WHERE `code` = '2015';

UPDATE `setting_notifications`
SET
    `title` = 'پیش بینی باران فردا',
    `type` = 'warning',
    `push_at` = 'now',
    `sms_at` = 'now',
    `call_at` = NULL,
    `push_at_default` = 'now',
    `sms_at_default` = 'now',
    `call_at_default` = NULL,
    `disabled` = 0
WHERE `code` = '2016';

UPDATE `setting_notifications`
SET
    `title` = 'پیش بینی باد فردا',
    `type` = 'warning',
    `push_at` = 'now',
    `sms_at` = 'now',
    `call_at` = NULL,
    `push_at_default` = 'now',
    `sms_at_default` = 'now',
    `call_at_default` = NULL,
    `disabled` = 0
WHERE `code` = '2017';

UPDATE `setting_notifications`
SET
    `title` = 'تغییرنوبت آبیاری کشاورز',
    `type` = 'warning',
    `push_at` = 'now',
    `sms_at` = 'now',
    `call_at` = NULL,
    `push_at_default` = '16:00:00',
    `sms_at_default` = '16:00:00',
    `call_at_default` = '16:00:00',
    `disabled` = 0
WHERE `code` = '2005';

UPDATE `setting_notifications`
SET
    `title` = 'تعیین مرحله رشد',
    `type` = 'warning',
    `push_at` = 'now',
    `sms_at` = 'now',
    `call_at` = NULL,
    `push_at_default` = '11:00:00',
    `sms_at_default` = '11:00:00',
    `call_at_default` = '11:00:00',
    `disabled` = 0
WHERE `code` = '2054';
INSERT INTO `setting_notifications` (
    `code`,
    `title`,
    `type`,
    `push_at`,
    `sms_at`,
    `call_at`,
    `push_at_default`,
    `sms_at_default`,
    `call_at_default`,
    `disabled`
) VALUES (
             '2057',
             ' زمان برداشت',
             'warning',
             'now',
             'now',
             NULL,
             '10:00:00',
             '10:00:00',
             '10:00:00',
             0
         );

-- =======================================
-- Insert or Update Notifications (2003–2034)
-- =======================================

INSERT INTO `setting_notifications`
(`code`, `title`, `type`, `push_at`, `sms_at`, `call_at`,
 `push_at_default`, `sms_at_default`, `call_at_default`, `disabled`)
VALUES
    ('2018', 'هشدار نوسانات جوی', 'warning', 'now', 'now', NULL, 'now', 'now', NULL, 0),
    ('2019', 'هشدار افتاب سوختگی', 'warning', 'now', 'now', NULL, 'now', 'now', NULL, 0),
    ('2020', 'هشدار گرمازدگی', 'warning', 'now', 'now', NULL, 'now', 'now', NULL, 0),
    ('2021', 'خسارت گرمازدگی(کشاورز)', 'warning', 'now', 'now', NULL, 'now', 'now', NULL, 0),
    ('2022', 'خسارت گرمازدگی(کارشناس)', 'warning', 'now', 'now', NULL, 'now', 'now', NULL, 0),
    ('2023', 'گزارش تغییرمرحله رشد', 'warning', 'now', 'now', NULL, 'now', 'now', NULL, 0),
    ('2024', 'تعیین مرحله رشد', 'warning', 'now', 'now', NULL, 'now', 'now', NULL, 0),
    ('2025', 'خسارت ریزش جوانه(کشاورز)', 'warning', 'now', 'now', NULL, 'now', 'now', NULL, 0),
    ('2026', 'خسارت ریزش جوانه(کارشناس)', 'warning', 'now', 'now', NULL, 'now', 'now', NULL, 0),
    ('2027', 'زمان برداشت', 'warning', 'now', 'now', NULL, 'now', 'now', NULL, 0),
    ('2028', 'عدم سم پاشی', 'warning', 'now', 'now', NULL, 'now', 'now', NULL, 0),
    ('2029', '10% افت سابقه دار', 'warning', 'now', 'now', NULL, 'now', 'now', NULL, 0),
    ('2030', '25 %پیش بینی طغیان آفت GDD', 'warning', 'now', 'now', NULL, 'now', 'now', NULL, 0),
    ('2031', 'هشدار پوکی', 'warning', 'now', 'now', NULL, 'now', 'now', NULL, 0),
    ('2032', 'هشدار لکه پوست استخوانی', 'warning', 'now', 'now', NULL, 'now', 'now', NULL, 0),
    ('2034', 'هشدار کاهش محصول', 'warning', 'now', 'now', NULL, 'now', 'now', NULL, 0)
    AS new
ON DUPLICATE KEY UPDATE
                     `title` = new.`title`,
                     `type` = new.`type`,
                     `push_at` = new.`push_at`,
                     `sms_at` = new.`sms_at`,
                     `call_at` = new.`call_at`,
                     `push_at_default` = new.`push_at_default`,
                     `sms_at_default` = new.`sms_at_default`,
                     `call_at_default` = new.`call_at_default`,
                     `disabled` = 0;
