document.addEventListener("DOMContentLoaded", function () {
    const availableClassesContainer = document.getElementById("available-classes");

    // Fetch classes for tomorrow automatically
    const today = new Date();
    const tomorrow = new Date(today);
    tomorrow.setDate(today.getDate() + 1);
    const tomorrowISO = tomorrow.toISOString().split('T')[0];

    // Set tomorrow's date in the date picker
    const datePickerFC = document.getElementById('class-date');
    datePickerFC.value = tomorrowISO;

    // Fetch classes for tomorrow on initial load
    function initializeFetchClasses() {
        // Ensure the date picker is set to tomorrow
        datePickerFC.value = tomorrowISO;
        
        // Manually trigger fetchClasses with tomorrow's date
        fetchClasses();
    }

    initializeFetchClasses();

    // Set the min attribute for fitness classes date picker
    const classDatePicker = document.getElementById('class-date');
    if (classDatePicker) {
        const minDate = new Date();
        minDate.setDate(minDate.getDate() + 1);
        const minDateISO = minDate.toISOString().split('T')[0];
        classDatePicker.setAttribute('min', minDateISO);
    }

    // Set the min attribute for personal training date picker
    const ptDatePicker = document.getElementById('pt-calendar');
    if (ptDatePicker) {
        const minDate = new Date();
        minDate.setDate(minDate.getDate() + 1);
        const minDateISO = minDate.toISOString().split('T')[0];
        ptDatePicker.setAttribute('min', minDateISO);
    }
 
     // Additional validation on change/input
     [classDatePicker, ptDatePicker].forEach(datePicker => {
         if (datePicker) {
             datePicker.addEventListener('change', function() {
                 // Ensure selected date is not before today
                 const selectedDate = new Date(this.value);
                 const todayDate = new Date();
                 
                 // Reset to today if an invalid (past) date is somehow selected
                 if (selectedDate < todayDate) {
                     this.value = today;
                 }
             });
         }
     });

    // Update class heading with selected date
    const classesHeading = document.getElementById("classes-heading");

    if (classesHeading) {
        classesHeading.textContent = `Classes on ${formatDate(tomorrowISO)}`;
    }

    // Listen for changes in the date picker
    datePickerFC.addEventListener("input", fetchClasses);

    // Listen for changes in the date picker
    datePickerFC.addEventListener("input", function () {
        const selectedDate = datePickerFC.value;

        if (!selectedDate) {
            // Hide available classes when date is cleared
            availableClassesContainer.style.display = "none";
        } else {
            availableClassesContainer.style.display = "block";
        }
    });

    // Function to format date (YYYY-MM-DD → "Month Day, Year")
    function formatDate(dateString) {
        const options = { year: "numeric", month: "long", day: "numeric" };
        return new Date(dateString).toLocaleDateString(undefined, options);
    }

    
});


document.addEventListener('DOMContentLoaded', function() {
    
    fetchTrainers();

    // remove the selected class from all buttons
    document.querySelectorAll('.time-button').forEach(button => {
        button.classList.remove('selected');
    });


    // Select tomorrow's date by default
    const today = new Date();
    today.setDate(today.getDate() + 1);
    const tomorrow = today.toISOString().split('T')[0];
    document.getElementById("pt-calendar").value = tomorrow;

    const datePicker = document.getElementById("pt-calendar");
    const bookingSummary = document.getElementById("booking-summary-pt");
    
    // Listen for changes in the date picker
    datePicker.addEventListener("input", function () {
        const selectedDate = datePicker.value;

        if (!selectedDate) {
            // Hide booking summary when date is cleared
            bookingSummary.style.display = "none";
        } 
    });

    
 // Show initial tab content on page load

    const initialActiveTab = document.querySelector('.tabs a.active');
    if (initialActiveTab) {
        const targetTab = document.querySelector(initialActiveTab.getAttribute('href'));
        const bookingPTSummary = document.getElementById("booking-summary-pt");
        const bookingSummary = document.getElementById("booking-summary");

        // Hide all tab contents first
        document.querySelectorAll('.tab-content').forEach(tab => tab.style.display = 'none');

        // Show the initial active tab
        targetTab.style.display = 'block';

        if (targetTab.id === "fitness-classes-tab") {
            bookingPTSummary.style.display = "none";
            bookingSummary.style.display = "none";
        } else if (targetTab.id === "personal-training-tab") {
            bookingSummary.style.display = "none";
        }
    }


// Tab switching event listeners
document.querySelectorAll('.tabs a').forEach(function(tabLink) {
    tabLink.addEventListener('click', function (e) {
        e.preventDefault();

        document.querySelectorAll('.tab-content').forEach(tab => tab.style.display = 'none');
        document.querySelectorAll('.tabs a').forEach(link => link.classList.remove('active'));

        const targetTab = document.querySelector(tabLink.getAttribute('href'));
        const bookingPTSummary = document.getElementById("booking-summary-pt"); 
        const bookingSummary = document.getElementById("booking-summary");

        targetTab.style.display = 'block';
        tabLink.classList.add('active');


        // IF the

        if (targetTab.id === "fitness-classes-tab") {
            bookingSummary.style.display = "none";
        } else if (targetTab.id === "personal-training-tab") {
            bookingSummary.style.display = "none"; // Hide Fitness summary
        }
    });
});

    
});

