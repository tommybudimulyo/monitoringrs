DROP TABLE IF EXISTS users;

DROP TABLE IF EXISTS devices;

DROP TABLE IF EXISTS devices_value;

DROP TABLE IF EXISTS devices_setting;

DROP TABLE IF EXISTS devices_log;

DROP TABLE IF EXISTS users_log;

DROP TABLE IF EXISTS devices_engine_1_status;

DROP TABLE IF EXISTS devices_engine_2_status;

DROP TABLE IF EXISTS maintenance_form;

DROP TABLE IF EXISTS replacement_form;

CREATE TABLE users (
    id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    level ENUM("1", "2", "3") NOT NULL DEFAULT "2",
    nama_rs VARCHAR(100) NOT NULL,
    username VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(50) NOT NULL,
    alamat_rs VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    latitude DOUBLE NOT NULL,
    longitude DOUBLE NOT NULL,
    path_img TEXT NOT NULL DEFAULT "/img/navside_profile_image.png"
);

INSERT INTO
    users (
        level,
        nama_rs,
        username,
        password,
        alamat_rs,
        email,
        latitude,
        longitude,
        path_img
    )
VALUES
    (
        1,
        "Super User",
        "super",
        MD5("m3D!super"),
        "alamat super",
        "super@super.com",
        0,
        0,
        "/img/navside_profile_image.svg"
    ),
    (
        2,
        "RS. Brawijaya",
        "adminRS",
        MD5("m3D!adminRS"),
        "alamat adminRS",
        "adminRS@adminRS.com",
        -7.7385491,
        110.3931094,
        "/img/navside_profile_image.svg"
    ),
    (
        3,
        "Inspektur",
        "inspect",
        MD5("m3D!inspect"),
        "alamat inspect",
        "inspect@inspect.com",
        0,
        0,
        "/img/navside_profile_image.svg"
    );

CREATE TABLE devices (
    id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    updated TIMESTAMP,
    jenis ENUM(
        "master_alarm",
        "compressed_air",
        "medical_vacuum"
    ) NOT NULL,
    serial_number VARCHAR(255) NOT NULL,
    tanggal_dipasang DATETIME NOT NULL,
    nama_penanggung_jawab VARCHAR(255) NOT NULL,
    assign_to_user_id INT UNSIGNED NOT NULL
);

INSERT INTO
    devices (
        updated,
        jenis,
        serial_number,
        tanggal_dipasang,
        nama_penanggung_jawab,
        assign_to_user_id
    )
VALUES
    (
        NOW(),
        "master_alarm",
        "AI-ON25678321",
        "2023-03-20",
        "Wahyu",
        2
    ),
    (
        NOW(),
        "medical_vacuum",
        "VS-84591959",
        "2023-02-04",
        "Dimas",
        2
    ),
    (
        NOW(),
        "compressed_air",
        "CA-63746764",
        "2023-01-12",
        "Erik",
        2
    );

CREATE TABLE devices_value (
    devices_id INT UNSIGNED PRIMARY KEY,
    updated DATETIME ON UPDATE CURRENT_TIMESTAMP(),
    oxy FLOAT NULL,
    nit_oxi FLOAT NULL,
    med_air FLOAT NULL,
    vac FLOAT NULL,
    ins_air FLOAT NULL,
    cb_dio FLOAT NULL,
    oxy_man_empty BOOLEAN NULL,
    nit_oxi_man_empty BOOLEAN NULL,
    cb_dio_man_empty BOOLEAN NULL
);

INSERT INTO
    devices_value (
        devices_id,
        updated,
        oxy,
        nit_oxi,
        med_air,
        vac,
        ins_air,
        cb_dio,
        oxy_man_empty,
        nit_oxi_man_empty,
        cb_dio_man_empty
    )
VALUES
    (1, NOW(), 0, 0, 0, 0, 0, 0, 0, 0, 0),
    (2, NOW(), 0, 0, 0, 0, 0, 0, 0, 0, 0),
    (3, NOW(), 0, 0, 0, 0, 0, 0, 0, 0, 0);

