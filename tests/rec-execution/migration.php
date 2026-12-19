<?php
require __DIR__.'/bootstrap.php';
// Reconstruct the previous schema: no active-receipt pointer or revision columns.
$old=new PDO('sqlite::memory:');$old->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);$old->exec(file_get_contents(BASE_DIR.'/schema.sql'));
$old->exec("ALTER TABLE rec_hawala ADD execution_date TEXT DEFAULT '';ALTER TABLE rec_hawala ADD executed_at TEXT DEFAULT ''");
$old->exec("CREATE TABLE rec_executions(id INTEGER PRIMARY KEY AUTOINCREMENT,hawala_id INTEGER,execution_date TEXT,mode TEXT,to_account TEXT,recipient_name TEXT,phone TEXT,tazkira TEXT,father_name TEXT,address TEXT,notes TEXT,snapshot TEXT,created_by TEXT,created_at TEXT)");
$old->exec("INSERT INTO rec_hawala(id,status,execution_date,executed_at) VALUES(1,'done','2024-01-03','2024-01-03 12:00:00'),(2,'done','2024-01-03','2024-01-03 12:00:00');INSERT INTO rec_executions(id,hawala_id,execution_date,created_at) VALUES(1,1,'2024-01-03','2024-01-03 12:00:00')");
db_migrate($old);
if($old->query('SELECT execution_record_id FROM rec_hawala WHERE id=1')->fetchColumn()!=1||$old->query('SELECT execution_record_id FROM rec_hawala WHERE id=2')->fetchColumn()!=0)throw new RuntimeException('legacy migration mismatched active receipt');
$old->exec("UPDATE rec_hawala SET status='pending' WHERE id=1;UPDATE rec_hawala SET status='done',execution_date='2024-01-03',executed_at='2024-01-03 12:00:00' WHERE id=1");db_migrate($old);
if($old->query('SELECT execution_record_id FROM rec_hawala WHERE id=1')->fetchColumn()!=0)throw new RuntimeException('repeated migration resurrected old identity');
if($old->query('SELECT execution_generation FROM rec_hawala WHERE id=1')->fetchColumn()!=2)throw new RuntimeException('status transitions must advance generation');
if($old->query('SELECT execution_generation FROM rec_hawala WHERE id=2')->fetchColumn()!=0)throw new RuntimeException('migration must not rewrite historical generations');
$old->exec("UPDATE rec_hawala SET status='done' WHERE id=1");db_migrate($old);
if($old->query('SELECT execution_generation FROM rec_hawala WHERE id=1')->fetchColumn()!=2)throw new RuntimeException('no-op status/migration must not advance generation');
$old->exec("BEGIN;UPDATE rec_hawala SET status='cancelled' WHERE id=1;ROLLBACK");
if($old->query('SELECT execution_generation FROM rec_hawala WHERE id=1')->fetchColumn()!=2)throw new RuntimeException('generation must roll back with financial changes');
echo "7 active-receipt migration checks passed\n";
