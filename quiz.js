<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

check_role(['admin']);

// Attendance Summary Query
$attendance_logs = $pdo->query("
  SELECT attendance.*, users.name as student_name, courses.course_name 
  FROM attendance 
  JOIN users ON attendance.student_id = users.user_id 
  JOIN courses ON attendance.course_id = courses.course_id 
  ORDER BY date DESC LIMIT 20
")->fetchAll();

include_once '../includes/header.php';
?>

<div class="flex min-h-screen bg-slate-50">
  <?php include_once '../includes/sidebar.php'; ?>

  <div class="flex-1 lg:pl-64 p-4 sm:p-6 lg:p-8 space-y-6">
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
      <h1 class="text-2xl font-bold text-slate-900">System Analytics & Attendance Reports</h1>
      <p class="text-xs text-slate-500 mt-1">Institutional records and attendance metrics.</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
      <div class="p-5 border-b border-slate-100">
        <h3 class="text-sm font-bold text-slate-900">Recent Attendance Records</h3>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
          <thead class="bg-slate-50 text-slate-500 uppercase tracking-wider border-b border-slate-100">
            <tr>
              <th class="p-4">Date</th>
              <th class="p-4">Student Name</th>
              <th class="p-4">Course</th>
              <th class="p-4">Status</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            <?php if (count($attendance_logs) > 0): ?>
              <?php foreach ($attendance_logs as $log): ?>
                <tr class="hover:bg-slate-50/50">
                  <td class="p-4 font-bold text-slate-800"><?= date('M d, Y', strtotime($log['date'])); ?></td>
                  <td class="p-4 font-semibold text-slate-900"><?= htmlspecialchars($log['student_name']); ?></td>
                  <td class="p-4 text-slate-600"><?= htmlspecialchars($log['course_name']); ?></td>
                  <td class="p-4">
                    <span class="px-2.5 py-1 rounded-full font-bold text-[10px] uppercase <?= $log['status'] === 'present' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700'; ?>">
                      <?= $log['status']; ?>
                    </span>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="4" class="p-4 text-center text-slate-400">No attendance records found.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php include_once '../includes/footer.php'; ?>