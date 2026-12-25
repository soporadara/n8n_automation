-- KIUQ control plane: access control, AI monitoring, audit trail
CREATE DATABASE kiuq_control;
\connect kiuq_control

-- ============ ACCESS CONTROL (RBAC) ============
CREATE TABLE roles (
  id          serial PRIMARY KEY,
  name        text UNIQUE NOT NULL,
  department  text NOT NULL CHECK (department IN ('admin','crm','digital','qc')),
  description text
);
CREATE TABLE permissions (
  id          serial PRIMARY KEY,
  code        text UNIQUE NOT NULL,   -- e.g. 'crm.reply.approve'
  description text
);
CREATE TABLE role_permissions (
  role_id       int REFERENCES roles(id) ON DELETE CASCADE,
  permission_id int REFERENCES permissions(id) ON DELETE CASCADE,
  PRIMARY KEY (role_id, permission_id)
);
-- user_id = the id from YOUR existing user table
CREATE TABLE user_roles (
  user_id    text NOT NULL,
  role_id    int  NOT NULL REFERENCES roles(id) ON DELETE CASCADE,
  granted_by text NOT NULL,
  granted_at timestamptz NOT NULL DEFAULT now(),
  expires_at timestamptz,             -- optional temporary access
  PRIMARY KEY (user_id, role_id)
);
-- one token per integration (n8n, CRM, hub); store only the hash
CREATE TABLE service_tokens (
  id          serial PRIMARY KEY,
  name        text UNIQUE NOT NULL,
  token_hash  text NOT NULL,
  scopes      text[] NOT NULL DEFAULT '{}',
  revoked     boolean NOT NULL DEFAULT false,
  created_at  timestamptz NOT NULL DEFAULT now()
);

-- ============ AI MONITORING ============
CREATE TABLE ai_events (
  id            bigserial PRIMARY KEY,
  created_at    timestamptz NOT NULL DEFAULT now(),
  workflow      text NOT NULL,
  department    text NOT NULL CHECK (department IN ('crm','digital')),
  platform      text,
  ref_id        text,                  -- message id / product model
  category      text,
  sentiment     text,
  urgency       text,
  needs_human   boolean,
  qc_passed     boolean,
  qc_issues     jsonb NOT NULL DEFAULT '[]',
  status        text NOT NULL,         -- drafted | escalated | qc_failed | error
  model         text,
  latency_ms    int,
  input_tokens  int,
  output_tokens int
);
CREATE INDEX ON ai_events (department, created_at DESC);
CREATE INDEX ON ai_events (status, created_at DESC);

-- every human decision on an AI output (the quality signal)
CREATE TABLE ai_reviews (
  id          bigserial PRIMARY KEY,
  event_id    bigint NOT NULL REFERENCES ai_events(id),
  reviewer_id text NOT NULL,
  decision    text NOT NULL CHECK (decision IN ('approved','edited','rejected')),
  reason      text,
  reviewed_at timestamptz NOT NULL DEFAULT now()
);

-- ============ AUDIT LOG (append-only) ============
CREATE TABLE audit_log (
  id         bigserial PRIMARY KEY,
  created_at timestamptz NOT NULL DEFAULT now(),
  actor_id   text NOT NULL,
  actor_role text,
  action     text NOT NULL,            -- e.g. 'role.grant', 'ai.reply.send', 'login'
  resource   text,
  resource_id text,
  ip         inet,
  detail     jsonb NOT NULL DEFAULT '{}'
);
CREATE INDEX ON audit_log (actor_id, created_at DESC);
CREATE INDEX ON audit_log (action, created_at DESC);

CREATE FUNCTION audit_log_immutable() RETURNS trigger AS $$
BEGIN RAISE EXCEPTION 'audit_log is append-only'; END; $$ LANGUAGE plpgsql;
CREATE TRIGGER audit_no_change BEFORE UPDATE OR DELETE ON audit_log
  FOR EACH ROW EXECUTE FUNCTION audit_log_immutable();

-- ============ SEED DATA ============
INSERT INTO roles (name, department, description) VALUES
 ('super_admin',      'admin',   'Full control: users, roles, AI settings, audit'),
 ('crm_supervisor',   'crm',     'Monitors CRM AI, approves escalations, sees team stats'),
 ('crm_agent',        'crm',     'Reviews and sends AI draft replies'),
 ('digital_supervisor','digital','Monitors digital AI output and team tasks'),
 ('content_writer',   'digital', 'Blogs and social captions'),
 ('graphic_video',    'digital', 'Graphic and video production'),
 ('listing_specialist','digital','Reviews and publishes listings'),
 ('website_builder',  'digital', 'Websites and CMS'),
 ('smm',              'digital', 'Schedules and publishes social posts'),
 ('qc_lead',          'qc',      'Quality checks across teams'),
 ('auditor',          'admin',   'Read-only access to reports and audit log');

