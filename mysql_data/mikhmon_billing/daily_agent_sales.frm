TYPE=VIEW
query=select cast(`av`.`created_at` as date) AS `sale_date`,`a`.`agent_code` AS `agent_code`,`a`.`agent_name` AS `agent_name`,`av`.`profile_name` AS `profile_name`,count(0) AS `voucher_count`,sum(`av`.`buy_price`) AS `total_buy_price`,sum(`av`.`sell_price`) AS `total_sell_price`,sum(`av`.`sell_price` - `av`.`buy_price`) AS `total_profit` from (`mikhmon_billing`.`agent_vouchers` `av` join `mikhmon_billing`.`agents` `a` on(`av`.`agent_id` = `a`.`id`)) where `av`.`status` <> \'deleted\' group by cast(`av`.`created_at` as date),`a`.`id`,`av`.`profile_name`
md5=27e9ed596c3ec74480568c8c1e914c12
updatable=0
algorithm=0
definer_user=root
definer_host=localhost
suid=2
with_check_option=0
timestamp=0001763479920190155
create-version=2
source=SELECT \n    DATE(av.created_at) as sale_date,\n    a.agent_code,\n    a.agent_name,\n    av.profile_name,\n    COUNT(*) as voucher_count,\n    SUM(av.buy_price) as total_buy_price,\n    SUM(av.sell_price) as total_sell_price,\n    SUM(av.sell_price - av.buy_price) as total_profit\nFROM agent_vouchers av\nJOIN agents a ON av.agent_id = a.id\nWHERE av.status != \'deleted\'\nGROUP BY DATE(av.created_at), a.id, av.profile_name
client_cs_name=utf8
connection_cl_name=utf8_general_ci
view_body_utf8=select cast(`av`.`created_at` as date) AS `sale_date`,`a`.`agent_code` AS `agent_code`,`a`.`agent_name` AS `agent_name`,`av`.`profile_name` AS `profile_name`,count(0) AS `voucher_count`,sum(`av`.`buy_price`) AS `total_buy_price`,sum(`av`.`sell_price`) AS `total_sell_price`,sum(`av`.`sell_price` - `av`.`buy_price`) AS `total_profit` from (`mikhmon_billing`.`agent_vouchers` `av` join `mikhmon_billing`.`agents` `a` on(`av`.`agent_id` = `a`.`id`)) where `av`.`status` <> \'deleted\' group by cast(`av`.`created_at` as date),`a`.`id`,`av`.`profile_name`
mariadb-version=100529
