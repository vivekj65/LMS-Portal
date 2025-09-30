<script>
document.addEventListener('DOMContentLoaded', function() {
    const ALL_TRAININGPATHS = <?php echo json_encode($training_paths); ?>;

    const users = <?php echo json_encode($users); ?>;
    const deleteButtons = document.querySelectorAll('.btn-delete-path');
    const modal = document.getElementById('confirmDeleteModal');
    const confirmBtn = document.getElementById('confirmDeleteBtn');
    const cancelBtn = document.getElementById('cancelDeleteBtn');

    let selectedId = null;

    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();

            selectedId = this.getAttribute('data-id');
            modal.style.display = 'flex';
        });
    });

    cancelBtn.addEventListener('click', () => {
        console.log("id :", selectedId);

        modal.style.display = 'none';
        selectedId = null;
    });

    confirmBtn.addEventListener('click', () => {
        console.log("Confirming deletion for ID:", selectedId);

        if (selectedId) {
            // Redirect to deletion URL

            //window.location.href = "<?php echo site_url('admin/trainingpaths/delete/'); ?>" + selectedId;
            fetch(`<?php echo site_url('admin/deletetrainingpath/'); ?>${selectedId}`, {
                    method: 'POST'
                })
                .then(response => {
                    if (!response.ok) throw new Error('Failed to delete');
                    return response.json();
                })
                .then(data => {
                    console.log("Deleted successfully:", data);
                    modal.style.display = 'none';
                    selectedId = null;
                    showToast("Training path deleted successfully");
                    setTimeout(() => location.reload(), 1200);

                })
                .catch(err => {
                    showToast("Error deleting training path", true);

                    console.error("Deletion failed:", err);
                });
        }
    });



    const assignButtons = document.querySelectorAll('.btn-assign-path');
    const assignModal = document.getElementById('assignModal');
    const assignUserDropdown = document.getElementById('assignUserDropdown');
    const assignConfirmBtn = document.getElementById('assignConfirmBtn');
    const assignCancelBtn = document.getElementById('assignCancelBtn');

    let assignPathId = null;

    // Populate dropdown
    users.forEach(user => {
        const option = document.createElement('option');
        option.value = user.id;
        option.textContent = user.first_name;
        assignUserDropdown.appendChild(option);
    });

    assignButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            assignPathId = this.getAttribute('data-id');
            assignUserDropdown.value = '';
            assignModal.style.display = 'flex';
        });
    });

    assignCancelBtn.addEventListener('click', () => {
        assignModal.style.display = 'none';
        assignPathId = null;
    });

    assignConfirmBtn.addEventListener('click', () => {
        const userId = assignUserDropdown.value;
        const user = users.find(u => u.id == userId); 
        if (!userId) {
            alert("Please select a user.");
            return;
        }

     

        fetch(`<?php echo site_url('admin/assigntrainingpath'); ?>`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    training_path_id: assignPathId,
                    user_id: userId,
                    user_email: user.email,
                    user_name: user.first_name
                })
            })
            .then(res => res.json())
            .then(data => {
                console.log(data);
                assignModal.style.display = 'none';
                assignPathId = null;

                if (data.status === 'exists') {
                    showToast(data.message, true);
                } else if (data.status === 'success') {
                    showToast(data.message||"Training path assigned successfully.",true);
                } else {
                    showToast("Unexpected response", true);
                }
            })

    });

});

function showToast(message, isError = false) {
    const toast = document.getElementById('toast');
    toast.textContent = message;
    toast.className = 'toast' + (isError ? ' error' : '');
    toast.style.display = 'block';

    setTimeout(() => {
        toast.style.display = 'none';
    }, 2500);
}
</script>

<h1>Training Paths</h1>
<!-- Trigger Button -->
<p style="display:flex; justify-content: flex-end; margin-bottom: 20px; ">
    <a href="<?php echo site_url('admin/createtrainingpathview'); ?>" class="btn btn-primary ">
        Create New Training Path
    </a>
</p>