function fetchClasses() {
    const selectedDate = document.getElementById("class-date").value;
    const dateParam = selectedDate ? `&class_date=${selectedDate}` : ''; 
    
    // Correctly format the date for display
    const displayDate = selectedDate 
        ? new Date(selectedDate + 'T00:00:00').toLocaleDateString('en-US', { 
            month: 'long', 
            day: 'numeric', 
            year: 'numeric' 
        }) 
        : '';
    
    const classesHeading = document.getElementById("classes-heading");
    if (classesHeading) {
        classesHeading.textContent = `Classes on ${displayDate}`;
    }

    fetch(fitnessBooking.ajaxUrl + "?action=get_fitness_classes" + dateParam)
    .then(response => response.json())
    .then(data => {
        if (data.success && data.data.length > 0) {
            let output = "";
            console.log(data.data);
            data.data.forEach(classItem => {
                // Calculate the taken spots by subtracting available spots from total spots
                var takenSpots = classItem.total_spots - classItem.available_spots;
                output += `
                <div class="class-card">
                    <div class="class-details">
                        <h3 class="class-title">${classItem.name}</h3>
                        <p class="class-instructor">with ${classItem.instructor}</p>
                        
                        <div class="class-info">
                            <span class="duration"><i class="fa-solid fa-clock"></i> ${classItem.duration}</span>
                            <span class="difficulty"><i class="fas fa-dumbbell"></i> ${classItem.difficulty}</span>
                            <span class="spots"><i class="fas fa-user"></i> ${takenSpots}/${classItem.total_spots}</span>
                        </div>
                        
                        <div class="available-times">
                            <p class="available-label">Available Times:</p>
                            <div class="time-buttons">
                                ${classItem.times.map(time => `
                                    <button class="time-button" 
                                        data-class-id="${classItem.id}"
                                        data-duration="${classItem.duration}"
                                        data-difficulty="${classItem.difficulty}" 
                                        data-class-name="${classItem.name}" 
                                        data-instructor="${classItem.instructor}" 
                                        data-time="${time}">
                                        ${time}
                                    </button>
                                `).join('')}
                            </div>
                        </div>
                    </div>
                    <div class="instructor-image">
                        <img src="${classItem.instructor_image || 'https://cdn-icons-png.freepik.com/512/8742/8742495.png'}" alt="${classItem.instructor}">
                    </div>
                </div>`;
            });
            
            document.getElementById("available-classes").innerHTML = output;

            // Attach event listeners after rendering
            document.querySelectorAll('.time-button').forEach(button => {
                button.addEventListener('click', selectClass);
            });
        } else {
            document.getElementById("available-classes").innerHTML = '<div class="no-classes">No classes available for this date.</div>';
        }
    })
    .catch(error => {
        console.error('Error fetching classes:', error);
        document.getElementById("available-classes").innerHTML = '<div class="no-classes">Error loading classes. Please try again.</div>';
    });
}



