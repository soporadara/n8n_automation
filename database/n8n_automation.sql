PRAGMA foreign_keys=OFF;
BEGIN TRANSACTION;
CREATE TABLE "users" ("id" integer primary key autoincrement not null, "name" varchar not null, "email" varchar not null, "phone" varchar, "avatar" text, "email_verified_at" datetime, "password" varchar not null, "is_active" tinyint(1) not null default ('1'), "two_factor_secret" text, "two_factor_enabled" tinyint(1) not null default ('0'), "two_factor_confirmed_at" datetime, "last_login_at" datetime, "last_login_ip" varchar, "failed_login_count" integer not null default ('0'), "locked_until" datetime, "remember_token" varchar, "created_at" datetime, "updated_at" datetime, "deleted_at" datetime, "dashboard_appearance" text, "can_edit_profile" tinyint(1) not null default ('1'), "team_role" varchar, "whatsapp" varchar, "username" varchar, "notification_sound" varchar default ('01.mp3'), "crm_role" varchar, "board_backgrounds" text, "music_player_enabled" tinyint(1) not null default ('1'), "lunch_alarm_enabled" tinyint(1) not null default ('0'), "lunch_alarm_sound" varchar default ('lunch.wav'), "offwork_alarm_sound" varchar default ('funny.wav'), "sat_alarm_sound" varchar default ('funny.wav'), "google_id" varchar, "google_email" varchar, "team" varchar, "two_factor_recovery_codes" text, "can_use_chat" tinyint(1) not null default '1', "telegram_chat_id" varchar, "telegram_username" varchar, "telegram_connect_token" varchar, "telegram_connected_at" datetime, "telegram_notifications_enabled" tinyint(1) not null default '1', "board_sound_settings" text);
CREATE INDEX "users_email_index" on "users" ("email");
CREATE UNIQUE INDEX "users_email_unique" on "users" ("email");
CREATE UNIQUE INDEX "users_google_id_unique" on "users" ("google_id");
CREATE INDEX "users_is_active_index" on "users" ("is_active");
CREATE INDEX "users_last_login_at_index" on "users" ("last_login_at");
CREATE UNIQUE INDEX "users_username_unique" on "users" ("username");
CREATE INDEX "users_can_use_chat_index" on "users" ("can_use_chat");
CREATE INDEX "users_telegram_chat_id_index" on "users" ("telegram_chat_id");
CREATE INDEX "users_telegram_connect_token_index" on "users" ("telegram_connect_token");
INSERT INTO "users" ("id","name","email","phone","avatar","email_verified_at","password","is_active","two_factor_secret","two_factor_enabled","two_factor_confirmed_at","last_login_at","last_login_ip","failed_login_count","locked_until","remember_token","created_at","updated_at","deleted_at","dashboard_appearance","can_edit_profile","team_role","whatsapp","username","notification_sound","crm_role","board_backgrounds","music_player_enabled","lunch_alarm_enabled","lunch_alarm_sound","offwork_alarm_sound","sat_alarm_sound","google_id","google_email","team","two_factor_recovery_codes","can_use_chat","telegram_chat_id","telegram_username","telegram_connect_token","telegram_connected_at","telegram_notifications_enabled","board_sound_settings") VALUES (1,'Super Administrator','superadmin@dgt.local',NULL,NULL,'2026-11-12 07:24:39','$2y$12$FwM4G8RDqW5WEUUJMyTnzOnZiuSfD0Gtcx18MILbbBCGrGgjw4RLy',1,NULL,0,NULL,'2026-12-11 07:37:22',NULL,1,NULL,NULL,'2026-11-12 07:24:39','2026-12-14 17:44:42',NULL,NULL,1,NULL,NULL,NULL,'01.mp3',NULL,NULL,1,0,'lunch.wav','funny.wav','funny.wav',NULL,NULL,NULL,NULL,1,NULL,NULL,NULL,NULL,1,NULL);
INSERT INTO "users" ("id","name","email","phone","avatar","email_verified_at","password","is_active","two_factor_secret","two_factor_enabled","two_factor_confirmed_at","last_login_at","last_login_ip","failed_login_count","locked_until","remember_token","created_at","updated_at","deleted_at","dashboard_appearance","can_edit_profile","team_role","whatsapp","username","notification_sound","crm_role","board_backgrounds","music_player_enabled","lunch_alarm_enabled","lunch_alarm_sound","offwork_alarm_sound","sat_alarm_sound","google_id","google_email","team","two_factor_recovery_codes","can_use_chat","telegram_chat_id","telegram_username","telegram_connect_token","telegram_connected_at","telegram_notifications_enabled","board_sound_settings") VALUES (2,'System Admin','admin@dgt.local',NULL,NULL,'2026-11-12 07:24:40','$2y$12$ukHYRl6Rd4zTmo6LId6poeLdg/AIFZx35AcTm5PJ0ua3ZTxYPQpQG',1,NULL,0,NULL,'2026-12-08 10:43:03',NULL,0,NULL,'jePKGPkTvPySojRryDYUXGgadj09kv426REz74pBZFTrEs59u4zBU3emui4h','2026-11-12 07:24:40','2026-12-08 13:38:01',NULL,NULL,1,NULL,NULL,NULL,'01.mp3',NULL,NULL,1,0,'lunch.wav','funny.wav','funny.wav',NULL,NULL,NULL,NULL,1,NULL,NULL,NULL,NULL,1,NULL);
INSERT INTO "users" ("id","name","email","phone","avatar","email_verified_at","password","is_active","two_factor_secret","two_factor_enabled","two_factor_confirmed_at","last_login_at","last_login_ip","failed_login_count","locked_until","remember_token","created_at","updated_at","deleted_at","dashboard_appearance","can_edit_profile","team_role","whatsapp","username","notification_sound","crm_role","board_backgrounds","music_player_enabled","lunch_alarm_enabled","lunch_alarm_sound","offwork_alarm_sound","sat_alarm_sound","google_id","google_email","team","two_factor_recovery_codes","can_use_chat","telegram_chat_id","telegram_username","telegram_connect_token","telegram_connected_at","telegram_notifications_enabled","board_sound_settings") VALUES (3,'Somalika (Supervisor)','somalika@dgt.local',NULL,NULL,'2026-11-12 07:29:28','$2y$12$1bdIYLidaPPuWASYvI4/X.bK/yc10ybO5IAKBdGffNT.wPCgiE40.',1,NULL,0,NULL,'2026-11-16 07:41:46',NULL,0,NULL,NULL,'2026-11-12 07:25:14','2026-11-12 07:29:28',NULL,NULL,1,'Production Supervisor',NULL,'somalika','01.mp3',NULL,NULL,1,0,'lunch.wav','funny.wav','funny.wav',NULL,NULL,NULL,NULL,1,NULL,NULL,NULL,NULL,1,NULL);
INSERT INTO "users" ("id","name","email","phone","avatar","email_verified_at","password","is_active","two_factor_secret","two_factor_enabled","two_factor_confirmed_at","last_login_at","last_login_ip","failed_login_count","locked_until","remember_token","created_at","updated_at","deleted_at","dashboard_appearance","can_edit_profile","team_role","whatsapp","username","notification_sound","crm_role","board_backgrounds","music_player_enabled","lunch_alarm_enabled","lunch_alarm_sound","offwork_alarm_sound","sat_alarm_sound","google_id","google_email","team","two_factor_recovery_codes","can_use_chat","telegram_chat_id","telegram_username","telegram_connect_token","telegram_connected_at","telegram_notifications_enabled","board_sound_settings") VALUES (4,'Dara (Head - Team A)','soporadara@kiuq.com',NULL,NULL,'2026-11-12 07:29:28','$2y$12$.UsstRfh.Vq8PhJPjynB7ORFJKEwr0XMO3u2ILZjNRB4xuU1czYZG',1,NULL,0,NULL,'2026-12-15 15:57:16','127.0.0.1',0,NULL,'xHeEev2vTcjfBeuvcWiGQnIPngtjzU5SqSo8QuA5cKBm9JI3Dy1arWc85dxg','2026-11-12 07:27:08','2026-12-14 17:47:44',NULL,NULL,1,'Head of Production (Team A)',NULL,'dara','01.mp3',NULL,NULL,1,0,'lunch.wav','funny.wav','funny.wav','118244931136319674791','soporadara@kiuq.com','Team A',NULL,1,NULL,NULL,'LDK3bxRuglLRXSl6Y5ki0FzOHT7pRiiL',NULL,1,'{"boards":{"1":{"enabled":true,"volume":0.85,"play_own_actions":true,"apply_all_boards":true,"events":{"approved":{"enabled":true,"sound":"board\/approved-chime.mp3"},"blocked":{"enabled":true,"sound":"board\/blocked-knock.mp3"},"card_move":{"enabled":true,"sound":"board\/card-move-pop.mp3"},"mention":{"enabled":true,"sound":"board\/mention-bell.mp3"},"comment":{"enabled":true,"sound":"board\/comment-pop.mp3"},"deadline":{"enabled":true,"sound":"board\/deadline-alarm.mp3"}}}},"default":{"enabled":true,"volume":0.85,"play_own_actions":true,"apply_all_boards":true,"events":{"approved":{"enabled":true,"sound":"board\/approved-chime.mp3"},"blocked":{"enabled":true,"sound":"board\/blocked-knock.mp3"},"card_move":{"enabled":true,"sound":"board\/card-move-pop.mp3"},"mention":{"enabled":true,"sound":"board\/mention-bell.mp3"},"comment":{"enabled":true,"sound":"board\/comment-pop.mp3"},"deadline":{"enabled":true,"sound":"board\/deadline-alarm.mp3"}}}}');
INSERT INTO "users" ("id","name","email","phone","avatar","email_verified_at","password","is_active","two_factor_secret","two_factor_enabled","two_factor_confirmed_at","last_login_at","last_login_ip","failed_login_count","locked_until","remember_token","created_at","updated_at","deleted_at","dashboard_appearance","can_edit_profile","team_role","whatsapp","username","notification_sound","crm_role","board_backgrounds","music_player_enabled","lunch_alarm_enabled","lunch_alarm_sound","offwork_alarm_sound","sat_alarm_sound","google_id","google_email","team","two_factor_recovery_codes","can_use_chat","telegram_chat_id","telegram_username","telegram_connect_token","telegram_connected_at","telegram_notifications_enabled","board_sound_settings") VALUES (5,'KimOun (Head - Team B)','kim@dgt.local',NULL,NULL,'2026-11-12 07:29:28','$2y$12$1bdIYLidaPPuWASYvI4/X.bK/yc10ybO5IAKBdGffNT.wPCgiE40.',1,NULL,0,NULL,NULL,NULL,0,NULL,NULL,'2026-11-12 07:27:55','2026-11-12 07:29:28',NULL,NULL,1,'Head of Production (Team B)',NULL,'kim','01.mp3',NULL,NULL,1,0,'lunch.wav','funny.wav','funny.wav',NULL,NULL,'Digital Media',NULL,1,NULL,NULL,NULL,NULL,1,NULL);
INSERT INTO "users" ("id","name","email","phone","avatar","email_verified_at","password","is_active","two_factor_secret","two_factor_enabled","two_factor_confirmed_at","last_login_at","last_login_ip","failed_login_count","locked_until","remember_token","created_at","updated_at","deleted_at","dashboard_appearance","can_edit_profile","team_role","whatsapp","username","notification_sound","crm_role","board_backgrounds","music_player_enabled","lunch_alarm_enabled","lunch_alarm_sound","offwork_alarm_sound","sat_alarm_sound","google_id","google_email","team","two_factor_recovery_codes","can_use_chat","telegram_chat_id","telegram_username","telegram_connect_token","telegram_connected_at","telegram_notifications_enabled","board_sound_settings") VALUES (6,'Samnang','nang@dgt.local',NULL,NULL,'2026-11-12 07:29:28','$2y$12$1bdIYLidaPPuWASYvI4/X.bK/yc10ybO5IAKBdGffNT.wPCgiE40.',1,NULL,0,NULL,NULL,NULL,0,NULL,NULL,'2026-11-12 07:27:55','2026-11-12 07:29:28',NULL,NULL,1,'Video & Web Specialist',NULL,'nang','01.mp3',NULL,NULL,1,0,'lunch.wav','funny.wav','funny.wav',NULL,NULL,'Team A',NULL,1,NULL,NULL,NULL,NULL,1,NULL);
INSERT INTO "users" ("id","name","email","phone","avatar","email_verified_at","password","is_active","two_factor_secret","two_factor_enabled","two_factor_confirmed_at","last_login_at","last_login_ip","failed_login_count","locked_until","remember_token","created_at","updated_at","deleted_at","dashboard_appearance","can_edit_profile","team_role","whatsapp","username","notification_sound","crm_role","board_backgrounds","music_player_enabled","lunch_alarm_enabled","lunch_alarm_sound","offwork_alarm_sound","sat_alarm_sound","google_id","google_email","team","two_factor_recovery_codes","can_use_chat","telegram_chat_id","telegram_username","telegram_connect_token","telegram_connected_at","telegram_notifications_enabled","board_sound_settings") VALUES (7,'Vouchky','vouchky@dgt.local',NULL,NULL,'2026-11-12 07:29:28','$2y$12$1bdIYLidaPPuWASYvI4/X.bK/yc10ybO5IAKBdGffNT.wPCgiE40.',1,NULL,0,NULL,NULL,NULL,0,NULL,NULL,'2026-11-12 07:27:55','2026-11-12 07:29:28',NULL,NULL,1,'Video Content Specialist',NULL,'vouchky','01.mp3',NULL,NULL,1,0,'lunch.wav','funny.wav','funny.wav',NULL,NULL,'Team A',NULL,1,NULL,NULL,NULL,NULL,1,NULL);
INSERT INTO "users" ("id","name","email","phone","avatar","email_verified_at","password","is_active","two_factor_secret","two_factor_enabled","two_factor_confirmed_at","last_login_at","last_login_ip","failed_login_count","locked_until","remember_token","created_at","updated_at","deleted_at","dashboard_appearance","can_edit_profile","team_role","whatsapp","username","notification_sound","crm_role","board_backgrounds","music_player_enabled","lunch_alarm_enabled","lunch_alarm_sound","offwork_alarm_sound","sat_alarm_sound","google_id","google_email","team","two_factor_recovery_codes","can_use_chat","telegram_chat_id","telegram_username","telegram_connect_token","telegram_connected_at","telegram_notifications_enabled","board_sound_settings") VALUES (8,'Chhay','chhay@dgt.local',NULL,NULL,'2026-11-12 07:29:28','$2y$12$1bdIYLidaPPuWASYvI4/X.bK/yc10ybO5IAKBdGffNT.wPCgiE40.',1,NULL,0,NULL,NULL,NULL,0,NULL,NULL,'2026-11-12 07:27:55','2026-11-12 07:29:28',NULL,NULL,1,'Motion Graphic Artist',NULL,'chhay','01.mp3',NULL,NULL,1,0,'lunch.wav','funny.wav','funny.wav',NULL,NULL,'Team A',NULL,1,NULL,NULL,NULL,NULL,1,NULL);
INSERT INTO "users" ("id","name","email","phone","avatar","email_verified_at","password","is_active","two_factor_secret","two_factor_enabled","two_factor_confirmed_at","last_login_at","last_login_ip","failed_login_count","locked_until","remember_token","created_at","updated_at","deleted_at","dashboard_appearance","can_edit_profile","team_role","whatsapp","username","notification_sound","crm_role","board_backgrounds","music_player_enabled","lunch_alarm_enabled","lunch_alarm_sound","offwork_alarm_sound","sat_alarm_sound","google_id","google_email","team","two_factor_recovery_codes","can_use_chat","telegram_chat_id","telegram_username","telegram_connect_token","telegram_connected_at","telegram_notifications_enabled","board_sound_settings") VALUES (9,'Nalin','nalin@dgt.local',NULL,NULL,'2026-11-12 07:29:28','$2y$12$1bdIYLidaPPuWASYvI4/X.bK/yc10ybO5IAKBdGffNT.wPCgiE40.',0,NULL,0,NULL,NULL,NULL,0,NULL,NULL,'2026-11-12 07:27:55','2026-12-04 09:18:54',NULL,NULL,1,'Video Content Creator',NULL,'nalin','01.mp3',NULL,NULL,1,0,'lunch.wav','funny.wav','funny.wav',NULL,NULL,'Team A',NULL,1,NULL,NULL,NULL,NULL,1,NULL);
INSERT INTO "users" ("id","name","email","phone","avatar","email_verified_at","password","is_active","two_factor_secret","two_factor_enabled","two_factor_confirmed_at","last_login_at","last_login_ip","failed_login_count","locked_until","remember_token","created_at","updated_at","deleted_at","dashboard_appearance","can_edit_profile","team_role","whatsapp","username","notification_sound","crm_role","board_backgrounds","music_player_enabled","lunch_alarm_enabled","lunch_alarm_sound","offwork_alarm_sound","sat_alarm_sound","google_id","google_email","team","two_factor_recovery_codes","can_use_chat","telegram_chat_id","telegram_username","telegram_connect_token","telegram_connected_at","telegram_notifications_enabled","board_sound_settings") VALUES (10,'Sreypich','sreypich@dgt.local',NULL,NULL,'2026-11-12 07:29:28','$2y$12$1bdIYLidaPPuWASYvI4/X.bK/yc10ybO5IAKBdGffNT.wPCgiE40.',1,NULL,0,NULL,NULL,NULL,0,NULL,NULL,'2026-11-12 07:27:55','2026-11-12 07:29:28',NULL,NULL,1,'Motion Designer / QC',NULL,'sreypich','01.mp3',NULL,NULL,1,0,'lunch.wav','funny.wav','funny.wav',NULL,NULL,'Team A',NULL,1,NULL,NULL,NULL,NULL,1,NULL);
INSERT INTO "users" ("id","name","email","phone","avatar","email_verified_at","password","is_active","two_factor_secret","two_factor_enabled","two_factor_confirmed_at","last_login_at","last_login_ip","failed_login_count","locked_until","remember_token","created_at","updated_at","deleted_at","dashboard_appearance","can_edit_profile","team_role","whatsapp","username","notification_sound","crm_role","board_backgrounds","music_player_enabled","lunch_alarm_enabled","lunch_alarm_sound","offwork_alarm_sound","sat_alarm_sound","google_id","google_email","team","two_factor_recovery_codes","can_use_chat","telegram_chat_id","telegram_username","telegram_connect_token","telegram_connected_at","telegram_notifications_enabled","board_sound_settings") VALUES (11,'Lyza','lyza@dgt.local',NULL,NULL,'2026-11-12 07:29:28','$2y$12$1bdIYLidaPPuWASYvI4/X.bK/yc10ybO5IAKBdGffNT.wPCgiE40.',1,NULL,0,NULL,NULL,NULL,0,NULL,NULL,'2026-11-12 07:27:55','2026-11-12 07:29:28',NULL,NULL,1,'Video Editor',NULL,'lyza','01.mp3',NULL,NULL,1,0,'lunch.wav','funny.wav','funny.wav',NULL,NULL,'Team A',NULL,1,NULL,NULL,NULL,NULL,1,NULL);
INSERT INTO "users" ("id","name","email","phone","avatar","email_verified_at","password","is_active","two_factor_secret","two_factor_enabled","two_factor_confirmed_at","last_login_at","last_login_ip","failed_login_count","locked_until","remember_token","created_at","updated_at","deleted_at","dashboard_appearance","can_edit_profile","team_role","whatsapp","username","notification_sound","crm_role","board_backgrounds","music_player_enabled","lunch_alarm_enabled","lunch_alarm_sound","offwork_alarm_sound","sat_alarm_sound","google_id","google_email","team","two_factor_recovery_codes","can_use_chat","telegram_chat_id","telegram_username","telegram_connect_token","telegram_connected_at","telegram_notifications_enabled","board_sound_settings") VALUES (12,'Pich','pich@dgt.local',NULL,NULL,'2026-11-12 07:29:28','$2y$12$1bdIYLidaPPuWASYvI4/X.bK/yc10ybO5IAKBdGffNT.wPCgiE40.',1,NULL,0,NULL,NULL,NULL,0,NULL,NULL,'2026-11-12 07:27:55','2026-11-12 07:29:28',NULL,NULL,1,'Senior Graphic Designer',NULL,'pich','01.mp3',NULL,NULL,1,0,'lunch.wav','funny.wav','funny.wav',NULL,NULL,'Digital Media',NULL,1,NULL,NULL,NULL,NULL,1,NULL);
INSERT INTO "users" ("id","name","email","phone","avatar","email_verified_at","password","is_active","two_factor_secret","two_factor_enabled","two_factor_confirmed_at","last_login_at","last_login_ip","failed_login_count","locked_until","remember_token","created_at","updated_at","deleted_at","dashboard_appearance","can_edit_profile","team_role","whatsapp","username","notification_sound","crm_role","board_backgrounds","music_player_enabled","lunch_alarm_enabled","lunch_alarm_sound","offwork_alarm_sound","sat_alarm_sound","google_id","google_email","team","two_factor_recovery_codes","can_use_chat","telegram_chat_id","telegram_username","telegram_connect_token","telegram_connected_at","telegram_notifications_enabled","board_sound_settings") VALUES (13,'Sor','sor@dgt.local',NULL,NULL,'2026-11-12 07:29:28','$2y$12$1bdIYLidaPPuWASYvI4/X.bK/yc10ybO5IAKBdGffNT.wPCgiE40.',1,NULL,0,NULL,NULL,NULL,0,NULL,NULL,'2026-11-12 07:27:55','2026-11-12 07:29:28',NULL,NULL,1,'Visual & Brand Designer',NULL,'sor','01.mp3',NULL,NULL,1,0,'lunch.wav','funny.wav','funny.wav',NULL,NULL,'Digital Media',NULL,1,NULL,NULL,NULL,NULL,1,NULL);
INSERT INTO "users" ("id","name","email","phone","avatar","email_verified_at","password","is_active","two_factor_secret","two_factor_enabled","two_factor_confirmed_at","last_login_at","last_login_ip","failed_login_count","locked_until","remember_token","created_at","updated_at","deleted_at","dashboard_appearance","can_edit_profile","team_role","whatsapp","username","notification_sound","crm_role","board_backgrounds","music_player_enabled","lunch_alarm_enabled","lunch_alarm_sound","offwork_alarm_sound","sat_alarm_sound","google_id","google_email","team","two_factor_recovery_codes","can_use_chat","telegram_chat_id","telegram_username","telegram_connect_token","telegram_connected_at","telegram_notifications_enabled","board_sound_settings") VALUES (14,'Lin','lin@dgt.local',NULL,NULL,'2026-11-12 07:29:28','$2y$12$1bdIYLidaPPuWASYvI4/X.bK/yc10ybO5IAKBdGffNT.wPCgiE40.',1,NULL,0,NULL,NULL,NULL,0,NULL,NULL,'2026-11-12 07:27:55','2026-11-12 07:29:28',NULL,NULL,1,'Creative Content Designer',NULL,'lin','01.mp3',NULL,NULL,1,0,'lunch.wav','funny.wav','funny.wav',NULL,NULL,'Digital Media',NULL,1,NULL,NULL,NULL,NULL,1,NULL);
INSERT INTO "users" ("id","name","email","phone","avatar","email_verified_at","password","is_active","two_factor_secret","two_factor_enabled","two_factor_confirmed_at","last_login_at","last_login_ip","failed_login_count","locked_until","remember_token","created_at","updated_at","deleted_at","dashboard_appearance","can_edit_profile","team_role","whatsapp","username","notification_sound","crm_role","board_backgrounds","music_player_enabled","lunch_alarm_enabled","lunch_alarm_sound","offwork_alarm_sound","sat_alarm_sound","google_id","google_email","team","two_factor_recovery_codes","can_use_chat","telegram_chat_id","telegram_username","telegram_connect_token","telegram_connected_at","telegram_notifications_enabled","board_sound_settings") VALUES (15,'Sarak','sarak@dgt.local',NULL,NULL,'2026-11-12 07:29:28','$2y$12$1bdIYLidaPPuWASYvI4/X.bK/yc10ybO5IAKBdGffNT.wPCgiE40.',1,NULL,0,NULL,NULL,NULL,0,NULL,NULL,'2026-11-12 07:27:55','2026-11-12 07:29:28',NULL,NULL,1,'Creative Design Specialist',NULL,'sarak','01.mp3',NULL,NULL,1,0,'lunch.wav','funny.wav','funny.wav',NULL,NULL,'Digital Media',NULL,1,NULL,NULL,NULL,NULL,1,NULL);
INSERT INTO "users" ("id","name","email","phone","avatar","email_verified_at","password","is_active","two_factor_secret","two_factor_enabled","two_factor_confirmed_at","last_login_at","last_login_ip","failed_login_count","locked_until","remember_token","created_at","updated_at","deleted_at","dashboard_appearance","can_edit_profile","team_role","whatsapp","username","notification_sound","crm_role","board_backgrounds","music_player_enabled","lunch_alarm_enabled","lunch_alarm_sound","offwork_alarm_sound","sat_alarm_sound","google_id","google_email","team","two_factor_recovery_codes","can_use_chat","telegram_chat_id","telegram_username","telegram_connect_token","telegram_connected_at","telegram_notifications_enabled","board_sound_settings") VALUES (16,'SokHeang','heang@dgt.local',NULL,NULL,'2026-11-12 07:29:28','$2y$12$1bdIYLidaPPuWASYvI4/X.bK/yc10ybO5IAKBdGffNT.wPCgiE40.',1,NULL,0,NULL,NULL,NULL,0,NULL,NULL,'2026-11-12 07:27:55','2026-11-12 07:29:28',NULL,NULL,1,'Senior Graphic Designer',NULL,'heang','01.mp3',NULL,NULL,1,0,'lunch.wav','funny.wav','funny.wav',NULL,NULL,'Digital Media',NULL,1,NULL,NULL,NULL,NULL,1,NULL);
CREATE TABLE "sessions" ("id" varchar not null, "user_id" integer, "ip_address" varchar, "user_agent" text, "payload" text not null, "last_activity" integer not null, primary key ("id"));
CREATE INDEX "sessions_user_id_index" on "sessions" ("user_id");
CREATE INDEX "sessions_last_activity_index" on "sessions" ("last_activity");
CREATE TABLE "cache" ("key" varchar not null, "value" text not null, "expiration" integer not null, primary key ("key"));
CREATE INDEX "cache_expiration_index" on "cache" ("expiration");
CREATE TABLE "cache_locks" ("key" varchar not null, "owner" varchar not null, "expiration" integer not null, primary key ("key"));
CREATE INDEX "cache_locks_expiration_index" on "cache_locks" ("expiration");
CREATE TABLE "jobs" ("id" integer primary key autoincrement not null, "queue" varchar not null, "payload" text not null, "attempts" integer not null, "reserved_at" integer, "available_at" integer not null, "created_at" integer not null);
CREATE INDEX "jobs_queue_index" on "jobs" ("queue");
CREATE TABLE "job_batches" ("id" varchar not null, "name" varchar not null, "total_jobs" integer not null, "pending_jobs" integer not null, "failed_jobs" integer not null, "failed_job_ids" text not null, "options" text, "cancelled_at" integer, "created_at" integer not null, "finished_at" integer, primary key ("id"));
CREATE TABLE "failed_jobs" ("id" integer primary key autoincrement not null, "uuid" varchar not null, "connection" varchar not null, "queue" varchar not null, "payload" text not null, "exception" text not null, "failed_at" datetime not null default CURRENT_TIMESTAMP);
CREATE INDEX "failed_jobs_connection_queue_failed_at_index" on "failed_jobs" ("connection", "queue", "failed_at");
CREATE UNIQUE INDEX "failed_jobs_uuid_unique" on "failed_jobs" ("uuid");
CREATE TABLE "migrations" ("id" integer primary key autoincrement not null, "migration" varchar not null, "batch" integer not null);
INSERT INTO "migrations" ("id","migration","batch") VALUES (1,'0001_01_01_000001_create_cache_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (2,'0001_01_01_000002_create_jobs_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (3,'2026_05_22_000001_create_users_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (4,'2026_05_22_000002_create_login_attempts_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (5,'2026_05_22_000003_create_activity_logs_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (6,'2026_05_22_000004_create_ip_bans_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (7,'2026_05_22_000005_create_device_logs_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (8,'2026_05_22_030548_create_permission_tables',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (9,'2026_05_22_034109_create_notifications_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (10,'2026_05_22_100001_create_cards_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (11,'2026_05_22_100002_create_card_assignees_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (12,'2026_05_22_100003_create_card_comments_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (13,'2026_05_22_100004_create_card_checklists_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (14,'2026_05_22_100005_create_card_files_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (15,'2026_05_22_200001_create_customers_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (16,'2026_05_22_200002_create_crm_interactions_and_deals_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (17,'2026_05_23_100001_alter_customers_add_crm_fields',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (18,'2026_05_23_100002_create_products_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (19,'2026_05_23_100003_create_leads_and_followups_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (20,'2026_05_23_100004_create_ebay_offers_and_orders_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (21,'2026_05_23_100005_create_logistics_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (22,'2026_05_23_100006_create_attachments_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (23,'2026_05_24_102550_create_sessions_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (24,'2026_05_24_200001_create_email_tables',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (25,'2026_05_26_075542_add_date_fields_to_cards_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (26,'2026_05_26_300001_create_workspaces_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (27,'2026_05_26_300002_create_boards_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (28,'2026_05_26_300003_create_board_lists_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (29,'2026_05_26_300004_upgrade_cards_for_boards',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (30,'2026_05_26_300005_add_settings_to_boards_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (31,'2026_05_27_003418_add_workspace_id_to_labels_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (32,'2026_05_28_000001_add_dashboard_appearance_to_users_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (33,'2026_05_28_080540_create_settings_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (34,'2026_05_28_152252_create_notes_tables',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (35,'2026_05_29_052134_change_content_to_longtext_in_card_comments_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (36,'2026_05_29_075331_create_websites_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (37,'2026_05_29_080925_add_category_to_websites_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (38,'2026_05_29_151816_add_can_edit_profile_to_users_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (39,'2026_05_31_035401_add_device_token_to_ip_bans_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (40,'2026_06_04_000001_upgrade_websites_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (41,'2026_06_04_000002_create_website_progress_logs_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (42,'2026_06_04_000003_create_website_qc_checks_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (43,'2026_06_04_000004_create_website_maintenance_logs_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (44,'2026_06_05_063648_add_attach_edit_activity_to_boards',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (45,'2026_06_05_142904_add_icon_text_to_workspaces_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (46,'2026_06_05_145739_add_is_hidden_to_boards_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (47,'2026_06_05_152238_create_board_automations_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (48,'2026_06_05_153231_add_trigger_fields_to_board_automations_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (49,'2026_06_05_155412_add_trigger_board_to_board_automations_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (50,'2026_06_05_183631_add_target_assignee_to_board_automations_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (51,'2026_06_05_220536_add_team_role_to_users_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (52,'2026_06_05_220543_add_target_assignee_role_to_board_automations_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (53,'2026_06_06_000005_create_members_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (54,'2026_06_06_190142_add_whatsapp_to_users_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (55,'2026_06_06_192426_change_avatar_column_type_in_users_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (56,'2026_06_07_000000_add_sync_and_automation_fields',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (57,'2026_06_08_074612_add_username_to_users_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (58,'2026_06_17_000001_create_social_media_classes_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (59,'2026_06_17_000002_create_social_media_items_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (60,'2026_06_17_000003_create_social_media_tasks_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (61,'2026_06_17_100001_update_social_media_tables_v2',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (62,'2026_06_17_100002_create_social_media_class_user_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (63,'2026_06_17_100003_create_social_media_posts_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (64,'2026_06_19_092824_add_icon_to_social_media_items_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (65,'2026_06_19_102556_add_optional_text_to_social_media_posts_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (66,'2026_06_19_102745_add_icon_to_social_media_classes_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (67,'2026_06_19_155658_alter_icon_columns_in_social_media_tables',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (68,'2026_06_22_000001_create_social_media_analytics_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (69,'2026_06_22_000002_allow_multiple_classes_per_social_media_analytic',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (70,'2026_06_24_140616_add_position_to_workspaces_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (71,'2026_06_24_142941_add_cover_fields_to_boards_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (72,'2026_06_26_000001_add_new_fields_to_websites_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (73,'2026_06_26_000002_add_type_to_website_progress_logs_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (74,'2026_06_26_000003_create_website_follow_ups_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (75,'2026_06_26_152555_create_website_members_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (76,'2026_06_28_000001_add_error_fields_to_websites_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (77,'2026_06_29_091304_add_notification_sound_to_users_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (78,'2026_06_30_000001_create_ebay_stores_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (79,'2026_06_30_000002_alter_ebay_offers_add_store_id',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (80,'2026_06_30_000003_create_trucking_companies_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (81,'2026_06_30_000004_alter_logistics_add_trucking_company_id',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (82,'2026_06_30_000005_create_shipments_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (83,'2026_06_30_000006_create_shipment_customers_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (84,'2026_06_30_000007_add_crm_role_to_users_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (85,'2026_07_01_000001_create_product_categories_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (86,'2026_07_01_000002_add_category_id_to_products_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (87,'2026_07_01_000003_create_ebay_customer_records_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (88,'2026_07_01_000004_create_crm_external_links_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (89,'2026_07_01_140417_add_icon_url_to_product_categories_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (90,'2026_07_01_141824_add_logo_url_to_ebay_stores_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (91,'2026_07_02_075531_create_personal_access_tokens_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (92,'2026_07_03_000010_add_error_attachments_and_block_completion',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (93,'2026_07_04_000001_add_customer_id_to_ebay_customer_records_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (94,'2026_07_08_000001_create_call_reports_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (95,'2026_07_08_000002_create_call_requests_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (96,'2026_07_08_000003_create_ebay_customer_handler_history_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (97,'2026_07_08_000004_create_ebay_customer_status_history_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (98,'2026_07_08_000005_add_negative_feedback_fields_to_ebay_customer_records_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (99,'2026_07_08_000006_add_total_sales_to_ebay_stores_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (100,'2026_07_08_000007_add_sku_and_email_to_shipment_customers_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (101,'2026_07_08_000008_add_tech_resolved_to_leads_and_ebay_customer_records',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (102,'2026_07_09_000001_add_phone_to_ebay_customer_records_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (103,'2026_07_09_000002_add_shipment_delay_to_ebay_customer_records_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (104,'2026_07_09_000003_create_ebay_customer_follow_ups_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (105,'2026_07_09_000004_create_ebay_customer_orders_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (106,'2026_07_09_000005_create_ebay_customer_order_items_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (107,'2026_07_09_000006_create_tech_support_cases_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (108,'2026_07_09_000007_create_tech_support_case_logs_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (109,'2026_07_09_000008_add_resolved_to_ebay_customer_records_tab_type_enum',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (110,'2026_07_09_000009_create_trucking_company_drivers_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (111,'2026_07_09_000010_add_driver_id_to_shipments_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (112,'2026_07_09_000011_rename_shipment_delivered_status_to_complete',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (113,'2026_07_09_000012_add_shipment_delay_to_customers_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (114,'2026_07_09_000013_create_lead_products_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (115,'2026_07_09_000014_create_shipment_customer_products_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (116,'2026_07_09_000015_add_tracking_number_and_drop_sku_fields_from_shipment_customers_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (117,'2026_07_10_000001_add_details_to_call_reports_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (118,'2026_07_10_000002_add_fulfillment_note_to_call_requests_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (119,'2026_07_10_000003_drop_deals_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (120,'2026_07_10_000004_make_call_reports_name_nullable',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (121,'2026_07_10_000005_change_call_reports_occurred_at_to_datetime',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (122,'2026_07_10_000006_cascade_delete_customer_id_foreign_keys',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (123,'2026_07_10_000007_create_call_report_shares_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (124,'2026_07_10_000008_add_occurrence_count_to_tech_support_cases_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (125,'2026_07_10_000009_create_lead_orders_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (126,'2026_07_10_000010_add_confirmed_at_to_ebay_customer_handler_history_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (127,'2026_07_11_085654_change_default_currency_to_usd',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (128,'2026_07_13_000001_create_report_shares_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (129,'2026_07_14_000001_add_shipment_delivered_to_ebay_customer_records_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (130,'2026_07_14_000001_make_category_nullable_on_products_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (131,'2026_07_14_000002_add_shipment_delivered_to_customers_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (132,'2026_07_14_000003_backfill_notification_module_tags',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (133,'2026_07_15_000001_add_tumblr_to_existing_social_media_classes',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (134,'2026_07_15_000001_make_shipment_id_nullable_on_shipment_customers_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (135,'2026_07_15_000002_add_performance_indexes',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (136,'2026_07_15_155149_normalize_existing_phone_numbers_to_us_format',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (137,'2026_07_16_132717_add_attachments_to_website_logs_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (138,'2026_07_17_000001_add_attachments_json_to_website_maintenance_logs',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (139,'2026_07_23_010001_add_current_queue_to_customers_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (140,'2026_07_23_010002_create_customer_workflow_logs_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (141,'2026_07_23_120000_add_crm_performance_indexes',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (142,'2026_07_29_000001_add_smm_fields_to_boards_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (143,'2026_07_29_000002_add_smm_fields_to_cards_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (144,'2026_07_30_000001_add_final_smm_fields_to_cards_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (145,'2026_07_30_120013_add_color_to_social_media_classes_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (146,'2026_07_31_143350_add_external_link_to_social_media_classes',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (147,'2026_08_03_095809_add_performance_indexes_to_tables',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (148,'2026_08_05_083000_add_is_comment_image_to_card_files',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (149,'2026_08_05_095500_add_urgent_priority_list_to_planning_boards',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (150,'2026_08_06_100000_add_board_backgrounds_to_users_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (151,'2026_08_06_151846_create_comment_reactions_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (152,'2026_08_07_075113_change_emoji_column_charset_on_comment_reactions',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (153,'2026_08_07_075801_modify_unique_constraint_on_comment_reactions',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (154,'2026_08_07_152540_add_position_to_labels_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (155,'2026_08_07_154154_add_position_to_social_media_classes_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (156,'2026_08_08_110354_make_cards_created_by_nullable',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (157,'2026_08_12_000001_add_attachment_columns_to_website_progress_logs',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (158,'2026_08_12_154627_add_digital_team_performance_indexes',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (159,'2026_08_12_174253_add_created_at_index_to_website_follow_ups',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (160,'2026_08_14_093954_add_image_url_to_website_follow_ups_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (161,'2026_08_17_150000_add_crm_performance_indexes',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (162,'2026_08_18_114949_add_problem_occurrences_to_shipment_customers',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (163,'2026_08_18_135802_add_performance_indexes',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (164,'2026_08_18_150000_optimize_crm_database_indexes',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (165,'2026_08_19_000001_add_notification_and_activity_indexes',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (166,'2026_08_19_082619_fix_shipment_customer_problem_occurrences',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (167,'2026_08_19_100631_create_machine_returns_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (168,'2026_08_19_132413_update_lead_statuses_to_11_cases',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (169,'2026_08_20_083932_add_return_received_to_ebay_customer_records_tab_type',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (170,'2026_08_21_083627_add_name_to_shipments_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (171,'2026_08_21_114310_update_ebay_customer_records_tab_type_enum_again',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (172,'2026_08_21_145412_remove_crm_roles_and_users',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (173,'2026_08_22_000001_remove_tech_support_role_and_users',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (174,'2026_08_22_072020_remove_tech_support_role_and_users',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (175,'2026_08_24_094913_add_url_to_social_media_items_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (176,'2026_08_24_174223_add_music_player_enabled_to_users_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (177,'2026_08_25_075021_create_popup_ads_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (178,'2026_08_25_075027_create_popup_ad_user_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (179,'2026_08_25_084015_change_button_link_to_text_on_popup_ads_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (180,'2026_08_25_144141_create_board_unwatchers_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (181,'2026_08_25_144151_add_deleted_at_to_board_lists_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (182,'2026_08_26_194223_ensure_position_column_in_social_media_classes',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (183,'2026_08_27_000001_add_google_sheet_fields_to_website_follow_ups',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (184,'2026_09_04_000001_add_canva_link_to_social_media_analytics_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (185,'2026_09_04_000002_create_pinned_notifications_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (186,'2026_09_16_000001_add_lunch_alarm_settings_to_users_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (187,'2026_09_16_000002_create_meeting_alarms_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (188,'2026_09_16_000003_update_users_lunch_alarm_sound_and_duration',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (189,'2026_09_17_000001_update_shift_alarm_defaults_and_duration',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (190,'2026_09_18_000001_add_shift_alarm_sounds_to_users_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (191,'2026_09_22_000001_turn_off_shift_clock_alarms_for_everyone',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (192,'2026_09_22_000002_add_google_columns_to_users_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (193,'2026_09_26_083500_merge_duplicate_social_media_classes',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (194,'2026_09_26_091000_add_performance_indexes_to_core_tables',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (195,'2026_09_27_100000_create_digital_kpi_system_tables',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (196,'2026_09_27_110000_create_kpi_squad_members_and_enhance_reviews',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (197,'2026_09_27_120000_add_work_types_to_kpi_squad_members',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (198,'2026_09_28_000001_rename_digital_media_squad_1',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (199,'2026_09_28_100000_add_google_drive_fields_to_kpi_reviews',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (200,'2026_09_28_110000_rename_squads_to_team_a_and_digital_media',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (201,'2026_10_01_000000_add_team_to_cards_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (202,'2026_10_01_000001_add_team_to_users_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (203,'2026_10_02_000000_cleanup_labels_merge_and_remove_teams',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (204,'2026_10_03_081500_update_board_cover_images_for_teams_and_planning',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (205,'2026_10_07_150000_add_assigned_user_id_to_card_checklist_items_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (206,'2026_10_08_081000_add_folder_name_to_card_files_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (207,'2026_10_08_160000_add_review_marks_to_card_checklist_items_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (208,'2026_10_08_170000_add_assigned_user_ids_to_card_checklist_items_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (209,'2026_10_09_080000_sync_card_files_folders_across_twins',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (210,'2026_10_09_090000_sync_checklist_review_marks_across_twins',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (211,'2026_10_09_150000_create_google_search_console_tables',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (212,'2026_10_25_000001_create_gsc_sitemaps_and_inspections_tables',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (213,'2026_10_25_000002_add_indexing_snapshot_to_gsc_sites_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (214,'2026_10_25_100000_create_website_integrations_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (215,'2026_10_25_110000_create_website_posts_and_snapshots_tables',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (216,'2026_10_28_100000_add_performance_indexes_to_website_posts',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (217,'2026_10_30_160000_add_cms_fields_to_website_posts_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (218,'2026_10_31_080000_add_tag_keywords_to_website_posts_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (219,'2026_11_03_090000_add_two_factor_recovery_codes_to_users_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (220,'2026_11_03_120000_create_kiuq_ai_tables',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (221,'2026_11_03_140000_enhance_kiuq_ai_tables',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (222,'2026_11_03_150000_create_dgt_chat_tables',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (223,'2026_11_03_160000_enhance_dgt_chat_features',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (224,'2026_11_03_170000_add_chat_permission_and_indexes',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (225,'2026_11_03_180000_create_dgt_chat_calls_and_voice_features',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (226,'2026_11_03_190000_create_website_inquiries_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (227,'2026_11_03_200000_add_wallpaper_image_to_chat_user_settings',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (228,'2026_11_05_155245_add_stickers_and_enhance_chat_message_types',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (229,'2026_11_11_000001_create_production_reports_tables',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (230,'2026_11_11_100000_create_ai_translations_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (231,'2026_11_11_101000_add_call_type_and_metadata_to_chat_calls_table',1);
INSERT INTO "migrations" ("id","migration","batch") VALUES (232,'2026_11_12_140000_add_card_color_to_cards_table',2);
INSERT INTO "migrations" ("id","migration","batch") VALUES (233,'2026_11_12_150000_align_production_report_team_rosters',3);
INSERT INTO "migrations" ("id","migration","batch") VALUES (234,'2026_11_12_160000_assign_admin_digital_role_to_dara_and_kim',4);
INSERT INTO "migrations" ("id","migration","batch") VALUES (235,'2026_11_12_170000_hide_all_non_november_boards',5);
INSERT INTO "migrations" ("id","migration","batch") VALUES (236,'2026_11_13_150000_add_upload_fields_to_card_checklist_items_table',6);
INSERT INTO "migrations" ("id","migration","batch") VALUES (237,'2026_11_16_092000_add_has_upload_to_card_checklists_table',7);
INSERT INTO "migrations" ("id","migration","batch") VALUES (238,'2026_11_16_093000_add_section_to_card_checklist_items_table',8);
INSERT INTO "migrations" ("id","migration","batch") VALUES (239,'2026_11_16_101000_add_week_number_to_production_reports_table',9);
INSERT INTO "migrations" ("id","migration","batch") VALUES (240,'2026_11_16_102752_add_evaluation_details_to_kpi_reviews_table',10);
INSERT INTO "migrations" ("id","migration","batch") VALUES (241,'2026_11_16_161000_add_upload_url_to_card_checklist_items_table',11);
INSERT INTO "migrations" ("id","migration","batch") VALUES (242,'2026_11_22_170000_add_telegram_fields_to_users_table',12);
INSERT INTO "migrations" ("id","migration","batch") VALUES (243,'2026_12_01_192000_update_production_report_deadlines_to_9pm_and_7th',13);
INSERT INTO "migrations" ("id","migration","batch") VALUES (244,'2026_12_01_193000_add_scheduled_send_at_to_production_reports_table',14);
INSERT INTO "migrations" ("id","migration","batch") VALUES (245,'2026_12_03_090000_add_smm_upload_url_to_card_checklist_items_table',15);
INSERT INTO "migrations" ("id","migration","batch") VALUES (246,'2026_12_04_110000_add_board_sound_settings_to_users_table',15);
INSERT INTO "migrations" ("id","migration","batch") VALUES (247,'2026_12_07_143000_add_switch_handler_columns_to_card_checklist_items',16);
INSERT INTO "migrations" ("id","migration","batch") VALUES (248,'2026_12_07_150000_add_performance_indexes',17);
INSERT INTO "migrations" ("id","migration","batch") VALUES (249,'2026_12_08_103000_create_website_credentials_vault_tables',18);
INSERT INTO "migrations" ("id","migration","batch") VALUES (250,'2026_12_08_120000_add_class_and_icon_to_website_credentials',19);
INSERT INTO "migrations" ("id","migration","batch") VALUES (251,'2026_12_08_133000_create_website_credential_members_table',20);
INSERT INTO "migrations" ("id","migration","batch") VALUES (252,'2026_12_10_100000_add_desktop_notifications_to_chat_user_settings',21);
INSERT INTO "migrations" ("id","migration","batch") VALUES (253,'2026_12_10_110000_create_web_push_subscriptions_table',22);
INSERT INTO "migrations" ("id","migration","batch") VALUES (254,'2026_12_11_100000_create_dgt_sheets_workspace_tables',23);
INSERT INTO "migrations" ("id","migration","batch") VALUES (255,'2026_12_11_140000_add_security_policies_to_dgt_sheets_table',24);
INSERT INTO "migrations" ("id","migration","batch") VALUES (256,'2026_12_11_200000_add_lock_security_and_indexes_to_dgt_sheets',25);
INSERT INTO "migrations" ("id","migration","batch") VALUES (257,'2026_12_11_110000_update_social_media_class_cluster_positions',26);
INSERT INTO "migrations" ("id","migration","batch") VALUES (258,'2026_12_11_120000_add_icon_url_to_dgt_sheets_table',26);
INSERT INTO "migrations" ("id","migration","batch") VALUES (259,'2026_12_11_220000_add_link_access_mode_to_dgt_sheets_table',26);
INSERT INTO "migrations" ("id","migration","batch") VALUES (260,'2026_12_11_130000_add_merged_cells_to_dgt_sheet_tabs_table',27);
INSERT INTO "migrations" ("id","migration","batch") VALUES (261,'2026_12_11_140000_pad_existing_sheet_tabs_to_a_z_columns',28);
INSERT INTO "migrations" ("id","migration","batch") VALUES (262,'2026_12_11_150000_add_anti_record_blur_to_dgt_sheets_table',29);
INSERT INTO "migrations" ("id","migration","batch") VALUES (263,'2026_12_11_170000_create_board_deadline_alert_dismissals_table',30);
INSERT INTO "migrations" ("id","migration","batch") VALUES (264,'2026_12_12_082000_rename_boss_role_to_sheet',30);
INSERT INTO "migrations" ("id","migration","batch") VALUES (265,'2026_12_12_083500_release_soft_deleted_users_identifiers',30);
INSERT INTO "migrations" ("id","migration","batch") VALUES (266,'2026_12_12_101500_add_public_link_security_to_dgt_sheets_table',30);
INSERT INTO "migrations" ("id","migration","batch") VALUES (267,'2026_12_12_110000_add_public_share_token_to_dgt_sheets_table',30);
INSERT INTO "migrations" ("id","migration","batch") VALUES (268,'2026_12_15_100000_create_ai_rbac_and_staff_tables',30);
INSERT INTO "migrations" ("id","migration","batch") VALUES (269,'2026_12_15_100100_create_ai_monitoring_drafts_and_audit_tables',30);
INSERT INTO "migrations" ("id","migration","batch") VALUES (270,'2026_12_15_100200_add_auto_reply_controls_to_ai_drafts',31);
CREATE TABLE "boards" ("id" integer primary key autoincrement not null, "workspace_id" integer not null, "name" varchar not null, "slug" varchar not null, "description" text, "background_type" varchar not null default 'color', "background_value" varchar not null default '#6366f1', "visibility" varchar check ("visibility" in ('private', 'workspace', 'public')) not null default 'workspace', "is_starred" tinyint(1) not null default '0', "is_archived" tinyint(1) not null default '0', "is_template" tinyint(1) not null default '0', "created_by" integer not null, "position" integer not null default '0', "created_at" datetime, "updated_at" datetime, "deleted_at" datetime, "member_permissions" varchar not null default 'members', "card_covers_enabled" tinyint(1) not null default '1', "notifications_enabled" tinyint(1) not null default '1', "browser_notifications_enabled" tinyint(1) not null default '0', "attach_edit_activity_enabled" tinyint(1) not null default '0', "is_hidden" tinyint(1) not null default '0', "cover_type" varchar not null default 'color', "cover_value" varchar, "type" varchar not null default 'kanban', "is_active_smm" tinyint(1) not null default '0', foreign key("workspace_id") references "workspaces"("id") on delete cascade, foreign key("created_by") references "users"("id") on delete cascade);
CREATE INDEX "boards_workspace_id_index" on "boards" ("workspace_id");
CREATE INDEX "boards_created_by_index" on "boards" ("created_by");
CREATE INDEX "boards_workspace_id_is_archived_index" on "boards" ("workspace_id", "is_archived");
CREATE INDEX "boards_is_starred_index" on "boards" ("is_starred");
CREATE UNIQUE INDEX "boards_slug_unique" on "boards" ("slug");
CREATE INDEX "boards_type_index" on "boards" ("type");
CREATE INDEX "boards_is_hidden_index" on "boards" ("is_hidden");
CREATE INDEX "boards_is_archived_index" on "boards" ("is_archived");
INSERT INTO "boards" ("id","workspace_id","name","slug","description","background_type","background_value","visibility","is_starred","is_archived","is_template","created_by","position","created_at","updated_at","deleted_at","member_permissions","card_covers_enabled","notifications_enabled","browser_notifications_enabled","attach_edit_activity_enabled","is_hidden","cover_type","cover_value","type","is_active_smm") VALUES (1,1,'Planning Board','planning-board-YRzk',NULL,'color','#0f172a','workspace',0,0,0,1,0,'2026-11-12 07:29:48','2026-11-12 16:04:15',NULL,'members',1,1,0,0,0,'color',NULL,'kanban',0);
INSERT INTO "boards" ("id","workspace_id","name","slug","description","background_type","background_value","visibility","is_starred","is_archived","is_template","created_by","position","created_at","updated_at","deleted_at","member_permissions","card_covers_enabled","notifications_enabled","browser_notifications_enabled","attach_edit_activity_enabled","is_hidden","cover_type","cover_value","type","is_active_smm") VALUES (2,1,'Content Calendar','content-calendar-APjy',NULL,'color','#1e3a5f','workspace',0,0,0,1,1,'2026-11-12 07:29:48','2026-12-14 23:57:56','2026-12-14 23:57:56','members',1,1,0,0,0,'color',NULL,'kanban',0);
INSERT INTO "boards" ("id","workspace_id","name","slug","description","background_type","background_value","visibility","is_starred","is_archived","is_template","created_by","position","created_at","updated_at","deleted_at","member_permissions","card_covers_enabled","notifications_enabled","browser_notifications_enabled","attach_edit_activity_enabled","is_hidden","cover_type","cover_value","type","is_active_smm") VALUES (3,1,'Website Project','website-project-oCb5',NULL,'color','#064e3b','workspace',0,0,0,1,2,'2026-11-12 07:29:48','2026-12-14 23:57:56','2026-12-14 23:57:56','members',1,1,0,0,0,'color',NULL,'kanban',0);
INSERT INTO "boards" ("id","workspace_id","name","slug","description","background_type","background_value","visibility","is_starred","is_archived","is_template","created_by","position","created_at","updated_at","deleted_at","member_permissions","card_covers_enabled","notifications_enabled","browser_notifications_enabled","attach_edit_activity_enabled","is_hidden","cover_type","cover_value","type","is_active_smm") VALUES (4,2,'Website CRM Board','website-crm-board-9aQ1',NULL,'color','#065f46','workspace',0,0,0,1,0,'2026-11-12 07:29:48','2026-12-14 23:57:56','2026-12-14 23:57:56','members',1,1,0,0,0,'color',NULL,'kanban',0);
INSERT INTO "boards" ("id","workspace_id","name","slug","description","background_type","background_value","visibility","is_starred","is_archived","is_template","created_by","position","created_at","updated_at","deleted_at","member_permissions","card_covers_enabled","notifications_enabled","browser_notifications_enabled","attach_edit_activity_enabled","is_hidden","cover_type","cover_value","type","is_active_smm") VALUES (5,2,'eBay CRM Board','ebay-crm-board-76T6',NULL,'color','#1e40af','workspace',0,0,0,1,1,'2026-11-12 07:29:48','2026-12-14 23:57:56','2026-12-14 23:57:56','members',1,1,0,0,0,'color',NULL,'kanban',0);
INSERT INTO "boards" ("id","workspace_id","name","slug","description","background_type","background_value","visibility","is_starred","is_archived","is_template","created_by","position","created_at","updated_at","deleted_at","member_permissions","card_covers_enabled","notifications_enabled","browser_notifications_enabled","attach_edit_activity_enabled","is_hidden","cover_type","cover_value","type","is_active_smm") VALUES (6,2,'Customer Follow-up Board','customer-follow-up-board-n1G6',NULL,'color','#7c3aed','workspace',0,0,0,1,2,'2026-11-12 07:29:48','2026-12-14 23:57:56','2026-12-14 23:57:56','members',1,1,0,0,0,'color',NULL,'kanban',0);
INSERT INTO "boards" ("id","workspace_id","name","slug","description","background_type","background_value","visibility","is_starred","is_archived","is_template","created_by","position","created_at","updated_at","deleted_at","member_permissions","card_covers_enabled","notifications_enabled","browser_notifications_enabled","attach_edit_activity_enabled","is_hidden","cover_type","cover_value","type","is_active_smm") VALUES (7,3,'Shipment Tracking Board','shipment-tracking-board-hWmb',NULL,'color','#78350f','workspace',0,0,0,1,0,'2026-11-12 07:29:48','2026-12-14 23:57:56','2026-12-14 23:57:56','members',1,1,0,0,0,'color',NULL,'kanban',0);
INSERT INTO "boards" ("id","workspace_id","name","slug","description","background_type","background_value","visibility","is_starred","is_archived","is_template","created_by","position","created_at","updated_at","deleted_at","member_permissions","card_covers_enabled","notifications_enabled","browser_notifications_enabled","attach_edit_activity_enabled","is_hidden","cover_type","cover_value","type","is_active_smm") VALUES (8,3,'Delivery Management Board','delivery-management-board-QJEZ',NULL,'color','#92400e','workspace',0,0,0,1,1,'2026-11-12 07:29:48','2026-12-14 23:57:56','2026-12-14 23:57:56','members',1,1,0,0,0,'color',NULL,'kanban',0);
INSERT INTO "boards" ("id","workspace_id","name","slug","description","background_type","background_value","visibility","is_starred","is_archived","is_template","created_by","position","created_at","updated_at","deleted_at","member_permissions","card_covers_enabled","notifications_enabled","browser_notifications_enabled","attach_edit_activity_enabled","is_hidden","cover_type","cover_value","type","is_active_smm") VALUES (9,4,'Admin Tasks Board','admin-tasks-board-of7a',NULL,'color','#1e293b','workspace',0,0,0,1,0,'2026-11-12 07:29:48','2026-12-14 23:57:56','2026-12-14 23:57:56','members',1,1,0,0,0,'color',NULL,'kanban',0);
INSERT INTO "boards" ("id","workspace_id","name","slug","description","background_type","background_value","visibility","is_starred","is_archived","is_template","created_by","position","created_at","updated_at","deleted_at","member_permissions","card_covers_enabled","notifications_enabled","browser_notifications_enabled","attach_edit_activity_enabled","is_hidden","cover_type","cover_value","type","is_active_smm") VALUES (10,1,'Planning board – September 2026','planning-board-september-2026',NULL,'color','#6366f1','workspace',0,0,0,4,10,'2026-11-12 13:14:32','2026-11-12 16:03:18',NULL,'members',1,1,0,0,1,'color',NULL,'planning',0);
INSERT INTO "boards" ("id","workspace_id","name","slug","description","background_type","background_value","visibility","is_starred","is_archived","is_template","created_by","position","created_at","updated_at","deleted_at","member_permissions","card_covers_enabled","notifications_enabled","browser_notifications_enabled","attach_edit_activity_enabled","is_hidden","cover_type","cover_value","type","is_active_smm") VALUES (11,1,'Workflow board Team A – September 2026','workflow-board-team-a-september-2026',NULL,'color','#6366f1','workspace',0,0,0,4,11,'2026-11-12 13:14:32','2026-11-12 16:03:18',NULL,'members',1,1,0,0,1,'color',NULL,'workflow',0);
INSERT INTO "boards" ("id","workspace_id","name","slug","description","background_type","background_value","visibility","is_starred","is_archived","is_template","created_by","position","created_at","updated_at","deleted_at","member_permissions","card_covers_enabled","notifications_enabled","browser_notifications_enabled","attach_edit_activity_enabled","is_hidden","cover_type","cover_value","type","is_active_smm") VALUES (12,1,'Workflow board Team B – September 2026','workflow-board-team-b-september-2026',NULL,'color','#6366f1','workspace',0,0,0,4,12,'2026-11-12 13:14:32','2026-11-12 16:03:18',NULL,'members',1,1,0,0,1,'color',NULL,'workflow',0);
INSERT INTO "boards" ("id","workspace_id","name","slug","description","background_type","background_value","visibility","is_starred","is_archived","is_template","created_by","position","created_at","updated_at","deleted_at","member_permissions","card_covers_enabled","notifications_enabled","browser_notifications_enabled","attach_edit_activity_enabled","is_hidden","cover_type","cover_value","type","is_active_smm") VALUES (13,1,'SMM Planning Board – September 2026','smm-planning-board-september-2026',NULL,'color','#6366f1','workspace',0,0,0,4,13,'2026-11-12 13:14:32','2026-11-12 16:03:18',NULL,'members',1,1,0,0,1,'color',NULL,'smm',0);
INSERT INTO "boards" ("id","workspace_id","name","slug","description","background_type","background_value","visibility","is_starred","is_archived","is_template","created_by","position","created_at","updated_at","deleted_at","member_permissions","card_covers_enabled","notifications_enabled","browser_notifications_enabled","attach_edit_activity_enabled","is_hidden","cover_type","cover_value","type","is_active_smm") VALUES (14,1,'Planning board – October 2026','planning-board-october-2026',NULL,'color','#6366f1','workspace',0,0,0,4,14,'2026-11-12 13:14:32','2026-11-12 16:03:18',NULL,'members',1,1,0,0,1,'color',NULL,'planning',0);
INSERT INTO "boards" ("id","workspace_id","name","slug","description","background_type","background_value","visibility","is_starred","is_archived","is_template","created_by","position","created_at","updated_at","deleted_at","member_permissions","card_covers_enabled","notifications_enabled","browser_notifications_enabled","attach_edit_activity_enabled","is_hidden","cover_type","cover_value","type","is_active_smm") VALUES (15,1,'SMM Planning Board – October 2026','smm-planning-board-october-2026',NULL,'color','#6366f1','workspace',0,0,0,4,15,'2026-11-12 13:14:32','2026-11-12 16:03:18',NULL,'members',1,1,0,0,1,'color',NULL,'smm',0);
INSERT INTO "boards" ("id","workspace_id","name","slug","description","background_type","background_value","visibility","is_starred","is_archived","is_template","created_by","position","created_at","updated_at","deleted_at","member_permissions","card_covers_enabled","notifications_enabled","browser_notifications_enabled","attach_edit_activity_enabled","is_hidden","cover_type","cover_value","type","is_active_smm") VALUES (16,1,'Workflow board Team A – November 2026','workflow-board-team-a-november-2026',NULL,'color','#6366f1','workspace',0,0,0,4,16,'2026-11-12 13:14:32','2026-11-12 16:03:18',NULL,'members',1,1,0,0,0,'color',NULL,'workflow',0);
INSERT INTO "boards" ("id","workspace_id","name","slug","description","background_type","background_value","visibility","is_starred","is_archived","is_template","created_by","position","created_at","updated_at","deleted_at","member_permissions","card_covers_enabled","notifications_enabled","browser_notifications_enabled","attach_edit_activity_enabled","is_hidden","cover_type","cover_value","type","is_active_smm") VALUES (17,1,'Workflow board Team B – November 2026','workflow-board-team-b-november-2026',NULL,'color','#6366f1','workspace',0,0,0,4,17,'2026-11-12 13:14:32','2026-11-12 16:03:18',NULL,'members',1,1,0,0,0,'color',NULL,'workflow',0);
INSERT INTO "boards" ("id","workspace_id","name","slug","description","background_type","background_value","visibility","is_starred","is_archived","is_template","created_by","position","created_at","updated_at","deleted_at","member_permissions","card_covers_enabled","notifications_enabled","browser_notifications_enabled","attach_edit_activity_enabled","is_hidden","cover_type","cover_value","type","is_active_smm") VALUES (18,1,'SMM Planning Board – November 2026','smm-planning-board-november-2026',NULL,'color','#6366f1','workspace',0,0,0,4,18,'2026-11-12 13:14:32','2026-11-12 16:03:18',NULL,'members',1,1,0,0,0,'color',NULL,'smm',0);
INSERT INTO "boards" ("id","workspace_id","name","slug","description","background_type","background_value","visibility","is_starred","is_archived","is_template","created_by","position","created_at","updated_at","deleted_at","member_permissions","card_covers_enabled","notifications_enabled","browser_notifications_enabled","attach_edit_activity_enabled","is_hidden","cover_type","cover_value","type","is_active_smm") VALUES (19,1,'Workflow board Team A – October 2026','workflow-board-team-a-october-2026',NULL,'color','#6366f1','workspace',0,0,0,4,12,'2026-11-16 08:20:58','2026-11-16 08:20:58',NULL,'members',1,1,0,0,1,'image','https://img.miniexcavator.org/ebay/Dashboard-Icon/TeamA.webp','workflow',0);
INSERT INTO "boards" ("id","workspace_id","name","slug","description","background_type","background_value","visibility","is_starred","is_archived","is_template","created_by","position","created_at","updated_at","deleted_at","member_permissions","card_covers_enabled","notifications_enabled","browser_notifications_enabled","attach_edit_activity_enabled","is_hidden","cover_type","cover_value","type","is_active_smm") VALUES (20,1,'Workflow board Team B – October 2026','workflow-board-team-b-october-2026',NULL,'color','#6366f1','workspace',0,0,0,4,13,'2026-11-16 08:20:58','2026-11-16 08:20:58',NULL,'members',1,1,0,0,1,'image','https://img.miniexcavator.org/ebay/Dashboard-Icon/TeamB.webp','workflow',0);
INSERT INTO "boards" ("id","workspace_id","name","slug","description","background_type","background_value","visibility","is_starred","is_archived","is_template","created_by","position","created_at","updated_at","deleted_at","member_permissions","card_covers_enabled","notifications_enabled","browser_notifications_enabled","attach_edit_activity_enabled","is_hidden","cover_type","cover_value","type","is_active_smm") VALUES (21,5,'SMM Planning Board - December 2026','smm-planning-board-december-2026-r7df','','color','#6366f1','workspace',0,0,0,4,0,'2026-12-14 19:36:08','2026-12-14 19:36:08',NULL,'members',1,1,0,0,0,'image','https://img.miniexcavator.org/ebay/Dashboard-Icon/SMM.webp','smm',0);
CREATE TABLE "board_lists" ("id" integer primary key autoincrement not null, "board_id" integer not null, "name" varchar not null, "position" integer not null default '0', "is_archived" tinyint(1) not null default '0', "color" varchar, "wip_limit" integer not null default '0', "created_at" datetime, "updated_at" datetime, "deleted_at" datetime, foreign key("board_id") references "boards"("id") on delete cascade);
CREATE INDEX "board_lists_board_id_index" on "board_lists" ("board_id");
CREATE INDEX "board_lists_board_id_position_index" on "board_lists" ("board_id", "position");
CREATE INDEX "board_lists_board_id_is_archived_index" on "board_lists" ("board_id", "is_archived");
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (1,1,'Backlog',0,0,NULL,0,'2026-11-12 07:29:48','2026-11-12 07:29:48',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (2,1,'To Do',1,0,NULL,0,'2026-11-12 07:29:48','2026-11-12 07:29:48',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (3,1,'In Progress',2,0,NULL,0,'2026-11-12 07:29:48','2026-11-12 07:29:48',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (4,1,'Review',3,0,NULL,0,'2026-11-12 07:29:48','2026-11-12 07:29:48',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (5,1,'Waiting Approval',4,0,NULL,0,'2026-11-12 07:29:48','2026-11-12 07:29:48',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (6,1,'Done',5,0,NULL,0,'2026-11-12 07:29:48','2026-11-12 07:29:48',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (7,4,'New Leads',0,0,NULL,0,'2026-11-12 07:29:48','2026-12-14 23:57:56','2026-12-14 23:57:56');
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (8,4,'Contacted',1,0,NULL,0,'2026-11-12 07:29:48','2026-12-14 23:57:56','2026-12-14 23:57:56');
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (9,4,'Proposal Sent',2,0,NULL,0,'2026-11-12 07:29:48','2026-12-14 23:57:56','2026-12-14 23:57:56');
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (10,4,'Negotiation',3,0,NULL,0,'2026-11-12 07:29:48','2026-12-14 23:57:56','2026-12-14 23:57:56');
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (11,4,'Won',4,0,NULL,0,'2026-11-12 07:29:48','2026-12-14 23:57:56','2026-12-14 23:57:56');
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (12,4,'Lost',5,0,NULL,0,'2026-11-12 07:29:48','2026-12-14 23:57:56','2026-12-14 23:57:56');
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (13,5,'New Inquiry',0,0,NULL,0,'2026-11-12 07:29:48','2026-12-14 23:57:56','2026-12-14 23:57:56');
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (14,5,'Under Review',1,0,NULL,0,'2026-11-12 07:29:48','2026-12-14 23:57:56','2026-12-14 23:57:56');
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (15,5,'Authorized',2,0,NULL,0,'2026-11-12 07:29:48','2026-12-14 23:57:56','2026-12-14 23:57:56');
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (16,5,'Order Placed',3,0,NULL,0,'2026-11-12 07:29:48','2026-12-14 23:57:56','2026-12-14 23:57:56');
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (17,5,'Shipped',4,0,NULL,0,'2026-11-12 07:29:48','2026-12-14 23:57:56','2026-12-14 23:57:56');
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (18,5,'Delivered',5,0,NULL,0,'2026-11-12 07:29:48','2026-12-14 23:57:56','2026-12-14 23:57:56');
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (19,7,'New Shipment',0,0,NULL,0,'2026-11-12 07:29:48','2026-12-14 23:57:56','2026-12-14 23:57:56');
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (20,7,'Picked Up',1,0,NULL,0,'2026-11-12 07:29:48','2026-12-14 23:57:56','2026-12-14 23:57:56');
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (21,7,'In Transit',2,0,NULL,0,'2026-11-12 07:29:48','2026-12-14 23:57:56','2026-12-14 23:57:56');
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (22,7,'Out for Delivery',3,0,NULL,0,'2026-11-12 07:29:48','2026-12-14 23:57:56','2026-12-14 23:57:56');
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (23,7,'Delivered',4,0,NULL,0,'2026-11-12 07:29:48','2026-12-14 23:57:56','2026-12-14 23:57:56');
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (24,7,'Problem',5,0,NULL,0,'2026-11-12 07:29:48','2026-12-14 23:57:56','2026-12-14 23:57:56');
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (25,9,'Backlog',0,0,NULL,0,'2026-11-12 07:29:48','2026-12-14 23:57:56','2026-12-14 23:57:56');
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (26,9,'To Do',1,0,NULL,0,'2026-11-12 07:29:48','2026-12-14 23:57:56','2026-12-14 23:57:56');
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (27,9,'In Progress',2,0,NULL,0,'2026-11-12 07:29:48','2026-12-14 23:57:56','2026-12-14 23:57:56');
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (28,9,'Review',3,0,NULL,0,'2026-11-12 07:29:48','2026-12-14 23:57:56','2026-12-14 23:57:56');
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (29,9,'Waiting Approval',4,0,NULL,0,'2026-11-12 07:29:48','2026-12-14 23:57:56','2026-12-14 23:57:56');
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (30,9,'Done',5,0,NULL,0,'2026-11-12 07:29:48','2026-12-14 23:57:56','2026-12-14 23:57:56');
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (31,10,'Week 1',1,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (32,10,'Week 2',2,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (33,10,'Week 3',3,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (34,10,'Week 4',4,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (35,10,'Meeting Schedule',5,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (36,10,'Blocked/Waiting',6,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (37,11,'Backlog',1,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (38,11,'To Do',2,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (39,11,'In Progress',3,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (40,11,'Review / QC',4,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (41,11,'Done',5,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (42,12,'Backlog',1,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (43,12,'To Do',2,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (44,12,'In Progress',3,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (45,12,'Review / QC',4,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (46,12,'Done',5,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (47,13,'Week 1',1,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (48,13,'Week 2',2,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (49,13,'Week 3',3,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (50,13,'Week 4',4,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (51,13,'Final Captions',5,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (52,13,'Block/Waiting',6,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (53,14,'Week 1',1,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (54,14,'Week 2',2,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (55,14,'Week 3',3,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (56,14,'Week 4',4,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (57,14,'Meeting Schedule',5,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (58,14,'Blocked/Waiting',6,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (59,15,'Week 1',1,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (60,15,'Week 2',2,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (61,15,'Week 3',3,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (62,15,'Week 4',4,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (63,15,'Final Captions',5,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (64,15,'Block/Waiting',6,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (65,16,'Backlog',1,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (66,16,'To Do',2,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (67,16,'In Progress',3,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (68,16,'Review / QC',4,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (69,16,'Done',5,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (70,17,'Backlog',1,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (71,17,'To Do',2,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (72,17,'In Progress',3,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (73,17,'Review / QC',4,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (74,17,'Done',5,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (75,18,'Week 1',1,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (76,18,'Week 2',2,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (77,18,'Week 3',3,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (78,18,'Week 4',4,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (79,18,'Final Captions',5,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (80,18,'Block/Waiting',6,0,NULL,0,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (81,19,'Draft',1000,0,NULL,0,'2026-11-16 08:20:58','2026-11-16 08:20:58',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (82,19,'Production Team A – Digital Department',2000,0,NULL,0,'2026-11-16 08:20:58','2026-11-16 08:20:58',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (83,19,'Approved',3000,0,NULL,0,'2026-11-16 08:20:58','2026-11-16 08:20:58',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (84,19,'Blocked/Waiting',4000,0,NULL,0,'2026-11-16 08:20:58','2026-11-16 08:20:58',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (85,20,'Draft',1000,0,NULL,0,'2026-11-16 08:20:58','2026-11-16 08:20:58',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (86,20,'Production Team B – Digital Department',2000,0,NULL,0,'2026-11-16 08:20:58','2026-11-16 08:20:58',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (87,20,'Approved',3000,0,NULL,0,'2026-11-16 08:20:58','2026-11-16 08:20:58',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (88,20,'Blocked/Waiting',4000,0,NULL,0,'2026-11-16 08:20:58','2026-11-16 08:20:58',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (89,21,'Week 1',1000,0,NULL,0,'2026-12-14 19:36:08','2026-12-14 19:36:08',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (90,21,'Week 2',2000,0,NULL,0,'2026-12-14 19:36:08','2026-12-14 19:36:08',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (91,21,'Week 3',3000,0,NULL,0,'2026-12-14 19:36:08','2026-12-14 19:36:08',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (92,21,'Week 4',4000,0,NULL,0,'2026-12-14 19:36:08','2026-12-14 19:36:08',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (93,21,'Final Captions',5000,0,NULL,0,'2026-12-14 19:36:08','2026-12-14 19:36:08',NULL);
INSERT INTO "board_lists" ("id","board_id","name","position","is_archived","color","wip_limit","created_at","updated_at","deleted_at") VALUES (94,21,'Block/Waiting',6000,0,NULL,0,'2026-12-14 19:36:08','2026-12-14 19:36:08',NULL);
CREATE TABLE "cards" ("id" integer primary key autoincrement not null, "title" varchar not null, "description" text, "label" varchar not null, "sub_label" varchar, "priority" varchar not null default ('medium'), "status" varchar not null default ('todo'), "position" integer not null default ('0'), "deadline" date, "created_by" integer not null, "approved_by" integer, "approved_at" datetime, "rejection_reason" text, "reviewed_by" integer, "reviewed_at" datetime, "created_at" datetime, "updated_at" datetime, "deleted_at" datetime, "start_date" date, "due_time" time, "reminder" integer, "recurring" varchar not null default ('none'), "board_id" integer, "board_list_id" integer, "cover_image" varchar, "due_at" datetime, "due_reminder_sent" tinyint(1) not null default ('0'), "is_archived" tinyint(1) not null default ('0'), "watchers_count" integer not null default ('0'), "sync_group_id" varchar, "block_completed_at" datetime, "block_completed_by" integer, "smm_class_label" varchar, "smm_team_label" varchar, "smm_cluster_label" varchar, "content_public_date" date, "team" varchar, "card_color" varchar, foreign key("board_list_id") references board_lists("id") on delete set null on update no action, foreign key("board_id") references boards("id") on delete set null on update no action, foreign key("created_by") references users("id") on delete cascade on update no action, foreign key("approved_by") references users("id") on delete set null on update no action, foreign key("reviewed_by") references users("id") on delete set null on update no action, foreign key("block_completed_by") references "users"("id") on delete set null);
CREATE INDEX "cards_board_id_index" on "cards" ("board_id");
CREATE INDEX "cards_board_list_id_index" on "cards" ("board_list_id");
CREATE INDEX "cards_board_list_id_position_index" on "cards" ("board_list_id", "position");
CREATE INDEX "cards_deadline_index" on "cards" ("deadline");
CREATE INDEX "cards_due_at_index" on "cards" ("due_at");
CREATE INDEX "cards_is_archived_index" on "cards" ("is_archived");
CREATE INDEX "cards_label_index" on "cards" ("label");
CREATE INDEX "cards_status_index" on "cards" ("status");
CREATE INDEX "cards_status_position_index" on "cards" ("status", "position");
CREATE INDEX "cards_sync_group_id_index" on "cards" ("sync_group_id");
CREATE INDEX "cards_priority_index" on "cards" ("priority");
CREATE INDEX "cards_board_id_is_archived_index" on "cards" ("board_id", "is_archived");
CREATE INDEX "cards_position_index" on "cards" ("position");
CREATE INDEX "cards_list_arch_del_pos_idx" on "cards" ("board_list_id", "is_archived", "deleted_at", "position");
CREATE INDEX "cards_board_arch_del_idx" on "cards" ("board_id", "is_archived", "deleted_at");
CREATE INDEX "cards_smm_class_label_idx" on "cards" ("smm_class_label");
CREATE INDEX "cards_smm_team_label_idx" on "cards" ("smm_team_label");
CREATE INDEX "cards_content_pub_date_idx" on "cards" ("content_public_date");
CREATE INDEX "cards_creator_arch_del_idx" on "cards" ("created_by", "is_archived", "deleted_at");
CREATE INDEX "cards_team_index" on "cards" ("team");
CREATE INDEX "idx_cards_board_arch_del" on "cards" ("board_id", "is_archived", "deleted_at");
CREATE INDEX "idx_cards_sync_group" on "cards" ("sync_group_id");
INSERT INTO "cards" ("id","title","description","label","sub_label","priority","status","position","deadline","created_by","approved_by","approved_at","rejection_reason","reviewed_by","reviewed_at","created_at","updated_at","deleted_at","start_date","due_time","reminder","recurring","board_id","board_list_id","cover_image","due_at","due_reminder_sent","is_archived","watchers_count","sync_group_id","block_completed_at","block_completed_by","smm_class_label","smm_team_label","smm_cluster_label","content_public_date","team","card_color") VALUES (1,'📹 Create product promo video',NULL,'video','','high','todo',2,NULL,1,NULL,NULL,NULL,NULL,NULL,'2026-11-12 07:29:48','2026-12-23 13:20:24',NULL,NULL,NULL,NULL,'none',1,2,NULL,'2026-11-17 07:29:48',0,0,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'purple');
INSERT INTO "cards" ("id","title","description","label","sub_label","priority","status","position","deadline","created_by","approved_by","approved_at","rejection_reason","reviewed_by","reviewed_at","created_at","updated_at","deleted_at","start_date","due_time","reminder","recurring","board_id","board_list_id","cover_image","due_at","due_reminder_sent","is_archived","watchers_count","sync_group_id","block_completed_at","block_completed_by","smm_class_label","smm_team_label","smm_cluster_label","content_public_date","team","card_color") VALUES (2,'🎨 Design new website banner',NULL,'video','','medium','todo',3,NULL,1,NULL,NULL,NULL,NULL,NULL,'2026-11-12 07:29:48','2026-12-23 13:20:24',NULL,NULL,NULL,NULL,'none',1,2,NULL,'2026-11-16 07:29:48',0,0,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO "cards" ("id","title","description","label","sub_label","priority","status","position","deadline","created_by","approved_by","approved_at","rejection_reason","reviewed_by","reviewed_at","created_at","updated_at","deleted_at","start_date","due_time","reminder","recurring","board_id","board_list_id","cover_image","due_at","due_reminder_sent","is_archived","watchers_count","sync_group_id","block_completed_at","block_completed_by","smm_class_label","smm_team_label","smm_cluster_label","content_public_date","team","card_color") VALUES (3,'📝 Write eBay product descriptions',NULL,'video','','high','todo',0,NULL,1,NULL,NULL,NULL,NULL,NULL,'2026-11-12 07:29:48','2026-12-04 11:07:15',NULL,NULL,NULL,NULL,'none',1,3,NULL,'2026-11-17 07:29:48',0,0,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'purple');
INSERT INTO "cards" ("id","title","description","label","sub_label","priority","status","position","deadline","created_by","approved_by","approved_at","rejection_reason","reviewed_by","reviewed_at","created_at","updated_at","deleted_at","start_date","due_time","reminder","recurring","board_id","board_list_id","cover_image","due_at","due_reminder_sent","is_archived","watchers_count","sync_group_id","block_completed_at","block_completed_by","smm_class_label","smm_team_label","smm_cluster_label","content_public_date","team","card_color") VALUES (4,'📊 Prepare monthly report',NULL,'video','','urgent','todo',1,NULL,1,NULL,NULL,NULL,NULL,NULL,'2026-11-12 07:29:48','2026-12-04 11:07:13',NULL,NULL,NULL,NULL,'none',1,4,NULL,'2026-11-18 07:29:48',0,0,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'neutral');
INSERT INTO "cards" ("id","title","description","label","sub_label","priority","status","position","deadline","created_by","approved_by","approved_at","rejection_reason","reviewed_by","reviewed_at","created_at","updated_at","deleted_at","start_date","due_time","reminder","recurring","board_id","board_list_id","cover_image","due_at","due_reminder_sent","is_archived","watchers_count","sync_group_id","block_completed_at","block_completed_by","smm_class_label","smm_team_label","smm_cluster_label","content_public_date","team","card_color") VALUES (5,'PRJ IMPOSSIBLE MACHINERY - 16TH-22ND NOVEMBER - Poster Design, Long Landscape, Short Reel','SMM Campaign deliverables for Week 3.','CRM','','medium','todo',1,NULL,4,NULL,NULL,NULL,NULL,NULL,'2026-11-12 13:14:32','2026-11-12 13:14:32',NULL,NULL,NULL,NULL,'none',NULL,75,NULL,NULL,0,0,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO "cards" ("id","title","description","label","sub_label","priority","status","position","deadline","created_by","approved_by","approved_at","rejection_reason","reviewed_by","reviewed_at","created_at","updated_at","deleted_at","start_date","due_time","reminder","recurring","board_id","board_list_id","cover_image","due_at","due_reminder_sent","is_archived","watchers_count","sync_group_id","block_completed_at","block_completed_by","smm_class_label","smm_team_label","smm_cluster_label","content_public_date","team","card_color") VALUES (6,'[AI Output] TY-100 (sample)','Auto-created 4 Digital Media tasks: [Graphic], [Video], [Listing], [Content]
eBay Title: KIUQ Typhon Machinery TY-100 (sample) Mini Excavator 1800 kg 25 HP
Specs: Operating Weight 1800 kg | Engine Power 25 HP | Bucket Capacity 0.04 m3
Keywords: KIUQ, Typhon Machinery, TY-100, mini excavator, heavy equipment, 1800 kg, 25 hp','Listing','','medium','todo',1,NULL,1,NULL,NULL,NULL,NULL,NULL,'2026-12-14 23:29:38','2026-12-14 23:57:19','2026-12-14 23:57:19',NULL,NULL,NULL,'none',1,1,NULL,NULL,0,0,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO "cards" ("id","title","description","label","sub_label","priority","status","position","deadline","created_by","approved_by","approved_at","rejection_reason","reviewed_by","reviewed_at","created_at","updated_at","deleted_at","start_date","due_time","reminder","recurring","board_id","board_list_id","cover_image","due_at","due_reminder_sent","is_archived","watchers_count","sync_group_id","block_completed_at","block_completed_by","smm_class_label","smm_team_label","smm_cluster_label","content_public_date","team","card_color") VALUES (7,'[SMM 7-Platform] Next-Week Skid Steer & Mini Excavator Promo','Publish Week Start: 2026-12-21 (Prepared 1 week ahead)
Models: TY-100 Mini Excavator, STOMP-350 Skid Steer
Platforms Covered: Facebook, Instagram, X, Tumblr, YouTube, Pinterest, TikTok

Day 1 (Facebook Poster): Beat the New Year rush and upgrade your fleet before January 1st! Equip your crew with the TY-100 Mini Excavator & STOMP-350 Skid Steer.
Day 2 (Instagram Reel): Watch the STOMP-350 transform this messy jobsite in under 60 seconds. #STOMP350 #TyphonMachinery','SMM','','medium','todo',2,NULL,1,NULL,NULL,NULL,NULL,NULL,'2026-12-14 23:29:38','2026-12-14 23:57:19','2026-12-14 23:57:19',NULL,NULL,NULL,'none',1,1,NULL,NULL,0,0,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO "cards" ("id","title","description","label","sub_label","priority","status","position","deadline","created_by","approved_by","approved_at","rejection_reason","reviewed_by","reviewed_at","created_at","updated_at","deleted_at","start_date","due_time","reminder","recurring","board_id","board_list_id","cover_image","due_at","due_reminder_sent","is_archived","watchers_count","sync_group_id","block_completed_at","block_completed_by","smm_class_label","smm_team_label","smm_cluster_label","content_public_date","team","card_color") VALUES (8,'[SEO Blog] Best 1.8-Ton Mini Excavator for Landscaping 2026','SEO Title: Best 1.8-Ton Mini Excavator for Landscaping 2026
Meta Description: Discover the best 1.8 ton mini excavator for landscaping in 2026. Compare top models, features, and pricing to boost your contracting efficiency.
Slug: best-1-8-ton-mini-excavator-for-landscaping-2026
Website Class: Class 2 (proskidsteerusa.com)
QC Status: PASSED (Issues: None)

Outline:
1. Introduction to 1.8-Ton Mini Excavators in Landscaping
2. Key Benefits of a 1.8-Ton Machine for Contractors
3. Top Features to Look For in 2026 Models
4. Comparing the Best 1.8-Ton Mini Excavators
5. Maintenance Tips to Extend Equipment Lifespan
6. Conclusion and Final Recommendation','Content','','medium','todo',3,NULL,1,NULL,NULL,NULL,NULL,NULL,'2026-12-14 23:29:38','2026-12-14 23:57:19','2026-12-14 23:57:19',NULL,NULL,NULL,'none',1,1,NULL,NULL,0,0,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO "cards" ("id","title","description","label","sub_label","priority","status","position","deadline","created_by","approved_by","approved_at","rejection_reason","reviewed_by","reviewed_at","created_at","updated_at","deleted_at","start_date","due_time","reminder","recurring","board_id","board_list_id","cover_image","due_at","due_reminder_sent","is_archived","watchers_count","sync_group_id","block_completed_at","block_completed_by","smm_class_label","smm_team_label","smm_cluster_label","content_public_date","team","card_color") VALUES (9,'[SEO Blog] Live Monitor Proof: Top 2-Ton Mini Excavators 2026','Workflow: digital-seo-blog
Target: Live Monitor Proof: Top 2-Ton Mini Excavators 2026
Status: drafted
Latency: 9075 ms
Tokens: 1505','Content','','medium','todo',4,NULL,1,NULL,NULL,NULL,NULL,NULL,'2026-12-14 23:29:38','2026-12-14 23:57:19','2026-12-14 23:57:19',NULL,NULL,NULL,'none',1,1,NULL,NULL,0,0,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO "cards" ("id","title","description","label","sub_label","priority","status","position","deadline","created_by","approved_by","approved_at","rejection_reason","reviewed_by","reviewed_at","created_at","updated_at","deleted_at","start_date","due_time","reminder","recurring","board_id","board_list_id","cover_image","due_at","due_reminder_sent","is_archived","watchers_count","sync_group_id","block_completed_at","block_completed_by","smm_class_label","smm_team_label","smm_cluster_label","content_public_date","team","card_color") VALUES (10,'[Website Auto-Built] Typhon Mini Excavators Direct (Class 1)','Live Preview: http://127.0.0.1:8000/generated-websites/typhon-mini-excavators-direct-20261214/index.html
Domain Target: typhon-excavators-direct.com
Class: Class 1
Ecwid Store ID: 80100025 (cleanUrls: true, no #!)
Front Products: 4 products × 5 interactive images each
Files Generated: index.html, .htaccess, manifest.json
Next Scheduled Auto-Build: Tomorrow 07:30 AM (Asia/Phnom_Penh)','Website','','medium','todo',5,NULL,1,NULL,NULL,NULL,NULL,NULL,'2026-12-14 23:30:45','2026-12-14 23:57:19','2026-12-14 23:57:19',NULL,NULL,NULL,'none',1,1,NULL,NULL,0,0,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO "cards" ("id","title","description","label","sub_label","priority","status","position","deadline","created_by","approved_by","approved_at","rejection_reason","reviewed_by","reviewed_at","created_at","updated_at","deleted_at","start_date","due_time","reminder","recurring","board_id","board_list_id","cover_image","due_at","due_reminder_sent","is_archived","watchers_count","sync_group_id","block_completed_at","block_completed_by","smm_class_label","smm_team_label","smm_cluster_label","content_public_date","team","card_color") VALUES (11,'[Website Auto-Built] Pro Skid Steer USA (Class 2)','Live Preview: http://127.0.0.1:8000/generated-websites/pro-skid-steer-usa-20261214/index.html
Domain Target: proskidsteerusa.com
Class: Class 2
Ecwid Store ID: 80100025 (cleanUrls: true, no #!)
Front Products: 4 products × 5 interactive images each
Files Generated: index.html, .htaccess, manifest.json
Next Scheduled Auto-Build: Tomorrow 07:30 AM (Asia/Phnom_Penh)','Website','','medium','todo',6,NULL,1,NULL,NULL,NULL,NULL,NULL,'2026-12-14 23:35:05','2026-12-14 23:57:19','2026-12-14 23:57:19',NULL,NULL,NULL,'none',1,1,NULL,NULL,0,0,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO "cards" ("id","title","description","label","sub_label","priority","status","position","deadline","created_by","approved_by","approved_at","rejection_reason","reviewed_by","reviewed_at","created_at","updated_at","deleted_at","start_date","due_time","reminder","recurring","board_id","board_list_id","cover_image","due_at","due_reminder_sent","is_archived","watchers_count","sync_group_id","block_completed_at","block_completed_by","smm_class_label","smm_team_label","smm_cluster_label","content_public_date","team","card_color") VALUES (12,'[Website Auto-Built] Typhon Mini Excavators Direct (Class 1)','Live Preview: http://127.0.0.1:8000/generated-websites/typhon-mini-excavators-direct-20261214/index.html
Domain Target: typhon-excavators-usa.com
Class: Class 1
Ecwid Store ID: 80100025 (cleanUrls: true, no #!)
Front Products: 4 products × 5 interactive images each
Files Generated: index.html, .htaccess, manifest.json
Next Scheduled Auto-Build: Tomorrow 07:30 AM (Asia/Phnom_Penh)','Website','','medium','todo',7,NULL,1,NULL,NULL,NULL,NULL,NULL,'2026-12-14 23:35:05','2026-12-14 23:57:19','2026-12-14 23:57:19',NULL,NULL,NULL,'none',1,1,NULL,NULL,0,0,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO "cards" ("id","title","description","label","sub_label","priority","status","position","deadline","created_by","approved_by","approved_at","rejection_reason","reviewed_by","reviewed_at","created_at","updated_at","deleted_at","start_date","due_time","reminder","recurring","board_id","board_list_id","cover_image","due_at","due_reminder_sent","is_archived","watchers_count","sync_group_id","block_completed_at","block_completed_by","smm_class_label","smm_team_label","smm_cluster_label","content_public_date","team","card_color") VALUES (13,'[Website Auto-Built] Pro Skid Steer USA (Class 2)','Live Preview: http://127.0.0.1:8000/generated-websites/pro-skid-steer-usa-20261214/index.html
Code Engine: kiuq-site-factory-v1
Domain Target: proskidsteerusa.com
Class: Class 2
Ecwid Store ID: 80100025 (cleanUrls: true, no #!)
Front Products: 4 products × 5 interactive images each
Files Generated: index.html, .htaccess, manifest.json
Next Scheduled Auto-Build: Tomorrow 07:30 AM (Asia/Phnom_Penh)','Website','','medium','todo',8,NULL,1,NULL,NULL,NULL,NULL,NULL,'2026-12-14 23:47:49','2026-12-14 23:57:19','2026-12-14 23:57:19',NULL,NULL,NULL,'none',1,1,NULL,NULL,0,0,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO "cards" ("id","title","description","label","sub_label","priority","status","position","deadline","created_by","approved_by","approved_at","rejection_reason","reviewed_by","reviewed_at","created_at","updated_at","deleted_at","start_date","due_time","reminder","recurring","board_id","board_list_id","cover_image","due_at","due_reminder_sent","is_archived","watchers_count","sync_group_id","block_completed_at","block_completed_by","smm_class_label","smm_team_label","smm_cluster_label","content_public_date","team","card_color") VALUES (14,'[Website Auto-Built] Typhon Mini Excavators Direct (Class 1)','Live Preview: http://127.0.0.1:8000/generated-websites/typhon-mini-excavators-direct-20261214/index.html
Code Engine: kiuq-site-factory-v1
Domain Target: typhon-excavators-usa.com
Class: Class 1
Ecwid Store ID: 80100025 (cleanUrls: true, no #!)
Front Products: 4 products × 5 interactive images each
Files Generated: index.html, .htaccess, manifest.json
Next Scheduled Auto-Build: Tomorrow 07:30 AM (Asia/Phnom_Penh)','Website','','medium','todo',9,NULL,1,NULL,NULL,NULL,NULL,NULL,'2026-12-14 23:47:49','2026-12-14 23:57:19','2026-12-14 23:57:19',NULL,NULL,NULL,'none',1,1,NULL,NULL,0,0,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO "cards" ("id","title","description","label","sub_label","priority","status","position","deadline","created_by","approved_by","approved_at","rejection_reason","reviewed_by","reviewed_at","created_at","updated_at","deleted_at","start_date","due_time","reminder","recurring","board_id","board_list_id","cover_image","due_at","due_reminder_sent","is_archived","watchers_count","sync_group_id","block_completed_at","block_completed_by","smm_class_label","smm_team_label","smm_cluster_label","content_public_date","team","card_color") VALUES (15,'[Website Auto-Built] Pro Skid Steer USA (Class 1)','Live Preview: http://127.0.0.1:8000/generated-websites/pro-skid-steer-usa-20261214/index.html
Code Engine: kiuq-site-factory-v1
Domain Target: proskidsteerusa.com
Class: Class 1
Ecwid Store ID: 80100025 (cleanUrls: true, no #!)
Front Products: 4 products × 5 interactive images each
Files Generated: index.html, .htaccess, manifest.json
Next Scheduled Auto-Build: Tomorrow 07:30 AM (Asia/Phnom_Penh)','Website','','medium','todo',10,NULL,1,NULL,NULL,NULL,NULL,NULL,'2026-12-14 23:51:45','2026-12-14 23:57:19','2026-12-14 23:57:19',NULL,NULL,NULL,'none',1,1,NULL,NULL,0,0,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO "cards" ("id","title","description","label","sub_label","priority","status","position","deadline","created_by","approved_by","approved_at","rejection_reason","reviewed_by","reviewed_at","created_at","updated_at","deleted_at","start_date","due_time","reminder","recurring","board_id","board_list_id","cover_image","due_at","due_reminder_sent","is_archived","watchers_count","sync_group_id","block_completed_at","block_completed_by","smm_class_label","smm_team_label","smm_cluster_label","content_public_date","team","card_color") VALUES (16,'[Website Auto-Built] Apex Compact Loaders USA (Class 3)','Live Preview: http://127.0.0.1:8000/generated-websites/apex-compact-loaders-usa-20261214/index.html
Code Engine: kiuq-site-factory-v1
Domain Target: apexcompactloaders.com
Class: Class 3
Ecwid Store ID: 80100025 (cleanUrls: true, no #!)
Front Products: 4 products × 5 interactive images each
Files Generated: index.html, .htaccess, manifest.json
Next Scheduled Auto-Build: Tomorrow 07:30 AM (Asia/Phnom_Penh)','Website','','medium','todo',11,NULL,1,NULL,NULL,NULL,NULL,NULL,'2026-12-14 23:51:46','2026-12-14 23:57:19','2026-12-14 23:57:19',NULL,NULL,NULL,'none',1,1,NULL,NULL,0,0,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO "cards" ("id","title","description","label","sub_label","priority","status","position","deadline","created_by","approved_by","approved_at","rejection_reason","reviewed_by","reviewed_at","created_at","updated_at","deleted_at","start_date","due_time","reminder","recurring","board_id","board_list_id","cover_image","due_at","due_reminder_sent","is_archived","watchers_count","sync_group_id","block_completed_at","block_completed_by","smm_class_label","smm_team_label","smm_cluster_label","content_public_date","team","card_color") VALUES (17,'[Website Auto-Built] Apex Compact Loaders USA (Class 3)','Live Preview: http://127.0.0.1:8000/generated-websites/apex-compact-loaders-usa-20261214/index.html
Code Engine: antigravity-agy-cli
Domain Target: apexcompactloaders.com
Class: Class 3
Ecwid Store ID: 80100025 (cleanUrls: true, no #!)
Front Products: 4 products × 5 interactive images each
Files Generated: index.html, .htaccess, manifest.json
Next Scheduled Auto-Build: Tomorrow 07:30 AM (Asia/Phnom_Penh)

Antigravity agy CLI Notes:
Upgraded [index.html](file:///Applications/XAMPP/xamppfiles/htdocs/dgt-system/public/generated-websites/apex-compact-loaders-usa-20261214/index.html) for **Apex Compact Loaders USA** (`apexcompactloaders.com`, Class 3) to a luxury commercial industrial storefront standard with `#f59e0b` amber gold accents:

- **Brand-Tailored Identity & Navigation:** Replaced the generic header with a top USA dispatch strip, sticky frosted-obsidian header, `AC` monogram badge, responsive mobile drawer, and tailored copy for Apex Compact Loaders USA.
- **Editorial Studio Hero & Telemetry Rail:** Added an archit','Website','','medium','todo',12,NULL,1,NULL,NULL,NULL,NULL,NULL,'2026-12-14 23:55:29','2026-12-14 23:57:19','2026-12-14 23:57:19',NULL,NULL,NULL,'none',1,1,NULL,NULL,0,0,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO "cards" ("id","title","description","label","sub_label","priority","status","position","deadline","created_by","approved_by","approved_at","rejection_reason","reviewed_by","reviewed_at","created_at","updated_at","deleted_at","start_date","due_time","reminder","recurring","board_id","board_list_id","cover_image","due_at","due_reminder_sent","is_archived","watchers_count","sync_group_id","block_completed_at","block_completed_by","smm_class_label","smm_team_label","smm_cluster_label","content_public_date","team","card_color") VALUES (18,'[AI Output] TY-100 (sample)','Auto-created 4 Digital Media tasks: [Graphic], [Video], [Listing], [Content]
eBay Title: KIUQ Typhon Machinery TY-100 (sample) Mini Excavator 1800 kg 25 HP
Specs: Operating Weight 1800 kg | Engine Power 25 HP | Bucket Capacity 0.04 m3
Keywords: KIUQ, Typhon Machinery, TY-100, mini excavator, heavy equipment, 1800 kg, 25 hp','Listing','','medium','todo',1,NULL,1,NULL,NULL,NULL,NULL,NULL,'2026-12-14 23:57:28','2026-12-15 00:01:04','2026-12-15 00:01:04',NULL,NULL,NULL,'none',1,1,NULL,NULL,0,0,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO "cards" ("id","title","description","label","sub_label","priority","status","position","deadline","created_by","approved_by","approved_at","rejection_reason","reviewed_by","reviewed_at","created_at","updated_at","deleted_at","start_date","due_time","reminder","recurring","board_id","board_list_id","cover_image","due_at","due_reminder_sent","is_archived","watchers_count","sync_group_id","block_completed_at","block_completed_by","smm_class_label","smm_team_label","smm_cluster_label","content_public_date","team","card_color") VALUES (19,'[SMM 7-Platform] Next-Week Skid Steer & Mini Excavator Promo','Publish Week Start: 2026-12-21 (Prepared 1 week ahead)
Models: TY-100 Mini Excavator, STOMP-350 Skid Steer
Platforms Covered: Facebook, Instagram, X, Tumblr, YouTube, Pinterest, TikTok

Day 1 (Facebook Poster): Beat the New Year rush and upgrade your fleet before January 1st! Equip your crew with the TY-100 Mini Excavator & STOMP-350 Skid Steer.
Day 2 (Instagram Reel): Watch the STOMP-350 transform this messy jobsite in under 60 seconds. #STOMP350 #TyphonMachinery','SMM','','medium','todo',2,NULL,1,NULL,NULL,NULL,NULL,NULL,'2026-12-14 23:57:28','2026-12-15 00:01:04','2026-12-15 00:01:04',NULL,NULL,NULL,'none',1,1,NULL,NULL,0,0,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO "cards" ("id","title","description","label","sub_label","priority","status","position","deadline","created_by","approved_by","approved_at","rejection_reason","reviewed_by","reviewed_at","created_at","updated_at","deleted_at","start_date","due_time","reminder","recurring","board_id","board_list_id","cover_image","due_at","due_reminder_sent","is_archived","watchers_count","sync_group_id","block_completed_at","block_completed_by","smm_class_label","smm_team_label","smm_cluster_label","content_public_date","team","card_color") VALUES (20,'[SEO Blog] Best 1.8-Ton Mini Excavator for Landscaping 2026','SEO Title: Best 1.8-Ton Mini Excavator for Landscaping 2026
Meta Description: Discover the best 1.8 ton mini excavator for landscaping in 2026. Compare top models, features, and pricing to boost your contracting efficiency.
Slug: best-1-8-ton-mini-excavator-for-landscaping-2026
Website Class: Class 2 (proskidsteerusa.com)
QC Status: PASSED (Issues: None)

Outline:
1. Introduction to 1.8-Ton Mini Excavators in Landscaping
2. Key Benefits of a 1.8-Ton Machine for Contractors
3. Top Features to Look For in 2026 Models
4. Comparing the Best 1.8-Ton Mini Excavators
5. Maintenance Tips to Extend Equipment Lifespan
6. Conclusion and Final Recommendation','Content','','medium','todo',3,NULL,1,NULL,NULL,NULL,NULL,NULL,'2026-12-14 23:57:28','2026-12-15 00:01:04','2026-12-15 00:01:04',NULL,NULL,NULL,'none',1,1,NULL,NULL,0,0,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO "cards" ("id","title","description","label","sub_label","priority","status","position","deadline","created_by","approved_by","approved_at","rejection_reason","reviewed_by","reviewed_at","created_at","updated_at","deleted_at","start_date","due_time","reminder","recurring","board_id","board_list_id","cover_image","due_at","due_reminder_sent","is_archived","watchers_count","sync_group_id","block_completed_at","block_completed_by","smm_class_label","smm_team_label","smm_cluster_label","content_public_date","team","card_color") VALUES (21,'[SEO Blog] Live Monitor Proof: Top 2-Ton Mini Excavators 2026','Workflow: digital-seo-blog
Target: Live Monitor Proof: Top 2-Ton Mini Excavators 2026
Status: drafted
Latency: 9075 ms
Tokens: 1505','Content','','medium','todo',4,NULL,1,NULL,NULL,NULL,NULL,NULL,'2026-12-14 23:57:28','2026-12-15 00:01:04','2026-12-15 00:01:04',NULL,NULL,NULL,'none',1,1,NULL,NULL,0,0,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO "cards" ("id","title","description","label","sub_label","priority","status","position","deadline","created_by","approved_by","approved_at","rejection_reason","reviewed_by","reviewed_at","created_at","updated_at","deleted_at","start_date","due_time","reminder","recurring","board_id","board_list_id","cover_image","due_at","due_reminder_sent","is_archived","watchers_count","sync_group_id","block_completed_at","block_completed_by","smm_class_label","smm_team_label","smm_cluster_label","content_public_date","team","card_color") VALUES (22,'[Website Auto-Built] Heavy Wheel Loaders Hub (Class 1)','Live Preview: http://127.0.0.1:8000/generated-websites/heavy-wheel-loaders-hub-20261214/index.html
Code Engine: antigravity-agy-cli
Domain Target: heavywheelloadershub.com
Class: Class 1
Ecwid Store ID: 80100025 (cleanUrls: true, no #!)
Front Products: 4 products × 5 interactive images each
Files Generated: index.html, .htaccess, manifest.json
Next Scheduled Auto-Build: Tomorrow 07:30 AM (Asia/Phnom_Penh)

Antigravity agy CLI Notes:
Upgraded [index.html](file:///Applications/XAMPP/xamppfiles/htdocs/dgt-system/public/generated-websites/heavy-wheel-loaders-hub-20261214/index.html) for **Heavy Wheel Loaders Hub** (`heavywheelloadershub.com`, Class 1) with a cohesive luxury commercial industrial storefront design anchored around `#eab308`:

### Key Improvements
- **Brand Identity & Header**: Replaced generic branding with a custom `HW` monogram, `Heavy Wheel Loaders Hub · Class 1 Commercial Fleet` sticky header, top USA freight/warranty utility strip, and responsive mobile navigation drawer.
- **Editorial Hero & Telemetry Rib','Website','','medium','todo',5,NULL,1,NULL,NULL,NULL,NULL,NULL,'2026-12-14 23:58:00','2026-12-15 00:01:04','2026-12-15 00:01:04',NULL,NULL,NULL,'none',1,1,NULL,NULL,0,0,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO "cards" ("id","title","description","label","sub_label","priority","status","position","deadline","created_by","approved_by","approved_at","rejection_reason","reviewed_by","reviewed_at","created_at","updated_at","deleted_at","start_date","due_time","reminder","recurring","board_id","board_list_id","cover_image","due_at","due_reminder_sent","is_archived","watchers_count","sync_group_id","block_completed_at","block_completed_by","smm_class_label","smm_team_label","smm_cluster_label","content_public_date","team","card_color") VALUES (23,'[Website Auto-Built] Compact Forklifts Depot (Class 1)','Live Preview: http://127.0.0.1:8000/generated-websites/compact-forklifts-depot-20261214/index.html
Code Engine: antigravity-agy-cli
Domain Target: compactforkliftsdepot.com
Class: Class 1
Ecwid Store ID: 80100025 (cleanUrls: true, no #!)
Front Products: 4 products × 5 interactive images each
Files Generated: index.html, .htaccess, manifest.json
Next Scheduled Auto-Build: Tomorrow 07:30 AM (Asia/Phnom_Penh)

Antigravity agy CLI Notes:
Upgraded [index.html](file:///Applications/XAMPP/xamppfiles/htdocs/dgt-system/public/generated-websites/compact-forklifts-depot-20261214/index.html) for **Compact Forklifts Depot** (`compactforkliftsdepot.com`, Class 1) with a cohesive luxury commercial-industrial storefront design centered on `#2563eb`:

### Key Improvements
- **Brand Identity & `#2563eb` Cohesion**: Replaced all leftover amber/gold styling and `KQ` marks with a unified Cobalt Blue (`#2563eb`) and dark obsidian/slate industrial palette, `CF` monogram, high-contrast white-on-blue CTAs, and `Space Grotesk` + `Inter` + `JetBrain','Website','','medium','todo',6,NULL,1,NULL,NULL,NULL,NULL,NULL,'2026-12-15 00:00:35','2026-12-15 00:01:04','2026-12-15 00:01:04',NULL,NULL,NULL,'none',1,1,NULL,NULL,0,0,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO "cards" ("id","title","description","label","sub_label","priority","status","position","deadline","created_by","approved_by","approved_at","rejection_reason","reviewed_by","reviewed_at","created_at","updated_at","deleted_at","start_date","due_time","reminder","recurring","board_id","board_list_id","cover_image","due_at","due_reminder_sent","is_archived","watchers_count","sync_group_id","block_completed_at","block_completed_by","smm_class_label","smm_team_label","smm_cluster_label","content_public_date","team","card_color") VALUES (24,'[Website Auto-Built] Typhon Mini Excavators Direct (Class 1)','Live Preview: http://127.0.0.1:8000/generated-websites/typhon-mini-excavators-direct-20261215/index.html
Code Engine: antigravity-agy-cli
Domain Target: typhon-excavators-direct.com
Class: Class 1
Ecwid Store ID: 80100025 (cleanUrls: true, no #!)
Front Products: 4 products × 5 interactive images each
Files Generated: index.html, .htaccess, manifest.json
Next Scheduled Auto-Build: Tomorrow 07:30 AM (Asia/Phnom_Penh)

Antigravity agy CLI Notes:
Upgraded [index.html](file:///Applications/XAMPP/xamppfiles/htdocs/dgt-system/public/generated-websites/typhon-mini-excavators-direct-20261215/index.html) for **Typhon Mini Excavators Direct** (`typhon-excavators-direct.com`, Class 1) with an editorial luxury industrial storefront aesthetic centered on `#f59e0b` amber and deep obsidian/stone surfaces:

- **Brand Identity & Navigation**: Replaced generic header branding with a dedicated `TM` monogram, top USA warehouse/freight utility ribbon, sticky glass header with animated underline links, and a working mobile navigation drawer.
- **Editoria','Website','','medium','todo',1,NULL,1,NULL,NULL,NULL,NULL,NULL,'2026-12-15 00:11:29','2026-12-15 00:11:29',NULL,NULL,NULL,NULL,'none',1,1,NULL,NULL,0,0,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO "cards" ("id","title","description","label","sub_label","priority","status","position","deadline","created_by","approved_by","approved_at","rejection_reason","reviewed_by","reviewed_at","created_at","updated_at","deleted_at","start_date","due_time","reminder","recurring","board_id","board_list_id","cover_image","due_at","due_reminder_sent","is_archived","watchers_count","sync_group_id","block_completed_at","block_completed_by","smm_class_label","smm_team_label","smm_cluster_label","content_public_date","team","card_color") VALUES (25,'[Website Auto-Built] Pro Skid Steer USA (Class 1)','Live Preview: http://127.0.0.1:8000/generated-websites/pro-skid-steer-usa-20261215/index.html
Code Engine: antigravity-agy-cli
Domain Target: proskidsteerusa.com
Class: Class 1
Ecwid Store ID: 80100025 (cleanUrls: true, no #!)
Front Products: 4 products × 5 interactive images each
Files Generated: index.html, .htaccess, manifest.json
Next Scheduled Auto-Build: Tomorrow 07:30 AM (Asia/Phnom_Penh)

Antigravity agy CLI Notes:
Upgraded [index.html](file:///Applications/XAMPP/xamppfiles/htdocs/dgt-system/public/generated-websites/pro-skid-steer-usa-20261215/index.html) for **Pro Skid Steer USA** (`proskidsteerusa.com`, Class 1):

- **Cohesive Brand & Visual System**: Replaced generic amber/template leftovers (`KQ`, `KIUQ.COM`) with a unified **Pro Skid Steer USA** (`PS`) identity using the `#ea580c` burnt-orange accent, obsidian/charcoal studio contrast, warm neutral surfaces, and `Space Grotesk` + `Inter` + `JetBrains Mono` typography.
- **Luxury Industrial Header & Navigation**: Added a commercial dispatch utility','Website','','medium','todo',2,NULL,1,NULL,NULL,NULL,NULL,NULL,'2026-12-15 00:15:04','2026-12-15 00:15:04',NULL,NULL,NULL,NULL,'none',1,1,NULL,NULL,0,0,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO "cards" ("id","title","description","label","sub_label","priority","status","position","deadline","created_by","approved_by","approved_at","rejection_reason","reviewed_by","reviewed_at","created_at","updated_at","deleted_at","start_date","due_time","reminder","recurring","board_id","board_list_id","cover_image","due_at","due_reminder_sent","is_archived","watchers_count","sync_group_id","block_completed_at","block_completed_by","smm_class_label","smm_team_label","smm_cluster_label","content_public_date","team","card_color") VALUES (26,'[Website Auto-Built] Heavy Wheel Loaders Hub (Class 1)','Live Preview: http://127.0.0.1:8000/generated-websites/heavy-wheel-loaders-hub-20261215/index.html
Code Engine: antigravity-agy-cli
Domain Target: heavywheelloadershub.com
Class: Class 1
Ecwid Store ID: 80100025 (cleanUrls: true, no #!)
Front Products: 4 products × 5 interactive images each
Files Generated: index.html, .htaccess, manifest.json
Next Scheduled Auto-Build: Tomorrow 07:30 AM (Asia/Phnom_Penh)

Antigravity agy CLI Notes:
Upgraded [index.html](file:///Applications/XAMPP/xamppfiles/htdocs/dgt-system/public/generated-websites/heavy-wheel-loaders-hub-20261215/index.html) for **Heavy Wheel Loaders Hub** (`heavywheelloadershub.com`, Class 1) with a luxury commercial industrial storefront design:

- **Brand Identity & Visual System**: Replaced generic `KQ` branding with a cohesive `HW` industrial monogram, Safety Yellow (`#eab308`) accent system, warm carbon-obsidian dark bands (`#090c12`), architectural stone-white light surfaces (`#f7f7f5`), and `Space Grotesk` + `Inter` + `JetBrains Mono` editorial/technical typog','Website','','medium','todo',3,NULL,1,NULL,NULL,NULL,NULL,NULL,'2026-12-15 07:44:00','2026-12-15 07:44:00',NULL,NULL,NULL,NULL,'none',1,1,NULL,NULL,0,0,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO "cards" ("id","title","description","label","sub_label","priority","status","position","deadline","created_by","approved_by","approved_at","rejection_reason","reviewed_by","reviewed_at","created_at","updated_at","deleted_at","start_date","due_time","reminder","recurring","board_id","board_list_id","cover_image","due_at","due_reminder_sent","is_archived","watchers_count","sync_group_id","block_completed_at","block_completed_by","smm_class_label","smm_team_label","smm_cluster_label","content_public_date","team","card_color") VALUES (27,'[Website Auto-Built] Compact Forklifts Depot (Class 1)','Live Preview: http://127.0.0.1:8000/generated-websites/compact-forklifts-depot-20261215/index.html
Code Engine: antigravity-agy-cli
Domain Target: compactforkliftsdepot.com
Class: Class 1
Ecwid Store ID: 80100025 (cleanUrls: true, no #!)
Front Products: 4 products × 5 interactive images each
Files Generated: index.html, .htaccess, manifest.json
Next Scheduled Auto-Build: Tomorrow 07:30 AM (Asia/Phnom_Penh)

Antigravity agy CLI Notes:
Upgraded [index.html](file:///Applications/XAMPP/xamppfiles/htdocs/dgt-system/public/generated-websites/compact-forklifts-depot-20261215/index.html) into a cohesive, luxury commercial industrial storefront tailored to **Compact Forklifts Depot** (`compactforkliftsdepot.com`, Class 1):

- **Brand & Cobalt Blue (`#2563eb`) System**: Replaced leftover amber accents and generic `KQ` branding with `CFD` monogram, high-contrast white-on-`#2563eb` CTAs, Cobalt Blue radial hero glow, active borders, and `Space Grotesk` + `Inter` + `JetBrains Mono` industrial typography.
- **Architectural Header & Spli','Website','','medium','todo',4,NULL,1,NULL,NULL,NULL,NULL,NULL,'2026-12-15 08:04:24','2026-12-15 08:04:24',NULL,NULL,NULL,NULL,'none',1,1,NULL,NULL,0,0,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL);
INSERT INTO "cards" ("id","title","description","label","sub_label","priority","status","position","deadline","created_by","approved_by","approved_at","rejection_reason","reviewed_by","reviewed_at","created_at","updated_at","deleted_at","start_date","due_time","reminder","recurring","board_id","board_list_id","cover_image","due_at","due_reminder_sent","is_archived","watchers_count","sync_group_id","block_completed_at","block_completed_by","smm_class_label","smm_team_label","smm_cluster_label","content_public_date","team","card_color") VALUES (28,'[Website Auto-Built] Typhon Mini Excavators Direct (Class 1)','Live Preview: http://127.0.0.1:8000/generated-websites/typhon-mini-excavators-direct-20261215/index.html
Code Engine: antigravity-agy-cli
Domain Target: typhon-excavators-direct.com
Class: Class 1
Ecwid Store ID: 80100025 (cleanUrls: true, no #!)
Front Products: 4 products × 5 interactive images each
Files Generated: index.html, .htaccess, manifest.json
Next Scheduled Auto-Build: Tomorrow 07:30 AM (Asia/Phnom_Penh)

Antigravity agy CLI Notes:
Upgraded [index.html](file:///Applications/XAMPP/xamppfiles/htdocs/dgt-system/public/generated-websites/typhon-mini-excavators-direct-20261215/index.html) for **Typhon Mini Excavators Direct** (`typhon-excavators-direct.com`, Class 1) with a luxury commercial industrial design system built around `#f59e0b`:

- **Brand Identity & Navigation**: Replaced the generic pill header and `KQ` mark with a top USA dispatch utility strip, a sticky architectural header (`TM` mark, domain subtitle, `#f59e0b` CTA), and a responsive mobile menu drawer.
- **Editorial Typography & Visual Hierarchy**: Paired `Sp','Website','','medium','todo',5,NULL,1,NULL,NULL,NULL,NULL,NULL,'2026-12-15 08:06:56','2026-12-15 08:06:56',NULL,NULL,NULL,NULL,'none',1,1,NULL,NULL,0,0,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL);
CREATE TABLE "products" ("id" integer primary key autoincrement not null, "name" varchar not null, "sku" varchar, "category" varchar, "description" text, "brand" varchar, "model" varchar, "year" varchar, "condition" varchar not null default ('used'), "price" numeric, "currency" varchar not null default ('USD'), "is_active" tinyint(1) not null default ('1'), "image" varchar, "created_by" integer not null, "created_at" datetime, "updated_at" datetime, "deleted_at" datetime, "category_id" integer, "updated_by" integer, "status" varchar not null default ('active'), foreign key("created_by") references users("id") on delete cascade on update no action, foreign key("category_id") references product_categories("id") on delete set null on update no action, foreign key("updated_by") references users("id") on delete set null on update no action);
CREATE INDEX "products_category_index" on "products" ("category");
CREATE INDEX "products_is_active_index" on "products" ("is_active");
CREATE UNIQUE INDEX "products_sku_unique" on "products" ("sku");
INSERT INTO "products" ("id","name","sku","category","description","brand","model","year","condition","price","currency","is_active","image","created_by","created_at","updated_at","deleted_at","category_id","updated_by","status") VALUES (1,'CAT 320 Excavator',NULL,'excavator',NULL,'CAT','320','2019','used',185000,'USD',1,NULL,2,'2026-11-12 07:24:40','2026-11-12 07:24:40',NULL,NULL,NULL,'active');
INSERT INTO "products" ("id","name","sku","category","description","brand","model","year","condition","price","currency","is_active","image","created_by","created_at","updated_at","deleted_at","category_id","updated_by","status") VALUES (2,'Bobcat S650 Skid Steer',NULL,'skid_steer',NULL,'Bobcat','S650','2020','used',65000,'USD',1,NULL,2,'2026-11-12 07:24:40','2026-11-12 07:24:40',NULL,NULL,NULL,'active');
INSERT INTO "products" ("id","name","sku","category","description","brand","model","year","condition","price","currency","is_active","image","created_by","created_at","updated_at","deleted_at","category_id","updated_by","status") VALUES (3,'Toyota 3t Forklift',NULL,'forklift',NULL,'Toyota','8FG30','2018','used',28000,'USD',1,NULL,2,'2026-11-12 07:24:40','2026-11-12 07:24:40',NULL,NULL,NULL,'active');
INSERT INTO "products" ("id","name","sku","category","description","brand","model","year","condition","price","currency","is_active","image","created_by","created_at","updated_at","deleted_at","category_id","updated_by","status") VALUES (4,'Hydraulic Pump Parts',NULL,'parts',NULL,'Rexroth','A10VO',NULL,'used',3500,'USD',1,NULL,2,'2026-11-12 07:24:40','2026-11-12 07:24:40',NULL,NULL,NULL,'active');
INSERT INTO "products" ("id","name","sku","category","description","brand","model","year","condition","price","currency","is_active","image","created_by","created_at","updated_at","deleted_at","category_id","updated_by","status") VALUES (5,'Komatsu PC200-8 Excavator',NULL,'excavator',NULL,'Komatsu','PC200-8','2021','used',215000,'USD',1,NULL,2,'2026-11-12 07:24:40','2026-11-12 07:24:40',NULL,NULL,NULL,'active');
CREATE TABLE "ai_roles" ("id" integer primary key autoincrement not null, "name" varchar not null, "department" varchar not null, "description" text);
CREATE UNIQUE INDEX "ai_roles_name_unique" on "ai_roles" ("name");
INSERT INTO "ai_roles" ("id","name","department","description") VALUES (1,'super_admin','admin','Full control: users, roles, AI settings, audit');
INSERT INTO "ai_roles" ("id","name","department","description") VALUES (2,'user_admin','admin','Creates users and assigns roles; no access to AI settings or audit log');
INSERT INTO "ai_roles" ("id","name","department","description") VALUES (3,'ai_ops','admin','Owns AI prompts, alerts and the daily AI report');
INSERT INTO "ai_roles" ("id","name","department","description") VALUES (4,'crm_supervisor','crm','Monitors CRM AI, approves escalations, sees team stats');
INSERT INTO "ai_roles" ("id","name","department","description") VALUES (5,'crm_agent','crm','Reviews and sends AI draft replies');
INSERT INTO "ai_roles" ("id","name","department","description") VALUES (6,'digital_supervisor','digital','Monitors digital AI output and team tasks');
INSERT INTO "ai_roles" ("id","name","department","description") VALUES (7,'content_writer','digital','Blogs and social captions');
INSERT INTO "ai_roles" ("id","name","department","description") VALUES (8,'graphic_video','digital','Graphic and video production');
INSERT INTO "ai_roles" ("id","name","department","description") VALUES (9,'listing_specialist','digital','Reviews and publishes listings');
INSERT INTO "ai_roles" ("id","name","department","description") VALUES (10,'website_builder','digital','Websites and CMS');
INSERT INTO "ai_roles" ("id","name","department","description") VALUES (11,'smm','digital','Schedules and publishes social posts');
INSERT INTO "ai_roles" ("id","name","department","description") VALUES (12,'qc_lead','qc','Quality checks across teams');
INSERT INTO "ai_roles" ("id","name","department","description") VALUES (13,'auditor','admin','Read-only access to reports and audit log');
CREATE TABLE "ai_permissions" ("id" integer primary key autoincrement not null, "code" varchar not null, "description" text);
CREATE UNIQUE INDEX "ai_permissions_code_unique" on "ai_permissions" ("code");
INSERT INTO "ai_permissions" ("id","code","description") VALUES (1,'admin.users.manage','Create users and assign roles');
INSERT INTO "ai_permissions" ("id","code","description") VALUES (2,'admin.ai.configure','Change AI prompts, models and rules');
INSERT INTO "ai_permissions" ("id","code","description") VALUES (3,'admin.audit.read','Read the audit log');
INSERT INTO "ai_permissions" ("id","code","description") VALUES (4,'admin.tokens.manage','Create and revoke service tokens');
INSERT INTO "ai_permissions" ("id","code","description") VALUES (5,'crm.ai.view','See CRM AI activity');
INSERT INTO "ai_permissions" ("id","code","description") VALUES (6,'crm.reply.approve','Approve and send an AI draft reply');
INSERT INTO "ai_permissions" ("id","code","description") VALUES (7,'crm.reply.edit','Edit an AI draft before sending');
INSERT INTO "ai_permissions" ("id","code","description") VALUES (8,'crm.escalation.handle','Handle escalated messages');
INSERT INTO "ai_permissions" ("id","code","description") VALUES (9,'crm.stats.view','See CRM AI quality reports');
INSERT INTO "ai_permissions" ("id","code","description") VALUES (10,'digital.ai.view','See digital-team AI activity');
INSERT INTO "ai_permissions" ("id","code","description") VALUES (11,'digital.listing.approve','Approve AI listing drafts');
INSERT INTO "ai_permissions" ("id","code","description") VALUES (12,'digital.listing.publish','Publish listings to marketplaces');
INSERT INTO "ai_permissions" ("id","code","description") VALUES (13,'digital.content.approve','Approve blogs and captions');
INSERT INTO "ai_permissions" ("id","code","description") VALUES (14,'digital.website.publish','Publish websites and blogs');
INSERT INTO "ai_permissions" ("id","code","description") VALUES (15,'digital.stats.view','See digital AI quality reports');
INSERT INTO "ai_permissions" ("id","code","description") VALUES (16,'qc.review','Review and reject AI outputs');
CREATE TABLE "ai_role_permissions" ("role_id" integer not null, "permission_id" integer not null, foreign key("role_id") references "ai_roles"("id") on delete cascade, foreign key("permission_id") references "ai_permissions"("id") on delete cascade, primary key ("role_id", "permission_id"));
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (1,2);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (1,3);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (1,4);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (1,1);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (1,5);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (1,8);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (1,6);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (1,7);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (1,9);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (1,10);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (1,13);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (1,11);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (1,12);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (1,15);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (1,14);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (1,16);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (2,1);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (3,2);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (3,5);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (3,10);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (3,9);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (3,15);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (4,5);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (4,6);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (4,7);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (4,8);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (4,9);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (4,16);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (5,5);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (5,6);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (5,7);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (6,10);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (6,11);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (6,13);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (6,14);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (6,15);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (6,16);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (9,10);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (9,11);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (9,12);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (7,10);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (7,13);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (10,10);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (10,14);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (8,10);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (11,10);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (11,13);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (12,5);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (12,10);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (12,9);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (12,15);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (12,16);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (13,3);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (13,9);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (13,15);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (13,5);
INSERT INTO "ai_role_permissions" ("role_id","permission_id") VALUES (13,10);
CREATE TABLE "ai_user_roles" ("user_id" varchar not null, "role_id" integer not null, "granted_by" varchar not null, "granted_at" datetime not null default CURRENT_TIMESTAMP, "expires_at" datetime, foreign key("role_id") references "ai_roles"("id") on delete cascade, primary key ("user_id", "role_id"));
CREATE INDEX "ai_user_roles_user_id_expires_at_index" on "ai_user_roles" ("user_id", "expires_at");
INSERT INTO "ai_user_roles" ("user_id","role_id","granted_by","granted_at","expires_at") VALUES ('1',1,'seed','2026-12-14 16:07:28',NULL);
INSERT INTO "ai_user_roles" ("user_id","role_id","granted_by","granted_at","expires_at") VALUES ('3',6,'seed','2026-12-14 16:07:28',NULL);
INSERT INTO "ai_user_roles" ("user_id","role_id","granted_by","granted_at","expires_at") VALUES ('4',1,'seed','2026-12-14 16:07:28',NULL);
INSERT INTO "ai_user_roles" ("user_id","role_id","granted_by","granted_at","expires_at") VALUES ('4',6,'seed','2026-12-14 16:07:28',NULL);
INSERT INTO "ai_user_roles" ("user_id","role_id","granted_by","granted_at","expires_at") VALUES ('4',12,'seed','2026-12-14 16:07:28',NULL);
INSERT INTO "ai_user_roles" ("user_id","role_id","granted_by","granted_at","expires_at") VALUES ('5',6,'seed','2026-12-14 16:07:28',NULL);
INSERT INTO "ai_user_roles" ("user_id","role_id","granted_by","granted_at","expires_at") VALUES ('5',12,'seed','2026-12-14 16:07:28',NULL);
CREATE TABLE "ai_staff" ("user_id" varchar not null, "staff_key" varchar, "display_name" varchar not null, "department" varchar not null, "team" varchar, "squad" varchar, "reports_to" varchar, "platform_owner" text, "skills" text, primary key ("user_id"));
CREATE UNIQUE INDEX "ai_staff_staff_key_unique" on "ai_staff" ("staff_key");
INSERT INTO "ai_staff" ("user_id","staff_key","display_name","department","team","squad","reports_to","platform_owner","skills") VALUES ('3','somalika','Somalika (Supervisor)','digital','Digital Media',NULL,NULL,'[]','["management","qc"]');
INSERT INTO "ai_staff" ("user_id","staff_key","display_name","department","team","squad","reports_to","platform_owner","skills") VALUES ('4','sopordara','Dara (Head - Team A)','digital','Production A',NULL,NULL,'[]','["website","qc","management"]');
INSERT INTO "ai_staff" ("user_id","staff_key","display_name","department","team","squad","reports_to","platform_owner","skills") VALUES ('5','kim','KimOun (Head - Team B)','digital','Production B',NULL,NULL,'[]','["management","qc"]');
CREATE TABLE "ai_events" ("id" integer primary key autoincrement not null, "created_at" datetime not null default CURRENT_TIMESTAMP, "workflow" varchar not null, "department" varchar not null, "platform" varchar, "ref_id" varchar, "category" varchar, "sentiment" varchar, "urgency" varchar, "needs_human" tinyint(1), "qc_passed" tinyint(1), "qc_issues" text, "status" varchar not null, "model" varchar, "latency_ms" integer, "input_tokens" integer, "output_tokens" integer);
CREATE INDEX "ai_events_department_created_at_index" on "ai_events" ("department", "created_at");
CREATE INDEX "ai_events_status_created_at_index" on "ai_events" ("status", "created_at");
INSERT INTO "ai_events" ("id","created_at","workflow","department","platform","ref_id","category","sentiment","urgency","needs_human","qc_passed","qc_issues","status","model","latency_ms","input_tokens","output_tokens") VALUES (1,'2026-12-14 16:07:59','digital-product-launch','digital','listing','TY-100 (sample)',NULL,NULL,NULL,NULL,1,NULL,'drafted','gemini-3.5-flash-lite',1582,196,398);
INSERT INTO "ai_events" ("id","created_at","workflow","department","platform","ref_id","category","sentiment","urgency","needs_human","qc_passed","qc_issues","status","model","latency_ms","input_tokens","output_tokens") VALUES (2,'2026-12-14 16:07:59','crm-inbox-draft','crm','ebay','MSG-1001','availability','neutral','medium',0,NULL,NULL,'drafted','gemini-3.5-flash-lite',1292,291,172);
INSERT INTO "ai_events" ("id","created_at","workflow","department","platform","ref_id","category","sentiment","urgency","needs_human","qc_passed","qc_issues","status","model","latency_ms","input_tokens","output_tokens") VALUES (3,'2026-12-14 16:07:59','crm-inbox-draft','crm','ebay','MSG-1002','complaint','negative','high',1,NULL,NULL,'escalated','gemini-3.5-flash-lite',1182,293,185);
INSERT INTO "ai_events" ("id","created_at","workflow","department","platform","ref_id","category","sentiment","urgency","needs_human","qc_passed","qc_issues","status","model","latency_ms","input_tokens","output_tokens") VALUES (4,'2026-12-14 19:34:04','digital-website-auto-builder','digital','website','typhon-excavators-direct.com',NULL,NULL,NULL,NULL,1,'[]','drafted','kiuq-site-factory-v1',23,0,0);
INSERT INTO "ai_events" ("id","created_at","workflow","department","platform","ref_id","category","sentiment","urgency","needs_human","qc_passed","qc_issues","status","model","latency_ms","input_tokens","output_tokens") VALUES (5,'2026-12-14 22:29:10','digital-website-auto-builder','digital','website','proskidsteerusa.com',NULL,NULL,NULL,NULL,1,'[]','drafted','kiuq-site-factory-v1',24,0,0);
INSERT INTO "ai_events" ("id","created_at","workflow","department","platform","ref_id","category","sentiment","urgency","needs_human","qc_passed","qc_issues","status","model","latency_ms","input_tokens","output_tokens") VALUES (6,'2026-12-14 15:31:26','digital-seo-blog','digital',NULL,'Best 1.8-Ton Mini Excavator for Landscaping 2026',NULL,NULL,NULL,NULL,1,NULL,'drafted','gemini-3.5-flash-lite',13986,225,1521);
INSERT INTO "ai_events" ("id","created_at","workflow","department","platform","ref_id","category","sentiment","urgency","needs_human","qc_passed","qc_issues","status","model","latency_ms","input_tokens","output_tokens") VALUES (7,'2026-12-14 15:31:26','digital-smm-calendar','digital',NULL,'Next-Week Skid Steer & Mini Excavator Promo',NULL,NULL,NULL,NULL,1,NULL,'drafted','gemini-3.5-flash-lite',7618,194,1552);
INSERT INTO "ai_events" ("id","created_at","workflow","department","platform","ref_id","category","sentiment","urgency","needs_human","qc_passed","qc_issues","status","model","latency_ms","input_tokens","output_tokens") VALUES (8,'2026-12-14 23:12:34','digital-seo-blog','digital','blog','Live Monitor Proof: Top 2-Ton Mini Excavators 2026',NULL,NULL,NULL,NULL,1,NULL,'drafted','gemini-3.5-flash-lite',9075,220,1285);
INSERT INTO "ai_events" ("id","created_at","workflow","department","platform","ref_id","category","sentiment","urgency","needs_human","qc_passed","qc_issues","status","model","latency_ms","input_tokens","output_tokens") VALUES (9,'2026-12-14 23:12:37','digital-product-launch','digital',NULL,'TY-100 (sample)',NULL,NULL,NULL,NULL,1,NULL,'drafted','gemini-3.5-flash-lite',1621,196,395);
INSERT INTO "ai_events" ("id","created_at","workflow","department","platform","ref_id","category","sentiment","urgency","needs_human","qc_passed","qc_issues","status","model","latency_ms","input_tokens","output_tokens") VALUES (10,'2026-12-14 23:30:45','digital-website-auto-builder','digital','website','typhon-excavators-direct.com',NULL,NULL,NULL,NULL,1,'[]','drafted','kiuq-site-factory-v1',10,0,0);
INSERT INTO "ai_events" ("id","created_at","workflow","department","platform","ref_id","category","sentiment","urgency","needs_human","qc_passed","qc_issues","status","model","latency_ms","input_tokens","output_tokens") VALUES (11,'2026-12-14 23:35:05','digital-website-auto-builder','digital','website','proskidsteerusa.com',NULL,NULL,NULL,NULL,1,'[]','drafted','kiuq-site-factory-v1',21,0,0);
INSERT INTO "ai_events" ("id","created_at","workflow","department","platform","ref_id","category","sentiment","urgency","needs_human","qc_passed","qc_issues","status","model","latency_ms","input_tokens","output_tokens") VALUES (12,'2026-12-14 23:35:05','digital-website-auto-builder','digital','website','typhon-excavators-usa.com',NULL,NULL,NULL,NULL,1,'[]','drafted','kiuq-site-factory-v1',1,0,0);
INSERT INTO "ai_events" ("id","created_at","workflow","department","platform","ref_id","category","sentiment","urgency","needs_human","qc_passed","qc_issues","status","model","latency_ms","input_tokens","output_tokens") VALUES (13,'2026-12-14 23:47:49','digital-website-auto-builder','digital','website','proskidsteerusa.com',NULL,NULL,NULL,NULL,1,'[]','drafted','kiuq-site-factory-v1',22,0,0);
INSERT INTO "ai_events" ("id","created_at","workflow","department","platform","ref_id","category","sentiment","urgency","needs_human","qc_passed","qc_issues","status","model","latency_ms","input_tokens","output_tokens") VALUES (14,'2026-12-14 23:47:49','digital-website-auto-builder','digital','website','typhon-excavators-usa.com',NULL,NULL,NULL,NULL,1,'[]','drafted','kiuq-site-factory-v1',2,0,0);
INSERT INTO "ai_events" ("id","created_at","workflow","department","platform","ref_id","category","sentiment","urgency","needs_human","qc_passed","qc_issues","status","model","latency_ms","input_tokens","output_tokens") VALUES (15,'2026-12-14 23:51:39','digital-website-auto-builder','digital','website','proskidsteerusa.com',NULL,NULL,NULL,NULL,1,'[]','drafted','kiuq-site-factory-v1',73,NULL,NULL);
INSERT INTO "ai_events" ("id","created_at","workflow","department","platform","ref_id","category","sentiment","urgency","needs_human","qc_passed","qc_issues","status","model","latency_ms","input_tokens","output_tokens") VALUES (16,'2026-12-14 23:51:45','digital-website-auto-builder','digital','website','apexcompactloaders.com',NULL,NULL,NULL,NULL,1,'[]','drafted','kiuq-site-factory-v1',67,NULL,NULL);
INSERT INTO "ai_events" ("id","created_at","workflow","department","platform","ref_id","category","sentiment","urgency","needs_human","qc_passed","qc_issues","status","model","latency_ms","input_tokens","output_tokens") VALUES (17,'2026-12-14 23:52:24','digital-website-auto-builder','digital','website','apexcompactloaders.com',NULL,NULL,NULL,NULL,1,'[]','drafted','antigravity-agy-cli',184594,NULL,NULL);
INSERT INTO "ai_events" ("id","created_at","workflow","department","platform","ref_id","category","sentiment","urgency","needs_human","qc_passed","qc_issues","status","model","latency_ms","input_tokens","output_tokens") VALUES (18,'2026-12-14 23:54:08','digital-website-auto-builder','digital','website','heavywheelloadershub.com',NULL,NULL,NULL,NULL,1,'[]','drafted','antigravity-agy-cli',150712,NULL,NULL);
INSERT INTO "ai_events" ("id","created_at","workflow","department","platform","ref_id","category","sentiment","urgency","needs_human","qc_passed","qc_issues","status","model","latency_ms","input_tokens","output_tokens") VALUES (19,'2026-12-14 23:54:29','digital-website-auto-builder','digital','website','compactforkliftsdepot.com',NULL,NULL,NULL,NULL,1,'[]','drafted','antigravity-agy-cli',155329,NULL,NULL);
INSERT INTO "ai_events" ("id","created_at","workflow","department","platform","ref_id","category","sentiment","urgency","needs_human","qc_passed","qc_issues","status","model","latency_ms","input_tokens","output_tokens") VALUES (20,'2026-12-15 00:00:49','digital-website-auto-builder','digital','website','titancompactmachinery.com',NULL,NULL,NULL,NULL,1,'[]','drafted','kiuq-site-factory-v2-framework',18,0,0);
INSERT INTO "ai_events" ("id","created_at","workflow","department","platform","ref_id","category","sentiment","urgency","needs_human","qc_passed","qc_issues","status","model","latency_ms","input_tokens","output_tokens") VALUES (21,'2026-12-15 00:00:49','digital-website-auto-builder','digital','website','americanskidsteerdepot.com',NULL,NULL,NULL,NULL,1,'[]','drafted','kiuq-site-factory-v2-wordpress',4,0,0);
INSERT INTO "ai_events" ("id","created_at","workflow","department","platform","ref_id","category","sentiment","urgency","needs_human","qc_passed","qc_issues","status","model","latency_ms","input_tokens","output_tokens") VALUES (22,'2026-12-15 00:08:53','digital-website-auto-builder','digital','website','typhon-excavators-direct.com',NULL,NULL,NULL,NULL,1,'[]','drafted','antigravity-agy-cli',155796,NULL,NULL);
INSERT INTO "ai_events" ("id","created_at","workflow","department","platform","ref_id","category","sentiment","urgency","needs_human","qc_passed","qc_issues","status","model","latency_ms","input_tokens","output_tokens") VALUES (23,'2026-12-15 00:09:43','digital-smm-calendar','digital','smm','7-Platform Heavy Equipment Promo Dec 15 00:08',NULL,NULL,NULL,NULL,1,NULL,'drafted','gemini-3.5-flash-lite',4798,213,1330);
INSERT INTO "ai_events" ("id","created_at","workflow","department","platform","ref_id","category","sentiment","urgency","needs_human","qc_passed","qc_issues","status","model","latency_ms","input_tokens","output_tokens") VALUES (24,'2026-12-15 00:12:11','digital-website-auto-builder','digital','website','proskidsteerusa.com',NULL,NULL,NULL,NULL,1,'[]','drafted','antigravity-agy-cli',172520,NULL,NULL);
INSERT INTO "ai_events" ("id","created_at","workflow","department","platform","ref_id","category","sentiment","urgency","needs_human","qc_passed","qc_issues","status","model","latency_ms","input_tokens","output_tokens") VALUES (25,'2026-12-15 00:13:51','digital-smm-calendar','digital',NULL,'7-Platform Heavy Equipment Promo Dec 15 00:08',NULL,NULL,NULL,NULL,1,NULL,'drafted','gemini-3.5-flash-lite',5600,199,1662);
INSERT INTO "ai_events" ("id","created_at","workflow","department","platform","ref_id","category","sentiment","urgency","needs_human","qc_passed","qc_issues","status","model","latency_ms","input_tokens","output_tokens") VALUES (26,'2026-12-15 07:41:07','digital-website-auto-builder','digital','website','heavywheelloadershub.com',NULL,NULL,NULL,NULL,1,'[]','drafted','antigravity-agy-cli',171868,NULL,NULL);
INSERT INTO "ai_events" ("id","created_at","workflow","department","platform","ref_id","category","sentiment","urgency","needs_human","qc_passed","qc_issues","status","model","latency_ms","input_tokens","output_tokens") VALUES (27,'2026-12-15 07:43:35','digital-website-auto-builder','digital','website','titancompactmachinery.com',NULL,NULL,NULL,NULL,1,'[]','drafted','kiuq-site-factory-v2-framework',26,0,0);
INSERT INTO "ai_events" ("id","created_at","workflow","department","platform","ref_id","category","sentiment","urgency","needs_human","qc_passed","qc_issues","status","model","latency_ms","input_tokens","output_tokens") VALUES (28,'2026-12-15 07:43:35','digital-website-auto-builder','digital','website','americanskidsteerdepot.com',NULL,NULL,NULL,NULL,1,'[]','drafted','kiuq-site-factory-v2-wordpress',4,0,0);
INSERT INTO "ai_events" ("id","created_at","workflow","department","platform","ref_id","category","sentiment","urgency","needs_human","qc_passed","qc_issues","status","model","latency_ms","input_tokens","output_tokens") VALUES (29,'2026-12-15 07:43:35','digital-website-auto-builder','digital','website','emeraldearthmovers.com',NULL,NULL,NULL,NULL,1,'[]','drafted','kiuq-site-factory-v2-framework',2,0,0);
INSERT INTO "ai_events" ("id","created_at","workflow","department","platform","ref_id","category","sentiment","urgency","needs_human","qc_passed","qc_issues","status","model","latency_ms","input_tokens","output_tokens") VALUES (30,'2026-12-15 08:01:38','digital-website-auto-builder','digital','website','compactforkliftsdepot.com',NULL,NULL,NULL,NULL,1,'[]','drafted','antigravity-agy-cli',165460,NULL,NULL);
INSERT INTO "ai_events" ("id","created_at","workflow","department","platform","ref_id","category","sentiment","urgency","needs_human","qc_passed","qc_issues","status","model","latency_ms","input_tokens","output_tokens") VALUES (31,'2026-12-15 08:02:02','digital-website-auto-builder','digital','website','typhon-excavators-direct.com',NULL,NULL,NULL,NULL,1,'[]','drafted','antigravity-agy-cli',152606,NULL,NULL);
INSERT INTO "ai_events" ("id","created_at","workflow","department","platform","ref_id","category","sentiment","urgency","needs_human","qc_passed","qc_issues","status","model","latency_ms","input_tokens","output_tokens") VALUES (32,'2026-12-15 08:08:26','digital-website-auto-builder','digital','website','ironpeakexcavators.com',NULL,NULL,NULL,NULL,1,'[]','drafted','antigravity-agy-cli-react',288879,NULL,NULL);
CREATE TABLE "ai_drafts" ("id" integer primary key autoincrement not null, "draft_type" varchar not null, "department" varchar not null, "platform" varchar, "source_type" varchar, "source_ref" varchar not null, "card_id" integer, "ai_event_id" integer, "author_user_id" varchar, "customer_name" varchar, "customer_message" text, "status" varchar not null default 'ai_draft', "category" varchar, "sentiment" varchar, "urgency" varchar, "needs_human" tinyint(1) not null default '0', "reasons" text, "payload" text, "draft_content" text, "final_content" text, "reviewed_by" varchar, "reviewed_at" datetime, "created_at" datetime, "updated_at" datetime, "auto_reply_paused" tinyint(1) not null default '0', "customer_email" varchar, "subject" varchar);
CREATE INDEX "ai_drafts_source_ref_index" on "ai_drafts" ("source_ref");
CREATE INDEX "ai_drafts_card_id_index" on "ai_drafts" ("card_id");
CREATE INDEX "ai_drafts_ai_event_id_index" on "ai_drafts" ("ai_event_id");
CREATE INDEX "ai_drafts_status_index" on "ai_drafts" ("status");
INSERT INTO "ai_drafts" ("id","draft_type","department","platform","source_type","source_ref","card_id","ai_event_id","author_user_id","customer_name","customer_message","status","category","sentiment","urgency","needs_human","reasons","payload","draft_content","final_content","reviewed_by","reviewed_at","created_at","updated_at","auto_reply_paused","customer_email","subject") VALUES (1,'crm_reply','crm','ebay','external','MSG-1002',NULL,NULL,NULL,'Sarah','The machine arrived damaged and nobody answers me. I want a refund or I will open a dispute.','escalated','complaint','negative','high',1,'Damaged delivery and refund/dispute threat — requires supervisor review.',NULL,'Hello Sarah, I am very sorry to hear that your TY-100 Mini Excavator arrived damaged. I have escalated your case to our supervisor team to assist you immediately.',NULL,NULL,NULL,'2026-12-14 16:07:59','2026-12-14 16:07:59',0,NULL,NULL);
INSERT INTO "ai_drafts" ("id","draft_type","department","platform","source_type","source_ref","card_id","ai_event_id","author_user_id","customer_name","customer_message","status","category","sentiment","urgency","needs_human","reasons","payload","draft_content","final_content","reviewed_by","reviewed_at","created_at","updated_at","auto_reply_paused","customer_email","subject") VALUES (2,'crm_reply','crm','ebay','external','MSG-1001',NULL,NULL,NULL,'John','Hi, is the TY-100 still available? What is the operating weight?','approved','availability','neutral','medium',0,'Standard availability & spec inquiry.',NULL,'Hi John, thanks for your interest in the Typhon Machinery TY-100! Yes, it is available and its operating weight is 1,800 kg. Let us know if you need a shipping quote!','Hi John, thanks for your interest in the Typhon Machinery TY-100! Yes, it is available and its operating weight is 1,800 kg. Let us know if you need a shipping quote!','4','2026-12-14 17:51:28','2026-12-14 16:07:59','2026-12-14 17:51:28',0,NULL,NULL);
INSERT INTO "ai_drafts" ("id","draft_type","department","platform","source_type","source_ref","card_id","ai_event_id","author_user_id","customer_name","customer_message","status","category","sentiment","urgency","needs_human","reasons","payload","draft_content","final_content","reviewed_by","reviewed_at","created_at","updated_at","auto_reply_paused","customer_email","subject") VALUES (3,'crm_reply','crm','gmail','email_message','GMAIL-2001',NULL,NULL,NULL,'David Miller','Hi team, I saw your TY-100 Mini Excavator online. What is the operating weight and engine power, and do you ship to Dallas, TX?','ai_draft','specs','positive','medium',0,'Routine spec & shipping inquiry matched to TY-100 hub data.',NULL,'Hi David, thank you for reaching out to KIUQ / Typhon Machinery! The TY-100 Mini Excavator has an operating weight of 1,800 kg and a 25 HP engine (0.04 m3 bucket). We ship from our warehouse after payment clears — please share your Dallas ZIP code and whether you have a forklift/dock so our logistics team can prepare a freight quote!',NULL,NULL,NULL,'2026-12-14 17:52:55','2026-12-14 17:52:55',0,'david.miller@gmail.com','Specs & Hydraulic Flow for TY-100 Mini Excavator');
INSERT INTO "ai_drafts" ("id","draft_type","department","platform","source_type","source_ref","card_id","ai_event_id","author_user_id","customer_name","customer_message","status","category","sentiment","urgency","needs_human","reasons","payload","draft_content","final_content","reviewed_by","reviewed_at","created_at","updated_at","auto_reply_paused","customer_email","subject") VALUES (4,'listing','digital','listing','product','TY-100-EBAY',NULL,NULL,NULL,NULL,NULL,'ai_draft',NULL,NULL,NULL,0,'Passed automated QC: 69-char title (<=80), 0 invented numbers, 0 banned phrases.',NULL,'Title: TYPHON Machinery Mini Excavator TY-100 1800kg 25HP Bucket 0.04m3 KIUQ

• Model: TY-100 Mini Excavator
• Operating Weight: 1,800 kg
• Engine Power: 25 HP
• Bucket Capacity: 0.04 m3
• Brand: KIUQ (Typhon Machinery)',NULL,NULL,NULL,'2026-12-14 17:52:55','2026-12-14 17:52:55',0,NULL,'TYPHON Machinery Mini Excavator TY-100 1800kg 25HP Bucket 0.04m3 KIUQ');
INSERT INTO "ai_drafts" ("id","draft_type","department","platform","source_type","source_ref","card_id","ai_event_id","author_user_id","customer_name","customer_message","status","category","sentiment","urgency","needs_human","reasons","payload","draft_content","final_content","reviewed_by","reviewed_at","created_at","updated_at","auto_reply_paused","customer_email","subject") VALUES (5,'listing','digital','blog','product','BLOG-TY100-GUIDE',NULL,NULL,NULL,NULL,NULL,'ai_draft',NULL,NULL,NULL,0,'SEO QC Passed: Meta 148 chars, H2/H3 structure verified, 3 internal links suggested.',NULL,'SEO Title: 2026 Buyer Guide: 1.8-Ton Mini Excavator (TY-100)
Meta: Compare specs, 25HP power, and 1,800kg operating weight for the Typhon TY-100 Mini Excavator.

## Why Choose a 1,800 kg Mini Excavator?
Compact enough for tight residential trenches while delivering 25 HP digging power...',NULL,NULL,NULL,'2026-12-14 17:52:55','2026-12-14 17:52:55',0,NULL,'2026 Buyer Guide: Choosing a 1.8-Ton Mini Excavator (TY-100)');
INSERT INTO "ai_drafts" ("id","draft_type","department","platform","source_type","source_ref","card_id","ai_event_id","author_user_id","customer_name","customer_message","status","category","sentiment","urgency","needs_human","reasons","payload","draft_content","final_content","reviewed_by","reviewed_at","created_at","updated_at","auto_reply_paused","customer_email","subject") VALUES (8,'blog','digital','blog',NULL,'Best 1.8-Ton Mini Excavator for Landscaping 2026',20,6,NULL,NULL,NULL,'ai_draft',NULL,NULL,NULL,0,'Live Gemini 3.5 Flash Lite test passed QC (0 issues).',NULL,'SEO Title: Best 1.8-Ton Mini Excavator for Landscaping 2026
Meta Description: Discover the best 1.8 ton mini excavator for landscaping in 2026. Compare top models, features, and pricing to boost your contracting efficiency.
Slug: best-1-8-ton-mini-excavator-for-landscaping-2026
Website Class: Class 2 (proskidsteerusa.com)
QC Status: PASSED (Issues: None)

Outline:
1. Introduction to 1.8-Ton Mini Excavators in Landscaping
2. Key Benefits of a 1.8-Ton Machine for Contractors
3. Top Features to Look For in 2026 Models
4. Comparing the Best 1.8-Ton Mini Excavators
5. Maintenance Tips to Extend Equipment Lifespan
6. Conclusion and Final Recommendation',NULL,NULL,NULL,'2026-12-14 22:31:26','2026-12-14 23:57:28',0,NULL,'[Class 2 · proskidsteerusa.com] Best 1.8-Ton Mini Excavator for Landscaping 2026');
INSERT INTO "ai_drafts" ("id","draft_type","department","platform","source_type","source_ref","card_id","ai_event_id","author_user_id","customer_name","customer_message","status","category","sentiment","urgency","needs_human","reasons","payload","draft_content","final_content","reviewed_by","reviewed_at","created_at","updated_at","auto_reply_paused","customer_email","subject") VALUES (9,'social','digital','social',NULL,'Next-Week Skid Steer & Mini Excavator Promo',19,7,NULL,NULL,NULL,'ai_draft',NULL,NULL,NULL,0,'Live Gemini 3.5 Flash Lite test passed QC (0 issues).',NULL,'Publish Week Start: 2026-12-21 (Prepared 1 week ahead)
Models: TY-100 Mini Excavator, STOMP-350 Skid Steer
Platforms Covered: Facebook, Instagram, X, Tumblr, YouTube, Pinterest, TikTok

Day 1 (Facebook Poster): Beat the New Year rush and upgrade your fleet before January 1st! Equip your crew with the TY-100 Mini Excavator & STOMP-350 Skid Steer.
Day 2 (Instagram Reel): Watch the STOMP-350 transform this messy jobsite in under 60 seconds. #STOMP350 #TyphonMachinery',NULL,NULL,NULL,'2026-12-14 22:31:26','2026-12-14 23:57:28',0,NULL,'[7-Platform SMM +7d] Next-Week Skid Steer & Mini Excavator Promo (2026-12-21)');
INSERT INTO "ai_drafts" ("id","draft_type","department","platform","source_type","source_ref","card_id","ai_event_id","author_user_id","customer_name","customer_message","status","category","sentiment","urgency","needs_human","reasons","payload","draft_content","final_content","reviewed_by","reviewed_at","created_at","updated_at","auto_reply_paused","customer_email","subject") VALUES (10,'listing','digital','ebay',NULL,'TY-100 (sample)',18,1,NULL,NULL,NULL,'ai_draft',NULL,NULL,NULL,0,'Live Gemini 3.5 Flash Lite test passed QC (0 issues).',NULL,'Auto-created 4 Digital Media tasks: [Graphic], [Video], [Listing], [Content]
eBay Title: KIUQ Typhon Machinery TY-100 (sample) Mini Excavator 1800 kg 25 HP
Specs: Operating Weight 1800 kg | Engine Power 25 HP | Bucket Capacity 0.04 m3
Keywords: KIUQ, Typhon Machinery, TY-100, mini excavator, heavy equipment, 1800 kg, 25 hp',NULL,NULL,NULL,'2026-12-14 22:31:26','2026-12-14 23:57:28',0,NULL,'[Product Launch · 4 Tasks] KIUQ Typhon Machinery TY-100 Mini Excavator 1800 kg 25 HP');
INSERT INTO "ai_drafts" ("id","draft_type","department","platform","source_type","source_ref","card_id","ai_event_id","author_user_id","customer_name","customer_message","status","category","sentiment","urgency","needs_human","reasons","payload","draft_content","final_content","reviewed_by","reviewed_at","created_at","updated_at","auto_reply_paused","customer_email","subject") VALUES (11,'blog','digital','blog',NULL,'Live Monitor Proof: Top 2-Ton Mini Excavators 2026',21,8,NULL,NULL,NULL,'ai_draft',NULL,NULL,NULL,0,'Generated live by n8n + Gemini 3.5 Flash Lite (QC Passed).',NULL,'Workflow: digital-seo-blog
Target: Live Monitor Proof: Top 2-Ton Mini Excavators 2026
Status: drafted
Latency: 9075 ms
Tokens: 1505',NULL,NULL,NULL,'2026-12-14 23:29:38','2026-12-14 23:57:28',0,NULL,'[SEO Blog] Live Monitor Proof: Top 2-Ton Mini Excavators 2026');
INSERT INTO "ai_drafts" ("id","draft_type","department","platform","source_type","source_ref","card_id","ai_event_id","author_user_id","customer_name","customer_message","status","category","sentiment","urgency","needs_human","reasons","payload","draft_content","final_content","reviewed_by","reviewed_at","created_at","updated_at","auto_reply_paused","customer_email","subject") VALUES (23,'listing','digital','website','website_factory','american-skid-steer-depot-wordpress-20261215',NULL,21,NULL,NULL,NULL,'ai_draft',NULL,NULL,NULL,0,'Full long-form WORDPRESS e-commerce site generated with 4 front products (5 photos each), specs comparison, attachments, delivery timeline, SEO guides, FAQ & Ecwid Store #80100025 (cleanUrls:true).','{"slug":"american-skid-steer-depot-wordpress-20261215","brand_name":"American Skid Steer Depot","domain":"americanskidsteerdepot.com","website_class":"Class 3","stack":"wordpress","ecwid_store_id":"80100025","clean_urls":true,"code_engine":"kiuq-site-factory-v2-wordpress","agy_summary":null,"products_count":4,"images_per_product":5,"preview_url":"http:\/\/127.0.0.1:8000\/generated-websites\/american-skid-steer-depot-wordpress-20261215\/index.html","download_url":"http:\/\/127.0.0.1:8000\/generated-websites\/american-skid-steer-depot-wordpress-20261215\/american-skid-steer-depot-wordpress-20261215-wp-theme.zip","built_at":"2026-12-15T00:00:49+07:00","schedule":"Daily 07:30 AM (Asia\/Phnom_Penh)"}','Live Preview: http://127.0.0.1:8000/generated-websites/american-skid-steer-depot-wordpress-20261215/index.html
Stack: WORDPRESS
Code Engine: kiuq-site-factory-v2-wordpress
Domain Target: americanskidsteerdepot.com
Class: Class 3
Ecwid Store ID: 80100025 (cleanUrls: true, no #!)
Front Products: 4 products × 5 interactive images each
WordPress Theme ZIP: http://127.0.0.1:8000/generated-websites/american-skid-steer-depot-wordpress-20261215/american-skid-steer-depot-wordpress-20261215-wp-theme.zip',NULL,NULL,NULL,'2026-12-15 00:00:49','2026-12-15 00:00:49',0,NULL,'[WORDPRESS Website] American Skid Steer Depot (americanskidsteerdepot.com)');
INSERT INTO "ai_drafts" ("id","draft_type","department","platform","source_type","source_ref","card_id","ai_event_id","author_user_id","customer_name","customer_message","status","category","sentiment","urgency","needs_human","reasons","payload","draft_content","final_content","reviewed_by","reviewed_at","created_at","updated_at","auto_reply_paused","customer_email","subject") VALUES (24,'listing','digital','website','website_factory','typhon-mini-excavators-direct-20261215',24,22,NULL,NULL,NULL,'ai_draft',NULL,NULL,NULL,0,'Full responsive e-commerce site generated with 4 front products (5 images each), Ecwid Store #80100025 (cleanUrls:true, #! removed), and .htaccess ready for Hostinger.','{"slug":"typhon-mini-excavators-direct-20261215","brand_name":"Typhon Mini Excavators Direct","domain":"typhon-excavators-direct.com","website_class":"Class 1","ecwid_store_id":"80100025","clean_urls":true,"code_engine":"antigravity-agy-cli","agy_summary":"Upgraded [index.html](file:\/\/\/Applications\/XAMPP\/xamppfiles\/htdocs\/dgt-system\/public\/generated-websites\/typhon-mini-excavators-direct-20261215\/index.html) for **Typhon Mini Excavators Direct** (`typhon-excavators-direct.com`, Class 1) with an editorial luxury industrial storefront aesthetic centered on `#f59e0b` amber and deep obsidian\/stone surfaces:\n\n- **Brand Identity & Navigation**: Replaced generic header branding with a dedicated `TM` monogram, top USA warehouse\/freight utility ribbon, sticky glass header with animated underline links, and a working mobile navigation drawer.\n- **Editoria","products_count":4,"images_per_product":5,"preview_url":"http:\/\/127.0.0.1:8000\/generated-websites\/typhon-mini-excavators-direct-20261215\/index.html","built_at":"2026-12-15T00:11:29+07:00","schedule":"Daily 07:30 AM (Asia\/Phnom_Penh)"}','Live Preview: http://127.0.0.1:8000/generated-websites/typhon-mini-excavators-direct-20261215/index.html
Code Engine: antigravity-agy-cli
Domain Target: typhon-excavators-direct.com
Class: Class 1
Ecwid Store ID: 80100025 (cleanUrls: true, no #!)
Front Products: 4 products × 5 interactive images each
Files Generated: index.html, .htaccess, manifest.json
Next Scheduled Auto-Build: Tomorrow 07:30 AM (Asia/Phnom_Penh)

Antigravity agy CLI Notes:
Upgraded [index.html](file:///Applications/XAMPP/xamppfiles/htdocs/dgt-system/public/generated-websites/typhon-mini-excavators-direct-20261215/index.html) for **Typhon Mini Excavators Direct** (`typhon-excavators-direct.com`, Class 1) with an editorial luxury industrial storefront aesthetic centered on `#f59e0b` amber and deep obsidian/stone surfaces:

- **Brand Identity & Navigation**: Replaced generic header branding with a dedicated `TM` monogram, top USA warehouse/freight utility ribbon, sticky glass header with animated underline links, and a working mobile navigation drawer.
- **Editoria',NULL,NULL,NULL,'2026-12-15 00:11:29','2026-12-15 00:11:29',0,NULL,'[Auto-Built Website] Typhon Mini Excavators Direct (typhon-excavators-direct.com)');
INSERT INTO "ai_drafts" ("id","draft_type","department","platform","source_type","source_ref","card_id","ai_event_id","author_user_id","customer_name","customer_message","status","category","sentiment","urgency","needs_human","reasons","payload","draft_content","final_content","reviewed_by","reviewed_at","created_at","updated_at","auto_reply_paused","customer_email","subject") VALUES (25,'social','digital','social',NULL,'7-Platform Heavy Equipment Promo Dec 15 00:08',NULL,23,NULL,NULL,NULL,'ai_draft',NULL,NULL,NULL,0,'Generated live by n8n + Gemini 3.5 Flash Lite (QC Passed).',NULL,'{
    "week_theme": "Heavy Duty Winter Prep & Year-End Fleet Upgrade",
    "publish_week_start": "2026-12-21",
    "posts": [
        {
            "publish_date": "2026-12-21",
            "platform": "Facebook",
            "format": "poster",
            "hook": "Beat the New Year price jump! Secure your jobsite power today.",
            "caption": "Winter projects don''t wait for spring, and neither should your fleet. Equip your crew with the TY-100 Mini Excavator and STOMP V900 Skid Steer before the year ends. Reliable power, unmatched precision, and built to handle the toughest winter terrain. Click below to lock in your quote today!",
            "hashtags": [
                "KIUQ",
                "TyphonMachinery",
                "MiniExcavator",
                "SkidSteer",
                "HeavyEquipment",
                "ConstructionLife"
            ],
            "poster_or_video_brief": "A split-screen design showing the TY-100 digging frozen trench lines on the left, and the STOMP V900 clearing snow and debris on the right, bold text reading ''YEAR-END FLEET UPGRADE''."
        },
        {
            "publish_date": "2026-12-22",
            "platform": "Instagram",
            "format": "reel",
            "hook": "Compact footprint. Massive power. Meet your new jobsite MVP.",
            "caption": "Tight spaces? Frozen ground? No problem. The TY-100 Mini Excavator maneuvers where others can''t while packing the punch you need to finish the job ahead of schedule. Double tap if you''d run this machine on your site! 🚜💥",
            "hashtags": [
                "TY100",
                "ExcavatorLife",
                "TyphonMachinery",
                "JobsitePower",
                "Contractor",
                "HeavyMachinery"
            ],
            "poster_or_video_brief": "Dynamic reel starting with a tight close-up of the tracks, panning up to show the bucket slicing through frozen earth with trending heavy bass audio."
        },
        {
            "publish_date": "2026-12-23",
            "platform": "X",
            "format": "thread",
            "hook": "Why are top contractors switching to the STOMP V900 Skid Steer this winter? A thread 🧵👇",
            "caption": "1/4 Unmatched hydraulic flow. When temperatures drop, you need a machine that keeps pushing without hesitation. The STOMP V900 is engineered for extreme cold-weather operations. 2/4 Operator comfort is safety. Heated cab options and ergonomic controls mean your crew works efficiently even in freezing weather. 3/4 Versatility is king. Switch from bucket to auger in under a minute. One machine, endless applications. 4/4 Ready to upgrade your fleet? DM us now for end-of-year tax incentive details and secure your STOMP V900.",
            "hashtags": [
                "STOMPV900",
                "SkidSteerLife",
                "Construction",
                "FleetManagement",
                "Typhon",
                "HeavyDuty"
            ],
            "poster_or_video_brief": "High-contrast product shot of the STOMP V900 parked against a snowy backdrop, highlighting its LED light bars and heavy-duty bucket."
        },
        {
            "publish_date": "2026-12-24",
            "platform": "Tumblr",
            "format": "poster",
            "hook": "Industrial aesthetics meet brutal mechanical performance.",
            "caption": "There''s a distinct beauty in raw horsepower working against the winter elements. The TY-100 and STOMP V900 aren''t just tools; they are the backbone of modern infrastructure. Keep building what matters, no matter the season.",
            "hashtags": [
                "industrial design",
                "heavy machinery",
                "construction",
                "typhon machinery",
                "machinery aesthetics",
                "engineering"
            ],
            "poster_or_video_brief": "Cinematic, desaturated wide shot of the TY-100 silhouetted against a winter sunrise, emphasizing its mechanical lines and robust build."
        },
        {
            "publish_date": "2026-12-25",
            "platform": "YouTube",
            "format": "short",
            "hook": "POV: You finally upgraded to the STOMP V900 for winter cleanup.",
            "caption": "Nothing beats the raw efficiency of the STOMP V900 handling heavy winter muck like it''s nothing. Watch till the end for the clean push! Subscribe to KIUQ / Typhon Machinery for more jobsite breakdowns.",
            "hashtags": [
                "Shorts",
                "SkidSteerAction",
                "TyphonMachinery",
                "JobsitePOV",
                "HeavyEquipment",
                "STOMPV900"
            ],
            "poster_or_video_brief": "First-person perspective from inside the cab of the STOMP V900, smoothly pushing a massive pile of wet snow and mud off a paved worksite."
        },
        {
            "publish_date": "2026-12-26",
            "platform": "Pinterest",
            "format": "pin",
            "hook": "The Ultimate Winter Construction Setup: TY-100 & STOMP V900",
            "caption": "Looking to optimize your commercial or residential jobsite layout this winter? Discover how pairing the TY-100 Mini Excavator with the STOMP V900 Skid Steer maximizes efficiency and reduces project downtime. Save this pin for your equipment wishlist!",
            "hashtags": [
                "ConstructionEquipment",
                "MiniExcavator",
                "SkidSteer",
                "TyphonMachinery",
                "JobsiteIdeas",
                "HeavyDuty"
            ],
            "poster_or_video_brief": "Clean, vertical infographic-style pin featuring both machines side-by-side with key specs callouts and a warm, professional color palette."
        },
        {
            "publish_date": "2026-12-27",
            "platform": "TikTok",
            "format": "reel",
            "hook": "Rate this machine setup 1-10... wrong answers only! 🚜🔥",
            "caption": "The TY-100 Mini Excavator doing what it does best. Smooth rotation, deep digging force, and zero hesitation in cold mud. Drop your rating in the comments! 👇",
            "hashtags": [
                "TyphonMachinery",
                "TY100",
                "ExcavatorTok",
                "ConstructionLife",
                "HeavyEquipment",
                "Jobsite"
            ],
            "poster_or_video_brief": "Fast-paced TikTok edit featuring rhythmic cuts of the TY-100 swinging its boom, filling a dump truck, and spinning 360 degrees with trending audio sync."
        }
    ]
}',NULL,NULL,NULL,'2026-12-15 00:11:35','2026-12-15 00:13:51',0,NULL,'[SMM 7-Platform] 7-Platform Heavy Equipment Promo Dec 15 00:08');
INSERT INTO "ai_drafts" ("id","draft_type","department","platform","source_type","source_ref","card_id","ai_event_id","author_user_id","customer_name","customer_message","status","category","sentiment","urgency","needs_human","reasons","payload","draft_content","final_content","reviewed_by","reviewed_at","created_at","updated_at","auto_reply_paused","customer_email","subject") VALUES (28,'listing','digital','website','website_factory','american-skid-steer-depot-wordpress-20261215',NULL,28,NULL,NULL,NULL,'ai_draft',NULL,NULL,NULL,0,'Full long-form WORDPRESS e-commerce site generated with 4 front products (5 photos each), specs comparison, attachments, delivery timeline, SEO guides, FAQ & Ecwid Store #80100025 (cleanUrls:true).','{"slug":"american-skid-steer-depot-wordpress-20261215","brand_name":"American Skid Steer Depot","domain":"americanskidsteerdepot.com","website_class":"Class 3","stack":"wordpress","design_style":"Heavy Duty Orange (Construction Magazine)","ecwid_store_id":"80100025","clean_urls":true,"code_engine":"kiuq-site-factory-v2-wordpress","agy_summary":null,"products_count":4,"images_per_product":5,"preview_url":"http:\/\/127.0.0.1:8000\/generated-websites\/american-skid-steer-depot-wordpress-20261215\/index.html","download_url":"http:\/\/127.0.0.1:8000\/generated-websites\/american-skid-steer-depot-wordpress-20261215\/american-skid-steer-depot-wordpress-20261215-wp-theme.zip","built_at":"2026-12-15T07:43:35+07:00","schedule":"Daily 07:30 AM (Asia\/Phnom_Penh)"}','Live Preview: http://127.0.0.1:8000/generated-websites/american-skid-steer-depot-wordpress-20261215/index.html
Stack: WORDPRESS
Code Engine: kiuq-site-factory-v2-wordpress
Domain Target: americanskidsteerdepot.com
Class: Class 3
Ecwid Store ID: 80100025 (cleanUrls: true, no #!)
Front Products: 4 products × 5 interactive images each
WordPress Theme ZIP: http://127.0.0.1:8000/generated-websites/american-skid-steer-depot-wordpress-20261215/american-skid-steer-depot-wordpress-20261215-wp-theme.zip',NULL,NULL,NULL,'2026-12-15 07:43:35','2026-12-15 07:43:35',0,NULL,'[WORDPRESS Website] American Skid Steer Depot (americanskidsteerdepot.com)');
INSERT INTO "ai_drafts" ("id","draft_type","department","platform","source_type","source_ref","card_id","ai_event_id","author_user_id","customer_name","customer_message","status","category","sentiment","urgency","needs_human","reasons","payload","draft_content","final_content","reviewed_by","reviewed_at","created_at","updated_at","auto_reply_paused","customer_email","subject") VALUES (32,'listing','digital','website','website_factory','typhon-mini-excavators-direct-20261215',28,31,NULL,NULL,NULL,'ai_draft',NULL,NULL,NULL,0,'Full responsive e-commerce site generated with 4 front products (5 images each), Ecwid Store #80100025 (cleanUrls:true, #! removed), and .htaccess ready for Hostinger.','{"slug":"typhon-mini-excavators-direct-20261215","brand_name":"Typhon Mini Excavators Direct","domain":"typhon-excavators-direct.com","website_class":"Class 1","ecwid_store_id":"80100025","clean_urls":true,"code_engine":"antigravity-agy-cli","agy_summary":"Upgraded [index.html](file:\/\/\/Applications\/XAMPP\/xamppfiles\/htdocs\/dgt-system\/public\/generated-websites\/typhon-mini-excavators-direct-20261215\/index.html) for **Typhon Mini Excavators Direct** (`typhon-excavators-direct.com`, Class 1) with a luxury commercial industrial design system built around `#f59e0b`:\n\n- **Brand Identity & Navigation**: Replaced the generic pill header and `KQ` mark with a top USA dispatch utility strip, a sticky architectural header (`TM` mark, domain subtitle, `#f59e0b` CTA), and a responsive mobile menu drawer.\n- **Editorial Typography & Visual Hierarchy**: Paired `Sp","products_count":4,"images_per_product":5,"preview_url":"http:\/\/127.0.0.1:8000\/generated-websites\/typhon-mini-excavators-direct-20261215\/index.html","built_at":"2026-12-15T08:06:56+07:00","schedule":"Daily 07:30 AM (Asia\/Phnom_Penh)"}','Live Preview: http://127.0.0.1:8000/generated-websites/typhon-mini-excavators-direct-20261215/index.html
Code Engine: antigravity-agy-cli
Domain Target: typhon-excavators-direct.com
Class: Class 1
Ecwid Store ID: 80100025 (cleanUrls: true, no #!)
Front Products: 4 products × 5 interactive images each
Files Generated: index.html, .htaccess, manifest.json
Next Scheduled Auto-Build: Tomorrow 07:30 AM (Asia/Phnom_Penh)

Antigravity agy CLI Notes:
Upgraded [index.html](file:///Applications/XAMPP/xamppfiles/htdocs/dgt-system/public/generated-websites/typhon-mini-excavators-direct-20261215/index.html) for **Typhon Mini Excavators Direct** (`typhon-excavators-direct.com`, Class 1) with a luxury commercial industrial design system built around `#f59e0b`:

- **Brand Identity & Navigation**: Replaced the generic pill header and `KQ` mark with a top USA dispatch utility strip, a sticky architectural header (`TM` mark, domain subtitle, `#f59e0b` CTA), and a responsive mobile menu drawer.
- **Editorial Typography & Visual Hierarchy**: Paired `Sp',NULL,NULL,NULL,'2026-12-15 08:06:56','2026-12-15 08:06:56',0,NULL,'[Auto-Built Website] Typhon Mini Excavators Direct (typhon-excavators-direct.com)');
INSERT INTO "ai_drafts" ("id","draft_type","department","platform","source_type","source_ref","card_id","ai_event_id","author_user_id","customer_name","customer_message","status","category","sentiment","urgency","needs_human","reasons","payload","draft_content","final_content","reviewed_by","reviewed_at","created_at","updated_at","auto_reply_paused","customer_email","subject") VALUES (33,'listing','digital','website','website_factory','ironpeak-excavators-usa-react-20261215-080827',NULL,32,NULL,NULL,NULL,'ai_draft',NULL,NULL,NULL,0,'Full long-form REACT e-commerce site generated with 4 front products (5 photos each), specs comparison, attachments, delivery timeline, SEO guides, FAQ & Ecwid Store #80100025 (cleanUrls:true).','{"slug":"ironpeak-excavators-usa-react-20261215-080827","brand_name":"IronPeak Excavators USA","domain":"ironpeakexcavators.com","website_class":"Class 5","stack":"react","design_style":"100% Bespoke React + Vite by agy CLI","ecwid_store_id":"80100025","clean_urls":true,"code_engine":"antigravity-agy-cli-react","files_count":30,"files_created":["dist\/assets\/app.css","dist\/assets\/app.js","dist\/index.html","index.html","node_modules\/@babel\/code-frame\/LICENSE","node_modules\/@babel\/code-frame\/README.md","node_modules\/@babel\/code-frame\/lib\/index.js","node_modules\/@babel\/code-frame\/lib\/index.js.map","node_modules\/@babel\/code-frame\/package.json","node_modules\/@babel\/compat-data\/LICENSE","node_modules\/@babel\/compat-data\/README.md","node_modules\/@babel\/compat-data\/corejs2-built-ins.js","node_modules\/@babel\/compat-data\/corejs3-shipped-proposals.js","node_modules\/@babel\/compat-data\/data\/corejs2-built-ins.json","node_modules\/@babel\/compat-data\/data\/corejs3-shipped-proposals.json","node_modules\/@babel\/compat-data\/data\/native-modules.json","node_modules\/@babel\/compat-data\/data\/overlapping-plugins.json","node_modules\/@babel\/compat-data\/data\/plugin-bugfixes.json","node_modules\/@babel\/compat-data\/data\/plugins.json","node_modules\/@babel\/compat-data\/native-modules.js"],"agy_summary":null,"products_count":4,"images_per_product":5,"entry_file":"dist\/index.html","preview_url":"http:\/\/localhost:8000\/generated-websites\/ironpeak-excavators-usa-react-20261215-080827\/dist\/index.html","download_url":"http:\/\/127.0.0.1:8000\/generated-websites\/ironpeak-excavators-usa-react-20261215-080827\/ironpeak-excavators-usa-react-20261215-080827-react.zip","built_at":"2026-12-15T08:13:16+07:00","schedule":"Daily 07:30 AM (Asia\/Phnom_Penh)"}','Live Preview: http://127.0.0.1:8000/generated-websites/ironpeak-excavators-usa-react-20261215-080827/index.html
Stack: REACT
Code Engine: kiuq-fallback-react
Domain Target: ironpeakexcavators.com
Class: Class 5
Ecwid Store ID: 80100025 (cleanUrls: true, no #!)
Front Products: 4 products × 5 interactive images each
WordPress Theme ZIP: http://127.0.0.1:8000/generated-websites/ironpeak-excavators-usa-react-20261215-080827/ironpeak-excavators-usa-react-20261215-080827-react.zip',NULL,NULL,NULL,'2026-12-15 08:13:16','2026-12-15 08:19:36',0,NULL,'[REACT Website] IronPeak Excavators USA (ironpeakexcavators.com)');
CREATE TABLE "ai_reviews" ("id" integer primary key autoincrement not null, "event_id" integer, "draft_id" integer, "reviewer_id" varchar not null, "decision" varchar not null, "reason" text, "reviewed_at" datetime not null default CURRENT_TIMESTAMP, foreign key("event_id") references "ai_events"("id") on delete set null, foreign key("draft_id") references "ai_drafts"("id") on delete set null);
CREATE INDEX "ai_reviews_decision_reviewed_at_index" on "ai_reviews" ("decision", "reviewed_at");
INSERT INTO "ai_reviews" ("id","event_id","draft_id","reviewer_id","decision","reason","reviewed_at") VALUES (1,NULL,2,'4','approved',NULL,'2026-12-14 17:51:28');
CREATE TABLE "ai_service_tokens" ("id" integer primary key autoincrement not null, "name" varchar not null, "token_hash" varchar not null, "scopes" text, "revoked" tinyint(1) not null default '0', "created_by" varchar, "last_used_at" datetime, "created_at" datetime not null default CURRENT_TIMESTAMP);
CREATE UNIQUE INDEX "ai_service_tokens_name_unique" on "ai_service_tokens" ("name");
CREATE INDEX "ai_service_tokens_token_hash_index" on "ai_service_tokens" ("token_hash");
CREATE TABLE "ai_audit_logs" ("id" integer primary key autoincrement not null, "user_id" integer, "action" varchar not null, "target_type" varchar, "target_id" integer, "payload" text, "ip_address" varchar, "status" varchar not null default 'success', "reason" text, "created_at" datetime not null default CURRENT_TIMESTAMP, foreign key("user_id") references "users"("id") on delete set null);
CREATE INDEX "ai_audit_logs_user_id_created_at_index" on "ai_audit_logs" ("user_id", "created_at");
CREATE INDEX "ai_audit_logs_action_status_index" on "ai_audit_logs" ("action", "status");
CREATE TABLE "ai_settings" ("key" varchar not null, "value" text, "updated_by" varchar, "updated_at" datetime not null default CURRENT_TIMESTAMP, primary key ("key"));
INSERT INTO "ai_settings" ("key","value","updated_by","updated_at") VALUES ('crm_auto_reply_mode','preview','4','2026-12-15 00:11:55');
INSERT INTO "ai_settings" ("key","value","updated_by","updated_at") VALUES ('website_factory_last_date','2026-12-15','from-scratch-react','2026-12-15 08:13:16');
INSERT INTO "ai_settings" ("key","value","updated_by","updated_at") VALUES ('website_factory_last_slug','ironpeak-excavators-usa-react-20261215-080827','from-scratch-react','2026-12-15 08:13:16');
INSERT INTO "ai_settings" ("key","value","updated_by","updated_at") VALUES ('ai_automation_enabled','true','system','2026-12-14 23:11:57');
INSERT INTO "ai_settings" ("key","value","updated_by","updated_at") VALUES ('website_factory_seq','9','4','2026-12-15 08:04:24');
INSERT INTO "ai_settings" ("key","value","updated_by","updated_at") VALUES ('agy_code_engine','always_agy','system','2026-12-14 23:51:29');
INSERT INTO "ai_settings" ("key","value","updated_by","updated_at") VALUES ('website_factory_style_seq','1','from-scratch-react','2026-12-15 08:08:27');
CREATE VIEW v_ai_user_permissions AS
                SELECT ur.user_id, p.code AS permission
                FROM ai_user_roles ur
                JOIN ai_role_permissions rp ON rp.role_id = ur.role_id
                JOIN ai_permissions p ON p.id = rp.permission_id
                WHERE ur.expires_at IS NULL OR ur.expires_at > CURRENT_TIMESTAMP;
CREATE VIEW v_ai_cross_reviewers AS
            SELECT a.user_id AS author, b.user_id AS reviewer
            FROM ai_staff a
            JOIN ai_staff b
              ON a.department = 'digital' AND b.department = 'digital'
             AND a.team IN ('Production A', 'Production B')
             AND b.team IN ('Production A', 'Production B')
             AND a.team <> b.team;
CREATE TABLE "ai_conversations" ("id" integer primary key autoincrement not null, "user_id" integer not null, "title" varchar not null default 'New Chat', "mode" varchar not null default 'general', "is_pinned" tinyint(1) not null default '0', "last_message_at" datetime, "created_at" datetime, "updated_at" datetime, "deleted_at" datetime, "is_archived" tinyint(1) not null default '0', foreign key("user_id") references "users"("id") on delete cascade);
CREATE INDEX "ai_conversations_user_id_updated_at_index" on "ai_conversations" ("user_id", "updated_at");
CREATE INDEX "ai_conversations_mode_index" on "ai_conversations" ("mode");
CREATE INDEX "ai_conversations_is_archived_index" on "ai_conversations" ("is_archived");
INSERT INTO "ai_conversations" ("id","user_id","title","mode","is_pinned","last_message_at","created_at","updated_at","deleted_at","is_archived") VALUES (1,4,'Test Smart Search','general',0,NULL,'2026-11-12 14:57:05','2026-11-12 14:57:05',NULL,0);
INSERT INTO "ai_conversations" ("id","user_id","title","mode","is_pinned","last_message_at","created_at","updated_at","deleted_at","is_archived") VALUES (2,4,'Test Smart Search','general',0,'2026-11-12 14:57:18','2026-11-12 14:57:18','2026-11-12 14:57:18',NULL,0);
INSERT INTO "ai_conversations" ("id","user_id","title","mode","is_pinned","last_message_at","created_at","updated_at","deleted_at","is_archived") VALUES (3,4,'Test Smart Search','general',0,NULL,'2026-11-12 14:57:44','2026-11-12 14:57:44',NULL,0);
INSERT INTO "ai_conversations" ("id","user_id","title","mode","is_pinned","last_message_at","created_at","updated_at","deleted_at","is_archived") VALUES (4,4,'Test Card Search','general',0,NULL,'2026-11-12 14:57:49','2026-11-12 14:57:49',NULL,0);
INSERT INTO "ai_conversations" ("id","user_id","title","mode","is_pinned","last_message_at","created_at","updated_at","deleted_at","is_archived") VALUES (5,4,'Test Board Search','general',0,NULL,'2026-11-12 14:57:55','2026-11-12 14:57:55',NULL,0);
INSERT INTO "ai_conversations" ("id","user_id","title","mode","is_pinned","last_message_at","created_at","updated_at","deleted_at","is_archived") VALUES (6,4,'Test Report Search','general',0,'2026-11-12 14:58:00','2026-11-12 14:58:00','2026-11-12 14:58:00',NULL,0);
INSERT INTO "ai_conversations" ("id","user_id","title","mode","is_pinned","last_message_at","created_at","updated_at","deleted_at","is_archived") VALUES (7,4,'Test Report Search','general',0,NULL,'2026-11-12 14:58:10','2026-11-12 14:58:10',NULL,0);
CREATE TABLE "ai_messages" ("id" integer primary key autoincrement not null, "conversation_id" integer not null, "user_id" integer, "role" varchar check ("role" in ('user', 'model', 'system')) not null default 'user', "content" text not null, "action_type" varchar, "action_data" text, "action_status" varchar, "attachments" text, "tokens_used" integer, "created_at" datetime, "updated_at" datetime, foreign key("conversation_id") references "ai_conversations"("id") on delete cascade, foreign key("user_id") references "users"("id") on delete set null);
CREATE INDEX "ai_messages_conversation_id_created_at_index" on "ai_messages" ("conversation_id", "created_at");
CREATE INDEX "ai_messages_action_status_index" on "ai_messages" ("action_status");
INSERT INTO "ai_messages" ("id","conversation_id","user_id","role","content","action_type","action_data","action_status","attachments","tokens_used","created_at","updated_at") VALUES (1,2,4,'user','Hello KIUQ AI',NULL,NULL,NULL,NULL,NULL,'2026-11-12 14:57:18','2026-11-12 14:57:18');
INSERT INTO "ai_messages" ("id","conversation_id","user_id","role","content","action_type","action_data","action_status","attachments","tokens_used","created_at","updated_at") VALUES (2,2,NULL,'model','I have received your request. The external AI service is currently taking longer than usual to respond. Please resend or continue your prompt in a few moments.',NULL,NULL,NULL,NULL,NULL,'2026-11-12 14:57:18','2026-11-12 14:57:18');
INSERT INTO "ai_messages" ("id","conversation_id","user_id","role","content","action_type","action_data","action_status","attachments","tokens_used","created_at","updated_at") VALUES (3,3,4,'user','train AI to smart i can search anything any section inside my system as well thanks',NULL,NULL,NULL,NULL,NULL,'2026-11-12 14:57:44','2026-11-12 14:57:44');
INSERT INTO "ai_messages" ("id","conversation_id","user_id","role","content","action_type","action_data","action_status","attachments","tokens_used","created_at","updated_at") VALUES (4,3,4,'model','### 🧠 Universal AI Search Trained & Active Across All System Sections

KIUQ AI is now deeply trained and equipped with **Universal Omniscient Search** across every single section, database table, and operational workflow in the **DGT System**.

You can search, query, inspect, and get direct links for anything across these **12 System Sections**:

| Section | What You Can Search | Live Records in DB | Quick Access Link |
| :--- | :--- | :--- | :--- |
| 📌 **Kanban Boards** | Monthly roadmaps (Sep/Oct/Nov), Workflow Boards (Team A & B), SMM boards, active & hidden boards | **18 Boards** | [Open Boards](/boards) |
| 🗂️ **Task Cards** | Any task by title, description, ID (`CRD-xxx`), assignee (Chhay, Dara, Kim, etc.), label, or checklist | **5 Cards** | [Workload Analytics](/tasks-count) |
| 📋 **Production Reports** | Member Daily Reports (due 5:00 PM), Weekly Team Reports (Team A & B), Monthly Reports with PDF/Word | **20 Reports** | [Production Reports](/production-reports) |
| 🌐 **Websites & CMS** | Connected domains, SSL status, QC audits, WordPress blog drafts & live published articles | **50 Sites / 240 Posts** | [Websites](/websites) · [CMS Posts](/websites/posts) |
| 🔍 **Google Search Console** | Indexed pages, non-indexed issues, sitemaps, clicks, impressions, and top ranking keywords | **0 Properties** | [GSC Analytics](/websites/google-search-console) |
| 📱 **Social Media (SMM)** | SMM channel handles, campaign planning, and twin-card sync across planning and workflow boards | **0 Channels** | [SMM Dashboard](/social-media) · [SMM Boards](/smm-boards) |
| 🏆 **KPI Performance** | Squad reviews, monthly employee KPI evaluations, supervisor skill grading & scorecards | **0 Tasks** | [KPI System](/kpi) |
| 👥 **Staff & Members** | Organization roster: Team A (Dara - 6 members), Team B (Kim - 4 members), Supervisor, roles, emails | **16 Staff** | [Staff Directory](/members) |
| 📓 **Notes Knowledge Base** | Team SOP documentation, folder trees, and personal scratchpad checklists | **0 Notes** | [Team Notes](/notes/team) · [Private Notes](/notes/private) |
| 📥 **Customer Inquiries** | Inbound customer leads captured live from Contact Form 7 on connected WordPress sites | **2 Inquiries** | [Inquiries](/websites/inquiries) |
| 💬 **Chat & WebRTC** | 1-on-1 private messaging, department channels, WebRTC voice/video calls | Active Workspace | [Open Chat](/chat) |
| 🧭 **System Navigation** | Direct deep-links to every verified page, admin setting, and tools | 25+ Verified Routes | [Settings](/admin/settings) |

---

#### 💡 How You Can Search Right Now (Try Any Prompt Below):
- **Task Cards**: `"find card promo video"` or `"cards assigned to Chhay"` or `"CRD-1"`
- **Boards**: `"find planning board november"` or `"workflow board team b"` or `"hidden boards"`
- **Production Reports**: `"show team a reports"` or `"today daily reports"` or `"compile weekly report"`
- **Websites**: `"list all live websites"` or `"check american excavator"`
- **Search Console (GSC)**: `"show not-indexed pages in search console"`
- **Staff**: `"list team b members"` or `"find kim"` or `"who is in team a"`

#### ⚡ Live Active Records in Your System:
- **Boards**: [**SMM Planning Board – November 2026**](/boards/smm-planning-board-november-2026) · [**Workflow board Team B – November 2026**](/boards/workflow-board-team-b-november-2026) · [**Workflow board Team A – November 2026**](/boards/workflow-board-team-a-november-2026) · [**Admin Tasks Board – November 2026**](/boards/admin-tasks-board-of7a)
- **Recent Tasks**: [**PRJ IMPOSSIBLE MACHINERY - 16TH-22ND NOVEMBER - Poster Design, Long Landscape, Short Reel**](http://127.0.0.1:8000/boards/smm-planning-board-november-2026?card=5) · [**📊 Prepare monthly report**](http://127.0.0.1:8000/boards/planning-board-YRzk?card=4) · [**📝 Write eBay product descriptions**](http://127.0.0.1:8000/boards/planning-board-YRzk?card=3)

Simply type whatever you want to find, and I will search every table and section with direct clickable links!',NULL,NULL,NULL,NULL,NULL,'2026-11-12 14:57:44','2026-11-12 14:57:44');
INSERT INTO "ai_messages" ("id","conversation_id","user_id","role","content","action_type","action_data","action_status","attachments","tokens_used","created_at","updated_at") VALUES (5,4,4,'user','find card promo video',NULL,NULL,NULL,NULL,NULL,'2026-11-12 14:57:49','2026-11-12 14:57:49');
INSERT INTO "ai_messages" ("id","conversation_id","user_id","role","content","action_type","action_data","action_status","attachments","tokens_used","created_at","updated_at") VALUES (6,4,4,'model','### 🔎 Universal DGT System Search Results

#### 🗂️ Matching Task Cards (1)
- [**📹 Create product promo video**](http://127.0.0.1:8000/boards/planning-board-YRzk?card=1) — List: `To Do` on *Planning Board – November 2026*

👉 [**All Boards**](/boards) · [**Production Reports**](/production-reports) · [**Websites**](/websites) · [**GSC & Sitemaps**](/websites/google-search-console)',NULL,NULL,NULL,NULL,NULL,'2026-11-12 14:57:49','2026-11-12 14:57:49');
INSERT INTO "ai_messages" ("id","conversation_id","user_id","role","content","action_type","action_data","action_status","attachments","tokens_used","created_at","updated_at") VALUES (7,5,4,'user','find workflow board team b',NULL,NULL,NULL,NULL,NULL,'2026-11-12 14:57:55','2026-11-12 14:57:55');
INSERT INTO "ai_messages" ("id","conversation_id","user_id","role","content","action_type","action_data","action_status","attachments","tokens_used","created_at","updated_at") VALUES (8,5,4,'model','### 📌 Workspaces & Boards (2)

- [**Workflow board Team B – November 2026**](http://127.0.0.1:8000/boards/workflow-board-team-b-november-2026) `✅ Active` (*Digital Team*)
  Lists: `Backlog → To Do → In Progress → Review / QC → Done`
- [**Workflow board Team B – September 2026**](http://127.0.0.1:8000/boards/workflow-board-team-b-september-2026) `👁️‍🗨️ Hidden Board` (*Digital Team*)
  Lists: `Backlog → To Do → In Progress → Review / QC → Done`

👉 [**View All Workspaces & Boards**](/boards) · [**SMM Boards**](/smm-boards)',NULL,NULL,NULL,NULL,NULL,'2026-11-12 14:57:55','2026-11-12 14:57:55');
INSERT INTO "ai_messages" ("id","conversation_id","user_id","role","content","action_type","action_data","action_status","attachments","tokens_used","created_at","updated_at") VALUES (9,6,4,'user','show team a reports',NULL,NULL,NULL,NULL,NULL,'2026-11-12 14:58:00','2026-11-12 14:58:00');
INSERT INTO "ai_messages" ("id","conversation_id","user_id","role","content","action_type","action_data","action_status","attachments","tokens_used","created_at","updated_at") VALUES (10,6,NULL,'model','I have received your request. The external AI service is currently taking longer than usual to respond. Please resend or continue your prompt in a few moments.',NULL,NULL,NULL,NULL,NULL,'2026-11-12 14:58:00','2026-11-12 14:58:00');
INSERT INTO "ai_messages" ("id","conversation_id","user_id","role","content","action_type","action_data","action_status","attachments","tokens_used","created_at","updated_at") VALUES (11,7,4,'user','show team a reports',NULL,NULL,NULL,NULL,NULL,'2026-11-12 14:58:10','2026-11-12 14:58:10');
INSERT INTO "ai_messages" ("id","conversation_id","user_id","role","content","action_type","action_data","action_status","attachments","tokens_used","created_at","updated_at") VALUES (12,7,4,'model','### 📋 Production Reports (10 Matched)

- [**Samnang — Monthly Production Report (November 2026)**](http://127.0.0.1:8000/production-reports/reports/19) `[MONTHLY]` — By **Samnang** (Team A) · Status: `submitted` · Date: Nov 30, 2026
- [**Team A Weekly Production Report (Nov 09, 2026 – Nov 15, 2026)**](http://127.0.0.1:8000/production-reports/reports/17) `[WEEKLY]` — By **Dara (Head - Team A)** (Team A) · Status: `submitted` · Date: Nov 15, 2026
- [**Nalin — Daily Production Report (Nov 12, 2026)**](http://127.0.0.1:8000/production-reports/reports/12) `[DAILY]` — By **Nalin** (Team A) · Status: `submitted` · Date: Nov 12, 2026
- [**Chhay — Daily Production Report (Nov 12, 2026)**](http://127.0.0.1:8000/production-reports/reports/11) `[DAILY]` — By **Chhay** (Team A) · Status: `submitted` · Date: Nov 12, 2026
- [**Vouchky — Daily Production Report (Nov 12, 2026)**](http://127.0.0.1:8000/production-reports/reports/10) `[DAILY]` — By **Vouchky** (Team A) · Status: `submitted` · Date: Nov 12, 2026
- [**Samnang — Daily Production Report (Nov 12, 2026)**](http://127.0.0.1:8000/production-reports/reports/9) `[DAILY]` — By **Samnang** (Team A) · Status: `submitted` · Date: Nov 12, 2026
- [**Nalin — Daily Production Report (Nov 11, 2026)**](http://127.0.0.1:8000/production-reports/reports/4) `[DAILY]` — By **Nalin** (Team A) · Status: `submitted_late` · Date: Nov 11, 2026
- [**Chhay — Daily Production Report (Nov 11, 2026)**](http://127.0.0.1:8000/production-reports/reports/3) `[DAILY]` — By **Chhay** (Team A) · Status: `submitted_late` · Date: Nov 11, 2026
- [**Vouchky — Daily Production Report (Nov 11, 2026)**](http://127.0.0.1:8000/production-reports/reports/2) `[DAILY]` — By **Vouchky** (Team A) · Status: `submitted_late` · Date: Nov 11, 2026
- [**Samnang — Daily Production Report (Nov 11, 2026)**](http://127.0.0.1:8000/production-reports/reports/1) `[DAILY]` — By **Samnang** (Team A) · Status: `submitted_late` · Date: Nov 11, 2026

👉 [**Production Reports Dashboard**](/production-reports) · [**Submit Daily Report**](/production-reports/daily/create) · [**Weekly Team Reports**](/production-reports/weekly) · [**Export Center**](/production-reports/archive)',NULL,NULL,NULL,NULL,NULL,'2026-11-12 14:58:10','2026-11-12 14:58:10');
CREATE TABLE "ai_reports" ("id" integer primary key autoincrement not null, "user_id" integer not null, "title" varchar not null, "category" varchar not null default 'monthly_production', "date_from" date not null, "date_to" date not null, "filters" text, "stats_data" text not null, "analysis_text" text, "file_pdf_path" varchar, "file_csv_path" varchar, "created_at" datetime, "updated_at" datetime, foreign key("user_id") references "users"("id") on delete cascade);
CREATE INDEX "ai_reports_user_id_created_at_index" on "ai_reports" ("user_id", "created_at");
CREATE INDEX "ai_reports_category_index" on "ai_reports" ("category");
CREATE TABLE "ai_voice_overs" ("id" integer primary key autoincrement not null, "user_id" integer not null, "title" varchar not null default 'Untitled Voice-Over', "script" text not null, "voice_name" varchar not null default 'Puck', "voice_gender" varchar not null default 'male', "style" varchar not null default 'professional', "speed" numeric not null default '1', "audio_path" varchar not null, "duration_seconds" integer, "created_at" datetime, "updated_at" datetime, "deleted_at" datetime, foreign key("user_id") references "users"("id") on delete cascade);
CREATE INDEX "ai_voice_overs_user_id_created_at_index" on "ai_voice_overs" ("user_id", "created_at");
CREATE TABLE "ai_translations" ("id" integer primary key autoincrement not null, "user_id" integer not null, "source_language" varchar not null default 'auto', "detected_language" varchar, "target_language" varchar not null, "translation_mode" varchar not null default 'standard', "source_text" text not null, "translated_text" text not null, "extracted_ocr_text" text, "advanced_options" text, "provider_model" varchar, "is_favorite" tinyint(1) not null default '0', "created_at" datetime, "updated_at" datetime, foreign key("user_id") references "users"("id") on delete cascade);
CREATE INDEX "ai_translations_user_id_created_at_index" on "ai_translations" ("user_id", "created_at");
CREATE INDEX "ai_translations_user_id_is_favorite_index" on "ai_translations" ("user_id", "is_favorite");
CREATE TABLE "ai_audit_log" ("id" integer primary key autoincrement not null, "created_at" datetime not null default CURRENT_TIMESTAMP, "actor_id" varchar not null, "actor_role" varchar, "action" varchar not null, "resource" varchar, "resource_id" varchar, "ip" varchar, "detail" text);
CREATE INDEX "ai_audit_log_actor_id_created_at_index" on "ai_audit_log" ("actor_id", "created_at");
CREATE INDEX "ai_audit_log_action_created_at_index" on "ai_audit_log" ("action", "created_at");
INSERT INTO "ai_audit_log" ("id","created_at","actor_id","actor_role","action","resource","resource_id","ip","detail") VALUES (1,'2026-12-14 16:07:28','seed','system','roles.seeded','ai_user_roles',NULL,NULL,'{"source":"AiControlPlaneSeeder"}');
INSERT INTO "ai_audit_log" ("id","created_at","actor_id","actor_role","action","resource","resource_id","ip","detail") VALUES (2,'2026-12-14 17:51:28','4','super_admin,digital_supervisor,qc_lead','ai.draft.approved','ai_draft','2','127.0.0.1','{"department":"crm","draft_type":"crm_reply","source_ref":"MSG-1001","reason":null}');
INSERT INTO "ai_audit_log" ("id","created_at","actor_id","actor_role","action","resource","resource_id","ip","detail") VALUES (3,'2026-12-14 18:04:37','4','super_admin,digital_supervisor,qc_lead','crm.auto_reply_mode.changed','ai_settings','crm_auto_reply_mode','127.0.0.1','{"mode":"always"}');
INSERT INTO "ai_audit_log" ("id","created_at","actor_id","actor_role","action","resource","resource_id","ip","detail") VALUES (4,'2026-12-14 18:05:13','4','super_admin,digital_supervisor,qc_lead','crm.auto_reply_mode.changed','ai_settings','crm_auto_reply_mode','127.0.0.1','{"mode":"stopped"}');
INSERT INTO "ai_audit_log" ("id","created_at","actor_id","actor_role","action","resource","resource_id","ip","detail") VALUES (5,'2026-12-14 18:05:29','4','super_admin,digital_supervisor,qc_lead','crm.auto_reply_mode.changed','ai_settings','crm_auto_reply_mode','127.0.0.1','{"mode":"always"}');
INSERT INTO "ai_audit_log" ("id","created_at","actor_id","actor_role","action","resource","resource_id","ip","detail") VALUES (6,'2026-12-14 19:34:04','live-test',NULL,'website_factory.built','ai_draft','6','127.0.0.1','{"slug":"typhon-mini-excavators-direct-20261214","domain":"typhon-excavators-direct.com","ecwid_store_id":"80100025","preview_url":"http:\/\/127.0.0.1:8000\/generated-websites\/typhon-mini-excavators-direct-20261214\/index.html"}');
INSERT INTO "ai_audit_log" ("id","created_at","actor_id","actor_role","action","resource","resource_id","ip","detail") VALUES (7,'2026-12-14 22:29:10','live-test',NULL,'website_factory.built','ai_draft','7','127.0.0.1','{"slug":"pro-skid-steer-usa-20261214","domain":"proskidsteerusa.com","ecwid_store_id":"80100025","preview_url":"http:\/\/127.0.0.1:8000\/generated-websites\/pro-skid-steer-usa-20261214\/index.html"}');
INSERT INTO "ai_audit_log" ("id","created_at","actor_id","actor_role","action","resource","resource_id","ip","detail") VALUES (8,'2026-12-14 23:12:34','1',NULL,'n8n.webhook.dispatched','webhook','blog-brief','127.0.0.1','{"status":200,"event_id":8}');
INSERT INTO "ai_audit_log" ("id","created_at","actor_id","actor_role","action","resource","resource_id","ip","detail") VALUES (9,'2026-12-14 23:30:45','4',NULL,'website_factory.built','ai_draft','12','127.0.0.1','{"slug":"typhon-mini-excavators-direct-20261214","domain":"typhon-excavators-direct.com","ecwid_store_id":"80100025","preview_url":"http:\/\/127.0.0.1:8000\/generated-websites\/typhon-mini-excavators-direct-20261214\/index.html"}');
INSERT INTO "ai_audit_log" ("id","created_at","actor_id","actor_role","action","resource","resource_id","ip","detail") VALUES (10,'2026-12-14 23:30:46','4',NULL,'n8n.webhook.dispatched','webhook','website-builder','127.0.0.1','{"status":200,"event_id":null}');
INSERT INTO "ai_audit_log" ("id","created_at","actor_id","actor_role","action","resource","resource_id","ip","detail") VALUES (11,'2026-12-14 23:35:05','redesign',NULL,'website_factory.built','ai_draft','13','127.0.0.1','{"slug":"pro-skid-steer-usa-20261214","domain":"proskidsteerusa.com","ecwid_store_id":"80100025","preview_url":"http:\/\/127.0.0.1:8000\/generated-websites\/pro-skid-steer-usa-20261214\/index.html"}');
INSERT INTO "ai_audit_log" ("id","created_at","actor_id","actor_role","action","resource","resource_id","ip","detail") VALUES (12,'2026-12-14 23:35:05','redesign',NULL,'website_factory.built','ai_draft','14','127.0.0.1','{"slug":"typhon-mini-excavators-direct-20261214","domain":"typhon-excavators-usa.com","ecwid_store_id":"80100025","preview_url":"http:\/\/127.0.0.1:8000\/generated-websites\/typhon-mini-excavators-direct-20261214\/index.html"}');
INSERT INTO "ai_audit_log" ("id","created_at","actor_id","actor_role","action","resource","resource_id","ip","detail") VALUES (13,'2026-12-14 23:47:49','showroom-v2',NULL,'website_factory.built','ai_draft','15','127.0.0.1','{"slug":"pro-skid-steer-usa-20261214","domain":"proskidsteerusa.com","ecwid_store_id":"80100025","preview_url":"http:\/\/127.0.0.1:8000\/generated-websites\/pro-skid-steer-usa-20261214\/index.html"}');
INSERT INTO "ai_audit_log" ("id","created_at","actor_id","actor_role","action","resource","resource_id","ip","detail") VALUES (14,'2026-12-14 23:47:49','showroom-v2',NULL,'website_factory.built','ai_draft','16','127.0.0.1','{"slug":"typhon-mini-excavators-direct-20261214","domain":"typhon-excavators-usa.com","ecwid_store_id":"80100025","preview_url":"http:\/\/127.0.0.1:8000\/generated-websites\/typhon-mini-excavators-direct-20261214\/index.html"}');
INSERT INTO "ai_audit_log" ("id","created_at","actor_id","actor_role","action","resource","resource_id","ip","detail") VALUES (15,'2026-12-14 23:51:45','4',NULL,'website_factory.built','ai_draft','17','127.0.0.1','{"slug":"pro-skid-steer-usa-20261214","domain":"proskidsteerusa.com","ecwid_store_id":"80100025","preview_url":"http:\/\/127.0.0.1:8000\/generated-websites\/pro-skid-steer-usa-20261214\/index.html"}');
INSERT INTO "ai_audit_log" ("id","created_at","actor_id","actor_role","action","resource","resource_id","ip","detail") VALUES (16,'2026-12-14 23:51:46','live-agy-test',NULL,'website_factory.built','ai_draft','18','127.0.0.1','{"slug":"apex-compact-loaders-usa-20261214","domain":"apexcompactloaders.com","ecwid_store_id":"80100025","preview_url":"http:\/\/127.0.0.1:8000\/generated-websites\/apex-compact-loaders-usa-20261214\/index.html"}');
INSERT INTO "ai_audit_log" ("id","created_at","actor_id","actor_role","action","resource","resource_id","ip","detail") VALUES (17,'2026-12-14 23:55:29','live-agy-test-2',NULL,'website_factory.built','ai_draft','19','127.0.0.1','{"slug":"apex-compact-loaders-usa-20261214","domain":"apexcompactloaders.com","ecwid_store_id":"80100025","preview_url":"http:\/\/127.0.0.1:8000\/generated-websites\/apex-compact-loaders-usa-20261214\/index.html"}');
INSERT INTO "ai_audit_log" ("id","created_at","actor_id","actor_role","action","resource","resource_id","ip","detail") VALUES (18,'2026-12-14 23:58:00','4',NULL,'website_factory.built','ai_draft','20','127.0.0.1','{"slug":"heavy-wheel-loaders-hub-20261214","domain":"heavywheelloadershub.com","ecwid_store_id":"80100025","preview_url":"http:\/\/127.0.0.1:8000\/generated-websites\/heavy-wheel-loaders-hub-20261214\/index.html"}');
INSERT INTO "ai_audit_log" ("id","created_at","actor_id","actor_role","action","resource","resource_id","ip","detail") VALUES (19,'2026-12-15 00:00:35','4',NULL,'website_factory.built','ai_draft','21','127.0.0.1','{"slug":"compact-forklifts-depot-20261214","domain":"compactforkliftsdepot.com","ecwid_store_id":"80100025","preview_url":"http:\/\/127.0.0.1:8000\/generated-websites\/compact-forklifts-depot-20261214\/index.html"}');
INSERT INTO "ai_audit_log" ("id","created_at","actor_id","actor_role","action","resource","resource_id","ip","detail") VALUES (20,'2026-12-15 00:00:49','test-framework',NULL,'website_factory.built','ai_draft','22','127.0.0.1','{"slug":"titan-compact-machinery-usa-framework-20261215","domain":"titancompactmachinery.com","ecwid_store_id":"80100025","preview_url":"http:\/\/127.0.0.1:8000\/generated-websites\/titan-compact-machinery-usa-framework-20261215\/index.html"}');
INSERT INTO "ai_audit_log" ("id","created_at","actor_id","actor_role","action","resource","resource_id","ip","detail") VALUES (21,'2026-12-15 00:00:49','test-wordpress',NULL,'website_factory.built','ai_draft','23','127.0.0.1','{"slug":"american-skid-steer-depot-wordpress-20261215","domain":"americanskidsteerdepot.com","ecwid_store_id":"80100025","preview_url":"http:\/\/127.0.0.1:8000\/generated-websites\/american-skid-steer-depot-wordpress-20261215\/index.html"}');
INSERT INTO "ai_audit_log" ("id","created_at","actor_id","actor_role","action","resource","resource_id","ip","detail") VALUES (22,'2026-12-15 00:09:44','4','super_admin,digital_supervisor,qc_lead','digital.automation.launched','webhook','smm-calendar','127.0.0.1','{"action_type":"smm","label":"Auto-Create 7-Platform SMM Calendar (+7d Ahead)","event_id":23}');
INSERT INTO "ai_audit_log" ("id","created_at","actor_id","actor_role","action","resource","resource_id","ip","detail") VALUES (23,'2026-12-15 00:11:29','4',NULL,'website_factory.built','ai_draft','24','127.0.0.1','{"slug":"typhon-mini-excavators-direct-20261215","domain":"typhon-excavators-direct.com","ecwid_store_id":"80100025","preview_url":"http:\/\/127.0.0.1:8000\/generated-websites\/typhon-mini-excavators-direct-20261215\/index.html"}');
INSERT INTO "ai_audit_log" ("id","created_at","actor_id","actor_role","action","resource","resource_id","ip","detail") VALUES (24,'2026-12-15 00:11:30','4',NULL,'n8n.webhook.dispatched','webhook','smm-calendar','127.0.0.1','{"status":200,"event_id":23}');
INSERT INTO "ai_audit_log" ("id","created_at","actor_id","actor_role","action","resource","resource_id","ip","detail") VALUES (25,'2026-12-15 00:11:48','4','super_admin,digital_supervisor,qc_lead','crm.auto_reply_mode.changed','ai_settings','crm_auto_reply_mode','127.0.0.1','{"mode":"preview"}');
INSERT INTO "ai_audit_log" ("id","created_at","actor_id","actor_role","action","resource","resource_id","ip","detail") VALUES (26,'2026-12-15 00:11:52','4','super_admin,digital_supervisor,qc_lead','crm.auto_reply_mode.changed','ai_settings','crm_auto_reply_mode','127.0.0.1','{"mode":"always"}');
INSERT INTO "ai_audit_log" ("id","created_at","actor_id","actor_role","action","resource","resource_id","ip","detail") VALUES (27,'2026-12-15 00:11:55','4','super_admin,digital_supervisor,qc_lead','crm.auto_reply_mode.changed','ai_settings','crm_auto_reply_mode','127.0.0.1','{"mode":"preview"}');
INSERT INTO "ai_audit_log" ("id","created_at","actor_id","actor_role","action","resource","resource_id","ip","detail") VALUES (28,'2026-12-15 00:15:04','4',NULL,'website_factory.built','ai_draft','26','127.0.0.1','{"slug":"pro-skid-steer-usa-20261215","domain":"proskidsteerusa.com","ecwid_store_id":"80100025","preview_url":"http:\/\/127.0.0.1:8000\/generated-websites\/pro-skid-steer-usa-20261215\/index.html"}');
INSERT INTO "ai_audit_log" ("id","created_at","actor_id","actor_role","action","resource","resource_id","ip","detail") VALUES (29,'2026-12-15 07:43:35','style-test',NULL,'website_factory.built','ai_draft','27','127.0.0.1','{"slug":"titan-compact-machinery-usa-framework-20261215","domain":"titancompactmachinery.com","ecwid_store_id":"80100025","preview_url":"http:\/\/127.0.0.1:8000\/generated-websites\/titan-compact-machinery-usa-framework-20261215\/index.html"}');
INSERT INTO "ai_audit_log" ("id","created_at","actor_id","actor_role","action","resource","resource_id","ip","detail") VALUES (30,'2026-12-15 07:43:35','style-test',NULL,'website_factory.built','ai_draft','28','127.0.0.1','{"slug":"american-skid-steer-depot-wordpress-20261215","domain":"americanskidsteerdepot.com","ecwid_store_id":"80100025","preview_url":"http:\/\/127.0.0.1:8000\/generated-websites\/american-skid-steer-depot-wordpress-20261215\/index.html"}');
INSERT INTO "ai_audit_log" ("id","created_at","actor_id","actor_role","action","resource","resource_id","ip","detail") VALUES (31,'2026-12-15 07:43:35','style-test',NULL,'website_factory.built','ai_draft','29','127.0.0.1','{"slug":"emerald-earthmovers-direct-framework-20261215","domain":"emeraldearthmovers.com","ecwid_store_id":"80100025","preview_url":"http:\/\/127.0.0.1:8000\/generated-websites\/emerald-earthmovers-direct-framework-20261215\/index.html"}');
INSERT INTO "ai_audit_log" ("id","created_at","actor_id","actor_role","action","resource","resource_id","ip","detail") VALUES (32,'2026-12-15 07:44:00','4',NULL,'website_factory.built','ai_draft','30','127.0.0.1','{"slug":"heavy-wheel-loaders-hub-20261215","domain":"heavywheelloadershub.com","ecwid_store_id":"80100025","preview_url":"http:\/\/127.0.0.1:8000\/generated-websites\/heavy-wheel-loaders-hub-20261215\/index.html"}');
INSERT INTO "ai_audit_log" ("id","created_at","actor_id","actor_role","action","resource","resource_id","ip","detail") VALUES (33,'2026-12-15 08:04:24','4',NULL,'website_factory.built','ai_draft','31','127.0.0.1','{"slug":"compact-forklifts-depot-20261215","domain":"compactforkliftsdepot.com","ecwid_store_id":"80100025","preview_url":"http:\/\/127.0.0.1:8000\/generated-websites\/compact-forklifts-depot-20261215\/index.html"}');
INSERT INTO "ai_audit_log" ("id","created_at","actor_id","actor_role","action","resource","resource_id","ip","detail") VALUES (34,'2026-12-15 08:06:56','4',NULL,'website_factory.built','ai_draft','32','127.0.0.1','{"slug":"typhon-mini-excavators-direct-20261215","domain":"typhon-excavators-direct.com","ecwid_store_id":"80100025","preview_url":"http:\/\/127.0.0.1:8000\/generated-websites\/typhon-mini-excavators-direct-20261215\/index.html"}');
INSERT INTO "ai_audit_log" ("id","created_at","actor_id","actor_role","action","resource","resource_id","ip","detail") VALUES (35,'2026-12-15 08:13:16','from-scratch-react',NULL,'website_factory.built','ai_draft','33','127.0.0.1','{"slug":"ironpeak-excavators-usa-react-20261215-080827","domain":"ironpeakexcavators.com","ecwid_store_id":"80100025","preview_url":"http:\/\/127.0.0.1:8000\/generated-websites\/ironpeak-excavators-usa-react-20261215-080827\/index.html"}');
COMMIT;
