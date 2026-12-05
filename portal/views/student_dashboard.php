<div class="content-section">

    <div class="cards-grid">

        <div class="card">
            <h2 class="card-label">My Subjects</h2>
            <div class="card-value"><?= $totalSubjects ?></div>
            <p class="card-label">Subjects you're enrolled in</p>
        </div>

        <div class="card">
            <h2 class="card-label">Available Exams</h2>
            <div class="card-value"><?= $availableExams ?></div>
            <p class="card-label">Exams currently open</p>
        </div>

        <div class="card">
            <h2 class="card-label">Completed Exams</h2>
            <div class="card-value"><?= $completedExams ?></div>
            <p class="card-label">Exams you've finished</p>
        </div>

    </div>



    <h3 style="margin-top:30px;">Upcoming Exams</h3>

    <?php if ($upcoming->num_rows > 0): ?>
    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>Exam</th>
                    <th>Subject</th>
                    <th>Schedule</th>
                    <th style="text-align:right;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($u = $upcoming->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($u['exam_title']) ?></td>
                    <td><?= htmlspecialchars($u['subject_name']) ?></td>
                    <td><?= htmlspecialchars($u['scheduled_start']) ?></td>
                    <td style="text-align:right;">
                        <a href="student_exams.php" class="btn-secondary">View</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
        <p class="muted">No upcoming exams.</p>
    <?php endif; ?>



    <h3 style="margin-top:30px;">Recent Results</h3>

    <?php if ($recent->num_rows > 0): ?>
    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>Exam</th>
                    <th>Subject</th>
                    <th>Your Score</th>
                    <th style="text-align:right;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($r = $recent->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($r['exam_title']) ?></td>
                    <td><?= htmlspecialchars($r['subject_name']) ?></td>
                    <td><?= $r['score'] ?? 0 ?></td>
                    <td style="text-align:right;">
                        <a href="student_exam_result.php?exam_id=<?= $r['exam_id'] ?>" class="btn-secondary">View</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
        <p class="muted">No completed exams yet.</p>
    <?php endif; ?>

</div>
