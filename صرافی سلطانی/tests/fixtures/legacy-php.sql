BEGIN TRANSACTION;
CREATE TABLE activities(
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  text TEXT,
  type TEXT DEFAULT 'All',
  created_at TEXT
);
CREATE TABLE agents(id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT, phone TEXT DEFAULT '', commission REAL DEFAULT 0);
CREATE TABLE branches(id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT, phone TEXT DEFAULT '', address TEXT DEFAULT '');
CREATE TABLE channels(id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT);
INSERT INTO "channels" VALUES(1,'کابل');
INSERT INTO "channels" VALUES(2,'قندهار');
INSERT INTO "channels" VALUES(3,'هرات');
INSERT INTO "channels" VALUES(4,'دوبی');
CREATE TABLE cheques(
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  date TEXT,
  cheque_num TEXT,
  account_id TEXT,
  currency TEXT,
  amount REAL,
  description TEXT,
  created_at TEXT
, created_by TEXT DEFAULT '');
CREATE TABLE currencies(
  code TEXT PRIMARY KEY,
  name_fa TEXT NOT NULL,
  rate_to_usd REAL DEFAULT 1,
  formula TEXT DEFAULT 'multiply'
, sort_order INTEGER DEFAULT 0);
INSERT INTO "currencies" VALUES('USD','دالر',68.0,'multiply',10);
INSERT INTO "currencies" VALUES('PKR','کلدار',282.5,'divide',30);
INSERT INTO "currencies" VALUES('AFN','افغانی',1.0,'divide',20);
INSERT INTO "currencies" VALUES('TOMAN','تومان',62500.0,'divide',40);
INSERT INTO "currencies" VALUES('AED','درهم',3.6,'divide',60);
INSERT INTO "currencies" VALUES('EUR','یورو',1.06,'multiply',50);
INSERT INTO "currencies" VALUES('SAR','ریال سعودی',3.6,'divide',70);
INSERT INTO "currencies" VALUES('IQD','دینار',3.25,'divide',80);
INSERT INTO "currencies" VALUES('TRY','لیره ترکیه',0.0,'multiply',90);
INSERT INTO "currencies" VALUES('OMR','عمانی',0.0,'multiply',100);
INSERT INTO "currencies" VALUES('SEK','کرون',0.0,'multiply',110);
INSERT INTO "currencies" VALUES('BHD','بحرین',0.0,'multiply',120);
INSERT INTO "currencies" VALUES('GBP','پوند',0.0,'multiply',130);
INSERT INTO "currencies" VALUES('QAR','قطری',0.0,'multiply',140);
INSERT INTO "currencies" VALUES('CAD','دالر کانادایی',0.0,'multiply',150);
INSERT INTO "currencies" VALUES('CNY','ین چین',0.0,'multiply',160);
INSERT INTO "currencies" VALUES('INR','هندی',0.0,'multiply',170);
INSERT INTO "currencies" VALUES('SILVER','نقره',0.0,'multiply',180);
CREATE TABLE customers(
  id TEXT PRIMARY KEY,
  code TEXT,
  firstname TEXT,
  lastname TEXT,
  phone TEXT,
  email TEXT,
  account_no TEXT,
  address TEXT,
  ctype TEXT DEFAULT 'general',
  created_at TEXT
, cust_username TEXT DEFAULT '', cust_password TEXT DEFAULT '', self_access TEXT DEFAULT 'no', photo TEXT DEFAULT '', tazkira_copy TEXT DEFAULT '', sign_copy TEXT DEFAULT '', upload_file TEXT DEFAULT '', created_by TEXT DEFAULT '', hide_balance INTEGER DEFAULT 0, type_h_k TEXT DEFAULT '', danger_grade TEXT DEFAULT 'low', kyc_expiry TEXT DEFAULT '', card_type TEXT DEFAULT '', card_number TEXT DEFAULT '', source_of_income TEXT DEFAULT '', monthly_income TEXT DEFAULT '', goal_of_account TEXT DEFAULT '');
INSERT INTO "customers" VALUES('CUS-COMPANY','1','حساب','شرکت','0700000000','','1000','کابل','general','2026-09-14 08:25:52','','','no','','','','','',0,'','low','','','','','','');
CREATE TABLE exchanges(
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  date TEXT,
  ex_type TEXT,
  sale_purchase TEXT,
  purchase_currency TEXT,
  purchase_amount REAL,
  sale_currency TEXT,
  sale_amount REAL,
  rate REAL,
  formula TEXT,
  purchase_account TEXT,
  sale_account TEXT,
  description TEXT,
  profit_loss REAL DEFAULT 0,
  created_at TEXT
, created_by TEXT DEFAULT '', daily_rate REAL DEFAULT 0, doc TEXT DEFAULT '', rate_field_default REAL DEFAULT 0, sale_amount_default REAL DEFAULT 0, profit_status TEXT DEFAULT 'neutral', calculation_input TEXT DEFAULT '', debit_type TEXT DEFAULT '', lilam TEXT DEFAULT 'no');
CREATE TABLE expense_categories(id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT);
INSERT INTO "expense_categories" VALUES(1,'معاشات');
INSERT INTO "expense_categories" VALUES(2,'مصارف متفرقه');
INSERT INTO "expense_categories" VALUES(3,'برق');
INSERT INTO "expense_categories" VALUES(4,'انترنت');
INSERT INTO "expense_categories" VALUES(5,'کرایه');
INSERT INTO "expense_categories" VALUES(6,'اداری');
CREATE TABLE expenses(
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  date TEXT,
  ex_type TEXT,
  title TEXT,
  category TEXT,
  currency1 TEXT,
  amount1 REAL,
  currency2 TEXT,
  amount2 REAL,
  description TEXT,
  created_at TEXT
, created_by TEXT DEFAULT '');
CREATE TABLE hawala_status_log(
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    htype TEXT DEFAULT '', hid INTEGER DEFAULT 0, hnum TEXT DEFAULT '',
    agent_id TEXT DEFAULT '', to_account TEXT DEFAULT '',
    currency TEXT DEFAULT '', amount REAL DEFAULT 0,
    to_currency TEXT DEFAULT '', to_amount REAL DEFAULT 0,
    old_status TEXT DEFAULT '', new_status TEXT DEFAULT '',
    note TEXT DEFAULT '', created_by TEXT DEFAULT '', created_at TEXT DEFAULT '');
