<p style="display: none;">
      //Hey developer working on this, due to framework limitations, we cannot use the fullcalendar npm package
      directly.
      // Instead, we are using the global CDN version of FullCalendar.
      // I have included all scripts and styles in this one file, couldn't modularise them , see if you can.

  </p>
  <script src='https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.17/index.global.min.js'></script>
  <script src='https://cdn.jsdelivr.net/npm/@fullcalendar/web-component@6.1.17/index.global.min.js'></script>
  <script src='https://cdn.jsdelivr.net/npm/@fullcalendar/daygrid@6.1.17/index.global.min.js'></script>
  <script src="https://cdn.jsdelivr.net/npm/@fullcalendar/interaction@6.1.17/index.global.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@fullcalendar/timegrid@6.1.17/index.global.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@fullcalendar/list@6.1.17/index.global.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@fullcalendar/multimonth@6.1.17/index.global.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.17/index.global.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@fullcalendar/scrollgrid@6.1.17/index.global.min.js"></script>

  <!-- Font Awesome CDN (icons) -->

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
.custom-modal {
    display: none;
    position: fixed;
    z-index: 9999;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(17, 16, 16, 0.5);
    justify-content: center;
    overflow-y: auto;
    align-items: flex-start;
    /* important for tall modals */
    padding-top: 40px;
}

.modal-content {
    background: white;
    padding: 20px;
    border-radius: 10px;
    width: fit-content;
    /* increased */
    max-width: 95%;
    max-height: 90vh;
    overflow-y: auto;
    display: flex;
    gap: 20px;
    flex-direction: row;
    box-shadow: 5px 2px 5px black;
    position: relative;
    scrollbar-width: thin;
    scrollbar-color: #888 #f1f1f1;
}



/* Allow scrolling if options exceed a certain number (browser-dependent) */



.close-btn {
    position: absolute;
    top: 10px;
    background-color: #f1f1f1;
    padding: 5px 10px;
    border-radius: 20%;
    right: 10px;
    cursor: pointer;
}

.modal-content h2 {
    margin-top: 0;
}

.modal-content input {
    width: 100%;
    margin-bottom: 10px;
    padding: 8px;
}

.modal-content button {
    padding: 8px 12px;
    background-color: rgb(45, 45, 71);
    border-radius: 8px;
    color: white;
    margin-top: 10px;
    border: none;
    cursor: pointer;
}

.modal-content button:hover {
    background-color: #45a049;
}

/* toast css */
.toast {
    visibility: hidden;
    min-width: 250px;
    background-color: #333;
    color: #fff;
    text-align: center;
    border-radius: 6px;
    padding: 16px;
    position: fixed;
    z-index: 9999;
    left: 50%;
    font-size: 16px;
    bottom: 30px;
    transform: translateX(-50%);
    font-size: 14px;
    opacity: 0;
    transition: opacity 0.4s ease-in-out;
}

.toast.show {
    visibility: visible;
    opacity: 1;
}

.toast.success {
    background-color: #28a745;
}

.toast.error {
    background-color: #dc3545;
}

.custom-dropdown select {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 16px;
    background-color: #fff;
    transition: border-color 0.2s;
}

.custom-dropdown select:focus {
    border-color: #4d90fe;
    outline: none;
}
  </style>

  <script>
