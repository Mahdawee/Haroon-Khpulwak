"""SQLite adapter with versioned migrations and per-operation connections."""
from __future__ import annotations

from contextlib import contextmanager
from pathlib import Path
import sqlite3
from typing import Iterator


class _BigIntSum:
    def __init__(self) -> None:
        self.total = 0

    def step(self, value: int | None) -> None:
        if value is not None:
            self.total += int(value)

    def finalize(self) -> str:
        # Return text so an aggregate above SQLite's signed-64-bit sum does not overflow.
        return str(self.total)


class Database:
    def __init__(self, path: str | Path) -> None:
        self.path = str(path)
        if self.path == ":memory:":
            raise ValueError("use a temporary file-backed database; per-operation connections are required")

    def connect(self) -> sqlite3.Connection:
        conn = sqlite3.connect(self.path, timeout=10, isolation_level=None)
        conn.row_factory = sqlite3.Row
        conn.execute("PRAGMA foreign_keys=ON")
        conn.execute("PRAGMA busy_timeout=10000")
        conn.create_aggregate("sum_int_text", 1, _BigIntSum)
        return conn

    @contextmanager
    def transaction(self, *, immediate: bool = True) -> Iterator[sqlite3.Connection]:
        conn = self.connect()
        try:
            conn.execute("BEGIN IMMEDIATE" if immediate else "BEGIN")
            yield conn
            conn.execute("COMMIT")
        except BaseException:
            if conn.in_transaction:
                conn.execute("ROLLBACK")
            raise
        finally:
            conn.close()

    def initialize(self) -> None:
        Path(self.path).parent.mkdir(parents=True, exist_ok=True)
        conn = self.connect()
        try:
            conn.execute("PRAGMA journal_mode=WAL")
            conn.execute("PRAGMA synchronous=NORMAL")
            conn.execute("CREATE TABLE IF NOT EXISTS schema_migrations (version INTEGER PRIMARY KEY, name TEXT NOT NULL, applied_at TEXT NOT NULL)")
            migration_dir = Path(__file__).resolve().parents[2] / "db-sqlite" / "migrations"
            migrations = sorted(migration_dir.glob("[0-9]*.sql"))
            for migration in migrations:
                version = int(migration.name.split("_", 1)[0])
                applied = conn.execute("SELECT 1 FROM schema_migrations WHERE version=?", (version,)).fetchone()
                if applied:
                    continue
                sql = migration.read_text(encoding="utf-8")
                statements: list[str] = []
                buffer = ""
                for line in sql.splitlines(keepends=True):
                    buffer += line
                    if sqlite3.complete_statement(buffer):
                        if buffer.strip():
                            statements.append(buffer.strip())
                        buffer = ""
                if buffer.strip():
                    raise ValueError(f"incomplete SQL in migration {migration.name}")
                conn.execute("BEGIN IMMEDIATE")
                try:
                    for statement in statements:
                        conn.execute(statement)
                    from datetime import datetime, timezone
                    now = datetime.now(timezone.utc).isoformat(timespec="microseconds")
                    conn.execute("INSERT INTO schema_migrations(version,name,applied_at) VALUES(?,?,?)", (version, migration.name, now))
                    conn.execute("COMMIT")
                except BaseException:
                    if conn.in_transaction:
                        conn.execute("ROLLBACK")
                    raise
        finally:
            conn.close()