CREATE TABLE journal_entries(
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  date TEXT,
  trans_type TEXT,
  account_id TEXT,
  currency TEXT,
  amount REAL,
  description TEXT,
  mashkok INTEGER DEFAULT 0,
  comm INTEGER DEFAULT 0,
  created_at TEXT
, created_by TEXT DEFAULT '', journal_type TEXT DEFAULT 'simple', rate REAL DEFAULT 0, formula TEXT DEFAULT 'multiply', paid_currency TEXT DEFAULT '', paid_amount REAL DEFAULT 0, recieved_currency TEXT DEFAULT '', recieved_amount REAL DEFAULT 0);
CREATE TABLE morning_rates(id INTEGER PRIMARY KEY AUTOINCREMENT, date TEXT, currency TEXT, rate REAL, created_at TEXT);
CREATE TABLE opening_balances(
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  customer_id TEXT,
  currency TEXT,
  debit REAL DEFAULT 0,
  credit REAL DEFAULT 0
, date TEXT DEFAULT '');
CREATE TABLE partners(id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT, phone TEXT DEFAULT '', share REAL DEFAULT 0);
CREATE TABLE rec_execution_files(
    id INTEGER PRIMARY KEY AUTOINCREMENT, execution_id INTEGER NOT NULL,
    kind TEXT NOT NULL, mime TEXT NOT NULL, size INTEGER NOT NULL,
    sha256 TEXT NOT NULL, content BLOB NOT NULL, UNIQUE(execution_id,kind));
CREATE TABLE rec_execution_origin(hawala_id INTEGER PRIMARY KEY, rec_type TEXT NOT NULL, to_account TEXT NOT NULL);
CREATE TABLE rec_executions(
    id INTEGER PRIMARY KEY AUTOINCREMENT, hawala_id INTEGER NOT NULL,
    execution_date TEXT NOT NULL, mode TEXT NOT NULL, to_account TEXT NOT NULL,
    recipient_name TEXT NOT NULL, phone TEXT NOT NULL, tazkira TEXT NOT NULL,
    father_name TEXT DEFAULT '', address TEXT DEFAULT '', notes TEXT DEFAULT '',
    snapshot TEXT NOT NULL, created_by TEXT NOT NULL, created_at TEXT NOT NULL, event TEXT DEFAULT 'execute', previous_id INTEGER DEFAULT 0);