function selectClass(e) {
    // Clear previous selection
    document.querySelectorAll('.time-button').forEach(btn => {
        btn.classList.remove('selected');
    });
    
    // Mark this button as selected
    e.target.classList.add('selected');
    
    
    // Get data from selected button
    const classId = e.target.dataset.classId;
    const className = e.target.dataset.className;
    const instructor = e.target.dataset.instructor;
    const duration = e.target.dataset.duration;
    const difficulty = e.target.dataset.difficulty;
    const time = e.target.dataset.time;
    const date = document.getElementById("class-date").value;
    const formattedDate = new Date(date).toLocaleDateString('en-US', { 
        month: 'long', 
        day: 'numeric', 
        year: 'numeric' 
    });
    
    // Update booking summary
    const summary = `
        <div class="booking-summary-content">
            <h3>Booking Summary</h3>
            <div class="summary-item">
                <span class="label">Type:</span>
                <span class="value">Fitness Class</span>
            </div>
            <div class="summary-item">
                <span class="label">Name:</span>
                <span class="value">${className}</span>
            </div>
            <div class="summary-item">
                <span class="label">Instructor:</span>
                <span class="value">${instructor}</span>
            </div>
            <div class="summary-item">
                <span class="label">Duration:</span>
                <span class="value">${duration}</span>
            </div>
            <div class="summary-item">
                <span class="label">Difficulty:</span>
                <span class="value">${difficulty}</span>
            </div>
            <div class="summary-item">
                <span class="label">Date:</span>
                <span class="value">${formattedDate}</span>
            </div>
            <div class="summary-item">
                <span class="label">Time:</span>
                <span class="value">${time}</span>
            </div>
            <button id="confirm-booking" class="confirm-button">Confirm Booking</button>
        </div>
    `;
    
    document.getElementById("booking-summary").innerHTML = summary;

    // Display the booking summary
    document.getElementById("booking-summary").style.display = 'block';
    
    // Add event listener to the confirm button AFTER it's been added to the DOM
    document.getElementById("confirm-booking").addEventListener('click', function() {
        confirmBooking(classId, time);
    });
}

function confirmBooking(classId, selectedTime) {
    fetch(fitnessBooking.ajaxUrl + "?action=confirm_booking", {
        method: 'POST',
        body: new URLSearchParams({
            'class_id': classId,
            'time': selectedTime
        }),
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Booking Confirmed!');
            document.getElementById("booking-summary").innerHTML = '';
        } else {
            alert('Error: ' + data.message);
        }
    });
}

let selectedTrainer = null;  // Track selected trainer
let selectedPTTime = null;   // Track selected PT time
let trainers = [];           // Store all trainers

function fetchTrainers() {
    fetch(fitnessBooking.ajaxUrl + "?action=get_available_trainers")
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const trainerList = document.getElementById('trainer-list');
                let output = '';
                
                // Generate trainer cards
                data.data.forEach(trainer => {
                    output += `
                    <div class="trainer-card">
                        <div class="trainer-details">
                            <h3 class="trainer-name">${trainer.name}</h3>
                            <p class="trainer-specialty">${trainer.specialty}</p>
                            <p class="trainer-experience">${trainer.experience} years of experience</p>
                            <button class="select-trainer" data-trainer-specialty="${trainer.specialty}" data-trainer-name="${trainer.name}" data-trainer-id="${trainer.id}">Select Trainer</button>
                        </div>
                        <div class="trainer-image">
                            <img src="${trainer.image || 'https://cdn-icons-png.freepik.com/512/8742/8742495.png'}" alt="${trainer.name}">
                        </div>
                    </div>`;
                });

                trainerList.innerHTML = output;

                // Add event listeners for selecting a trainer
                document.querySelectorAll('.select-trainer').forEach(button => {
                    button.addEventListener('click', function() {
                        toggleTrainerSelection(button);
                    });
                });
            } else {
                alert('Failed to load trainers');
            }
        });
}

// Toggle trainer selection (select or deselect)
function toggleTrainerSelection(button) {
    const trainerId = button.getAttribute('data-trainer-id');
    const trainerName = button.getAttribute('data-trainer-name');
    const trainerSpecialty = button.getAttribute('data-trainer-specialty');
    
    if (selectedTrainer && selectedTrainer.id === trainerId) {
        // Deselect the trainer if the same trainer is clicked again
        deselectTrainer(button);
    } else {
        // Deselect the previous trainer if a new trainer is selected
        if (selectedTrainer) {
            deselectTrainer(document.querySelector(`[data-trainer-id="${selectedTrainer.id}"]`));
        }
        // Select the new trainer
        selectTrainer(button, trainerId, trainerName, trainerSpecialty);
    }
}

// Select the trainer
function selectTrainer(button, trainerId, trainerName, trainerSpecialty) {
    button.textContent = 'Unselect Trainer';  // Change button text
    button.classList.add('selected');  // Add visual indicator 
    selectedTrainer = { id: trainerId, name: trainerName, specialty: trainerSpecialty};  // Store the selected trainer
    updatePTBookingSummary();
}

// Deselect the trainer
function deselectTrainer(button) {
    button.textContent = 'Select Trainer';  // Revert button text
    button.classList.remove('selected');  // Remove visual indicator 
    selectedTrainer = null;  // Clear selected trainer
    updatePTBookingSummary();
}

