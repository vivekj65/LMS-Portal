<!-- Bootstrap 5 CDN (if not already included) -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f7f9fb;
}

/* --- General Container --- */
.container {
    max-width: 1200px;
    margin: auto;
    padding: 30px;
}

/* --- Headings --- */
h3,
h4,
h5 {
    color: #333;
}

/* --- Search Input --- */
#courseSearch {
    width: 100%;
    padding: 14px;
    font-size: 16px;
    border: 1px solid #ccc;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.04);
    transition: border-color 0.2s ease;
}

#courseSearch:focus {
    outline: none;
    border-color: #2ecc71;
}

/* --- Layout --- */
.row {
    display: flex;
    flex-wrap: nowrap;
    gap: 20px;
    align-items: flex-start;
}

.col-md-7 {
    flex: 0 0 60%;
    max-width: 60%;
    overflow-y: auto;
    max-height: 600px;
    padding-right: 10px;
}

.col-md-5 {
    flex: 0 0 38%;
    max-width: 38%;
    max-height: 600px;
    overflow-y: auto;
}


/* --- Buttons --- */
button,
.btn {
    font-size: 16px;
    padding: 10px 20px;
    border-radius: 6px;
    cursor: pointer;
    border: none;
    transition: background-color 0.2s ease;
}

.btn-primary {
    background-color: #3498db;
    color: white;
}

.btn-primary:hover {
    background-color: #2980b9;
}

.btn-success {
    background-color: #2ecc71;
    color: white;
}

.btn-success:hover {
    background-color: #27ae60;
}

.btn-link {
    color: #3498db;
    text-decoration: none;
    margin-bottom: 10px;
    display: inline-block;
}

.btn-link:hover {
    text-decoration: underline;
}

/* --- Course Cards --- */
.course-card {
    border: 1px solid #ddd;
    background-color: white;
    padding: 16px;
    border-radius: 10px;
    margin-bottom: 15px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
    position: relative;
    transition: box-shadow 0.2s ease;
}

.course-card:hover {
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
}

.course-card h6 {
    margin: 0 0 6px 0;
    font-size: 16px;
    color: #222;
}

.course-card small {
    color: #666;
}

.add-btn {
    position: absolute;
    right: 16px;
    bottom: 16px;
    font-size: 28px;
    color: #3498db;
    background-color: #eaf6ff;
    border-radius: 50%;
    padding: 4px 10px;
    line-height: 1;
    cursor: pointer;
    transition: background-color 0.2s ease;
}


.add-btn:hover {
    background-color: #d0eefe;
}

/* --- Selected Courses --- */
#selectedCourses {
    list-style: none;
    padding-left: 0;
    margin: 0;

}

.selected-course {
    background-color: #fff;
    border: 1px solid #ddd;
    padding: 16px;
    border-radius: 10px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
    margin-bottom: 15px;
    display: flex;
    color: #111;
    align-items: center;
    font-weight: bold;  
    justify-content: space-between;
    position: relative;
    transition: box-shadow 0.2s ease;

}

.selected-course:hover {
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
}

.drag-handle {
    cursor: grab;
    font-size: 18px;
    margin-right: 10px;
    user-select: none;
    color: #888;
}



.remove-btn:hover {
    background-color: #f8d7da;
}



.drag-handle {
    cursor: grab;
    font-size: 18px;
    margin-right: 10px;
    user-select: none;
}

.remove-btn {
    background-color: red;
    border: 1px solid #dc3545;
    color: white;
    font-size: 18px;
    padding: 0 8px;
    cursor: pointer;
    line-height: 1.2;
    border-radius: 50%;
}

.remove-btn:hover {
    background-color: white;
    color: red;
    border: 1px solid red;
}

/* --- Form Section --- */
#step2 {
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    border: 1px solid #eee;
    margin-top: 30px;
}

input[type="text"],
textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 15px;
    transition: border-color 0.2s ease;
    margin-bottom: 20px;
}

input:focus,
textarea:focus {
    outline: none;
    border-color: #2ecc71;
}

.form-check {
    display: flex;
    align-items: center;
    margin-bottom: 15px;
}

.form-check input {
    margin-right: 10px;
}

/* --- Toast --- */
#customToast {
    display: none;
    position: fixed;
    bottom: 20px;
    right: 20px;
    background-color: #28a745;
    color: white;
    padding: 14px 22px;
    border-radius: 6px;
    font-size: 16px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    z-index: 9999;
    opacity: 0;
    transition: opacity 0.3s ease-in-out;
}

#courseList ::-webkit-scrollbar {
    display: none;
}

#courseList {
    -ms-overflow-style: none;
    scrollbar-width: none;
}

#customToast.show {
    display: block;
    opacity: 1;
}

@media (max-width: 768px) {
    .row {
        flex-wrap: wrap;
    }

    .col-md-7,
    .col-md-5 {
        flex: 0 0 100%;
        max-width: 100%;
    }
}
</style>

<script>
const ALL_COURSES = <?php echo json_encode($all_courses); ?>;
let selectedCourseIds = [];