CREATE TABLE devices_setting (
    devices_id INT UNSIGNED PRIMARY KEY,
    updated TIMESTAMP,
    nama_ruang VARCHAR(255) NULL,
    oxy_vl_l FLOAT NOT NULL DEFAULT 3.5,
    oxy_l_n FLOAT NOT NULL DEFAULT 4,
    oxy_n_h FLOAT NOT NULL DEFAULT 6,
    nit_oxi_vl_l FLOAT NOT NULL DEFAULT 3.5,
    nit_oxi_l_n FLOAT NOT NULL DEFAULT 4,
    nit_oxi_n_h FLOAT NOT NULL DEFAULT 6,
    med_air_vl_l FLOAT NOT NULL DEFAULT 3.5,
    med_air_l_n FLOAT NOT NULL DEFAULT 4,
    med_air_n_h FLOAT NOT NULL DEFAULT 6,
    ins_air_vl_l FLOAT NOT NULL DEFAULT 3.5,
    ins_air_l_n FLOAT NOT NULL DEFAULT 4,
    ins_air_n_h FLOAT NOT NULL DEFAULT 6,
    cb_dio_vl_l FLOAT NOT NULL DEFAULT 3.5,
    cb_dio_l_n FLOAT NOT NULL DEFAULT 4,
    cb_dio_n_h FLOAT NOT NULL DEFAULT 6,
    vac_vl_n FLOAT NOT NULL DEFAULT -14
);

INSERT INTO
    devices_setting (devices_id)
VALUES
    ('1');

CREATE TABLE devices_engine_1_status (
    devices_id INT UNSIGNED PRIMARY KEY,
    updated TIMESTAMP,
    on_off BOOLEAN NOT NULL DEFAULT 0,
    emergency BOOLEAN NOT NULL DEFAULT 0,
    warning BOOLEAN NOT NULL DEFAULT 0,
    load_status_warning BOOLEAN NOT NULL DEFAULT 0,
    phase_status_failure BOOLEAN NOT NULL DEFAULT 0,
    hour_meter BIGINT UNSIGNED NOT NULL DEFAULT 0,
    temp FLOAT NOT NULL DEFAULT 0
);

INSERT INTO
    devices_engine_1_status (devices_id)
VALUES
    ('2'),
    ('3');

CREATE TABLE devices_engine_2_status (
    devices_id INT UNSIGNED PRIMARY KEY,
    updated TIMESTAMP,
    on_off BOOLEAN NOT NULL DEFAULT 0,
    emergency BOOLEAN NOT NULL DEFAULT 0,
    warning BOOLEAN NOT NULL DEFAULT 0,
    load_status_warning BOOLEAN NOT NULL DEFAULT 0,
    phase_status_failure BOOLEAN NOT NULL DEFAULT 0,
    hour_meter BIGINT UNSIGNED NOT NULL DEFAULT 0,
    temp FLOAT NOT NULL DEFAULT 0
);

INSERT INTO
    devices_engine_2_status (devices_id)
VALUES
    ('2'),
    ('3');

CREATE TABLE devices_log (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    devices_id INT UNSIGNED,
    created DATETIME DEFAULT NOW(),
    oxy FLOAT NULL,
    nit_oxi FLOAT NULL,
    med_air FLOAT NULL,
    vac FLOAT NULL,
    ins_air FLOAT NULL,
    cb_dio FLOAT NULL
);

