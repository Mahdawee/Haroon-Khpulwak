CREATE TABLE IF NOT EXISTS currencies(
  code TEXT PRIMARY KEY,
  name_fa TEXT NOT NULL,
  rate_to_usd REAL DEFAULT 1,
  formula TEXT DEFAULT 'multiply', -- آرشیو/سازگاری — جهت اتوماتیک از is_higher می‌آید
  is_higher INTEGER DEFAULT 0       -- ۱ = ارز از ارز‌محور بالاتر است؛ ۰ = پایین‌تر
);
CREATE TABLE IF NOT EXISTS customers(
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
);
CREATE TABLE IF NOT EXISTS opening_balances(
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  customer_id TEXT,
  currency TEXT,
  debit REAL DEFAULT 0,
  credit REAL DEFAULT 0,
  date TEXT DEFAULT ''            -- تاریخ موجودی قبلی (همان تاریخی که در استیتمنت ثبت می‌شود)
);
CREATE TABLE IF NOT EXISTS journal_entries(
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  date TEXT,
  trans_type TEXT,
  account_id TEXT,
  journal_type TEXT DEFAULT 'simple',
  currency TEXT,
  amount REAL,
  rate REAL DEFAULT 0,
  formula TEXT DEFAULT 'multiply',
  paid_currency TEXT DEFAULT '',
  paid_amount REAL DEFAULT 0,
  recieved_currency TEXT DEFAULT '',
  recieved_amount REAL DEFAULT 0,
  description TEXT,
  mashkok INTEGER DEFAULT 0,
  comm INTEGER DEFAULT 0,
  created_at TEXT
);
CREATE TABLE IF NOT EXISTS transactions(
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
);
CREATE TABLE IF NOT EXISTS sent_hawala(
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
);
CREATE TABLE IF NOT EXISTS rec_hawala(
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
);
CREATE TABLE IF NOT EXISTS exchanges(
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
);
CREATE TABLE IF NOT EXISTS cheques(
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  date TEXT,
  cheque_num TEXT,
  account_id TEXT,
  currency TEXT,
  amount REAL,
  description TEXT,
  created_at TEXT
);
CREATE TABLE IF NOT EXISTS expenses(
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
);
CREATE TABLE IF NOT EXISTS activities(
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  text TEXT,
  type TEXT DEFAULT 'All',
  created_at TEXT
);
CREATE TABLE IF NOT EXISTS users(
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT,
  username TEXT UNIQUE,
  password TEXT,
  role TEXT DEFAULT 'admin'
);
