<div class="content-section">

    <div class="cards-grid">

        <div class="card">
            <h2 class="card-label">My Subjects</h2>
            <div class="card-value"><?= $totalSubjects ?></div>
            <p class="card-label">Assigned to you</p>
        </div>

        <div class="card">
            <h2 class="card-label">Exams Created</h2>
            <div class="card-value"><?= $totalExams ?></div>
            <p class="card-label">Exams you manage</p>
        </div>

        <div class="card card-clickable"
             onclick="window.location='faculty_results.php'"
             style="cursor:pointer;">

            <div style="display:flex; justify-content:space-between; align-items:center;">
                <h2 class="card-label">Pending Checking</h2>

                <?php if ($pendingCheck > 0): ?>
                    <span class="notif-dot"></span>
                <?php endif; ?>
            </div>

            <div class="card-value"><?= $pendingCheck ?></div>
            <p class="card-label">Essay answers awaiting review</p>

            <?php if ($pendingCheck > 0): ?>
                <ul class="mini-list">
                    <?php while ($px = $pendingExamList->fetch_assoc()): ?>
                        <li>
                            <a href="faculty_results_students.php?exam_id=<?= $px['exam_id'] ?>">
                                <?= htmlspecialchars($px['exam_title']) ?>
                            </a>
                        </li>
                    <?php endwhile; ?>
                </ul>
            <?php endif; ?>

        </div>

    </div>


    <?php if ($upcomingExams->num_rows > 0): ?>
        <h3 style="margin-top:30px;">Upcoming Exams</h3>

        <div class="card">
            <table class="table">
                <thead>
                    <tr>
                        <th>Exam Title</th>
                        <th>Schedule</th>
                        <th style="text-align:right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($ex = $upcomingExams->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($ex['exam_title']) ?></td>
                            <td><?= htmlspecialchars($ex['scheduled_start']) ?></td>
                            <td style="text-align:right;">
                                <a href="faculty_exams.php" class="btn-secondary">View Exam</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    <?php else: ?>
        <h3 style="margin-top:30px;">Upcoming Exams</h3>
        <p class="muted">No upcoming exams scheduled.</p>
    <?php endif; ?>

</div>
