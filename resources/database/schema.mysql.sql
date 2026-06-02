-- #!mysql

-- #{ table.player_ranks
CREATE TABLE IF NOT EXISTS player_ranks (
    player_name VARCHAR(64) PRIMARY KEY,
    rank_name VARCHAR(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
-- #}

-- #{ table.player_colors
CREATE TABLE IF NOT EXISTS player_colors (
    player_name VARCHAR(64) PRIMARY KEY,
    color_code VARCHAR(2) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
-- #}

-- #{ table.player_temp_ranks
CREATE TABLE IF NOT EXISTS player_temp_ranks (
    player_name VARCHAR(64) PRIMARY KEY,
    rank_name VARCHAR(64) NOT NULL,
    expires_at INT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
-- #}

-- #{ table.ranks
CREATE TABLE IF NOT EXISTS ranks (
    name VARCHAR(64) PRIMARY KEY,
    display_name VARCHAR(64) NOT NULL,
    color VARCHAR(2) NOT NULL DEFAULT 'f',
    nametag_format VARCHAR(255) NOT NULL DEFAULT '{color}{display_name} {name}',
    chat_format VARCHAR(255) NOT NULL DEFAULT '<{color}{display_name}&r> {msg}',
    permissions TEXT NOT NULL,
    perks TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
-- #}