CREATE TABLE rec_hawala(
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  date TEXT,
  hawala_num TEXT,
  hawala_is_rate TEXT DEFAULT 'simple',
  rec_type TEXT DEFAULT 'rec_hawala_without_account',
  send_currency TEXT,
  send_amount REAL,
  rec_currency TEXT,
  rec_amount REAL,
  rate REAL DEFAULT 0,
  formula TEXT DEFAULT 'multiply',
  from_account TEXT,
  to_account TEXT,
  sender TEXT,
  receiver TEXT,
  province TEXT,
  description TEXT,
  dr_comm_cur TEXT,
  dr_comm REAL DEFAULT 0,
  cr_comm_cur TEXT,
  cr_comm REAL DEFAULT 0,
  status TEXT DEFAULT 'pending',
  created_at TEXT
, created_by TEXT DEFAULT '', channel_id INTEGER DEFAULT 0, execution_record_id INTEGER DEFAULT 0, execution_generation INTEGER NOT NULL DEFAULT 0, execution_date TEXT DEFAULT '', executed_at TEXT DEFAULT '');
CREATE TABLE sent_hawala(
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  date TEXT,
  hawala_num TEXT,
  hawala_is_rate TEXT DEFAULT 'simple',
  sent_type TEXT DEFAULT 'sent_hawala_cash',
  send_currency TEXT,
  send_amount REAL,
  rec_currency TEXT,
  rec_amount REAL,
  rate REAL DEFAULT 0,
  formula TEXT DEFAULT 'multiply',
  from_account TEXT,
  to_account TEXT,
  sender TEXT,
  receiver TEXT,
  province TEXT,
  description TEXT,
  dr_comm_cur TEXT,
  dr_comm REAL DEFAULT 0,
  cr_comm_cur TEXT,
  cr_comm REAL DEFAULT 0,
  status TEXT DEFAULT 'pending',
  created_at TEXT
, created_by TEXT DEFAULT '', channel_id INTEGER DEFAULT 0);
CREATE TABLE settings(k TEXT PRIMARY KEY, v TEXT DEFAULT '');
INSERT INTO "settings" VALUES('font_size','15');
INSERT INTO "settings" VALUES('theme_color','#9adefe');
INSERT INTO "settings" VALUES('language','fa');
INSERT INTO "settings" VALUES('expense_account','');
INSERT INTO "settings" VALUES('adj_plus_USD','0');
INSERT INTO "settings" VALUES('adj_minus_USD','0');
INSERT INTO "settings" VALUES('letterhead_title','صرافی و خدمات پولی وحیدالله خوستوال');
INSERT INTO "settings" VALUES('letterhead_sub','');
INSERT INTO "settings" VALUES('letterhead_img','data/uploads/letterhead.png');
INSERT INTO "settings" VALUES('letterhead_height','90');
INSERT INTO "settings" VALUES('calendar','shamsi');
INSERT INTO "settings" VALUES('mig_ex_accounts','1');
INSERT INTO "settings" VALUES('mig_ex_formula','1');
CREATE TABLE statement_marks(kind TEXT, ref_id INTEGER, customer_id TEXT, seen INTEGER DEFAULT 0, color TEXT DEFAULT '', PRIMARY KEY(kind,ref_id));
CREATE TABLE transactions(
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  date TEXT,
  trans_num TEXT,
  currency TEXT,
  amount REAL,
  from_account TEXT,
  to_account TEXT,
  from_comm REAL DEFAULT 0,
  to_comm REAL DEFAULT 0,
  description TEXT,
  mashkok INTEGER DEFAULT 0,
  created_at TEXT
, created_by TEXT DEFAULT '', status TEXT DEFAULT 'pending');
CREATE TABLE users(
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT,
  username TEXT UNIQUE,
  password TEXT,
  role TEXT DEFAULT 'admin'
);
INSERT INTO "users" VALUES(1,'مدیر سیستم','admin','$2y$10$ZpcLMoWaaTNkIBU8axRxGOr6vDhNNKMTn3.E9.tYLzIE4EPvz7JLa','admin');
INSERT INTO "users" VALUES(2,'مدیر شعبه','manager','$2y$10$BZeybWJBEbNAU9ktRtpLe.aiuq1SdxdFf7yBqoeACBMkn.8SxYwsu','manager');
INSERT INTO "users" VALUES(3,'بیننده','viewer','$2y$10$nNcRU5iCduo1OGYIeyKw1O5jNB5nPOlbOmjvX0x.yFI9rJQojWHcq','viewer');
CREATE INDEX idx_j_acc_cur ON journal_entries(account_id,currency);
CREATE INDEX idx_j_date ON journal_entries(date);
CREATE INDEX idx_t_from ON transactions(from_account,currency);
CREATE INDEX idx_t_to ON transactions(to_account,currency);
CREATE INDEX idx_t_date ON transactions(date);
CREATE INDEX idx_t_status ON transactions(status);
CREATE INDEX idx_op_cust ON opening_balances(customer_id,currency);
CREATE INDEX idx_ex_date ON exchanges(date);
CREATE INDEX idx_ex_type ON exchanges(ex_type);
CREATE INDEX idx_ex_cur ON exchanges(purchase_currency,sale_currency);
CREATE INDEX idx_sent_st ON sent_hawala(status,date);
CREATE INDEX idx_rec_st ON rec_hawala(status,date);
CREATE INDEX idx_chq_acc ON cheques(account_id);
CREATE INDEX idx_exp_date ON expenses(date);
CREATE INDEX idx_marks_cust ON statement_marks(customer_id);
CREATE INDEX idx_mr_date ON morning_rates(date);
CREATE TRIGGER rec_execution_generation_change AFTER UPDATE OF status ON rec_hawala
    WHEN NEW.status IS NOT OLD.status
    BEGIN UPDATE rec_hawala SET execution_generation=COALESCE(OLD.execution_generation,0)+1 WHERE id=NEW.id; END;
