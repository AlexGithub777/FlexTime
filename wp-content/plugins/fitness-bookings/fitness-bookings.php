<?php
/*
Plugin Name: Fitness Bookings
Description: Manages fitness class and personal training bookings
Version: 1.0
Author: Alex Scott
*/

// Prevent direct access to the plugin
if (!defined('ABSPATH')) {
    exit;
}

function bookings_page()
{
    ob_start(); ?>

    <div id="fitness-bookings">
        <!-- Tabs for Fitness Classes and Personal Training -->
        <ul class="tabs">
            <li><a href="#fitness-classes-bookings-tab" class="active" id="fitness-classes-tab-link">Fitness Classes</a></li>
            <li><a href="#personal-training-bookings-tab" id="personal-training-tab-link">Personal Training</a></li>
        </ul>

        <!-- Fitness Classes Tab Content -->
        <div id="fitness-classes-bookings-tab" class="tab-content">
            <?php
            global $wpdb;
            $user_id = get_current_user_id();

            // Fetch fitness class bookings
            $fitness_classes_bookings = $wpdb->get_results(
                $wpdb->prepare(
                    "SELECT fb.id, 
                            fc.class_name, 
                            fc.class_date, 
                            fc.instructor_id,
                            pt.name AS instructor_name,
                            fb.selected_time, 
                            fb.booked_at
                    FROM wp_fitness_bookings fb
                    INNER JOIN wp_fitness_classes fc ON fb.class_id = fc.id
                    LEFT JOIN wp_personal_trainers pt ON fc.instructor_id = pt.id
                    WHERE fb.user_id = %d",
                    $user_id
                )
            );
            ?>

            <?php if (!empty($fitness_classes_bookings)): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Class</th>
                            <th>Instructor</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Booked At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($fitness_classes_bookings as $booking): ?>
                            <tr>
                                <td data-label="Class"><?php echo esc_html($booking->class_name); ?></td>
                                <td data-label="Instructor"><?php echo esc_html($booking->instructor_name); ?></td>
                                <td data-label="Date"><?php echo esc_html($booking->class_date); ?></td>
                                <td data-label="Time"><?php echo esc_html(date('H:i', strtotime($booking->selected_time))); ?></td>
                                <td data-label="Booked At"><?php echo esc_html($booking->booked_at); ?></td>
                                <td class="action-td" data-label="Actions">
                                    <button type="button" class="cancel-booking" data-booking-id="<?php echo esc_attr($booking->id); ?>" data-booking-type="fitness">
                                        <i class="fas fa-trash"></i> Cancel
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No fitness class bookings found.</p>
            <?php endif; ?>

        </div>

        <!-- Personal Training Tab Content -->
        <div id="personal-training-bookings-tab" class="tab-content" style="display: none;">
            <?php
            // Fetch personal training bookings
            $personal_training_bookings = $wpdb->get_results(
                $wpdb->prepare(
                    "SELECT pb.id, 
                            pt.name AS trainer_name, 
                            pt.specialization,
                            pb.date, 
                            pb.time, 
                            pb.booked_at
                    FROM wp_pt_bookings pb
                    INNER JOIN wp_personal_trainers pt ON pb.trainer_id = pt.id
                    WHERE pb.user_id = %d",
                    $user_id
                )
            );
            ?>

            <?php if (!empty($personal_training_bookings)): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Trainer</th>
                            <th>Specialization</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Booked At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($personal_training_bookings as $booking): ?>
                            <tr>
                                <td data-label="Trainer"><?php echo esc_html($booking->trainer_name); ?></td>
                                <td data-label="Specialization"><?php echo esc_html($booking->specialization); ?></td>
                                <td data-label="Date"><?php echo esc_html($booking->date); ?></td>
                                <td data-label="Time"><?php echo esc_html(date('H:i', strtotime($booking->time))); ?></td>
                                <td data-label="Booked At"><?php echo esc_html($booking->booked_at); ?></td>
                                <td class="action-td" data-label="Actions">
                                    <button type="button" class="cancel-booking" data-booking-id="<?php echo esc_attr($booking->id); ?>" data-booking-type="personal_training">
                                        <i class="fas fa-trash"></i> Cancel
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No personal training bookings found.</p>
            <?php endif; ?>

        </div>
    </div>

    <script>
        // Tabs functionality
        document.addEventListener('DOMContentLoaded', function() {
            const tabs = document.querySelectorAll('.tabs a');
            const tabContents = document.querySelectorAll('.tab-content');

            tabs.forEach(tab => {
                tab.addEventListener('click', function(e) {
                    e.preventDefault();

                    tabs.forEach(tab => tab.classList.remove('active'));
                    tab.classList.add('active');

                    tabContents.forEach(content => content.style.display = 'none');
                    document.querySelector(tab.getAttribute('href')).style.display = 'block';
                });
            });
        });

        // Load the fitness classes content by default
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelector('#fitness-classes-tab-link').click();
        });
    </script>