-- INSERT INTO
--     devices_log (
--         devices_id,
--         created,
--         oxy,
--         nit_oxi,
--         med_air,
--         ins_air,
--         cb_dio,
--         vac
--     )
-- VALUES
--     (
--         '1',
--         '2023-06-12 08:00:00',
--         '5',
--         '5',
--         '5',
--         '5.5',
--         '5',
--         '-20'
--     ),
--     (
--         '1',
--         '2023-06-12 08:10:00',
--         '4.8',
--         '4.9',
--         '5',
--         '5.3',
--         '5',
--         '-17'
--     ),
--     (
--         '1',
--         '2023-06-12 08:20:00',
--         '4.5',
--         '4.3',
--         '4.2',
--         '4.1',
--         '7',
--         '-15'
--     ),
--     (
--         '1',
--         '2023-06-12 08:30:00',
--         '4',
--         '4.3',
--         '4.1',
--         '3.8',
--         '4',
--         '-16'
--     );
-- CREATE TABLE users_log (
--     id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
--     created DATETIME DEFAULT NOW(),
--     users_id INT UNSIGNED NOT NULL,
--     catatan VARCHAR(255) NOT NULL,
--     ipaddress VARCHAR(100) NOT NULL
-- );
-- INSERT INTO
--     users_log (users_id, catatan, ipaddress)
-- VALUES
--     ('1', 'Add user', '180.252.114.35'),
--     (
--         '2',
--         'Set Alarm setPoint',
--         '180.242.134.135'
--     ),
--     (
--         '2',
--         'Set Maintenance Compressed Air',
--         '180.242.119.13'
--     );
CREATE TABLE maintenance_form (
    id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    devices_id INT UNSIGNED,
    created DATETIME DEFAULT NOW(),
    nama_penanggung_jawab VARCHAR(255) NOT NULL,
    data MEDIUMBLOB
);

CREATE TABLE replacement_form (
    id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    devices_id INT UNSIGNED,
    created DATETIME DEFAULT NOW(),
    nama_penanggung_jawab VARCHAR(255) NOT NULL,
    nomor_suku_cadang VARCHAR(255) NOT NULL,
    nama_suku_cadang VARCHAR(255) NOT NULL
);

-- INSERT INTO
--     maintenance_form (devices_id, nama_penanggung_jawab, data)
-- VALUES
--     ('2', 'Saya', '{"test":"test"}'),
--     ('2', 'Saya', '{"test":"test"}'),
--     ('2', 'Saya', '{"test":"test"}'),
--     ('3', 'Saya', '{"test":"test"}'),
--     ('3', 'Saya', '{"test":"test"}'),
--     ('3', 'Saya', '{"test":"test"}');
-- INSERT INTO
--     replacement_form (
--         devices_id,
--         nama_penanggung_jawab,
--         nomor_suku_cadang,
--         nama_suku_cadang
--     )
-- VALUES
--     ('2', 'Saya', 'M95G', 'Air Pump'),
--     ('2', 'Saya', 'M100', 'Air Tank'),
--     ('2', 'Saya', 'V020', 'Valve'),
--     ('3', 'Saya', 'M95G', 'Air Pump'),
--     ('3', 'Saya', 'M100', 'Air Tank'),
--     ('3', 'Saya', 'V020', 'Valve');
DROP TABLE IF EXISTS maintenance_log_user;

CREATE TABLE maintenance_log_user (
    id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    id_maintenance_form INT UNSIGNED NOT NULL,
    created TIMESTAMP,
    devices_id INT UNSIGNED,
    catatan TEXT NOT NULL,
    users_id INT UNSIGNED NOT NULL,
    ipaddress VARCHAR(100) NOT NULL
);

DROP TABLE IF EXISTS replacement_log_user;

CREATE TABLE replacement_log_user (
    id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    id_replacement_form INT UNSIGNED NOT NULL,
    created TIMESTAMP,
    devices_id INT UNSIGNED,
    catatan TEXT NOT NULL,
    users_id INT UNSIGNED NOT NULL,
    ipaddress VARCHAR(100) NOT NULL
);

DROP TABLE IF EXISTS replacement_sparepart;

CREATE TABLE replacement_sparepart (
    nomor_suku_cadang VARCHAR(255) PRIMARY KEY,
    created DATETIME DEFAULT NOW(),
    nama_suku_cadang VARCHAR(255) NOT NULL
);

INSERT INTO
    replacement_sparepart (nomor_suku_cadang, nama_suku_cadang)
