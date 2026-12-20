CREATE TABLE games (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title         VARCHAR(100) NOT NULL UNIQUE,
    copies_owned  TINYINT UNSIGNED NOT NULL,
    scoring_type  ENUM('victories', 'none') NOT NULL,
    CHECK (copies_owned >= 1),
    CHECK (min_players >= 1 AND min_players <= max_players)
);

CREATE TABLE sessions (
    id                    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    starts_at             DATETIME NOT NULL,
    ends_at               DATETIME NOT NULL,
    location              VARCHAR(100) NOT NULL,
    description           VARCHAR(500) NULL,
    organizer_name        VARCHAR(50) NOT NULL,
    expected_player_count TINYINT UNSIGNED NOT NULL,
    CHECK (ends_at > starts_at),
    INDEX idx_sessions_starts_at (starts_at)
);

CREATE TABLE session_games (
    session_id  INT UNSIGNED NOT NULL,
    game_id     INT UNSIGNED NOT NULL,
    copies_used TINYINT UNSIGNED NOT NULL,
    PRIMARY KEY (session_id, game_id),
    CHECK (copies_used >= 1),
    CONSTRAINT fk_session_games_session FOREIGN KEY (session_id)
        REFERENCES sessions (id) ON DELETE CASCADE,
    CONSTRAINT fk_session_games_game FOREIGN KEY (game_id)
        REFERENCES games (id) ON DELETE RESTRICT
);