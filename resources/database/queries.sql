-- #!sqlite

-- #{ player_rank.load
-- # :player_name string
SELECT rank_name FROM player_ranks WHERE player_name = :player_name;
-- #}

-- #{ player_rank.save
-- # :player_name string
-- # :rank_name string
INSERT OR REPLACE INTO player_ranks (player_name, rank_name) VALUES (:player_name, :rank_name);
-- #}

-- #{ player_color.load
-- # :player_name string
SELECT color_code FROM player_colors WHERE player_name = :player_name;
-- #}

-- #{ player_color.save
-- # :player_name string
-- # :color_code string
INSERT OR REPLACE INTO player_colors (player_name, color_code) VALUES (:player_name, :color_code);
-- #}

-- #{ player_temp_rank.load
-- # :player_name string
SELECT rank_name, expires_at FROM player_temp_ranks WHERE player_name = :player_name;
-- #}

-- #{ player_temp_rank.save
-- # :player_name string
-- # :rank_name string
-- # :expires_at int
INSERT OR REPLACE INTO player_temp_ranks (player_name, rank_name, expires_at) VALUES (:player_name, :rank_name, :expires_at);
-- #}

-- #{ player_temp_rank.delete
-- # :player_name string
DELETE FROM player_temp_ranks WHERE player_name = :player_name;
-- #}

-- #{ player_temp_rank.player_list
SELECT player_name, rank_name, expires_at FROM player_temp_ranks;
-- #}

-- #{ player_rank.list_all
SELECT player_name, rank_name FROM player_ranks;
-- #}

-- #{ rank.load_all
SELECT * FROM ranks;
-- #}

-- #{ rank.save
-- # :name string
-- # :display_name string
-- # :color string
-- # :nametag_format string
-- # :chat_format string
-- # :permissions string
-- # :perks string
INSERT OR REPLACE INTO ranks (name, display_name, color, nametag_format, chat_format, permissions, perks) VALUES (:name, :display_name, :color, :nametag_format, :chat_format, :permissions, :perks);
-- #}

-- #{ rank.delete
-- # :name string
DELETE FROM ranks WHERE name = :name;
-- #}
