CREATE TABLE IF NOT EXISTS task (
                                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                                    title TEXT,
                                    description TEXT,
                                    status TEXT DEFAULT 'new'
);