VALUES
    ('M95G', 'Air Pump'),
    ('M100', 'Air Tank'),
    ('M200', 'Air Tank'),
    ('V020', 'Valve'),
    ('V030', 'Pressure Gauge'),
    ('V040', 'Regulator'),
    ('F080', 'Bacterial Filter'),
    ('F120', 'Bacterial Filter'),
    ('V050', 'Safety Valve'),
    ('E037', 'Electric Motor'),
    ('E074', 'Electrical Panel'),
    ('E085', 'Air Dryer'),
    ('E120', 'Air Dryer'),
    ('V010', 'Pipa Tembaga'),
    ('V011', 'Pipa Elbow'),
    ('V012', 'Pipa T'),
    ('V013', 'Double Nepel'),
    ('A001', 'Manual Book'),
    ('A002', 'QC Check'),
    ('A003', 'Plastic Wrap'),
    ('A004', 'Packing Kayu');

DROP TABLE IF EXISTS logging_flag;

CREATE TABLE logging_flag (
    devices_id INT UNSIGNED PRIMARY KEY,
    time DATETIME NOT NULL DEFAULT NOW()
);

DROP TABLE IF EXISTS pressure_setting_changelog;

CREATE TABLE pressure_setting_changelog (
    id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    created DATETIME DEFAULT NOW(),
    users_id INT UNSIGNED NOT NULL,
    devices_id INT UNSIGNED NOT NULL,
    ipaddress VARCHAR(100) NOT NULL,
    catatan TEXT NOT NULL,
    nama_ruang VARCHAR(255) NULL,
    oxy_vl_l FLOAT NOT NULL,
    oxy_l_n FLOAT NOT NULL,
    oxy_n_h FLOAT NOT NULL,
    nit_oxi_vl_l FLOAT NOT NULL,
    nit_oxi_l_n FLOAT NOT NULL,
    nit_oxi_n_h FLOAT NOT NULL,
    med_air_vl_l FLOAT NOT NULL,
    med_air_l_n FLOAT NOT NULL,
    med_air_n_h FLOAT NOT NULL,
    ins_air_vl_l FLOAT NOT NULL,
    ins_air_l_n FLOAT NOT NULL,
    ins_air_n_h FLOAT NOT NULL,
    cb_dio_vl_l FLOAT NOT NULL,
    cb_dio_l_n FLOAT NOT NULL,
    cb_dio_n_h FLOAT NOT NULL,
    vac_vl_n FLOAT NOT NULL
);

-- Start alter table revisi 2024 februari
ALTER TABLE
    devices_setting
ADD
    COLUMN enable_oxy BOOLEAN NOT NULL DEFAULT 1;

ALTER TABLE
    devices_setting
ADD
    COLUMN enable_nit_oxi BOOLEAN NOT NULL DEFAULT 1;

ALTER TABLE
    devices_setting
ADD
    COLUMN enable_med_air BOOLEAN NOT NULL DEFAULT 1;

ALTER TABLE
    devices_setting
ADD
    COLUMN enable_vac BOOLEAN NOT NULL DEFAULT 1;

ALTER TABLE
    devices_setting
ADD
    COLUMN enable_ins_air BOOLEAN NOT NULL DEFAULT 1;

ALTER TABLE
    devices_setting
ADD
    COLUMN enable_cb_dio BOOLEAN NOT NULL DEFAULT 1;

ALTER TABLE
    devices
MODIFY
    COLUMN jenis ENUM(
        "master_alarm",
        "area_alarm",
        "compressed_air",
        "medical_vacuum",
        "automatic_manifold",
        "modular_operating_theater",
        "nurse_call_system"
    );

RENAME TABLE devices_log TO devices_master_alarm_log;

RENAME TABLE devices_setting TO devices_master_alarm_setting;

RENAME TABLE devices_value TO devices_master_alarm_value;

RENAME TABLE devices_engine_1_status TO devices_compressed_air_medical_vacuum_engine_1_status;

RENAME TABLE devices_engine_2_status TO devices_compressed_air_medical_vacuum_engine_2_status;

DROP TABLE IF EXISTS devices_area_alarm_log;

DROP TABLE IF EXISTS devices_area_alarm_setting;

DROP TABLE IF EXISTS devices_area_alarm_value;

CREATE TABLE devices_area_alarm_log LIKE devices_master_alarm_log;

CREATE TABLE devices_area_alarm_setting LIKE devices_master_alarm_setting;

