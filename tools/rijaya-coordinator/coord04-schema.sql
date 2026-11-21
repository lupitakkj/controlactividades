PRAGMA foreign_keys = ON;
PRAGMA busy_timeout = 5000;
PRAGMA journal_mode = WAL;
PRAGMA synchronous = FULL;

CREATE TABLE IF NOT EXISTS agents (
  agent_id TEXT PRIMARY KEY,
  role TEXT NOT NULL UNIQUE CHECK (role IN ('frontend','backend','database','qa'))
) STRICT;
CREATE TABLE IF NOT EXISTS sessions (
  session_id TEXT PRIMARY KEY,
  role TEXT NOT NULL UNIQUE REFERENCES agents(role),
  thread_id TEXT NOT NULL UNIQUE,
  profile_hash TEXT NOT NULL
) STRICT;
CREATE TABLE IF NOT EXISTS reviews (
  review_id TEXT PRIMARY KEY,
  folio TEXT NOT NULL UNIQUE,
  source_sha TEXT NOT NULL,
  contract_version INTEGER NOT NULL,
  context_hash TEXT NOT NULL
) STRICT;
CREATE TABLE IF NOT EXISTS messages (
  message_id TEXT PRIMARY KEY,
  review_id TEXT NOT NULL REFERENCES reviews(review_id),
  role TEXT NOT NULL REFERENCES agents(role),
  idempotency_key TEXT NOT NULL UNIQUE,
  state TEXT NOT NULL CHECK (state IN ('queued','processing','failed','blocked','recovering','accepted')),
  UNIQUE (review_id, role)
) STRICT;
CREATE TABLE IF NOT EXISTS attempts (
  attempt_id TEXT PRIMARY KEY,
  message_id TEXT NOT NULL REFERENCES messages(message_id),
  role TEXT NOT NULL REFERENCES agents(role),
  ordinal INTEGER NOT NULL CHECK (ordinal BETWEEN 1 AND 2),
  state TEXT NOT NULL CHECK (state IN ('processing','failed','blocked','recovering','accepted')),
  session_id TEXT REFERENCES sessions(session_id),
  turn_id TEXT,
  UNIQUE (message_id, ordinal),
  UNIQUE (session_id, turn_id)
) STRICT;
CREATE UNIQUE INDEX IF NOT EXISTS reserved_role ON attempts(role)
  WHERE state IN ('processing','blocked','recovering');
CREATE TABLE IF NOT EXISTS reports (
  review_id TEXT NOT NULL REFERENCES reviews(review_id),
  role TEXT NOT NULL CHECK (role IN ('frontend','backend','database')),
  message_id TEXT NOT NULL UNIQUE REFERENCES messages(message_id),
  attempt_id TEXT NOT NULL UNIQUE REFERENCES attempts(attempt_id),
  payload TEXT NOT NULL CHECK (json_valid(payload)),
  digest TEXT NOT NULL,
  PRIMARY KEY (review_id, role)
) STRICT;
CREATE TABLE IF NOT EXISTS packages (
  review_id TEXT PRIMARY KEY REFERENCES reviews(review_id),
  digest TEXT NOT NULL,
  payload TEXT NOT NULL CHECK (json_valid(payload))
) STRICT;
CREATE TABLE IF NOT EXISTS receipts (
  review_id TEXT PRIMARY KEY REFERENCES packages(review_id),
  message_id TEXT NOT NULL UNIQUE REFERENCES messages(message_id),
  attempt_id TEXT NOT NULL UNIQUE REFERENCES attempts(attempt_id),
  payload TEXT NOT NULL CHECK (json_valid(payload))
) STRICT;
CREATE TABLE IF NOT EXISTS events (
  seq INTEGER PRIMARY KEY,
  review_id TEXT NOT NULL REFERENCES reviews(review_id),
  attempt_id TEXT REFERENCES attempts(attempt_id),
  kind TEXT NOT NULL,
  instance_id TEXT,
  pid INTEGER,
  exit_code INTEGER,
  signal TEXT,
  at TEXT NOT NULL DEFAULT (strftime('%Y-%m-%dT%H:%M:%fZ','now'))
) STRICT;
