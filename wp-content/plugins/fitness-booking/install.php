<?php
global $wpdb;
require_once(ABSPATH . 'wp-admin/includes/upgrade.php');



$charset_collate = $wpdb->get_charset_collate();

// Personal Trainers Table
$sql = "CREATE TABLE $table_personal_trainers (
    id INT(11) NOT NULL AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    specialization VARCHAR(255) NOT NULL,
    experience INT(11) NOT NULL,
    PRIMARY KEY (id)
) $charset_collate;";

dbDelta($sql);

// Fitness Classes Table
$sql = "CREATE TABLE wp_fitness_classes (
    id INT(11) NOT NULL AUTO_INCREMENT,
    class_name VARCHAR(255) NOT NULL,
    class_date DATE NOT NULL,
    duration VARCHAR(50) NOT NULL,
    available_spots INT(11) NOT NULL DEFAULT 0,
    total_spots INT(11) NOT NULL DEFAULT 0,
    available_times LONGTEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    difficulty ENUM('Beginner', 'Intermediate', 'Advanced') NOT NULL DEFAULT 'Beginner',
    instructor_id INT(11) NOT NULL,
    PRIMARY KEY (id),
    FOREIGN KEY (instructor_id) REFERENCES wp_personal_trainers(id) ON DELETE CASCADE
) $charset_collate;";

dbDelta($sql);

// Fitness Bookings Table
$sql = "CREATE TABLE wp_fitness_bookings (
    id INT(11) NOT NULL AUTO_INCREMENT,
    user_id BIGINT(20) UNSIGNED NOT NULL,
    class_id INT(11) NOT NULL,
    selected_time TIME NOT NULL,
    booked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY unique_booking (user_id, class_id, selected_time),
    FOREIGN KEY (user_id) REFERENCES flextime_users(ID) ON DELETE CASCADE,
    FOREIGN KEY (class_id) REFERENCES wp_fitness_classes(id) ON DELETE CASCADE
) $charset_collate;";

dbDelta($sql);

// Personal Training Bookings Table
$sql = "CREATE TABLE wp_pt_bookings (
    id INT(11) NOT NULL AUTO_INCREMENT,
    user_id BIGINT(20) UNSIGNED NOT NULL,
    trainer_id INT(11) NOT NULL,
    date DATE NOT NULL,
    time TIME NOT NULL,
    booked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY unique_pt_booking (user_id, date, time),
    FOREIGN KEY (user_id) REFERENCES flextime_users(ID) ON DELETE CASCADE,
    FOREIGN KEY (trainer_id) REFERENCES wp_personal_trainers(id) ON DELETE CASCADE
) $charset_collate;";

dbDelta($sql);
