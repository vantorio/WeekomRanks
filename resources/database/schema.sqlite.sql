-- #!sqlite

-- #{ table.player_ranks
CREATE TABLE IF NOT EXISTS player_ranks (
    player_name TEXT PRIMARY KEY,
    rank_name TEXT NOT NULL
);
-- #}

-- #{ table.player_colors
CREATE TABLE IF NOT EXISTS player_colors (
    player_name TEXT PRIMARY KEY,
    color_code TEXT NOT NULL DEFAULT ''
);
-- #}

-- #{ table.player_temp_ranks
CREATE TABLE IF NOT EXISTS player_temp_ranks (
    player_name TEXT PRIMARY KEY,
    rank_name TEXT NOT NULL,
    expires_at INTEGER NOT NULL
);
-- #}

-- #{ table.ranks
CREATE TABLE IF NOT EXISTS ranks (
    name TEXT PRIMARY KEY,
    display_name TEXT NOT NULL,
    color TEXT NOT NULL DEFAULT 'f',
    nametag_format TEXT NOT NULL DEFAULT '{color}{display_name} {name}',
    chat_format TEXT NOT NULL DEFAULT '<{color}{display_name}&r> {msg}',
    permissions TEXT NOT NULL DEFAULT '[]',
    perks TEXT NOT NULL DEFAULT '[]'
);
-- #}
