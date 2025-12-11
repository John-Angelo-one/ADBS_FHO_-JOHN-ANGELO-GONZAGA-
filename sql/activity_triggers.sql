USE hrm_database;

SET GLOBAL log_bin_trust_function_creators = 1;

DELIMITER $$

CREATE TRIGGER trg_employees_after_insert
AFTER INSERT ON employees
FOR EACH ROW
BEGIN
    INSERT INTO activity_log (
        user_id,    
        action,
        table_name,
        record_id,
        old_data,
        new_data,
        timestamp
    ) VALUES (
        @app_user_id,
        'ADD',
        'employees',
        NEW.id,
        NULL,
        JSON_OBJECT(
            'surname', NEW.surname,
            'given_name', NEW.given_name,
            'department', NEW.department,
            'position_title', NEW.position_title
        ),
        NOW()
    );
END$$

CREATE TRIGGER trg_employees_after_update
AFTER UPDATE ON employees
FOR EACH ROW
BEGIN
    INSERT INTO activity_log (
        user_id,
        action,
        table_name,
        record_id,
        old_data,
        new_data,
        timestamp
    ) VALUES (
        @app_user_id,
        'MODIFY',
        'employees',
        NEW.id,
        JSON_OBJECT(
            'surname', OLD.surname,
            'given_name', OLD.given_name,
            'department', OLD.department,
            'position_title', OLD.position_title
        ),
        JSON_OBJECT(
            'surname', NEW.surname,
            'given_name', NEW.given_name,
            'department', NEW.department,
            'position_title', NEW.position_title
        ),
        NOW()
    );
END$$

CREATE TRIGGER trg_employees_after_delete
AFTER DELETE ON employees
FOR EACH ROW
BEGIN
    INSERT INTO activity_log (
        user_id,
        action,
        table_name,
        record_id,
        old_data,
        new_data,
        timestamp
    ) VALUES (
        @app_user_id,
        'DELETE',
        'employees',
        OLD.id,
        JSON_OBJECT(
            'surname', OLD.surname,
            'given_name', OLD.given_name,
            'department', OLD.department,
            'position_title', OLD.position_title
        ),
        NULL,
        NOW()
    );
END$$

DELIMITER ;
