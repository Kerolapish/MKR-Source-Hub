-- Preserve contractor engagement records when a contractor is removed.
ALTER TABLE `contractor_projects`
    DROP FOREIGN KEY `fk_cp_contractor`,
    ADD CONSTRAINT `fk_cp_contractor`
        FOREIGN KEY (`contractor_id`) REFERENCES `contractors`(`id`)
        ON UPDATE CASCADE ON DELETE RESTRICT;
