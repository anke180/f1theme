<?php
// Plugin Name: F1 Plugin
// Version: 1.0
// Author: Anke van Dommelen


// Add drivers standings to the coureurs page
add_action('wp_body_open', 'drivers_standings_plugin');

function drivers_standings_plugin() {

    if (is_page('coureurs') && get_option('f1_plugin_show_drivers', 1)) {

        // Get selected year for drivers
        $default_year = get_option('f1_plugin_default_drivers_season', date('Y'));

        $year = isset($_GET['driver_year'])
            ? absint($_GET['driver_year'])
            : absint($default_year);

        // Check year
        if ($year < 1950 || $year > date('Y')) {
            $year = date('Y');
        }

        // API call
        $response = wp_remote_get(
            'https://api.jolpi.ca/ergast/f1/' . $year . '/driverstandings/'
        );

        // Get API data
        if (is_wp_error($response)) {
            echo 'Error loading drivers standings.';
            return;
        }

        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body);

        // Get drivers
        $drivers = $data->MRData->StandingsTable->StandingsLists[0]->DriverStandings ?? [];

        echo '<h2>Drivers Standings</h2>';

        // Year filter
        echo '<form method="GET">';
        echo '<select name="driver_year">';

        for ($i = date('Y'); $i >= 1950; $i--) {
            echo '<option value="' . $i . '" ' . selected($year, $i, false) . '>';
            echo $i;
            echo '</option>';
        }

        echo '</select>';
        echo '<button type="submit">Choose year</button>';
        echo '</form>';

        if (empty($drivers)) {
            echo '<p>No drivers standings found for ' . esc_html($year) . '.</p>';
        } else {

            // Search bar
            echo '<input type="text" id="driverSearch" placeholder="Search for a driver...">';
            echo '<table id="driverTable">';

            echo '<tr>
                <th>Position</th>
                <th>Driver</th>
                <th>Team</th>
                <th>Points</th>
                <th>Wins</th>
              </tr>';

            foreach ($drivers as $driver) {
                echo '<tr>';
                echo '<td>' . esc_html($driver->position ?? '') . '</td>';
                echo '<td>' . esc_html(
                    $driver->Driver->givenName . ' ' .
                        $driver->Driver->familyName
                ) . '</td>';
                echo '<td>' . esc_html($driver->Constructors[0]->name) . '</td>';
                echo '<td>' . esc_html($driver->points) . '</td>';
                echo '<td>' . esc_html($driver->wins) . '</td>';
                echo '</tr>';
            }
        }

        echo '</table>';
    }
}

//Style the drivers standings widget
// add_action('wp_enqueue_scripts', 'enqueue_drivers_standings_plugin_styles');



// Add teams standings to the coureurs page
add_action('wp_body_open', 'teams_standings_plugin');

function teams_standings_plugin() {

    if (is_page('coureurs') && get_option('f1_plugin_show_teams', 1)) {

        // Get selected year for teams
        $default_year = get_option('f1_plugin_default_teams_season', date('Y'));

        $year = isset($_GET['team_year'])
            ? absint($_GET['team_year'])
            : absint($default_year);

        // Check year
        if ($year < 1950 || $year > date('Y')) {
            $year = date('Y');
        }

        // API call
        $response = wp_remote_get(
            'https://api.jolpi.ca/ergast/f1/' . $year . '/constructorstandings/'
        );

        // Get API data
        if (is_wp_error($response)) {
            echo 'Error loading teams standings.';
            return;
        }

        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body);

        // Get teams
        $teams = $data->MRData->StandingsTable->StandingsLists[0]->ConstructorStandings ?? [];

        echo '<h2>Teams Standings</h2>';

        // Year filter
        echo '<form method="GET">';
        echo '<select name="team_year">';

        for ($i = date('Y'); $i >= 1950; $i--) {
            echo '<option value="' . $i . '" ' . selected($year, $i, false) . '>';
            echo $i;
            echo '</option>';
        }

        echo '</select>';
        echo '<button type="submit">Choose year</button>';
        echo '</form>';

        if (empty($teams)) {
            echo '<p>No team standings found for ' . esc_html($year) . '.</p>';
        } else {

            // Search bar
            echo '<input type="text" id="teamSearch" placeholder="Search for a team...">';
            echo '<table id="teamTable">';

            echo '<tr>
                <th>Position</th>
                <th>Team</th>
                <th>Points</th>
                <th>Wins</th>
              </tr>';

            foreach ($teams as $team) {
                echo '<tr>';
                echo '<td>' . esc_html($team->position ?? '') . '</td>';
                echo '<td>' . esc_html($team->Constructor->name) . '</td>';
                echo '<td>' . esc_html($team->points) . '</td>';
                echo '<td>' . esc_html($team->wins) . '</td>';
                echo '</tr>';
            }
        }

        echo '</table>';
    }
}

//Style the drivers standings widget
// add_action('wp_enqueue_scripts', 'enqueue_drivers_standings_plugin_styles');


// Add search functionality
add_action('wp_footer', 'f1_search_function');

