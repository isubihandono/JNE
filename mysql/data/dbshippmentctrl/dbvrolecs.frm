TYPE=VIEW
query=select `dbshippmentctrl`.`dbusers_groups`.`user_id` AS `user_id`,`dbshippmentctrl`.`dbusers`.`username` AS `username`,`dbshippmentctrl`.`dbusers`.`first_name` AS `first_name` from (`dbshippmentctrl`.`dbusers_groups` join `dbshippmentctrl`.`dbusers` on((`dbshippmentctrl`.`dbusers_groups`.`user_id` = `dbshippmentctrl`.`dbusers`.`id`))) where (`dbshippmentctrl`.`dbusers_groups`.`group_id` = 2)
md5=b833d110b79b1a4387a6ea8bc35b2e27
updatable=0
algorithm=2
definer_user=root
definer_host=localhost
suid=1
with_check_option=0
timestamp=2018-01-08 11:24:13
create-version=2
source=select `dbusers_groups`.`user_id` AS `user_id`,`dbusers`.`username` AS `username`,`dbusers`.`first_name` AS `first_name` from (`dbusers_groups` join `dbusers` on((`dbusers_groups`.`user_id` = `dbusers`.`id`))) where (`dbusers_groups`.`group_id` = 2)
client_cs_name=utf8mb4
connection_cl_name=utf8mb4_unicode_ci
view_body_utf8=select `dbshippmentctrl`.`dbusers_groups`.`user_id` AS `user_id`,`dbshippmentctrl`.`dbusers`.`username` AS `username`,`dbshippmentctrl`.`dbusers`.`first_name` AS `first_name` from (`dbshippmentctrl`.`dbusers_groups` join `dbshippmentctrl`.`dbusers` on((`dbshippmentctrl`.`dbusers_groups`.`user_id` = `dbshippmentctrl`.`dbusers`.`id`))) where (`dbshippmentctrl`.`dbusers_groups`.`group_id` = 2)
mariadb-version=100109
