-- =====================================================================
-- HR PORTAL - STATIC SEED DATA (roles, departments, holidays, settings)
-- NOTE: users & leave balances are seeded via database/seed.php
--       (bcrypt hashes must be generated at runtime).
-- =====================================================================
USE `hr_portal`;

INSERT INTO `roles` (`name`,`label`,`permissions_json`) VALUES
 ('super_admin','Super Admin','["*"]'),
 ('boss','Boss / CEO','["dashboard","leaves.approve","announcements","reports","birthday"]'),
 ('hr','HR Manager','["employees","leaves.manage","attendance","reports","birthday","announcements","documents"]'),
 ('employee','Employee','["dashboard","leaves.apply","attendance","birthday","announcements"]');

INSERT INTO `departments` (`name`,`head_id`) VALUES
 ('Management', NULL), ('Human Resources', NULL), ('Engineering', NULL),
 ('Sales', NULL), ('Marketing', NULL), ('Finance', NULL), ('Operations', NULL);

INSERT INTO `settings` (`key`,`value`) VALUES
 ('company_name','MultiSoft Pvt Ltd'),
 ('company_logo',''),
 ('working_days','Mon,Tue,Wed,Thu,Fri'),
 ('work_start','09:00'),
 ('work_end','18:00'),
 ('lateness_threshold_minutes','15'),
 ('leave_reset_day','01-01'),
 ('currency','Rs'),
 ('leave_sick','10'),
 ('leave_annual','10'),
 ('leave_casual','10'),
 ('smtp_host',''),
 ('smtp_port','587'),
 ('smtp_user',''),
 ('smtp_pass','');

INSERT INTO `holidays` (`name`,`date`) VALUES
 ('New Year''s Day', '2025-01-01'),
 ('Pakistan Day', '2025-03-23'),
 ('Eid ul-Fitr', '2025-04-01'),
 ('Labour Day', '2025-05-01'),
 ('Eid ul-Adha', '2025-06-07'),
 ('Independence Day', '2025-08-14'),
 ('Iqbal Day', '2025-11-09'),
 ('Quaid-e-Azam Day', '2025-12-25');