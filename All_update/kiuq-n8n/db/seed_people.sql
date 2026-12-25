-- Staff directory + role assignment from the org chart. DRAFT: verify names/skills, then replace user_id
-- with the ids from your existing user table.
\connect kiuq_control

INSERT INTO roles (name, department, description) VALUES
 ('user_admin', 'admin', 'Creates users and assigns roles; no access to AI settings or audit log'),
 ('ai_ops',     'admin', 'Owns AI prompts, alerts and the daily AI report')
ON CONFLICT (name) DO NOTHING;
INSERT INTO role_permissions SELECT r.id, p.id FROM roles r, permissions p
 WHERE r.name='user_admin' AND p.code='admin.users.manage' ON CONFLICT DO NOTHING;
INSERT INTO role_permissions SELECT r.id, p.id FROM roles r, permissions p
 WHERE r.name='ai_ops' AND p.code IN ('admin.ai.configure','crm.ai.view','digital.ai.view','crm.stats.view','digital.stats.view') ON CONFLICT DO NOTHING;

CREATE TABLE staff (
  user_id      text PRIMARY KEY,
  display_name text NOT NULL,
  department   text NOT NULL,   -- exec | crm | digital | admin
  team         text,            -- 'Production A' | 'Production B' | 'Call Centre 1' ...
  squad        text,
  reports_to   text,
  platform_owner text[] NOT NULL DEFAULT '{}',   -- platforms this person approves listings/messages for
  skills       text[] NOT NULL DEFAULT '{}'
);

INSERT INTO staff (user_id, display_name, department, team, squad, reports_to, platform_owner, skills) VALUES
 ('dennis','Dennis (CEO)','exec',NULL,NULL,NULL,'{}','{}'),
 ('hl','HL (COO)','exec',NULL,NULL,'dennis','{}','{}'),
 ('melvin','Melvin (BDM)','exec',NULL,NULL,'dennis','{}','{}'),
 ('dara','Dara (Admin)','admin','Admin/HR',NULL,'dennis','{}','{}'),
 ('manuth','Manuth (Sup.)','crm','CRM',NULL,'hl','{}','{}'),
 ('svieta','Svieta (Senior Ex)','crm','Call Centre 2 + Logistic',NULL,'manuth','{}','{}'),
 ('raksa','Raksa (Assist. Sup)','crm','Call Centre 1',NULL,'manuth','{}','{}'),
 ('vuochnea','Vuochnea (Senior Ex)','crm','eBay Platform Team',NULL,'manuth','{ebay}','{}'),
 ('sinh','Sinh','crm','Call Centre 2',NULL,'svieta','{website}','{}'),
 ('rong','Rong','crm','Call Centre 2',NULL,'svieta','{website}','{}'),
 ('hour','Hour','crm','Call Centre 2',NULL,'svieta','{website}','{}'),
 ('eyza','Eyza','crm','Call Centre 2',NULL,'svieta','{website}','{}'),
 ('kai','Kai','crm','Logistic',NULL,'svieta','{logistics}','{}'),
 ('sophorn','Sophorn','crm','Logistic',NULL,'svieta','{logistics}','{}'),
 ('marady','Marady','crm','Call Centre 1',NULL,'raksa','{website}','{}'),
 ('sokhorn','Sokhorn','crm','Call Centre 1',NULL,'raksa','{website}','{}'),
 ('sok_ann','Sok Ann','crm','eBay Platform Team',NULL,'vuochnea','{ebay}','{}'),
 ('mesa','Mesa','crm','eBay Platform Team',NULL,'vuochnea','{ebay}','{}'),
 ('heng','Heng','crm','eBay Platform Team',NULL,'vuochnea','{ebay}','{}'),
 ('mengly','Mengly','crm','eBay Platform Team',NULL,'vuochnea','{ebay}','{}'),
 ('somalika','Somalika (Sup.)','digital','Digital Media',NULL,'dennis','{}','{}'),
 ('sopordara','Sopordara (Senior Ex)','digital','Production A',NULL,'somalika','{}','{}'),
 ('kim','Kim (Senior Ex)','digital','Production B',NULL,'somalika','{}','{}'),
 ('kirin','Kirin','digital','Production A','A1','sopordara','{}','{website,graphic,video}'),
 ('voucky','Voucky','digital','Production A','A1','sopordara','{amazon}','{graphic,amazon,website}'),
 ('chhay','Chhay','digital','Production A','A1','sopordara','{ebay}','{ebay,description,website}'),
 ('samnang','Samnang','digital','Production A','A1','sopordara','{}','{website,video,smm}'),
 ('heang','Heang','digital','Production A','A2','sopordara','{}','{website,smm,content,graphic}'),
 ('sreypich','Sreypich','digital','Production A','A2','sopordara','{}','{content,website,smm}'),
 ('sor','Sor','digital','Production B','B1','kim','{}','{website,graphic,smm}'),
 ('sarak','Sarak','digital','Production B','B1','kim','{}','{video,graphic,smm}'),
 ('pich','Pich','digital','Production B','B2','kim','{}','{graphic,video,content,smm}'),
 ('kanha','Kanha','digital','Production B','B2','kim','{}','{website,content,graphic,video}'),
 ('sokha','Sokha','digital','Production B','B2','kim','{ebay}','{website,listing,smm}'),
 ('seyhak','Seyhak','digital','Production B','B2','kim','{}','{video,website,smm}');

