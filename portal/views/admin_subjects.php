<div class="content-section">

    <?php if (isset($_GET['added'])): ?>
        <div class="alert-success">Subject added successfully.</div>
    <?php elseif (isset($_GET['deleted'])): ?>
        <div class="alert-success">Subject deleted successfully.</div>
    <?php elseif (isset($_GET['assigned_faculty'])): ?>
        <div class="alert-success">Faculty assignment updated.</div>
    <?php elseif (isset($_GET['assigned_students'])): ?>
        <div class="alert-success">Student assignments updated.</div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header-row">
            <div>
                <h2>Subject Management</h2>
            </div>
        </div>

        <form method="POST" style="margin-top:10px;">
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Subject Name</label>
                    <input type="text" name="subject_name" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Subject Code</label>
                    <input type="text" name="subject_code" class="form-input" required>
                </div>
            </div>

            <div class="form-buttons">
                <button type="submit" name="add_subject" class="btn-primary">Add Subject</button>
            </div>
        </form>
    </div>

    <div class="card">
        <div class="card-header-row">
            <div>
                <h2>Subjects</h2>
                <p class="info-text">Overview of all subjects with assigned faculty and students.</p>
            </div>
        </div>

        <?php if (empty($subjects)): ?>
            <p style="padding:10px; font-size:14px; color:#555;">No subjects yet.</p>
        <?php else: ?>

            <table class="table">
                <thead>
                    <tr>
                        <th>Subject Name</th>
                        <th>Code</th>
                        <th>Assigned Faculty</th>
                        <th>Students</th>
                        <th style="width:260px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($subjects as $sub): ?>
                        <tr>
                            <td><?= htmlspecialchars($sub['subject_name']); ?></td>
                            <td><?= htmlspecialchars($sub['subject_code']); ?></td>
                            <td>
                                <?= $sub['faculty_name'] ? htmlspecialchars($sub['faculty_name']) : '<i>None</i>'; ?>
                            </td>
                            <td>
                                <?= (int) $sub['student_count']; ?> student<?= ((int)$sub['student_count'] === 1 ? '' : 's'); ?>
                            </td>
                            <td>
                                <form method="POST" action="admin_subjects.php" style="display:inline-block; margin-right:6px;">
                                    <input type="hidden" name="subject_id" value="<?= (int) $sub['subject_id']; ?>">
                                    <select name="faculty_id" class="form-input" style="width:140px; display:inline-block; margin-right:4px; padding:4px 8px; font-size:13px;">
                                        <option value="">No faculty</option>
                                        <?php foreach ($faculty as $f): ?>
                                            <option value="<?= (int) $f['user_id']; ?>"
                                                <?= ($sub['faculty_id'] == $f['user_id']) ? 'selected' : ''; ?>>
                                                <?= htmlspecialchars($f['full_name']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" name="assign_faculty" class="action-assign">Save</button>
                                </form>

                                <a href="admin_subjects.php?subject_id=<?= (int) $sub['subject_id']; ?>"
                                   class="action-view"
                                   style="margin-right:6px;">
                                    Assign Students
                                </a>

                                <a href="admin_subjects.php?delete=<?= (int) $sub['subject_id']; ?>"
                                   class="action-delete"
                                   onclick="return confirm('Delete this subject and its assignments?');">
                                    Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php endif; ?>
    </div>

</div>

<div id="modalOverlay" class="modal-overlay hidden"></div>

<div id="assignStudentsModal" class="modal hidden">
    <form method="POST" action="admin_subjects.php">
        <div class="modal-header">
            <h2>Assign Students to Subject</h2>
            <button type="button" class="modal-close" id="assignCloseBtn">×</button>
        </div>

        <div class="modal-body">
            <?php if ($currentSubjectId <= 0): ?>
                <p style="font-size:14px; color:#555;">
                    No subject selected.
                </p>
            <?php elseif (empty($students)): ?>
                <p style="font-size:14px; color:#555;">
                    No students found in the system.
                </p>
            <?php else: ?>

                <input type="hidden" name="subject_id" value="<?= (int) $currentSubjectId; ?>">

                <label class="form-label">Search Student</label>
                <input type="text"
                       id="studentSearch"
                       class="form-input"
                       placeholder="Type name or email to filter...">

                <div style="max-height:260px; overflow-y:auto; margin-top:10px; border:1px solid #eee; border-radius:6px;">
                    <table class="table" style="margin:0; border-radius:0;">
                        <thead>
                            <tr>
                                <th style="width:60px;">Select</th>
                                <th>Name</th>
                                <th>Email</th>
                            </tr>
                        </thead>
                        <tbody id="studentListBody">
                            <?php foreach ($students as $s): ?>
                                <tr>
                                    <td>
                                        <input
                                            type="checkbox"
                                            name="student_ids[]"
                                            value="<?= (int) $s['user_id']; ?>"
                                            <?= in_array((int)$s['user_id'], $assignedStudentIds ?? [], true) ? 'checked' : ''; ?>
                                        >
                                    </td>
                                    <td><?= htmlspecialchars($s['full_name']); ?></td>
                                    <td><?= htmlspecialchars($s['email']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php endif; ?>
        </div>

        <div class="modal-footer">
            <button type="button" class="btn-secondary" id="assignCancelBtn">Cancel</button>
            <button type="submit" name="assign_students" class="btn-primary">
                Save Assignments
            </button>
        </div>
    </form>
</div>

<script>
const overlay  = document.getElementById('modalOverlay');
const modal    = document.getElementById('assignStudentsModal');
const closeBtn = document.getElementById('assignCloseBtn');
const cancelBtn = document.getElementById('assignCancelBtn');

function openAssignStudentsModal() {
    if (!modal || !overlay) return;
    modal.classList.remove('hidden');
    overlay.classList.remove('hidden');
}

function closeAssignStudentsModal() {
    if (!modal || !overlay) return;
    modal.classList.add('hidden');
    overlay.classList.add('hidden');
}

if (closeBtn)   closeBtn.addEventListener('click', closeAssignStudentsModal);
if (cancelBtn)  cancelBtn.addEventListener('click', closeAssignStudentsModal);
if (overlay)    overlay.addEventListener('click', closeAssignStudentsModal);

<?php if ($currentSubjectId > 0): ?>
    document.addEventListener('DOMContentLoaded', function () {
        openAssignStudentsModal();
    });
<?php endif; ?>

const searchInput = document.getElementById('studentSearch');
const studentTableBody = document.getElementById('studentListBody');

if (searchInput && studentTableBody) {
    searchInput.addEventListener('keyup', function () {
        const filter = this.value.toLowerCase();
        const rows = studentTableBody.querySelectorAll('tr');

        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            row.style.display = text.includes(filter) ? '' : 'none';
        });
    });
}
</script>
