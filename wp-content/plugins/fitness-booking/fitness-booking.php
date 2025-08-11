<?php

/**
 * Plugin Name: Fitness Booking System
 * Description: A simple fitness class and personal training booking system.
 * Version: 1.0
 * Author: Alex Scott
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Include the shortcode file
include_once plugin_dir_path(__FILE__) . 'shortcode.php';

// Enqueue the script for tab functionality
function fitness_booking_enqueue_scripts()
{
    wp_enqueue_script('fitness-booking-js', plugin_dir_url(__FILE__) . 'js/fitness-booking.js', array('jquery'), null, true);

    // Localize script to pass AJAX URL to the JS file
    wp_localize_script('fitness-booking-js', 'fitnessBooking', array(
        'ajaxUrl' => admin_url('admin-ajax.php')
    ));
}
add_action('wp_enqueue_scripts', 'fitness_booking_enqueue_scripts');

// Register the shortcode
function fitness_booking_shortcode()
{
    return fitness_booking_page();
}
add_shortcode('fitness_booking', 'fitness_booking_shortcode');


// Register AJAX action
add_action('wp_ajax_get_available_classes', 'get_available_classes');
add_action('wp_ajax_nopriv_get_available_classes', 'get_available_classes');

// Handle booking confirmation
function confirm_booking()
{
    // Ensure data is provided
    if (!isset($_POST['class_id']) || !isset($_POST['time'])) {
        wp_send_json_error(['message' => 'Missing required parameters']);
        return;
    }

    global $wpdb;

    $class_id = intval($_POST['class_id']);
    $time = sanitize_text_field($_POST['time']);
    $user_id = get_current_user_id();

    // Ensure user is logged in
    if ($user_id == 0) {
        wp_send_json_error(['message' => 'User is not logged in']);
        return;
    }

    // Check if class_id exists
    $class_exists = $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(*) FROM wp_fitness_classes WHERE id = %d",
        $class_id
    ));

    if (!$class_exists) {
        wp_send_json_error(['message' => 'Invalid class ID']);
        return;
    }

    // Handle unique bookings
    $existing_booking = $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(*) FROM wp_fitness_bookings WHERE user_id = %d AND class_id = %d AND selected_time = %s",
        $user_id,
        $class_id,
        $time
    ));

    if ($existing_booking) {
        wp_send_json_error(['message' => 'You have already booked this class']);
        return;
    }

    // Insert booking into the database
    $result = $wpdb->insert(
        'wp_fitness_bookings', // No prefix
        [
            'user_id'      => $user_id,
            'class_id'     => $class_id,
            'selected_time'         => $time,
            'booked_at' => current_time('mysql')
        ]
    );

    // Check if insert was successful
    if ($result === false) {
        wp_send_json_error(['message' => 'Database insert failed', 'error' => $wpdb->last_error]);
        return;
    }

    wp_send_json_success(['message' => 'Booking confirmed']);
}

add_action('wp_ajax_confirm_booking', 'confirm_booking');
add_action('wp_ajax_nopriv_confirm_booking', 'confirm_booking');


function confirm_pt_booking()
{
    // Ensure the data is being passed correctly
    if (!isset($_POST['trainer_id']) || !isset($_POST['time'])) {
        wp_send_json_error(['message' => 'Missing trainer or time']);
        return;
    }

    $trainer_id = intval($_POST['trainer_id']);
    $time = sanitize_text_field($_POST['time']);
    $user_id = get_current_user_id();

    // Ensure user is logged in
    if ($user_id == 0) {
        wp_send_json_error(['message' => 'User is not logged in']);
        return;
    }

    $date = current_time('Y-m-d');  // Use current date for the booking

    // Handle unique bookings
    global $wpdb;
    $existing_booking = $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(*) FROM wp_pt_bookings WHERE user_id = %d AND trainer_id = %d AND time = %s AND date = %s",
        $user_id,
        $trainer_id,
        $time,
        $date
    ));

    if ($existing_booking) {
        wp_send_json_error(['message' => 'You have already booked this session']);
        return;
    }



    // Insert the PT booking into the wp_pt_bookings table 
    global $wpdb;
    $result = $wpdb->insert(
        'wp_pt_bookings',
        [
            'user_id'    => $user_id,
            'trainer_id' => $trainer_id,
            'date'       => $date,
            'time'       => $time,
            'booked_at'  => current_time('mysql') // Timestamp for when the booking was made
        ]
    );

    // Check if insert was successful
    if ($result === false) {
        // Log and return the specific error
        error_log('Database insert failed: ' . $wpdb->last_error);
        wp_send_json_error(['message' => 'Database insert failed', 'error' => $wpdb->last_error]);
        return;
    }

    wp_send_json_success('Personal Training session booked');
}

add_action('wp_ajax_confirm_pt_booking', 'confirm_pt_booking');
add_action('wp_ajax_nopriv_confirm_pt_booking', 'confirm_pt_booking');





// Handle AJAX request to get available trainers
function get_available_trainers()
{
    global $wpdb;

    // Fetch trainers from the database
    $results = $wpdb->get_results(
        "SELECT id, name, specialization, experience FROM wp_personal_trainers ORDER BY name ASC"
    );

    // Check if any trainers were found
    if ($results) {
        $trainers = array();
        foreach ($results as $row) {
            $trainers[] = array(
                'id'       => $row->id,
                'name'     => $row->name,
                'specialty' => $row->specialization,
                'experience' => $row->experience
            );
        }
        wp_send_json_success($trainers);
    } else {
        wp_send_json_error('No trainers found.');
    }

    wp_die();
}

// Register AJAX action for getting trainers
add_action('wp_ajax_get_available_trainers', 'get_available_trainers');
add_action('wp_ajax_nopriv_get_available_trainers', 'get_available_trainers');

// Handle AJAX request to get available classes
function get_fitness_classes()
{
    global $wpdb;

    // Get the selected class date from the AJAX request
    $class_date = isset($_GET['class_date']) ? $_GET['class_date'] : '';

    // If no date is provided, default to today’s date
    if (empty($class_date)) {
        $class_date = date('Y-m-d');
    }

    // Fetch fitness classes with instructor names
    $results = $wpdb->get_results(
        $wpdb->prepare(
            "SELECT fc.id, fc.class_name, fc.instructor_id, pt.name AS instructor_name, 
                    fc.class_date, fc.available_times, fc.duration, 
                    fc.available_spots, fc.total_spots, fc.difficulty 
             FROM wp_fitness_classes fc
             LEFT JOIN wp_personal_trainers pt ON fc.instructor_id = pt.id
             WHERE fc.class_date = %s 
             ORDER BY fc.class_date ASC",
            $class_date
        )
    );

    // Check if any classes were found
    if ($results) {
        $classes = array();
        foreach ($results as $row) {
            $classes[] = array(
                'id'               => $row->id,
                'name'             => $row->class_name,
                'instructor'       => $row->instructor_name,
                'class_date'       => $row->class_date,
                'times'            => json_decode($row->available_times), // Decode JSON array
                'duration'         => $row->duration,
                'available_spots'  => $row->available_spots,
                'total_spots'      => $row->total_spots,
                'difficulty'       => $row->difficulty
            );
        }
        wp_send_json_success($classes);
    } else {
        wp_send_json_error('No classes found.');
    }

    wp_die();
}

// Register AJAX action for getting classes
add_action('wp_ajax_get_fitness_classes', 'get_fitness_classes');
add_action('wp_ajax_nopriv_get_fitness_classes', 'get_fitness_classes');