CREATE TABLE devices_area_alarm_value LIKE devices_master_alarm_value;

ALTER TABLE
    devices
ADD
    COLUMN nama_ruang VARCHAR(255);

ALTER TABLE
    devices_master_alarm_setting DROP nama_ruang;

ALTER TABLE
    devices_area_alarm_setting DROP nama_ruang;

ALTER TABLE
    devices_area_alarm_value DROP oxy_man_empty;

ALTER TABLE
    devices_area_alarm_value DROP nit_oxi_man_empty;

ALTER TABLE
    devices_area_alarm_value DROP cb_dio_man_empty;

ALTER TABLE
    `pressure_setting_changelog` CHANGE vac_vl_n vac_vl_n FLOAT NULL;

ALTER TABLE
    `pressure_setting_changelog` CHANGE oxy_vl_l oxy_vl_l FLOAT NULL;

ALTER TABLE
    `pressure_setting_changelog` CHANGE oxy_l_n oxy_l_n FLOAT NULL;

ALTER TABLE
    `pressure_setting_changelog` CHANGE oxy_n_h oxy_n_h FLOAT NULL;

ALTER TABLE
    `pressure_setting_changelog` CHANGE nit_oxi_vl_l nit_oxi_vl_l FLOAT NULL;

ALTER TABLE
    `pressure_setting_changelog` CHANGE nit_oxi_l_n nit_oxi_l_n FLOAT NULL;

ALTER TABLE
    `pressure_setting_changelog` CHANGE nit_oxi_n_h nit_oxi_n_h FLOAT NULL;

ALTER TABLE
    `pressure_setting_changelog` CHANGE med_air_vl_l med_air_vl_l FLOAT NULL;

ALTER TABLE
    `pressure_setting_changelog` CHANGE med_air_l_n med_air_l_n FLOAT NULL;

ALTER TABLE
    `pressure_setting_changelog` CHANGE med_air_n_h med_air_n_h FLOAT NULL;

ALTER TABLE
    `pressure_setting_changelog` CHANGE ins_air_vl_l ins_air_vl_l FLOAT NULL;

ALTER TABLE
    `pressure_setting_changelog` CHANGE ins_air_l_n ins_air_l_n FLOAT NULL;

ALTER TABLE
    `pressure_setting_changelog` CHANGE ins_air_n_h ins_air_n_h FLOAT NULL;

ALTER TABLE
    `pressure_setting_changelog` CHANGE cb_dio_vl_l cb_dio_vl_l FLOAT NULL;

ALTER TABLE
    `pressure_setting_changelog` CHANGE cb_dio_l_n cb_dio_l_n FLOAT NULL;

ALTER TABLE
    `pressure_setting_changelog` CHANGE cb_dio_n_h cb_dio_n_h FLOAT NULL;

-- Penambahan dynamic struktur form maintenance 2024-04-01
DROP TABLE IF EXISTS structure_form_maintenance;

CREATE TABLE structure_form_maintenance (
    id_form INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    data_form MEDIUMBLOB DEFAULT "{}"
);

INSERT INTO
    structure_form_maintenance ()
VALUES
    ();

-- Penambahan penerima log auto backup 2024-04-04
DROP TABLE IF EXISTS auto_backup_receiver;

CREATE TABLE auto_backup_receiver (
    id_email INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(200) UNIQUE,
    enable BOOLEAN NOT NULL DEFAULT 1
);

INSERT INTO
    auto_backup_receiver (email)
VALUES
    ('muhammad.brilian23@students.utdi.ac.id');

CREATE TABLE cron_log (
    log_id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    created DATETIME DEFAULT CURRENT_TIMESTAMP(),
    executor TEXT NOT NULL,
    response TEXT
);

-- Penambahan data gas pada mesin compres dan vacum 2024-05-17
ALTER TABLE devices_compressed_air_medical_vacuum_engine_1_status ADD COLUMN gas_value FLOAT NOT NULL;
ALTER TABLE devices_compressed_air_medical_vacuum_engine_2_status ADD COLUMN gas_value FLOAT NOT NULL;