function f1_search_function() {
?>

    <script>
        // Search drivers
        document.getElementById('driverSearch')?.addEventListener('keyup', function() {

            let search = this.value.toLowerCase();
            let rows = document.querySelectorAll('#driverTable tr');
            let found = false;

            rows.forEach(function(row, index) {

                if (index === 0) return;

                let text = row.textContent.toLowerCase();

                if (text.includes(search)) {
                    row.style.display = '';
                    found = true;
                } else {
                    row.style.display = 'none';
                }

            });

            // Show message if no drivers are found
            let message = document.getElementById('noDriversFound');

            if (!found && search !== '') {
                if (!message) {
                    message = document.createElement('p');
                    message.id = 'noDriversFound';
                    message.textContent = 'No drivers found matching your search.';
                    document.getElementById('driverTable').after(message);
                }
                message.style.display = '';
            } else if (message) {
                message.style.display = 'none';
            }

        });


        // Search teams
        document.getElementById('teamSearch')?.addEventListener('keyup', function() {

            let search = this.value.toLowerCase();
            let rows = document.querySelectorAll('#teamTable tr');
            let found = false;

            rows.forEach(function(row, index) {

                if (index === 0) return;

                let text = row.textContent.toLowerCase();

                if (text.includes(search)) {
                    row.style.display = '';
                    found = true;
                } else {
                    row.style.display = 'none';
                }

            });

            // Show message if no teams are found
            let message = document.getElementById('noTeamsFound');

            if (!found && search !== '') {
                if (!message) {
                    message = document.createElement('p');
                    message.id = 'noTeamsFound';
                    message.textContent = 'No teams found matching your search.';
                    document.getElementById('teamTable').after(message);
                }
                message.style.display = '';
            } else if (message) {
                message.style.display = 'none';
            }

        });
    </script>

<?php
}


// Settings
// 1. Add settings page to WordPress
add_action('admin_menu', 'f1_plugin_register_settings_page');

function f1_plugin_register_settings_page() {
    add_options_page(
        'F1 Plugin Settings',
        'F1 Plugin',
        'manage_options',
        'f1-plugin-settings',
        'f1_plugin_render_settings_page'
    );
}


// 2. Register settings, the sections and the fields
add_action('admin_init', 'f1_plugin_init_settings');

function f1_plugin_init_settings() {
    // Register settings
    register_setting(
        'f1_plugin_settings_group',
        'f1_plugin_default_drivers_season'
    );

    register_setting(
        'f1_plugin_settings_group',
        'f1_plugin_default_teams_season'
    );

    register_setting(
        'f1_plugin_settings_group',
        'f1_plugin_show_drivers'
    );

    register_setting(
        'f1_plugin_settings_group',
        'f1_plugin_show_teams'
    );


    // Add settings section
    add_settings_section(
        'f1_plugin_main_section',
        'Main Settings',
        'f1_plugin_section_callback',
        'f1-plugin-settings'
    );


    // Default Drivers Season field
    add_settings_field(
        'f1_plugin_default_drivers_season',
        'Default Drivers Season',
        'f1_plugin_default_drivers_season_callback',
        'f1-plugin-settings',
        'f1_plugin_main_section'
    );


    // Default Teams Season field
    add_settings_field(
        'f1_plugin_default_teams_season',
        'Default Teams Season',
        'f1_plugin_default_teams_season_callback',
        'f1-plugin-settings',
        'f1_plugin_main_section'
    );


    // Show Drivers Standings field
    add_settings_field(
        'f1_plugin_show_drivers',
        'Show Drivers Standings',
        'f1_plugin_show_drivers_callback',
        'f1-plugin-settings',
        'f1_plugin_main_section'
    );


    // Show Teams Standings field
    add_settings_field(
        'f1_plugin_show_teams',
        'Show Teams Standings',
        'f1_plugin_show_teams_callback',
        'f1-plugin-settings',
        'f1_plugin_main_section'
    );
}


// 3. Section description
function f1_plugin_section_callback() {
    echo '<p>Choose the default season for drivers and teams and select which standings you want to display on the coureurs page.</p>';
}


// 4. Default Drivers Season input field
function f1_plugin_default_drivers_season_callback() {
    $value = get_option('f1_plugin_default_drivers_season', date('Y'));
?>
    <input type="number"
        name="f1_plugin_default_drivers_season"
        value="<?php echo esc_attr($value); ?>"
        min="1950"
        max="<?php echo date('Y'); ?>">
<?php
}


// 5. Default Teams Season input field
function f1_plugin_default_teams_season_callback() {
    $value = get_option('f1_plugin_default_teams_season', date('Y'));
?>
    <input type="number"
        name="f1_plugin_default_teams_season"
        value="<?php echo esc_attr($value); ?>"
        min="1950"
        max="<?php echo date('Y'); ?>">
<?php
}


// 6. Show Drivers Standings checkbox
function f1_plugin_show_drivers_callback() {
    $value = get_option('f1_plugin_show_drivers', 1);
?>
    <input type="checkbox"
        name="f1_plugin_show_drivers"
        value="1"
        <?php checked(1, $value); ?>>
<?php
}


// 7. Show Teams Standings checkbox
function f1_plugin_show_teams_callback() {
    $value = get_option('f1_plugin_show_teams', 1);
?>
    <input type="checkbox"
        name="f1_plugin_show_teams"
        value="1"
        <?php checked(1, $value); ?>>
<?php
}


// 8. Render settings page
function f1_plugin_render_settings_page() {
?>
    <div class="wrap">
        <h1>F1 Plugin Settings</h1>
        <form method="post" action="options.php">
            <?php
            // Security fields
            settings_fields('f1_plugin_settings_group');

            // Display settings section and fields
            do_settings_sections('f1-plugin-settings');

            // Save button
            submit_button();
            ?>
        </form>
    </div>
<?php
}