<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($training_paths)): ?>
        <?php $i = 1; ?>
        <?php foreach ($training_paths as $path): ?>
        <tr>
            <td><?php echo $i ++; ?></td>
            <td>
                <a href="<?php echo site_url('admin/viewTrainingPath/' . $path->id); ?>">
                    <?php echo $path->title; ?>
                </a>
            </td>
            <td><?php echo $path->description; ?></td>
            <td>
                <a class="btn btn-info" href="<?php echo site_url('admin/trainingpaths/edit/' . $path->id); ?>">Edit</a>
                <a href="#" class="btn btn-warning btn-assign-path" data-id="<?php echo $path->id; ?>">
                    Assign
                </a>
                <a href="#" class="btn btn-danger btn-delete-path" data-id="<?php echo $path->id; ?>">
                    Delete
                </a>

            </td>
        </tr>
        <?php endforeach; ?>
        <?php else: ?>
        <tr>
            <td colspan="4">No training paths found.</td>
        </tr>
        <?php endif; ?>
    </tbody>
</table>

<!-- Custom Delete Confirmation Modal -->
<div id="confirmDeleteModal" class="custom-modal" style="display: none;">
    <div class="modal-content"
        style="flex-direction: column; padding: 20px; background: white; border-radius: 8px; max-width: 400px; margin: auto;">
        <h3 style="margin-bottom: 10px;">Confirm Deletion</h3>
        <p style="margin-bottom: 20px;">Are you sure you want to delete this training path?</p>
        <div style="display: flex; justify-content: flex-end; gap: 10px;">
            <button id="confirmDeleteBtn"
                style="background-color: #dc3545; color: white; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer;">
                <i class="fas fa-trash"></i> Yes, Delete
            </button>
            <button id="cancelDeleteBtn"
                style="background-color: #6c757d; color: white; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer;">
                <i class="fas fa-times"></i> Cancel
            </button>
        </div>
    </div>
</div>

<div id="toast" class="toast" style="display: none;"></div>
<!-- Assign Modal -->
<div id="assignModal" class="custom-modal" style="display: none;">
    <div class="modal-content">
        <h3>Assign Training Path</h3>
        <p>Select a user to assign this training path:</p>
        <select id="assignUserDropdown" style="width: 100%; padding: 8px; margin-bottom: 15px; border-radius: 6px;">
            <option value="">-- Select User --</option>
        </select>
        <div style="display: flex; justify-content: flex-end; gap: 10px;">
            <button id="assignConfirmBtn" class="btn btn-primary">Save</button>
            <button id="assignCancelBtn" class="btn btn-danger">Cancel</button>
        </div>
    </div>
</div>

<!-- Modal Overlay Style -->
<style>


/* --- Table Styling --- */
table {
    width: 100%;
    border-collapse: collapse;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    font-family: sans-serif;
    font-size: 14px;
}

thead {
    background-color: #f5f5f5;
    text-align: left;
}

th,
td {
    padding: 12px 16px;
    border-bottom: 1px solid #ddd;
}

tbody tr:hover {
    background-color: #f9f9f9;
    cursor: pointer;
}

/* --- Buttons --- */
.btn {
    padding: 6px 14px;
    border: none;
    border-radius: 4px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: background 0.2s ease;
}

.btn-info {
    background-color: #3498db;
    color: white;
}

.btn-info:hover {
    background-color: #2980b9;
}

.btn-danger {
    background-color: #e74c3c;
    color: white;
}

.btn-danger:hover {
    background-color: #c0392b;
}

.btn-primary {
    background-color: #2ecc71;
    color: white;
}

.btn-primary:hover {
    background-color: #27ae60;
}

/* --- Modal Styling --- */
.custom-modal {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    animation: fadeIn 0.3s ease-out;
}

@keyframes fadeIn {
    from {
        opacity: 0;
    }

    to {
        opacity: 1;
    }
}

.modal-content {
    background: white;
    padding: 20px;
    border-radius: 10px;
    max-width: 400px;
    width: 90%;
    text-align: center;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
}

/* --- Toast Notification --- */
.toast {
    position: fixed;
    top: 20px;
    right: 20px;
    background: #2ecc71;
    color: white;
    padding: 12px 20px;
    border-radius: 4px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
    opacity: 0;
    pointer-events: none;
    animation: slideIn 0.3s forwards;
    font-family: sans-serif;
}

.toast.error {
    background: #e74c3c;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>