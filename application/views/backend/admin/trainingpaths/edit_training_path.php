<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f8f9fa;
    color: #333;
    margin: 20px;
}

h2 {
    margin-bottom: 10px;
}

.container {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
}

.panel {
    flex: 1;
    min-width: 300px;
    background-color: #fff;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    padding: 15px;
    max-height: 450px;
    overflow-y: auto;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}

.panel h3 {
    margin-top: 0;
    margin-bottom: 15px;
    font-size: 1.1rem;
    color: #007bff;
    border-bottom: 1px solid #e9ecef;
    padding-bottom: 8px;
}

.course-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: #fdfdfe;
    border: 1px solid #ced4da;
    border-radius: 6px;
    padding: 12px 15px;
    margin-bottom: 10px;
    transition: background 0.2s, box-shadow 0.2s;
    cursor: grab;
}

.course-item:hover {
    background-color: #f1f3f5;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
}

.course-item span {
    flex: 1;
    font-size: 1rem;
    color: #212529;
}

.course-item .btn {
    background-color: #007bff;
    color: #fff;
    border: none;
    padding: 6px 12px;
    font-size: 0.85rem;
    border-radius: 4px;
    cursor: pointer;
    transition: background 0.2s ease;
}

.course-item .btn:hover {
    background-color: #0056b3;
}

.course-item .btn.remove {
    background-color: #dc3545;
}

.course-item .btn.remove:hover {
    background-color: #b52a38;
}

button {
    background-color: #28a745;
    color: #fff;
    padding: 10px 18px;
    font-size: 1rem;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    margin-top: 20px;
    transition: background 0.2s;
}

button:hover {
    background-color: #218838;
}


.toast {
    position: fixed;
    bottom: 30px;
    right: 30px;
    background-color: #333;
    color: white;
    padding: 14px 20px;
    border-radius: 8px;
    opacity: 0;
    transition: opacity 0.4s ease, bottom 0.4s ease;
    z-index: 1000;
}

.toast.show {
    opacity: 1;
    bottom: 50px;
}

.toast.success {
    background-color: #28a745;
}

.toast.error {
    background-color: #dc3545;
}

.toast.hidden {
    display: none;
}
</style>


<h2>Edit Training Path : </h2>

<!-- PHP injected JS -->
<script>
const TRAINING_PATH = <?php echo json_encode($training_path); ?>;
const ALL_COURSES = <?php echo json_encode($all_courses); ?>;
const BASE_URL = "<?php echo $base_url; ?>";
</script>

<div>
    <h2 id="pathTitle"></h2>
    <p id="pathDescription"></p>
</div>


<br>

<!-- Course Selection Interface -->
<div class="container">
    <!-- All Courses -->
    <div class="panel" id="availableCourses">
        <h3>Available Courses</h3>
    </div>

    <!-- Selected Courses -->
    <div class="panel" id="selectedCourses">
        <h3>Selected Courses</h3>
    </div>
</div>

<br>
<button onclick="submitTrainingPath()">Save Training Path</button>
<div id="toast" class="toast hidden"></div>
<script>
let selectedCourseIds = [];

function renderCourse(course, containerId, showAdd = true) {
    const div = document.createElement("div");
    div.className = "course-item";
    div.dataset.id = course.id;
    div.innerHTML = `
        <span>${course.title}</span>
        <button class="btn ${showAdd ? '' : 'remove'}">${showAdd ? 'Add' : 'Remove'}</button>
    `;

    div.querySelector("button").onclick = () => {
        if (showAdd) {
            if (!selectedCourseIds.includes(course.id)) {
                selectedCourseIds.push(course.id);
                renderCourse(course, "selectedCourses", false);
            }
        } else {
            selectedCourseIds = selectedCourseIds.filter(id => id != course.id);
            div.remove();
        }
    };

    document.getElementById(containerId).appendChild(div);
}

function populateCourses() {
    document.getElementById("pathTitle").textContent = `Title: ${TRAINING_PATH.title}` || "";
    document.getElementById("pathDescription").textContent = `Description : ${TRAINING_PATH.description}` || "";

    ALL_COURSES.forEach(course => {
        if (!TRAINING_PATH.courses.some(c => c.id == course.id)) {
            renderCourse(course, "availableCourses", true);
        }
    });

    TRAINING_PATH.courses.forEach(course => {
        selectedCourseIds.push(course.id);
        renderCourse(course, "selectedCourses", false);
    });
}

function submitTrainingPath() {
    // Update selectedCourseIds based on current DOM order
    const ordered = Array.from(document.querySelectorAll("#selectedCourses .course-item"))
        .map(el => el.dataset.id);

    const updatedData = {
        id: TRAINING_PATH.id,
        title: TRAINING_PATH.title,
        description: TRAINING_PATH.description,
        course_ids: ordered
    };

    console.log("Updated Training Path Data to send to backend:", updatedData);

    fetch(`${BASE_URL}/admin/updatetrainingPath`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(updatedData)
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                showToast('✅ Training path updated successfully!', 'success');

                setTimeout(() => {
                    window.location.href = `${BASE_URL}/admin/trainingPaths`; // or your desired path
                }, 2000);
            } else {
                showToast('❌ Failed to update training path.', 'error');
                console.error("Server error:", data);
            }
        })
        .catch(error => {
            showToast('🚫 Network error. Please try again.', 'error');
            console.error("Fetch error:", error);
        });

}


// Enable drag-and-drop sorting
new Sortable(document.getElementById('selectedCourses'), {
    animation: 150,
    onEnd: () => {
        console.log('Courses rearranged');
    }
});

populateCourses();

function showToast(message, type = 'success') {
    const toast = document.getElementById('toast');
    toast.textContent = message;
    toast.className = `toast show ${type}`;

    setTimeout(() => {
        toast.classList.remove('show');
    }, 3000); 
}
</script>