function selectPTTime(time) {
    const buttons = document.querySelectorAll('.time-button');
    buttons.forEach(button => {
        button.classList.remove('selected'); // Remove 'selected' class from all buttons
    });

    // Find the clicked button and add the 'selected' class
    const selectedButton = document.querySelector(`.time-button[onclick="selectPTTime('${time}')"]`);
    selectedButton.classList.add('selected');

    // Update the selected time
    selectedPTTime = time;  // Update the selected PT time with the clicked time

    // Update booking summary with selected date and time
    const selectedDate = document.getElementById("pt-calendar").value;

    // Check if both date and time are selected
    if (selectedDate && selectedPTTime) {
        const formattedDate = new Date(selectedDate).toLocaleDateString(); // Format the date to a readable format
        updatePTBookingSummary();
    }


    checkDateAndTime(); // Check if both date and time are selected
}

function updatePTBookingSummary() {
    console.log("Selected Trainer:", selectedTrainer);
    console.log("Selected PT Time:", selectedPTTime);

    // Get the selected date from the calendar
    const selectedDate = document.getElementById("pt-calendar").value;
    const bookingSummary = document.getElementById("booking-summary-pt");

    // Check if both trainer and time are selected
    if (!selectedTrainer || !selectedPTTime || !selectedDate) {
        console.log("Either trainer, time or date is not selected. Clearing summary...");
        document.getElementById("booking-summary-pt").innerHTML = '';
        return;
    }

    console.log("Both trainer and time are selected. Updating summary...");

    // Format the selected date
    const formattedDate = new Date(selectedDate).toLocaleDateString();

    // Show the booking summary
    bookingSummary.innerHTML = `
        <div class="booking-summary-content">
            <h3>Booking Summary</h3>
            <div class="summary-item">
                <span class="label">Type:</span>
                <span class="value">Personal Training</span>
            </div>
            <div class="summary-item">
                <span class="label">Trainer:</span>
                <span id="trainer-name-summary" class="value">${selectedTrainer.name}</span>
            </div>
            <div class="summary-item">
                <span class="label">Specialty:</span>
                <span id="trainer-name-summary" class="value">${selectedTrainer.specialty}</span>
            </div>
            <div class="summary-item">
                <span class="label">Date:</span>
                <span id="pt-date-summary" class="value">${formattedDate}</span>
            </div>
            <div class="summary-item">
                <span class="label">Time:</span>
                <span id="pt-time-summary" class="value">${selectedPTTime}</span>
            </div>
            <button id="confirm-pt-booking" class="confirm-button" onclick="confirmPTBooking()">Confirm Booking</button>
        </div>
    `;

    // Update the PT booking summary content
    document.getElementById("trainer-name-summary").textContent = selectedTrainer.name;
    document.getElementById("pt-date-summary").textContent = formattedDate;
    document.getElementById("pt-time-summary").textContent = selectedPTTime;

    // Show the booking summary
    bookingSummary.style.display = 'block';


}


function confirmPTBooking() {
    const trainerId = selectedTrainer.id;  // Trainer's ID
    const time = selectedPTTime;  // Selected time slot

    // Send AJAX request to confirm PT booking
    fetch(fitnessBooking.ajaxUrl + "?action=confirm_pt_booking", {
        method: 'POST',
        body: new URLSearchParams({
            'trainer_id': trainerId,
            'time': time
        }),
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Personal Training session booked!');
            // Optionally reset the form or update the UI
        } else {
            alert('Error: ' + (data.data.message || data.data));
        }
    })
    .catch(error => {
        alert('Error: ' + error.message);
    });
}

document.getElementById("pt-calendar").addEventListener("change", function() {
    checkDateAndTime();
    updatePTBookingSummary();
});

document.querySelectorAll('.time-button').forEach(button => {
    button.addEventListener('click', function() {
        checkDateAndTime();
    });
});

function checkDateAndTime() {
    const selectedDate = document.getElementById("pt-calendar").value;

    // if selectedDate is empty (e.g no date selected), deselect the select-trainer selected button
    if (!selectedDate) {
        if (selectedTrainer) {
            deselectTrainer(document.querySelector(`[data-trainer-id="${selectedTrainer.id}"]`));
        }
    }

    const selectedTime = document.querySelector('.time-button.selected'); // Add the 'selected' class to the button when it's clicked

    if (selectedDate && selectedTime) {
        // Both date and time are selected, show the personal trainers section
        document.getElementById("personal-trainers").style.display = 'block';
    } else {
        // Hide the personal trainers section if either is not selected
        document.getElementById("personal-trainers").style.display = 'none';
    }
}