document.addEventListener('DOMContentLoaded', function() {
    const calendarEl = document.getElementById('calendar');

    let selectedStartDatetime = '';
    let selectedEndDatetime = '';
    let selectedIsAllDay = false;
    let selectedDeptName = '';
    let selectedInstructorId = '';
    let currentEventIdToDelete = null;
    const BASE_URL_FROM_PHP = "<?php echo $base_url; ?>";
    // const ALL_USERS_DATA_JS = <?php echo json_encode($all_users_data); ?>;
    const ALL_EVENTS_DATA_JS = <?php echo json_encode($all_events_data); ?>;
    const ALL_DEPTS = <?php echo json_encode($all_departments); ?>;
    const ALL_INSTRUCTORS = <?php echo json_encode($all_instructors); ?>;

    // console.log('Base URL:', BASE_URL_FROM_PHP);
    // console.log('All depts:', ALL_DEPTS);
    // console.log('All Events:', ALL_EVENTS_DATA_JS);
    // console.log('All Instructors:', ALL_INSTRUCTORS);
    calendarEl.options = {
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek,multiMonthYear',
        },

        initialView: 'dayGridMonth',
        selectable: true,
        editable: true,
        eventDrop: function(info) {
            const now = new Date();
            const originalStart = info.oldEvent ? info.oldEvent.start : info.event.start;
            if (originalStart < now) {
                showToast("Cannot modify events that have already started.", "error");
                info.revert();
                return;
            }

            // Check 2: Prevent moving any event to a past date/time (new start < now)
            if (info.event.start < now) {
                showToast("Cannot move an event to the past.", "error");
                info.revert();
                return;
            }
            console.log('Event dropped:', info.event);
            console.log("id of the event being dragged:", info.event.id);
            console.log('New start:', info.event.start);
            console.log('New end:', info.event.end);

            function formatDateTime(date) {
                const pad = n => n < 10 ? '0' + n : n;
                return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())} ` +
                    `${pad(date.getHours())}:${pad(date.getMinutes())}:${pad(date.getSeconds())}`;
            }

            const updatedData = {
                id: info.event.id,
                start_datetime: formatDateTime(info.event.start),
                end_datetime: info.event.end ? formatDateTime(info.event.end) : formatDateTime(info
                    .event
                    .start), // fallback if end is null
                all_day: info.event.allDay ? 1 : 0
            };
            const apiUrlForUpdate = `${BASE_URL_FROM_PHP}admin/scheduler/update_event`;

            console.log('Sending update:', updatedData);
            fetch(apiUrlForUpdate, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(updatedData)
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Failed to update event');
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Server response:', data);
                    calendarEl.getApi().refetchEvents(); // Re-fetch events to update calendar
                    // Optionally show success message or re-fetch calendar events
                })
                .catch(error => {
                    console.error('Error updating event:', error);
                    // Optionally revert the event move
                    info.revert(); // Reverts the event drop
                });

        },
        events: BASE_URL_FROM_PHP + "admin/scheduler_get_events", // Use the events data from PHP
        // dateclick not needed as select handles date selection
        // dateClick: function (info) {
        //   // Set date and show modal
        //   document.getElementById('eventDate').value = info.dateStr;

        //   const startInput = document.getElementById('eventStart');
        //   const endInput = document.getElementById('eventEnd');

        //   startInput.type = 'date';
        //   endInput.type = 'date';

        //   startInput.value = info.dateStr;
        //   endInput.value = info.dateStr;

        //   document.getElementById('eventModal').style.display = 'flex';
        // },
        select: function(info) {
            const now = new Date();
            if (info.start <= now) {
                showToast("Cannot create events in the past.", "error");
                return;
            }
            // const isAllDay = info.allDay;
            selectedIsAllDay = info.allDay;
            const startTimes = toDatetimeLocal(info.startStr, selectedIsAllDay);
            const endTimes = toDatetimeLocal(info.endStr, selectedIsAllDay);
            selectedStartDatetime = startTimes.raw; // Store the raw start datetime
            selectedEndDatetime = endTimes.raw;
            // console.log('Selected End:', selectedEndDatetime);
            // console.log('Is All Day:', selectedIsAllDay);
            // console.log('Selected Start:', selectedStartDatetime);
            document.getElementById('displayStart').value = startTimes.display;
            document.getElementById('displayEnd').value = endTimes.display;

            document.getElementById('eventStart').value = startTimes.raw;
            document.getElementById('eventEnd').value = endTimes.raw;

            document.getElementById('eventModal').style.display = 'flex';
        },
        eventClick: function(info) {
            // console.log('Event clicked:', info.event);
            const event = info.event;
            const props = event.extendedProps;
            currentEventIdToDelete = event.id;
            // Populate modal
            document.getElementById('viewTitle').textContent = event.title || '-';
            document.getElementById('viewDescription').textContent = props.description || '-';
            document.getElementById('viewDept').textContent = props.department_name || '-';
            document.getElementById('viewInstructor').textContent = props.instructor_name || '-';
            document.getElementById('viewStart').textContent = toDatetimeLocal(event.startStr, event
                .allDay).display || '-';
            document.getElementById('viewEnd').textContent = toDatetimeLocal(event.endStr, event.allDay)
                .display || '-';

            // Show modal
            document.getElementById('viewEventModal').style.display = 'flex';

        },

    };


    // Close modal
    document.getElementById('closeModal').onclick = function() {
        document.getElementById('eventModal').style.display = 'none';
    };




    window.onclick = function(event) {
        if (event.target === document.getElementById('eventModal')) {
            document.getElementById('eventModal').style.display = 'none';
        }

        if (event.target === document.getElementById('viewEventModal')) {
            document.getElementById('viewEventModal').style.display = 'none';
        }
    };

    // Handle form submission
    document.getElementById('eventForm').addEventListener('submit', function(e) {
        e.preventDefault();
        if (!validateEventForm()) {

            return;
        };
        const title = document.getElementById('eventTitle').value.trim();
        const description = document.getElementById('eventDescription').value.trim();
        // const start = document.getElementById('eventStart').value;
        // const end = document.getElementById('eventEnd').value;
        const start = selectedStartDatetime;
        const end = selectedEndDatetime;
        const allDay = selectedIsAllDay ? 1 : 0;
        const apiUrl = `${BASE_URL_FROM_PHP}admin/scheduler/create`;
        // TODO: Send to backend via AJAX
        fetch(apiUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    title: title,
                    description: description,
                    start_datetime: start,
                    end_datetime: end,
                    all_day: allDay,
                    department_name: selectedDeptName,
                    instructor_id: selectedInstructorId


                })
            })
            .then(response => response.json())
            .then(data => {
                // console.log('Server response:', data);
                if (data.success) {
                    showToast(data.message || 'Event created successfully!', 'success');
                    // window.location.reload();
                    calendarEl.getApi().refetchEvents();
                } else {
                    showToast(data.message || 'Something went wrong.', 'error');
                }
                // document.getElementById('eventForm').reset();
                // document.getElementById('displayStart').value = '';
                // document.getElementById('displayEnd').value = '';
                // document.getElementById('eventModal').style.display = 'none';
            })
            .catch(error => {
                console.error('Error saving event:', error);
                showToast('Failed to connect to server. Please try again.', 'error');
            });

        // Reset and close modal
        this.reset();
        document.getElementById('displayStart').value = '';
        document.getElementById('displayEnd').value = '';
        document.getElementById('eventModal').style.display = 'none';
    });

    document.getElementById('deptDropdown').addEventListener('change', function() {
        selectedDeptName = this.value;
        showToast("Selected Department: " + selectedDeptName);
    });
    document.getElementById('instructorDropdown').addEventListener('change', function() {
        selectedInstructorId = this.value;
    });


    document.getElementById('deleteEventBtn').addEventListener('click', function() {
        document.getElementById('confirmDeleteModal').style.display = 'flex';
    });

    document.getElementById('cancelDeleteBtn').addEventListener('click', function() {
        document.getElementById('confirmDeleteModal').style.display = 'none';
    });

    document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
        if (!currentEventIdToDelete) return;
        console.log('Deleting event with ID:', currentEventIdToDelete);
        fetch(`${BASE_URL_FROM_PHP}admin/scheduler/delete/${currentEventIdToDelete}`, {
                method: 'DELETE'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast('Event deleted successfully!', 'success');
                    calendarEl.getApi().refetchEvents();
                } else {
                    showToast(data.message || 'Failed to delete event.', 'error');
                }
            })
            .catch(error => {
                console.error('Error deleting event:', error);
                showToast('Server error. Try again later.', 'error');
            })
            .finally(() => {
                document.getElementById('viewEventModal').style.display = 'none';
                document.getElementById('confirmDeleteModal').style.display = 'none';
                currentEventIdToDelete = null;
            });
    });

});

function validateEventForm() {
    const title = document.getElementById('eventTitle').value.trim();
    const description = document.getElementById('eventDescription').value.trim();
    const start = document.getElementById('eventStart').value;
    const end = document.getElementById('eventEnd').value;
    const department = document.getElementById('deptDropdown').value;
    const instructor = document.getElementById('instructorDropdown').value;

    const specialCharRegex = /^[a-zA-Z0-9\s.,!?()-]+$/;
    if (department === "") {
        showToast("Please select a valid department.", "error");
        return false;
    }

    if (instructor === "") {
        showToast("Please select a valid instructor.", "error");
        return false;
    }
    if (!title || !description || !start || !end || !department || !instructor) {
        showToast("All fields are required.", "error");
        return false;
    }

    if (!specialCharRegex.test(title)) {
        showToast("Title cannot contain special characters.", "error");
        return false;
    }

    if (!specialCharRegex.test(description)) {
        showToast("Description cannot contain special characters.", "error");
        return false;
    }

    if (new Date(start) >= new Date(end)) {
        showToast("End time must be after start time.", "error");
        return false;
    }

    return true;
}

// extra functions required for main working of the calendar
function toDatetimeLocal(str, isAllDay) {
    const dt = new Date(str);

    if (isAllDay) {
        const yyyyMmDd = dt.toISOString().slice(0, 10);
        return {
            display: yyyyMmDd,
            raw: yyyyMmDd
        };
    } else {
        const offset = dt.getTimezoneOffset();
        dt.setMinutes(dt.getMinutes() - offset);

        // Raw value for backend (datetime-local compatible)
        const raw = dt.toISOString().slice(0, 16);

        // Display value in MM/DD/YYYY, hh:mm AM/PM format
        const options = {
            year: 'numeric',
            month: '2-digit',
            day: '2-digit',
            hour: 'numeric',
            minute: '2-digit',
            hour12: true
        };
        const display = new Date(str).toLocaleString('en-US', options);

        return {
            display,
            raw
        };
    }
}
// toast function to show messages
function showToast(message, type = 'success') {
    const toast = document.getElementById('toast');
    toast.className = `toast show ${type}`;
    toast.textContent = message;

    // Hide after 3 seconds
    setTimeout(() => {
        toast.className = toast.className.replace('show', '');

    }, 3000);
}
  </script>

  <!--  Create Event Modal -->
  <div id="eventModal" class="custom-modal">
      <div class="modal-content">
          <span class="close-btn" id="closeModal"><i class="fas fa-times"></i></span>

          <form id="eventForm">
              <h2>Add Event</h2>
              <div class="left-pane" style="flex: 2;">
                  <!-- Shown to user -->
                  <input type="text" id="displayStart" disabled />
                  <input type="text" id="displayEnd" disabled />

                  <!-- Hidden values -->
                  <input type="hidden" id="eventStart" name="eventStart" />
                  <input type="hidden" id="eventEnd" name="eventEnd" />
                  <label for="deptDropdown"><b>Select Department</b></label>
                  <div class="custom-dropdown">
                      <select id="deptDropdown" name="department_id">
                          <option value="">-- Select Department --</option>
                          <?php foreach ($all_departments as $dept): ?>
                          <option value="<?= $dept['deptName'] ?>"><?= $dept['deptName'] ?></option>
                          <?php endforeach; ?>
                      </select>
                  </div>
                  <label for="instructorDropdown"><b>Select Instructor</b></label>
                  <div class="custom-dropdown">
                      <select id="instructorDropdown" name="department_id">
                          <option value="">-- Select Instructor --</option>
                          <?php foreach ($all_instructors as $instructor): ?>
                          <option value="<?= $instructor['id'] ?>"><?= $instructor['first_name'] ?></option>
                          <?php endforeach; ?>
                      </select>
                  </div>

                  <div>
                      <label><b>Event Title (Required)</b></label>
                      <input type="text" id="eventTitle">
                  </div>
                  <div>
                      <label><b>Event Description (Required)</b></label>
                      <textarea style="width: 100%; min-height: 100px;" type="text" id="eventDescription"></textarea>
                  </div>
                  <button type="submit" style="margin-bottom: 20px;"><i class="fas fa-check"></i> Save</button>
          </form>
      </div>
  </div>
  </div>

  <!-- View Event Modal -->
  <div id="viewEventModal" class="custom-modal">
      <div class="modal-content">
          <div>
              <h2>Event Details</h2>
              <p><strong>Title:</strong> <span id="viewTitle"></span></p>
              <p><strong>Description:</strong> <span id="viewDescription"></span></p>
              <p><strong>Department:</strong> <span id="viewDept"></span></p>
              <p><strong>Instructor:</strong> <span id="viewInstructor"></span></p>
              <p><strong>Start:</strong> <span id="viewStart"></span></p>
              <p><strong>End:</strong> <span id="viewEnd"></span></p>
              <button id="deleteEventBtn" style="background-color: #dc3545;">
                  <i class="fas fa-trash"></i> Delete
              </button>
          </div>
      </div>
  </div>
  <!-- Confirm Deletion Modal -->
  <div id="confirmDeleteModal" class="custom-modal">
      <div class="modal-content" style="flex-direction: column;">
          <h3>Confirm Deletion</h3>
          <p>Are you sure you want to delete this event?</p>
          <div style="display: flex; gap: 10px;">
              <button id="confirmDeleteBtn" style="background-color: #dc3545;"><i class="fas fa-trash"></i> Yes,
                  Delete</button>
              <button id="cancelDeleteBtn"><i class="fas fa-times"></i> Cancel</button>
          </div>
      </div>
  </div>

  <div id="toast" class="toast"></div>
  <!--calendar-->
  <full-calendar shadow id="calendar" />