document.addEventListener('DOMContentLoaded', function() {
    const courseList = document.getElementById('courseList');
    const searchInput = document.getElementById('courseSearch');
    const selectedList = document.getElementById('selectedCourses');
    const BASE_URL_FROM_PHP = "<?php echo $base_url; ?>";

    renderCourses();

    function showToast(message, type = 'success') {
        const toast = document.getElementById('customToast');
        toast.innerText = message;
        toast.style.backgroundColor = type === 'error' ? '#dc3545' :
            '#28a745'; // red for error, green for success
        toast.style.display = 'block';
        toast.style.opacity = '1';

        setTimeout(() => {
            toast.style.opacity = '0';
            setTimeout(() => {
                toast.style.display = 'none';
            }, 500);
        }, 3000);
    }


    new Sortable(selectedList, {
        animation: 150,
        handle: '.drag-handle',
    });

    searchInput.addEventListener('input', renderCourses);

    document.getElementById('nextStepBtn').addEventListener('click', function() {
        if (selectedCourseIds.length === 0) {
            showToast("Please select at least one course before proceeding.", "error");
            return;
        }
        document.getElementById('step2').style.display = 'block';
        window.scrollTo({
            top: document.body.scrollHeight,
            behavior: 'smooth'
        });
    });

    function renderCourses() {
        const keyword = searchInput.value.toLowerCase();
        courseList.innerHTML = '';

        ALL_COURSES.forEach(course => {
            const title = course.title || '';
            if (title.toLowerCase().includes(keyword)) {
                const card = document.createElement('div');
                card.className = 'course-card position-relative';
                card.innerHTML = `
                    <h6 class="mb-1">${title}</h6>
                    <small class="text-muted">${course.level || 'Beginner'} · ${course.language || 'English'}</small>
                    <span class="add-btn text-primary" onclick="addCourse('${course.id}', \`${title.replace(/`/g, "\\`")}\`)">+</span>
                `;
                courseList.appendChild(card);
            }
        });
    }

    document.getElementById('createPathBtn').addEventListener('click', function() {
        const pathTitle = document.getElementById('pathTitle').value.trim();
        const pathDescription = document.getElementById('pathDescription').value.trim();
        const isMandatory = document.getElementById('mandatoryPathCheckbox').checked;

        if (!pathTitle) {
            showToast("Please enter a training path title.", "error");
            return;
        }
        if (!pathDescription) {
            showToast("Please enter a training path description.", "error");
            return;
        }
        if (selectedCourseIds.length === 0) {
            showToast("Please select at least one course before creating the path.", "error");
            return;
        }

        const requestData = {
            title: pathTitle,
            description: pathDescription,
            is_mandatory: isMandatory ? 1 : 0,
            courses: selectedCourseIds
        };
        const apiUrl = `${BASE_URL_FROM_PHP}admin/trainingpaths/create`;
        // Here you would typically send the data to the server via AJAX
        console.log('Creating Path:', {
            title: pathTitle,
            description: pathDescription,
            is_mandatory: isMandatory ? 1 : 0,
            courses: selectedCourseIds
        });
        fetch(apiUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(requestData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    showToast("Training path created successfully!");
                    setTimeout(() => {

                        window.location.href = `${BASE_URL_FROM_PHP}admin/trainingpaths`;
                    }, timeout = 2000);
                } else if (data.status === 'error') {
                    showToast(data.message || "An error occurred while creating the training path.",
                        "error");
                }
            })
            .catch(error => {
                console.error('Error:', error.message);
                alert('An unexpected error occurred.');
            });

    });

});

function addCourse(courseId, courseName) {
    if (selectedCourseIds.includes(courseId)) return;

    selectedCourseIds.push(courseId);
    const ul = document.getElementById('selectedCourses');
    const li = document.createElement('li');
    li.className = 'list-group-item selected-course';
    li.setAttribute('data-id', courseId);
    li.innerHTML = `
        <span class="drag-handle">&#x2630;</span>
        <span class="flex-grow-1">${courseName}</span>
        <span class="remove-btn" onclick="removeCourse('${courseId}')">-</span>
    `;
    ul.appendChild(li);
}

function removeCourse(courseId) {
    selectedCourseIds = selectedCourseIds.filter(id => id !== courseId);
    const li = document.querySelector(`#selectedCourses li[data-id="${courseId}"]`);
    if (li) li.remove();
}
</script>

<div class="container py-4">

    <div id="customToast">
        Training path created successfully!
    </div>
    <a href="<?php echo site_url('admin/trainingpaths'); ?>" class="btn btn-link mb-3">
        <i class="fa fa-arrow-left" aria-hidden="true"></i> Back to Training Paths
    </a>

    <h3 class="mb-4">Create Training Path</h3>

    <!-- Search Bar -->
    <div class="mb-3">
        <input type="text" id="courseSearch" class="form-control form-control-lg" placeholder="Search courses...">
    </div>

    <!-- Two-column layout -->
    <div class="row">
        <!-- Left Column -->
        <div class="col-md-7" id="courseList" style="max-height: 600px; overflow-y: auto;">
            <!-- Course cards will be rendered here -->
        </div>

        <!-- Right Column -->
        <div class="col-md-5" style="border-left: 1px solid #ddd; padding-left: 20px;">
            <h5 class="mb-3">Selected Courses</h5>
            <ul id="selectedCourses" class="list-group sortable">
                <!-- Added items appear here -->
            </ul>
        </div>

    </div>

    <!-- Next Step -->
    <div class="text-end mt-4">
        <button class="btn btn-primary btn-lg" id="nextStepBtn">Next</button>
    </div>

    <!-- Step 2 -->
    <div id="step2" style="display: none;" class="mt-5">
        <h4 class="mb-3">Finalize Training Path</h4>
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" id="mandatoryPathCheckbox">
            <label class="form-check-label" for="mandatoryPathCheckbox">
                This is a mandatory training path (assigned to all users)
            </label>
        </div>
        <label for="pathTitle" class="form-label">Training Path Title (required)</label>
        <input type="text" id="pathTitle" class="form-control form-control-lg mb-3" placeholder="Training Path Title">
        <label for="pathDescription" class="form-label">Description (required)</label>
        <textarea id="pathDescription" class="form-control mb-3" rows="4" placeholder="Description..."></textarea>
        <button class="btn btn-success btn-lg" id="createPathBtn">Create Path</button>
    </div>
</div>
<!-- Toast container -->
<div id="customToast"></div>