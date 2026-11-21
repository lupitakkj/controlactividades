PRAGMA foreign_keys = ON;
PRAGMA busy_timeout = 5000;
PRAGMA journal_mode = WAL;
PRAGMA synchronous = FULL;

CREATE TABLE IF NOT EXISTS agents (
    id TEXT PRIMARY KEY, role TEXT NOT NULL UNIQUE CHECK(role IN ('frontend','qa'))
) STRICT;
CREATE TABLE IF NOT EXISTS chats (
    id TEXT PRIMARY KEY, agent_id TEXT NOT NULL UNIQUE REFERENCES agents(id),
    thread_id TEXT NOT NULL UNIQUE, profile_hash TEXT NOT NULL
) STRICT;
CREATE TABLE IF NOT EXISTS tasks (
    id TEXT PRIMARY KEY, pilot_key TEXT NOT NULL UNIQUE, source_sha TEXT NOT NULL,
    state TEXT NOT NULL CHECK(state IN ('queued','report_saved','acknowledged'))
) STRICT;
CREATE TABLE IF NOT EXISTS messages (
    id TEXT PRIMARY KEY, task_id TEXT NOT NULL REFERENCES tasks(id),
    sender_id TEXT REFERENCES agents(id), recipient_id TEXT NOT NULL REFERENCES agents(id),
    kind TEXT NOT NULL CHECK(kind IN ('review','report')),
    idempotency_key TEXT NOT NULL UNIQUE, parent_id TEXT REFERENCES messages(id),
    payload TEXT NOT NULL CHECK(json_valid(payload)),
    state TEXT NOT NULL CHECK(state IN ('queued','processing','failed','blocked','acknowledged')),
    UNIQUE(task_id, kind)
) STRICT;
CREATE TABLE IF NOT EXISTS attempts (
    id TEXT PRIMARY KEY, message_id TEXT NOT NULL REFERENCES messages(id),
    number INTEGER NOT NULL, chat_id TEXT REFERENCES chats(id), turn_id TEXT,
    state TEXT NOT NULL CHECK(state IN ('processing','failed','blocked','accepted')),
    UNIQUE(message_id, number), UNIQUE(chat_id, turn_id)
) STRICT;
CREATE UNIQUE INDEX IF NOT EXISTS one_processing_attempt ON attempts(message_id) WHERE state = 'processing';
CREATE TABLE IF NOT EXISTS receipts (
    message_id TEXT PRIMARY KEY REFERENCES messages(id),
    attempt_id TEXT NOT NULL UNIQUE REFERENCES attempts(id),
    payload TEXT NOT NULL CHECK(json_valid(payload))
) STRICT;
CREATE TABLE IF NOT EXISTS events (
    seq INTEGER PRIMARY KEY, task_id TEXT NOT NULL REFERENCES tasks(id),
    message_id TEXT REFERENCES messages(id), attempt_id TEXT REFERENCES attempts(id),
    kind TEXT NOT NULL, at TEXT NOT NULL DEFAULT (strftime('%Y-%m-%dT%H:%M:%fZ','now'))
) STRICT;