-- cross-review: who may QC whose work (Team A <-> Team B, never your own work)
CREATE VIEW v_cross_reviewers AS
SELECT a.user_id AS author, b.user_id AS reviewer
FROM staff a JOIN staff b
  ON a.department='digital' AND b.department='digital'
 AND a.team IN ('Production A','Production B') AND b.team IN ('Production A','Production B')
 AND a.team <> b.team;

CREATE TEMP TABLE _grant (user_id text, role text);
INSERT INTO _grant VALUES
 ('dennis','super_admin'),('hl','super_admin'),
 ('melvin','auditor'),
 ('dara','user_admin'),
 ('manuth','crm_supervisor'),('raksa','crm_supervisor'),('svieta','crm_supervisor'),('vuochnea','crm_supervisor'),
 ('somalika','digital_supervisor'),
 ('sopordara','digital_supervisor'),('sopordara','qc_lead'),
 ('kim','digital_supervisor'),('kim','qc_lead'),
 ('chhay','listing_specialist'),('voucky','listing_specialist'),('sokha','listing_specialist'),
 ('kirin','graphic_video'),('voucky','graphic_video'),('samnang','graphic_video'),('sarak','graphic_video'),('pich','graphic_video'),('kanha','graphic_video'),('seyhak','graphic_video'),('sor','graphic_video'),('heang','graphic_video'),
 ('sreypich','content_writer'),('heang','content_writer'),('pich','content_writer'),('kanha','content_writer'),
 ('kirin','website_builder'),('chhay','website_builder'),('samnang','website_builder'),('heang','website_builder'),('sreypich','website_builder'),('sor','website_builder'),('kanha','website_builder'),('sokha','website_builder'),('seyhak','website_builder'),
 ('samnang','smm'),('heang','smm'),('sreypich','smm'),('sor','smm'),('sarak','smm'),('pich','smm'),('sokha','smm'),('seyhak','smm');
INSERT INTO _grant SELECT user_id,'crm_agent' FROM staff WHERE department='crm' AND user_id NOT IN ('manuth','raksa','svieta','vuochnea');

INSERT INTO user_roles (user_id, role_id, granted_by)
SELECT g.user_id, r.id, 'seed' FROM _grant g JOIN roles r ON r.name = g.role;
INSERT INTO audit_log (actor_id, action, resource, detail) VALUES ('seed','roles.seeded','user_roles','{"source":"org chart draft"}');
