<div class="content-section">

    <div class="card-header-row">
        <div></div>
        <div>
            <a href="faculty_subjects.php" class="btn-secondary">← Back to My Subjects</a>
        </div>
    </div>

    <div class="card">

        <div class="card-header-row">
            <div>
                <h3>
                    <?php
                    if ($subject) {
                        echo htmlspecialchars($subject['subject_code']) . " — " .
                             htmlspecialchars($subject['subject_name']);
                    } else {
                        echo "Unknown Subject";
                    }
                    ?>
                </h3>
            </div>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>Exam Title</th>
                    <th>Status</th>
                    <th>Schedule</th>
                    <th style="text-align:center;">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($exams)): ?>
                <tr>
                    <td colspan="4" style="text-align:center; padding:12px;">
                        No exams created for this subject yet.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($exams as $e): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($e['exam_title']); ?></td>
                        <td><?php echo htmlspecialchars($e['status']); ?></td>
                        <td>
                            <?php
                            if ($e['scheduled_start'] || $e['scheduled_end']) {
                                echo htmlspecialchars($e['scheduled_start']) . " → " .
                                     htmlspecialchars($e['scheduled_end']);
                            } else {
                                echo "—";
                            }
                            ?>
                        </td>
                        <td style="text-align:center;">
                            <a class="btn-secondary" 
   href="faculty_exam_questions.php?exam_id=<?php echo $e['exam_id']; ?>&subject_id=<?php echo $subjectId; ?>">
   Manage Questions
</a>

                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <br>

    <h3>Create New Exam</h3>

    <form method="POST">
        <div class="card">
            <input type="hidden" name="subject_id" value="<?php echo (int)$subjectId; ?>">

            <div class="form-row">
                <label class="form-label">Exam Title</label>
                <input type="text" name="exam_title" required>
            </div>

            <div class="form-row">
                <label class="form-label">Description</label>
                <textarea name="exam_description" rows="3"></textarea>
            </div>

            <div class="form-row">
                <label class="form-label">Scheduled Start</label>
                <input type="datetime-local" name="scheduled_start">
            </div>

            <div class="form-row">
                <label class="form-label">Scheduled End</label>
                <input type="datetime-local" name="scheduled_end">
            </div>

            <button type="submit" name="create_exam" class="btn-primary">
                Save Exam
            </button>
        </div>
    </form>

</div>
