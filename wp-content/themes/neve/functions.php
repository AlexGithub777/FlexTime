<?php
/**
 * Neve functions.php file
 *
 * Author:          Andrei Baicus <andrei@themeisle.com>
 * Created on:      17/08/2018
 *
 * @package Neve
 */

define( 'NEVE_VERSION', '4.0.1' );
define( 'NEVE_INC_DIR', trailingslashit( get_template_directory() ) . 'inc/' );
define( 'NEVE_ASSETS_URL', trailingslashit( get_template_directory_uri() ) . 'assets/' );
define( 'NEVE_MAIN_DIR', get_template_directory() . '/' );
define( 'NEVE_BASENAME', basename( NEVE_MAIN_DIR ) );
define( 'NEVE_PLUGINS_DIR', plugin_dir_path( dirname( __DIR__ ) ) . 'plugins/' );

if ( ! defined( 'NEVE_DEBUG' ) ) {
	define( 'NEVE_DEBUG', false );
}
define( 'NEVE_NEW_DYNAMIC_STYLE', true );
/**
 * Buffer which holds errors during theme inititalization.
 *
 * @var WP_Error $_neve_bootstrap_errors
 */
global $_neve_bootstrap_errors;

$_neve_bootstrap_errors = new WP_Error();

if ( version_compare( PHP_VERSION, '7.0' ) < 0 ) {
	$_neve_bootstrap_errors->add(
		'minimum_php_version',
		sprintf(
		/* translators: %s message to upgrade PHP to the latest version */
			__( "Hey, we've noticed that you're running an outdated version of PHP which is no longer supported. Make sure your site is fast and secure, by %1\$s. Neve's minimal requirement is PHP%2\$s.", 'neve' ),
			sprintf(
			/* translators: %s message to upgrade PHP to the latest version */
				'<a href="https://wordpress.org/support/upgrade-php/">%s</a>',
				__( 'upgrading PHP to the latest version', 'neve' )
			),
			'7.0'
		)
	);
}
/**
 * A list of files to check for existance before bootstraping.
 *
 * @var array Files to check for existance.
 */

$_files_to_check = defined( 'NEVE_IGNORE_SOURCE_CHECK' ) ? [] : [
	NEVE_MAIN_DIR . 'vendor/autoload.php',
	NEVE_MAIN_DIR . 'style-main-new.css',
	NEVE_MAIN_DIR . 'assets/js/build/modern/frontend.js',
	NEVE_MAIN_DIR . 'assets/apps/dashboard/build/dashboard.js',
	NEVE_MAIN_DIR . 'assets/apps/customizer-controls/build/controls.js',
];
foreach ( $_files_to_check as $_file_to_check ) {
	if ( ! is_file( $_file_to_check ) ) {
		$_neve_bootstrap_errors->add(
			'build_missing',
			sprintf(
			/* translators: %s: commands to run the theme */
				__( 'You appear to be running the Neve theme from source code. Please finish installation by running %s.', 'neve' ), // phpcs:ignore WordPress.Security.EscapeOutput
				'<code>composer install --no-dev &amp;&amp; yarn install --frozen-lockfile &amp;&amp; yarn run build</code>'
			)
		);
		break;
	}
}
/**
 * Adds notice bootstraping errors.
 *
 * @internal
 * @global WP_Error $_neve_bootstrap_errors
 */
