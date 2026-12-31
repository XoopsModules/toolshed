CREATE TABLE toolshed_tools (
    id          INT UNSIGNED     NOT NULL AUTO_INCREMENT,
    name        VARCHAR(100)     NOT NULL,
    owner_id    INT UNSIGNED     NOT NULL,
    borrower_id INT UNSIGNED     NOT NULL DEFAULT 0,
    due_at      INT UNSIGNED     NOT NULL DEFAULT 0,
    PRIMARY KEY (id)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

INSERT INTO toolshed_tools (name, owner_id) VALUES ('Hedge trimmer', 1);
INSERT INTO toolshed_tools (name, owner_id) VALUES ('Ladder, 10 feet', 1);
INSERT INTO toolshed_tools (name, owner_id) VALUES ('Wheelbarrow', 1);
