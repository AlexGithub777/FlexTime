<?php
function fitness_booking_page()
{
    ob_start(); ?>

    <div id="fitness-booking">
        <!-- Tabs for Fitness Classes and Personal Training -->
        <ul class="tabs">
            <li><a href="#fitness-classes-tab" class="active" id="fitness-classes-tab-link">Fitness Classes</a></li>
            <li><a href="#personal-training-tab" id="personal-training-tab-link">Personal Training</a></li>
        </ul>

        <!-- Fitness Classes Tab Content -->
        <!-- Fitness Classes Tab Content -->
        <div id="fitness-classes-tab" class="tab-content">
            <div class="fitness-classes-wrapper">
                <!-- Left: Date Picker -->
                <div class="class-date-container">
                    <h3 style="margin-bottom: 10px;">Select Date</h3>
                    <input type="date" id="class-date" />
                </div>

                <!-- Right: Available Classes Section -->
                <div id="available-classes-container">
                    <h3 id="classes-heading">Classes on <span id="selected-date">Select a Date</span></h3>
                    <div id="available-classes">
                        <!-- Available classes will be dynamically inserted here -->
                    </div>
                </div>
            </div>

            <!-- Booking Summary -->
            <div style="display: none;" id="booking-summary"></div>
        </div>



        <!-- Personal Training Tab Content -->
        <div id="personal-training-tab" class="tab-content" style="display: none;">
            <div class="date-time-wrapper">
                <!-- Left: Date Picker with Heading Above -->
                <div class="date-container">
                    <h3 style="margin-bottom: 10px;">Select Date</h3>
                    <input type="date" id="pt-calendar">
                </div>

                <!-- Right: Select Time Section with Header and Time Buttons -->
                <div id="available-times">
                    <h3>Select Time</h3>
                    <div id="time-buttons">
                        <button class="time-button" onclick="selectPTTime('07:00')">07:00</button>
                        <button class="time-button selected" onclick="selectPTTime('08:00')">08:00</button>
                        <button class="time-button" onclick="selectPTTime('09:00')">09:00</button>
                        <button class="time-button" onclick="selectPTTime('10:00')">10:00</button>
                        <button class="time-button" onclick="selectPTTime('11:00')">11:00</button>
                        <button class="time-button" onclick="selectPTTime('12:00')">12:00</button>
                        <button class="time-button" onclick="selectPTTime('13:00')">13:00</button>
                        <button class="time-button" onclick="selectPTTime('14:00')">14:00</button>
                        <button class="time-button" onclick="selectPTTime('15:00')">15:00</button>
                        <button class="time-button" onclick="selectPTTime('16:00')">16:00</button>
                        <button class="time-button" onclick="selectPTTime('17:00')">17:00</button>
                        <button class="time-button" onclick="selectPTTime('18:00')">18:00</button>
                        <button class="time-button" onclick="selectPTTime('19:00')">19:00</button>
                        <button class="time-button" onclick="selectPTTime('20:00')">20:00</button>
                    </div>
                </div>
            </div>

            <div id="personal-trainers" style="display: none;">
                <h2 id="Available_Trainers_Header">Available Personal Trainers</h2>
                <div id="trainer-list">
                    <!-- Trainer cards will be inserted here -->
                </div>
            </div>
            <div id="booking-summary-pt"></div>
        </div>

    <?php return ob_get_clean();
}
    ?>