<?php
    return ob_get_clean();
}

// Shortcode function
function bookings_shortcode()
{
    return bookings_page();
}
add_shortcode('bookings', 'bookings_shortcode');


function fitness_bookings_styles()
{
?>
    <style>
        /* Base table styling */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table th,
        table td {
            padding: 10px;
            text-align: left;
            border: 1px solid #ddd;
        }

        table th {
            background-color: #f4f4f4;
        }

        /* Cancel Link Styling */
        a.cancel-booking {
            color: red;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
        }

        a.cancel-booking:hover {
            color: darkred;
        }

        /* Responsive table */
        @media (max-width: 768px) {
            table {
                border: 0;
            }

            table thead {
                display: none;
            }

            table,
            table tbody,
            table tr,
            table td {
                display: block;
                width: 100%;
            }

            table tr {
                margin-bottom: 15px;
                /* Add space between each booking (row) */
                border-bottom: 2px solid #ddd;
                /* Optional: adds a line between each booking */
            }

            table td {
                text-align: right;
                position: relative;
                padding-left: 50%;
            }

            table td::before {
                content: attr(data-label);
                position: absolute;
                left: 10px;
                font-weight: bold;
            }

            table td:last-child {
                border-bottom: 1px solid #ddd;
            }
        }
    </style>
<?php
}
add_action('wp_head', 'fitness_bookings_styles');


// Handle AJAX request for cancelling bookings
function cancel_booking()
{
    // Ensure the user is logged in and has permission to cancel the booking
    if (!is_user_logged_in()) {
        wp_send_json_error('You must be logged in to cancel a booking.');
    }

    // Get the booking ID and type from the AJAX request
    $booking_id = isset($_POST['booking_id']) ? intval($_POST['booking_id']) : 0;
    $booking_type = isset($_POST['booking_type']) ? sanitize_text_field($_POST['booking_type']) : '';

    if (!$booking_id || !in_array($booking_type, ['fitness', 'personal_training'])) {
        wp_send_json_error('Invalid booking data.');
    }

    global $wpdb;
    $user_id = get_current_user_id();

    // Handle fitness class booking cancellation
    if ($booking_type === 'fitness') {
        $deleted = $wpdb->delete(
            'wp_fitness_bookings',
            ['id' => $booking_id, 'user_id' => $user_id],
            ['%d', '%d']
        );
    }
    // Handle personal training booking cancellation
    elseif ($booking_type === 'personal_training') {
        $deleted = $wpdb->delete(
            'wp_pt_bookings',
            ['id' => $booking_id, 'user_id' => $user_id],
            ['%d', '%d']
        );
    }

    if ($deleted) {
        wp_send_json_success('Booking cancelled successfully.');
    } else {
        wp_send_json_error('Failed to cancel the booking.');
    }

    wp_die(); // Terminate immediately and return a response
}

add_action('wp_ajax_cancel_booking', 'cancel_booking');

function enqueue_booking_script()
{
    // Enqueue your JavaScript file if necessary, or include the script inline
?>
    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function() {
            // Ensure ajaxurl is available
            const ajaxurl = "<?php echo admin_url('admin-ajax.php'); ?>";

            // Add click event for cancellation links
            document.querySelectorAll('.cancel-booking').forEach(function(link) {
                link.addEventListener('click', function(e) {
                    e.preventDefault();

                    const bookingId = link.getAttribute('data-booking-id');
                    const bookingType = link.getAttribute('data-booking-type');

                    if (confirm('Are you sure you want to cancel this booking?')) {
                        // Make the AJAX request to cancel the booking
                        jQuery.post(ajaxurl, {
                            action: 'cancel_booking',
                            booking_id: bookingId,
                            booking_type: bookingType
                        }, function(response) {
                            if (response.success) {
                                alert(response.data); // Success message
                                link.closest('tr').remove(); // Remove the row from the table
                            } else {
                                alert(response.data); // Error message
                            }
                        });
                    }
                });
            });
        });
    </script>
<?php
}
add_action('wp_footer', 'enqueue_booking_script');
