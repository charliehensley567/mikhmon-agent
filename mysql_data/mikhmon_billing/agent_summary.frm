TYPE=VIEW
query=select `a`.`id` AS `id`,`a`.`agent_code` AS `agent_code`,`a`.`agent_name` AS `agent_name`,`a`.`phone` AS `phone`,`a`.`balance` AS `balance`,`a`.`status` AS `status`,`a`.`level` AS `level`,count(distinct `av`.`id`) AS `total_vouchers`,count(distinct case when `av`.`status` = \'used\' then `av`.`id` end) AS `used_vouchers`,sum(case when `at`.`transaction_type` = \'topup\' then `at`.`amount` else 0 end) AS `total_topup`,sum(case when `at`.`transaction_type` = \'generate\' then `at`.`amount` else 0 end) AS `total_spent`,coalesce(sum(`ac`.`commission_amount`),0) AS `total_commission`,`a`.`created_at` AS `created_at`,`a`.`last_login` AS `last_login` from (((`mikhmon_billing`.`agents` `a` left join `mikhmon_billing`.`agent_vouchers` `av` on(`a`.`id` = `av`.`agent_id`)) left join `mikhmon_billing`.`agent_transactions` `at` on(`a`.`id` = `at`.`agent_id`)) left join `mikhmon_billing`.`agent_commissions` `ac` on(`a`.`id` = `ac`.`agent_id` and `ac`.`status` = \'paid\')) group by `a`.`id`
md5=d9d0ae20d0ffe9bb4b07b914013de728
updatable=0
algorithm=0
definer_user=root
definer_host=localhost
suid=2
with_check_option=0
timestamp=0001763479920159042
create-version=2
source=SELECT \n    a.id,\n    a.agent_code,\n    a.agent_name,\n    a.phone,\n    a.balance,\n    a.status,\n    a.level,\n    COUNT(DISTINCT av.id) as total_vouchers,\n    COUNT(DISTINCT CASE WHEN av.status = \'used\' THEN av.id END) as used_vouchers,\n    SUM(CASE WHEN at.transaction_type = \'topup\' THEN at.amount ELSE 0 END) as total_topup,\n    SUM(CASE WHEN at.transaction_type = \'generate\' THEN at.amount ELSE 0 END) as total_spent,\n    COALESCE(SUM(ac.commission_amount), 0) as total_commission,\n    a.created_at,\n    a.last_login\nFROM agents a\nLEFT JOIN agent_vouchers av ON a.id = av.agent_id\nLEFT JOIN agent_transactions at ON a.id = at.agent_id\nLEFT JOIN agent_commissions ac ON a.id = ac.agent_id AND ac.status = \'paid\'\nGROUP BY a.id
client_cs_name=utf8
connection_cl_name=utf8_general_ci
view_body_utf8=select `a`.`id` AS `id`,`a`.`agent_code` AS `agent_code`,`a`.`agent_name` AS `agent_name`,`a`.`phone` AS `phone`,`a`.`balance` AS `balance`,`a`.`status` AS `status`,`a`.`level` AS `level`,count(distinct `av`.`id`) AS `total_vouchers`,count(distinct case when `av`.`status` = \'used\' then `av`.`id` end) AS `used_vouchers`,sum(case when `at`.`transaction_type` = \'topup\' then `at`.`amount` else 0 end) AS `total_topup`,sum(case when `at`.`transaction_type` = \'generate\' then `at`.`amount` else 0 end) AS `total_spent`,coalesce(sum(`ac`.`commission_amount`),0) AS `total_commission`,`a`.`created_at` AS `created_at`,`a`.`last_login` AS `last_login` from (((`mikhmon_billing`.`agents` `a` left join `mikhmon_billing`.`agent_vouchers` `av` on(`a`.`id` = `av`.`agent_id`)) left join `mikhmon_billing`.`agent_transactions` `at` on(`a`.`id` = `at`.`agent_id`)) left join `mikhmon_billing`.`agent_commissions` `ac` on(`a`.`id` = `ac`.`agent_id` and `ac`.`status` = \'paid\')) group by `a`.`id`
mariadb-version=100529
