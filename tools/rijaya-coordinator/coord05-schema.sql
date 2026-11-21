PRAGMA foreign_keys = ON;
PRAGMA busy_timeout = 5000;
PRAGMA journal_mode = WAL;
PRAGMA synchronous = FULL;

CREATE TABLE IF NOT EXISTS reviews (
  id TEXT PRIMARY KEY, folio TEXT NOT NULL UNIQUE, base_sha TEXT NOT NULL,
  contract_version INTEGER NOT NULL, inputs_hash TEXT NOT NULL
) STRICT;
CREATE TABLE IF NOT EXISTS tasks (
  id TEXT PRIMARY KEY, review_id TEXT NOT NULL REFERENCES reviews(id),
  role TEXT NOT NULL CHECK(role IN ('frontend','backend','database','qa')),
  path TEXT, contract TEXT NOT NULL CHECK(json_valid(contract)),
  state TEXT NOT NULL CHECK(state IN ('waiting','ready','active','blocked','failed','accepted')),
  UNIQUE(review_id,role)
) STRICT;
CREATE TABLE IF NOT EXISTS dependencies (
  task_id TEXT REFERENCES tasks(id), upstream TEXT REFERENCES tasks(id),
  PRIMARY KEY(task_id,upstream)
) STRICT;
CREATE TABLE IF NOT EXISTS attempts (
  id TEXT PRIMARY KEY, task_id TEXT NOT NULL REFERENCES tasks(id), generation INTEGER NOT NULL,
  state TEXT NOT NULL CHECK(state IN ('active','blocked','failed','accepted')),
  input_hash TEXT, UNIQUE(task_id,generation)
) STRICT;
CREATE UNIQUE INDEX IF NOT EXISTS one_pending_attempt ON attempts(task_id) WHERE state IN ('active','blocked');
CREATE TABLE IF NOT EXISTS reservations (
  path TEXT PRIMARY KEY, attempt_id TEXT NOT NULL UNIQUE REFERENCES attempts(id)
) STRICT;
CREATE TABLE IF NOT EXISTS artifacts (
  task_id TEXT PRIMARY KEY REFERENCES tasks(id), attempt_id TEXT NOT NULL UNIQUE REFERENCES attempts(id),
  digest TEXT NOT NULL, payload TEXT NOT NULL CHECK(json_valid(payload))
) STRICT;
CREATE TABLE IF NOT EXISTS staged (
  attempt_id TEXT PRIMARY KEY REFERENCES attempts(id),
  digest TEXT NOT NULL, payload TEXT NOT NULL CHECK(json_valid(payload))
) STRICT;
CREATE TABLE IF NOT EXISTS candidates (
  review_id TEXT PRIMARY KEY REFERENCES reviews(id), digest TEXT NOT NULL,
  manifest TEXT NOT NULL CHECK(json_valid(manifest))
) STRICT;
CREATE TABLE IF NOT EXISTS receipts (
  review_id TEXT PRIMARY KEY REFERENCES candidates(review_id),
  attempt_id TEXT NOT NULL UNIQUE REFERENCES attempts(id), digest TEXT NOT NULL
) STRICT;
CREATE TABLE IF NOT EXISTS approvals (
  review_id TEXT PRIMARY KEY REFERENCES receipts(review_id),
  base_sha TEXT NOT NULL, candidate_hash TEXT NOT NULL, operator TEXT NOT NULL
) STRICT;
CREATE TABLE IF NOT EXISTS events (
  seq INTEGER PRIMARY KEY, review_id TEXT NOT NULL REFERENCES reviews(id),
  task_id TEXT REFERENCES tasks(id), attempt_id TEXT REFERENCES attempts(id),
  kind TEXT NOT NULL, message_id TEXT NOT NULL UNIQUE, idempotency_key TEXT NOT NULL UNIQUE,
  payload TEXT NOT NULL CHECK(json_valid(payload)),
  at TEXT NOT NULL DEFAULT(strftime('%Y-%m-%dT%H:%M:%fZ','now'))
) STRICT;