function _neve_bootstrap_errors() {
	global $_neve_bootstrap_errors;
	printf( '<div class="notice notice-error"><p>%1$s</p></div>', $_neve_bootstrap_errors->get_error_message() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

if ( $_neve_bootstrap_errors->has_errors() ) {
	/**
	 * Add notice for PHP upgrade.
	 */
	add_filter( 'template_include', '__return_null', 99 );
	switch_theme( WP_DEFAULT_THEME );
	unset( $_GET['activated'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	add_action( 'admin_notices', '_neve_bootstrap_errors' );

	return;
}

/**
 * Themeisle SDK filter.
 *
 * @param array $products products array.
 *
 * @return array
 */
function neve_filter_sdk( $products ) {
	$products[] = get_template_directory() . '/style.css';

	return $products;
}

add_filter( 'themeisle_sdk_products', 'neve_filter_sdk' );
add_filter(
	'themeisle_sdk_compatibilities/' . NEVE_BASENAME,
	function ( $compatibilities ) {

		$compatibilities['NevePro'] = [
			'basefile'  => defined( 'NEVE_PRO_BASEFILE' ) ? NEVE_PRO_BASEFILE : '',
			'required'  => '2.9',
			'tested_up' => '3.0',
		];

		return $compatibilities;
	}
);
require_once 'globals/migrations.php';
require_once 'globals/utilities.php';
require_once 'globals/hooks.php';
require_once 'globals/sanitize-functions.php';
require_once get_template_directory() . '/start.php';

/**
 * If the new widget editor is available,
 * we re-assign the widgets to hfg_footer
 */
if ( neve_is_new_widget_editor() ) {
	/**
	 * Re-assign the widgets to hfg_footer
	 *
	 * @param array  $section_args The section arguments.
	 * @param string $section_id The section ID.
	 * @param string $sidebar_id The sidebar ID.
	 *
	 * @return mixed
	 */
	function neve_customizer_custom_widget_areas( $section_args, $section_id, $sidebar_id ) {
		if ( strpos( $section_id, 'widgets-footer' ) ) {
			$section_args['panel'] = 'hfg_footer';
		}

		return $section_args;
	}

	add_filter( 'customizer_widgets_section_args', 'neve_customizer_custom_widget_areas', 10, 3 );
}

require_once get_template_directory() . '/header-footer-grid/loader.php';

add_filter(
	'neve_welcome_metadata',
	function() {
		return [
			'is_enabled' => ! defined( 'NEVE_PRO_VERSION' ),
			'pro_name'   => 'Neve Pro Addon',
			'logo'       => get_template_directory_uri() . '/assets/img/dashboard/logo.svg',
			'cta_link'   => tsdk_translate_link( tsdk_utmify( 'https://themeisle.com/themes/neve/upgrade/?discount=LOYALUSER582&dvalue=50', 'neve-welcome', 'notice' ), 'query' ),
		];
	}
);

add_filter( 'themeisle_sdk_enable_telemetry', '__return_true' );

function custom_replace_login_buttons() {
    if (is_user_logged_in()) {
        $current_user = wp_get_current_user();
        $username = esc_html($current_user->display_name);
    } else {
        $username = 'Profile';
    }
    ?>
    <style type="text/css">
        .custom-button, .nv-html-content, .button-primary {
            display: none;
        }
        .custom-account-button {
            padding: 8px 12px;
            color: #238bca;
            background-color: #ffffff;
            border: 2px solid #ffffff;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            margin-left: 10px;
            margin-right: 0 !important;
        }
        .account-dropdown {
            display: none;
            position: absolute;
            background-color: white;
            padding: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            z-index: 100;
            margin-left: 10px;
            min-width: 200px;
        }
        .account-dropdown a {
            display: block;
            padding: 8px 12px;
            color: #238bca;
            text-decoration: none;
        }
        .account-dropdown a:hover {
            background-color: #f0f0f0;
        }
        .dropdown-icon {
            margin-left: 5px;
            font-size: 12px;
            color: #ffffff;
        }
        .dropdown-icon::before {
            content: '\25BC';
            font-size: 12px;
        }
    </style>

    <script type="text/javascript">
        document.addEventListener("DOMContentLoaded", function() {
            var isLoggedIn = <?php echo (is_user_logged_in() ? 'true' : 'false'); ?>;
            var username = "<?php echo $username; ?>";

            var buttonBase = document.querySelector('.builder-item--button_base');
            var htmlContent = document.querySelector('.nv-html-content');

            if (isLoggedIn) {
                if (buttonBase && htmlContent) {
                    buttonBase.innerHTML = '<div class="account-dropdown-wrapper">' +
                        '<a href="#" class="button button-primary custom-account-button" id="account-dropdown-toggle">' +
                        username + ' <span class="dropdown-icon"></span></a>' +
                        '<div id="account-dropdown" class="account-dropdown">' +
                        '<ul style="list-style:none; margin:0; padding:0;">' +
                        '<li style="margin-bottom:5px;"><a href="<?php echo esc_url(home_url("/account")); ?>">Account</a></li>' +
                        '<li style="margin-bottom:5px;"><a href="<?php echo esc_url(home_url("/bookings")); ?>">Bookings</a></li>' +
                        '<li><a href="<?php echo wp_logout_url(home_url("/login")); ?>">Logout</a></li>' +
                        '</ul>' +
                        '</div>' +
                        '</div>';
                    
                    htmlContent.innerHTML = '';

                    document.getElementById("account-dropdown-toggle").addEventListener("click", function(e) {
                        e.preventDefault();
                        var dropdown = document.getElementById("account-dropdown");
                        dropdown.style.display = (dropdown.style.display === "none" || dropdown.style.display === "") ? "block" : "none";
                    });

                    document.addEventListener("click", function(e) {
                        var dropdown = document.getElementById("account-dropdown");
                        if (!document.getElementById("account-dropdown-toggle").contains(e.target) && !dropdown.contains(e.target)) {
                            dropdown.style.display = "none";
                        }
                    });
                }
            }

            // Remove the hidden class after the DOM content is loaded
            var hiddenElements = document.querySelectorAll('.custom-button, .nv-html-content, .button-primary');
            hiddenElements.forEach(function(element) {
                element.style.display = 'block';
            });
        });
    </script>
    <?php
}

add_action('wp_head', 'custom_replace_login_buttons');

function flextime_admin_menu() {
    add_menu_page(
        'Flextime Admin',
        'Flextime Admin',
        'manage_options',
        'flextime-admin',
        'fitness_admin_page',
        'dashicons-admin-generic',
        20
    );

    add_submenu_page(
        'flextime-admin',
        'Manage Fitness Classes',
        'Manage Classes',
        'manage_options',
        'flextime-classes',
        'fitness_classes_page'
    );

    add_submenu_page(
        'flextime-admin',
        'Manage Personal Trainers',
        'Manage Trainers',
        'manage_options',
        'flextime-trainers',
        'fitness_trainers_page'
    );

    add_submenu_page(
        null, // Hidden submenu
        'Edit Fitness Class',
        'Edit Fitness Class',
        'manage_options',
        'edit_fitness_class',
        'edit_fitness_class_page'
    );

    add_submenu_page(
        null, // Hidden submenu
        'Edit Personal Trainer',
        'Edit Personal Trainer',
        'manage_options',
        'edit_personal_trainer',
        'edit_personal_trainer_page'
    );

    add_submenu_page(
        null, // Hidden submenu
        'Delete Fitness Class',
        'Delete Fitness Class',
        'manage_options',
        'delete_fitness_class',
        'delete_fitness_class'
    );

    add_submenu_page(
        null, // Hidden submenu
        'Delete Personal Trainer',
        'Delete Personal Trainer',
        'manage_options',
        'delete_personal_trainer',
        'delete_personal_trainer'
    );
}
add_action('admin_menu', 'flextime_admin_menu');

function fitness_admin_page() {
    echo "<div class='wrap'><h1>Flextime Admin Dashboard</h1><p>Welcome to Flextime Admin. Use the submenus to manage fitness classes and trainers.</p></div>";
}

function fitness_classes_page() {
    echo "<div class='wrap'><h1>Manage Fitness Classes</h1>";

    // Process Add New Class Form Submission
    if ( isset($_POST['submit_class']) ) {
        // Verify nonce for security
        if ( !isset($_POST['fitness_class_nonce']) || !wp_verify_nonce($_POST['fitness_class_nonce'], 'add_fitness_class') ) {
            echo "<div class='error'><p>Security check failed. Please try again.</p></div>";
        } else {
            global $wpdb;

            $class_name      = sanitize_text_field( $_POST['class_name'] );
            $class_date      = sanitize_text_field( $_POST['class_date'] );
            $duration        = sanitize_text_field( $_POST['duration'] ); 
			$total_spots     = intval($_POST['total_spots']);
 			$available_spots = intval($_POST['available_spots']);
            $available_times_raw = sanitize_text_field( $_POST['available_times'] );
            // Convert comma-separated times into JSON
            $available_times_array = array_map('trim', explode(',', $available_times_raw));
            $available_times = json_encode( $available_times_array );
            $difficulty      = sanitize_text_field( $_POST['difficulty'] );
            $instructor_id   = intval( $_POST['instructor_id'] );

            $result = $wpdb->insert(
                'wp_fitness_classes',
                array(
                    'class_name'      => $class_name,
                    'class_date'      => $class_date,
                    'duration'        => $duration,
                    'available_spots' => $available_spots,  
                    'total_spots'     => $total_spots,
                    'available_times' => $available_times,
                    'difficulty'      => $difficulty,
                    'instructor_id'   => $instructor_id
                ),
                array( '%s', '%s', '%s', '%d', '%d', '%s', '%s', '%d' )
            );

            if ( false !== $result ) {
                echo "<div class='updated'><p>Fitness class added successfully!</p></div>";
            } else {
                echo "<div class='error'><p>Error adding fitness class.</p></div>";
            }
        }
    }

    // Display the Add New Fitness Class Form
    echo "<h2>Add New Fitness Class</h2>";
    echo "<form method='post'>";
    wp_nonce_field('add_fitness_class', 'fitness_class_nonce');
    echo "<table class='form-table'>";
    echo "<tr>
            <th><label for='class_name'>Class Name</label></th>
            <td><input type='text' id='class_name' name='class_name' required /></td>
          </tr>";
    echo "<tr>
            <th><label for='class_date'>Class Date</label></th>
            <td><input type='date' id='class_date' name='class_date' required /></td>
          </tr>";
    echo "<tr>
            <th><label for='duration'>Duration</label></th>
            <td><input type='text' id='duration' name='duration' placeholder='e.g. 60 min' required /></td>
          </tr>";
	echo "<tr>
        <th><label for='total_spots'>Total Spots</label></th>
        <td><input type='number' id='total_spots' name='total_spots' required min='1' /></td>
      </tr>";
	echo "<tr>
        <th><label for='available_spots'>Available Spots</label></th>
        <td><input type='number' id='available_spots' name='available_spots' required min='0' /></td>
      </tr>";
    echo "<tr>
            <th><label for='available_times'>Available Times</label></th>
            <td><input type='text' id='available_times' name='available_times' placeholder='e.g. 08:00,09:00,10:00' required /></td>
          </tr>";
    echo "<tr>
            <th><label for='difficulty'>Difficulty</label></th>
            <td>
                <select id='difficulty' name='difficulty' required>
                    <option value='Beginner'>Beginner</option>
                    <option value='Intermediate'>Intermediate</option>
                    <option value='Advanced'>Advanced</option>
                </select>
            </td>
          </tr>";

    // Fetch instructors from the trainers table
    global $wpdb;
    $trainers = $wpdb->get_results("SELECT id, name FROM wp_personal_trainers ORDER BY name ASC");
    echo "<tr>
            <th><label for='instructor_id'>Instructor</label></th>
            <td>
                <select id='instructor_id' name='instructor_id' required>
                    <option value=''>Select Instructor</option>";
    if (!empty($trainers)) {
        foreach ($trainers as $trainer) {
            echo "<option value='" . intval($trainer->id) . "'>" . esc_html($trainer->name) . "</option>";
        }
    }
    echo "  </select>
            </td>
          </tr>";
    echo "</table>";
    echo "<p class='submit'><input type='submit' name='submit_class' class='button-primary' value='Add Fitness Class' /></p>";
    echo "</form>";

    // List Existing Fitness Classes
    echo "<h2>Existing Fitness Classes</h2>";
    $classes = $wpdb->get_results("SELECT fc.*, pt.name AS instructor_name FROM wp_fitness_classes fc LEFT JOIN wp_personal_trainers pt ON fc.instructor_id = pt.id ORDER BY fc.class_date DESC");
    if (!empty($classes)) {
        echo "<table class='widefat fixed'>";
        echo "<thead>
                <tr>
                    <th>Class Name</th>
                    <th>Date</th>
                    <th>Duration</th>
                    <th>Available Times</th>
					<th>Total Spots</th>
					<th>Available Spots</th>
                    <th>Difficulty</th>
                    <th>Instructor</th>
                    <th>Actions</th>
                </tr>
              </thead><tbody>";
        foreach ($classes as $class) {
            // Decode available times JSON for display
            $times = json_decode($class->available_times, true);
            if (is_array($times)) {
                $times = implode(", ", $times);
            } else {
                $times = '';
            }
            echo "<tr>";
            echo "<td>" . esc_html($class->class_name) . "</td>";
            echo "<td>" . esc_html($class->class_date) . "</td>";
            echo "<td>" . esc_html($class->duration) . "</td>";
			echo "<td>" . esc_html($class->total_spots) . "</td>";
			echo "<td>" . esc_html($class->available_spots) . "</td>";
            echo "<td>" . esc_html($times) . "</td>";
            echo "<td>" . esc_html($class->difficulty) . "</td>";
            echo "<td>" . esc_html($class->instructor_name) . "</td>";
            echo "<td>
        <a href='" . admin_url("admin.php?page=edit_fitness_class&id=" . $class->id) . "'>Edit</a> | 
                    <a href='" . admin_url("admin.php?page=delete_fitness_class&id=" . $class->id) . "' onclick='return confirm(\"Are you sure you want to delete this class?\")'>Delete</a>
                  </td>";
            echo "</tr>";
        }
        echo "</tbody></table>";
    } else {
        echo "<p>No fitness classes found.</p>";
    }

    echo "</div>";
}

function fitness_trainers_page() {
    echo "<div class='wrap'><h1>Manage Trainers</h1>";

    // Process Add Trainer Form Submission
    if ( isset($_POST['submit_trainer']) ) {
        global $wpdb;
        $name = sanitize_text_field($_POST['trainer_name']);
        $specialization = sanitize_text_field($_POST['specialization']);
        $experience = intval($_POST['experience']);

        $result = $wpdb->insert(
            'wp_personal_trainers', // hardcoded table name
            array(
                'name'            => $name,
                'specialization'  => $specialization,
                'experience'      => $experience
            ),
            array(
                '%s', '%s', '%d'
            )
        );

        if ( false !== $result ) {
            echo "<div class='updated'><p>Trainer added successfully!</p></div>";
        } else {
            echo "<div class='error'><p>There was an error adding the trainer.</p></div>";
        }
    }

    // Display the Add New Trainer Form
    echo "<h2>Add New Trainer</h2>";
    echo "<form method='post'>";
    echo "<table class='form-table'>";
    echo "<tr>";
    echo "<th><label for='trainer_name'>Name</label></th>";
    echo "<td><input type='text' id='trainer_name' name='trainer_name' required /></td>";
    echo "</tr>";
    echo "<tr>";
    echo "<th><label for='specialization'>Specialization</label></th>";
    echo "<td><input type='text' id='specialization' name='specialization' required /></td>";
    echo "</tr>";
    echo "<tr>";
    echo "<th><label for='experience'>Experience (years)</label></th>";
    echo "<td><input type='number' id='experience' name='experience' required min='0' /></td>";
    echo "</tr>";
    echo "</table>";
    echo "<p class='submit'><input type='submit' name='submit_trainer' class='button-primary' value='Add Trainer' /></p>";
    echo "</form>";

    // List Existing Trainers
    global $wpdb;
    $trainers = $wpdb->get_results("SELECT * FROM wp_personal_trainers");

    echo "<h2>Existing Trainers</h2>";
    if ( ! empty($trainers) ) {
        echo "<table class='widefat fixed'>";
        echo "<thead><tr><th>Name</th><th>Specialization</th><th>Experience</th><th>Actions</th></tr></thead><tbody>";
        foreach ( $trainers as $trainer ) {
            echo "<tr>";
            echo "<td>" . esc_html( $trainer->name ) . "</td>";
            echo "<td>" . esc_html( $trainer->specialization ) . "</td>";
            echo "<td>" . esc_html( $trainer->experience ) . " years</td>";
            echo "<td>
                    <a href='" . admin_url("admin.php?page=edit_personal_trainer&id=" . $trainer->id) . "'>Edit</a> | 
        <a href='" . admin_url("admin.php?page=delete_personal_trainer&id=" . $trainer->id) . "' onclick='return confirm(\"Are you sure you want to delete this trainer?\")'>Delete</a>
      </td>";
            echo "</tr>";
        }
        echo "</tbody></table>";
    } else {
        echo "<p>No trainers found.</p>";
    }

    echo "</div>";
}


function fitness_admin_styles($hook) {
    if (strpos($hook, 'fitness') !== false) {
        echo '<style>
            .wrap { font-family: Inter, sans-serif; }
            form { margin-top: 20px; }
            input[type="text"], input[type="submit"] { margin-top: 10px; padding: 5px; }
        </style>';
    }
}
add_action('admin_head', 'fitness_admin_styles');

function edit_fitness_class_page() {
    if ( ! current_user_can('manage_options') ) {
        wp_die(__('Access denied.'));
    }

    global $wpdb;
    $class_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    if ( ! $class_id ) {
        echo "<div class='wrap'><h2>No class selected.</h2></div>";
        return;
    }
    
    // Fetch existing class record.
    $class = $wpdb->get_row( $wpdb->prepare("SELECT * FROM wp_fitness_classes WHERE id = %d", $class_id) );
    if ( ! $class ) {
        echo "<div class='wrap'><h2>Class not found.</h2></div>";
        return;
    }
    
    // Process form submission
    if ( isset($_POST['update_class']) && check_admin_referer('update_fitness_class', 'fitness_class_nonce') ) {
        $class_name = sanitize_text_field( $_POST['class_name'] );
        $class_date = sanitize_text_field( $_POST['class_date'] );
        $duration   = sanitize_text_field( $_POST['duration'] );
		$total_spots     = intval($_POST['total_spots']);
 		$available_spots = intval($_POST['available_spots']);
        $available_times_raw = sanitize_text_field( $_POST['available_times'] );
        $available_times = json_encode( array_map('trim', explode(',', $available_times_raw)) );
        $difficulty = sanitize_text_field( $_POST['difficulty'] );
        $instructor_id = intval( $_POST['instructor_id'] );

        $updated = $wpdb->update(
            'wp_fitness_classes',
            array(
                'class_name'      => $class_name,
                'class_date'      => $class_date,
                'duration'        => $duration,
				'total_spots'	  => $total_spots,
				'available_spots' => $available_spots,
                'available_times' => $available_times,
                'difficulty'      => $difficulty,
                'instructor_id'   => $instructor_id
            ),
            array( 'id' => $class_id ),
            array('%s','%s','%s','%d','%d','%s','%s','%d'),
            array('%d')
        );

        if ( false !== $updated ) {
            echo "<div class='updated'><p>Fitness class updated successfully!</p></div>";
            $class = $wpdb->get_row( $wpdb->prepare("SELECT * FROM wp_fitness_classes WHERE id = %d", $class_id) );
        } else {
            echo "<div class='error'><p>Error updating class.</p></div>";
        }
    }

    // Fetch trainers for instructor dropdown (using wp_personal_trainers)
    $trainers = $wpdb->get_results("SELECT id, name FROM wp_personal_trainers ORDER BY name ASC");

    // Display edit form
    ?>
    <div class="wrap">
        <h1>Edit Fitness Class</h1>
        <form method="post">
            <?php wp_nonce_field('update_fitness_class', 'fitness_class_nonce'); ?>
            <table class="form-table">
                <tr>
                    <th><label for="class_name">Class Name</label></th>
                    <td><input type="text" id="class_name" name="class_name" value="<?php echo esc_attr($class->class_name); ?>" required /></td>
                </tr>
                <tr>
                    <th><label for="class_date">Class Date</label></th>
                    <td><input type="date" id="class_date" name="class_date" value="<?php echo esc_attr($class->class_date); ?>" required /></td>
                </tr>
                <tr>
                    <th><label for="duration">Duration</label></th>
                    <td><input type="text" id="duration" name="duration" value="<?php echo esc_attr($class->duration); ?>" placeholder="e.g. 60 min" required /></td>
                </tr>
				<tr>
					<th><label for="total_spots">Total Spots</label></th>
					<td><input type="number" id="total_spots" name="total_spots" value="<?php echo esc_attr($class->total_spots); ?>" required min="1" /></td>
				</tr>
				<tr>
					<th><label for="available_spots">Available Spots</label></th>
					<td><input type="number" id="available_spots" name="available_spots" value="<?php echo esc_attr($class->available_spots); ?>" required min="0" /></td>
				</tr>
                <tr>
                    <th><label for="available_times">Available Times</label></th>
                    <td>
                        <input type="text" id="available_times" name="available_times" 
                               value="<?php echo esc_attr(implode(',', json_decode($class->available_times, true))); ?>" 
                               placeholder="e.g. 08:00,09:00,10:00" required />
                    </td>
                </tr>
                <tr>
                    <th><label for="difficulty">Difficulty</label></th>
                    <td>
                        <select id="difficulty" name="difficulty" required>
                            <option value="Beginner" <?php selected($class->difficulty, 'Beginner'); ?>>Beginner</option>
                            <option value="Intermediate" <?php selected($class->difficulty, 'Intermediate'); ?>>Intermediate</option>
                            <option value="Advanced" <?php selected($class->difficulty, 'Advanced'); ?>>Advanced</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th><label for="instructor_id">Instructor</label></th>
                    <td>
                        <select id="instructor_id" name="instructor_id" required>
                            <option value="">Select Instructor</option>
                            <?php 
                            if (!empty($trainers)) {
                                foreach ($trainers as $trainer) {
                                    printf(
                                        '<option value="%d" %s>%s</option>',
                                        intval($trainer->id),
                                        selected($class->instructor_id, $trainer->id, false),
                                        esc_html($trainer->name)
                                    );
                                }
                            }
                            ?>
                        </select>
                    </td>
                </tr>
            </table>
            <p class="submit"><input type="submit" name="update_class" class="button-primary" value="Update Class" /></p>
        </form>
    </div>
    <?php
}

function delete_fitness_class() {
    if (!current_user_can('manage_options')) {
        wp_die(__('Access denied.'));
    }

    global $wpdb;
    $class_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    if (!$class_id) {
        wp_die(__('No class specified.'));
    }

    $deleted = $wpdb->delete('wp_fitness_classes', array('id' => $class_id), array('%d'));

    if (false !== $deleted) {
        wp_redirect(admin_url("admin.php?page=flextime-classes&msg=deleted"));
        exit;
    } else {
        wp_die(__('Error deleting class.'));
    }
}

function edit_personal_trainer_page() {
    // Check capability – admin only
    if (!current_user_can('manage_options')) {
        wp_die(__('Sorry, you are not allowed to access this page.'));
    }

    global $wpdb;
    $trainer_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    if (!$trainer_id) {
        echo "<div class='wrap'><h2>No trainer selected.</h2></div>";
        return;
    }

    // Fetch trainer record from wp_personal_trainers
    $trainer = $wpdb->get_row($wpdb->prepare("SELECT * FROM wp_personal_trainers WHERE id = %d", $trainer_id));
    if (!$trainer) {
        echo "<div class='wrap'><h2>Trainer not found.</h2></div>";
        return;
    }

    // Process form submission
    if (isset($_POST['update_trainer']) && check_admin_referer('update_personal_trainer', 'trainer_nonce')) {
        $name = sanitize_text_field($_POST['trainer_name']);
        $specialization = sanitize_text_field($_POST['specialization']);
        $experience = intval($_POST['experience']);

        $updated = $wpdb->update(
            'wp_personal_trainers',
            array(
                'name'            => $name,
                'specialization'  => $specialization,
                'experience'      => $experience
            ),
            array('id' => $trainer_id),
            array('%s', '%s', '%d'),
            array('%d')
        );

        if (false !== $updated) {
            echo "<div class='updated'><p>Trainer updated successfully!</p></div>";
            // Re-fetch updated trainer
            $trainer = $wpdb->get_row($wpdb->prepare("SELECT * FROM wp_personal_trainers WHERE id = %d", $trainer_id));
        } else {
            echo "<div class='error'><p>Error updating trainer.</p></div>";
        }
    }
    ?>
    <div class="wrap">
        <h1>Edit Personal Trainer</h1>
        <form method="post">
            <?php wp_nonce_field('update_personal_trainer', 'trainer_nonce'); ?>
            <table class="form-table">
                <tr>
                    <th><label for="trainer_name">Name</label></th>
                    <td><input type="text" id="trainer_name" name="trainer_name" value="<?php echo esc_attr($trainer->name); ?>" required /></td>
                </tr>
                <tr>
                    <th><label for="specialization">Specialization</label></th>
                    <td><input type="text" id="specialization" name="specialization" value="<?php echo esc_attr($trainer->specialization); ?>" required /></td>
                </tr>
                <tr>
                    <th><label for="experience">Experience (years)</label></th>
                    <td><input type="number" id="experience" name="experience" value="<?php echo esc_attr($trainer->experience); ?>" required min="0" /></td>
                </tr>
            </table>
            <p class="submit"><input type="submit" name="update_trainer" class="button-primary" value="Update Trainer" /></p>
        </form>
    </div>
    <?php
}


function delete_personal_trainer() {
    if (!current_user_can('manage_options')) {
        wp_die(__('Sorry, you are not allowed to access this page.'));
    }

    global $wpdb;
    $trainer_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    if (!$trainer_id) {
        wp_die(__('No trainer specified.'));
    }

    $deleted = $wpdb->delete('wp_personal_trainers', array('id' => $trainer_id), array('%d'));

    if (false !== $deleted) {
        wp_redirect(admin_url("admin.php?page=flextime-trainers&msg=deleted"));
        exit;
    } else {
        wp_die(__('Error deleting trainer.'));
    }
}








