<?php
// Plugin Name: F1 Plugin
// Version: 1.0
// Author: Anke van Dommelen


// Add drivers standings to the coureurs page
add_action('wp_body_open', 'drivers_standings_plugin');

function drivers_standings_plugin() {

    if (is_page('coureurs')) {
        $response = wp_remote_get('https://api.jolpi.ca/ergast/f1/current/driverstandings/');
        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body);

        // Get drivers
        $drivers = $data->MRData->StandingsTable->StandingsLists[0]->DriverStandings;

        echo '<h2>Drivers Standings</h2>';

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
            echo '<td>' . esc_html($driver->position) . '</td>';
            echo '<td>' . esc_html($driver->Driver->givenName . ' ' . $driver->Driver->familyName) . '</td>';
            echo '<td>' . esc_html($driver->Constructors[0]->name) . '</td>';
            echo '<td>' . esc_html($driver->points) . '</td>';
            echo '<td>' . esc_html($driver->wins) . '</td>';
            echo '</tr>';
        }

        echo '</table>';
    }
}

//Style the drivers standings widget
// add_action('wp_enqueue_scripts', 'enqueue_drivers_standings_plugin_styles');



// Add teams standings to the coureurs page
add_action('wp_body_open', 'teams_standings_plugin');

function teams_standings_plugin() {

    if (is_page('coureurs')) {
        $response = wp_remote_get('https://api.jolpi.ca/ergast/f1/current/constructorstandings/');
        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body);

        // Get teams
        $teams = $data->MRData->StandingsTable->StandingsLists[0]->ConstructorStandings;

        echo '<h2>Teams Standings</h2>';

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
            echo '<td>' . esc_html($team->position) . '</td>';
            echo '<td>' . esc_html($team->Constructor->name) . '</td>';
            echo '<td>' . esc_html($team->points) . '</td>';
            echo '<td>' . esc_html($team->wins) . '</td>';
            echo '</tr>';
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

        rows.forEach(function(row, index) {

            if (index === 0) return;

            let text = row.textContent.toLowerCase();

            row.style.display = text.includes(search) ? '' : 'none';

        });

    });


    // Search teams
    document.getElementById('teamSearch')?.addEventListener('keyup', function() {

        let search = this.value.toLowerCase();
        let rows = document.querySelectorAll('#teamTable tr');

        rows.forEach(function(row, index) {

            if (index === 0) return;

            let text = row.textContent.toLowerCase();

            row.style.display = text.includes(search) ? '' : 'none';

        });

    });

    </script>

    <?php
}