CREATE INDEX idx_rec_execution_date ON rec_hawala(execution_date);
CREATE INDEX idx_rec_execution_hawala ON rec_executions(hawala_id,id);
CREATE TRIGGER rec_execution_pointer_reset AFTER UPDATE OF status ON rec_hawala
    WHEN NEW.status='pending' AND OLD.status<>'pending'
    BEGIN UPDATE rec_hawala SET execution_record_id=0 WHERE id=NEW.id; END;
CREATE TRIGGER rec_execution_capture_origin BEFORE UPDATE OF status ON rec_hawala
    WHEN OLD.status='pending' AND NEW.status='done'
    BEGIN INSERT OR REPLACE INTO rec_execution_origin(hawala_id,rec_type,to_account) VALUES(OLD.id,COALESCE(OLD.rec_type,'rec_hawala_without_account'),COALESCE(OLD.to_account,'')); END;
CREATE TRIGGER rec_execution_origin_cleanup AFTER DELETE ON rec_hawala
    BEGIN DELETE FROM rec_execution_origin WHERE hawala_id=OLD.id; END;
CREATE TRIGGER rec_execution_date_default AFTER UPDATE OF status ON rec_hawala
    WHEN NEW.status='done' AND OLD.status<>'done' AND COALESCE(NEW.execution_date,'')=''
    BEGIN UPDATE rec_hawala SET execution_date=date('now','localtime'), executed_at=datetime('now','localtime') WHERE id=NEW.id; END;
CREATE TRIGGER rec_execution_date_reset AFTER UPDATE OF status ON rec_hawala
    WHEN NEW.status='pending' AND OLD.status<>'pending'
    BEGIN UPDATE rec_hawala SET execution_date='',executed_at='' WHERE id=NEW.id; END;
CREATE TRIGGER rec_execution_cleanup AFTER DELETE ON rec_hawala
    BEGIN DELETE FROM rec_execution_files WHERE execution_id IN (SELECT id FROM rec_executions WHERE hawala_id=OLD.id);
    DELETE FROM rec_executions WHERE hawala_id=OLD.id; END;
CREATE INDEX idx_ex_purchase_acc ON exchanges(purchase_account);
CREATE INDEX idx_ex_sale_acc ON exchanges(sale_account);
CREATE INDEX idx_sent_from_acc ON sent_hawala(from_account);
CREATE INDEX idx_sent_to_acc ON sent_hawala(to_account);
CREATE INDEX idx_rec_from_acc ON rec_hawala(from_account);
CREATE INDEX idx_rec_to_acc ON rec_hawala(to_account);
DELETE FROM "sqlite_sequence";
INSERT INTO "sqlite_sequence" VALUES('users',3);
INSERT INTO "sqlite_sequence" VALUES('expense_categories',6);
INSERT INTO "sqlite_sequence" VALUES('channels',4);
COMMIT;