INSERT INTO permissions (code, description) VALUES
 ('admin.users.manage',     'Create users and assign roles'),
 ('admin.ai.configure',     'Change AI prompts, models and rules'),
 ('admin.audit.read',       'Read the audit log'),
 ('admin.tokens.manage',    'Create and revoke service tokens'),
 ('crm.ai.view',            'See CRM AI activity'),
 ('crm.reply.approve',      'Approve and send an AI draft reply'),
 ('crm.reply.edit',         'Edit an AI draft before sending'),
 ('crm.escalation.handle',  'Handle escalated messages'),
 ('crm.stats.view',         'See CRM AI quality reports'),
 ('digital.ai.view',        'See digital-team AI activity'),
 ('digital.listing.approve','Approve AI listing drafts'),
 ('digital.listing.publish','Publish listings to marketplaces'),
 ('digital.content.approve','Approve blogs and captions'),
 ('digital.website.publish','Publish websites and blogs'),
 ('digital.stats.view',     'See digital AI quality reports'),
 ('qc.review',              'Review and reject AI outputs');

-- role -> permission mapping
INSERT INTO role_permissions SELECT r.id, p.id FROM roles r, permissions p WHERE r.name='super_admin';
INSERT INTO role_permissions SELECT r.id, p.id FROM roles r, permissions p
 WHERE r.name='crm_supervisor' AND p.code IN ('crm.ai.view','crm.reply.approve','crm.reply.edit','crm.escalation.handle','crm.stats.view','qc.review');
INSERT INTO role_permissions SELECT r.id, p.id FROM roles r, permissions p
 WHERE r.name='crm_agent' AND p.code IN ('crm.ai.view','crm.reply.approve','crm.reply.edit');
INSERT INTO role_permissions SELECT r.id, p.id FROM roles r, permissions p
 WHERE r.name='digital_supervisor' AND p.code IN ('digital.ai.view','digital.listing.approve','digital.content.approve','digital.website.publish','digital.stats.view','qc.review');
INSERT INTO role_permissions SELECT r.id, p.id FROM roles r, permissions p
 WHERE r.name='listing_specialist' AND p.code IN ('digital.ai.view','digital.listing.approve','digital.listing.publish');
INSERT INTO role_permissions SELECT r.id, p.id FROM roles r, permissions p
 WHERE r.name='content_writer' AND p.code IN ('digital.ai.view','digital.content.approve');
INSERT INTO role_permissions SELECT r.id, p.id FROM roles r, permissions p
 WHERE r.name='website_builder' AND p.code IN ('digital.ai.view','digital.website.publish');
INSERT INTO role_permissions SELECT r.id, p.id FROM roles r, permissions p
 WHERE r.name='graphic_video' AND p.code IN ('digital.ai.view');
INSERT INTO role_permissions SELECT r.id, p.id FROM roles r, permissions p
 WHERE r.name='smm' AND p.code IN ('digital.ai.view','digital.content.approve');
INSERT INTO role_permissions SELECT r.id, p.id FROM roles r, permissions p
 WHERE r.name='qc_lead' AND p.code IN ('crm.ai.view','digital.ai.view','crm.stats.view','digital.stats.view','qc.review');
INSERT INTO role_permissions SELECT r.id, p.id FROM roles r, permissions p
 WHERE r.name='auditor' AND p.code IN ('admin.audit.read','crm.stats.view','digital.stats.view','crm.ai.view','digital.ai.view');

-- the check your backend runs before every sensitive action
CREATE VIEW v_user_permissions AS
SELECT ur.user_id, p.code AS permission
FROM user_roles ur
JOIN role_permissions rp ON rp.role_id = ur.role_id
JOIN permissions p ON p.id = rp.permission_id
WHERE ur.expires_at IS NULL OR ur.expires_at > now();

-- daily AI quality summary per department
CREATE VIEW v_ai_daily AS
SELECT e.department,
       date_trunc('day', e.created_at) AS day,
       count(DISTINCT e.id)                                    AS ai_outputs,
       count(DISTINCT e.id) FILTER (WHERE e.status='escalated') AS escalated,
       count(DISTINCT e.id) FILTER (WHERE e.qc_passed = false)  AS qc_failed,
       count(DISTINCT e.id) FILTER (WHERE r.decision='approved') AS approved,
       count(DISTINCT e.id) FILTER (WHERE r.decision='edited')   AS edited,
       count(DISTINCT e.id) FILTER (WHERE r.decision='rejected') AS rejected,
       round(avg(e.latency_ms))                                AS avg_latency_ms,
       sum(coalesce(e.input_tokens,0)+coalesce(e.output_tokens,0)) AS tokens
FROM ai_events e LEFT JOIN ai_reviews r ON r.event_id = e.id
GROUP BY 1,2;
