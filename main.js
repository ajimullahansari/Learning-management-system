<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

check_role(['admin']);

include_once '../includes/header.php';
?>

<div class="flex min-h-screen bg-slate-50">
  <?php include_once '../includes/sidebar.php'; ?>

  <div class="flex-1 lg:pl-64 p-4 sm:p-6 lg:p-8 space-y-6">
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
      <h1 class="text-2xl font-bold text-slate-900">Institutional Announcements</h1>
      <p class="text-xs text-slate-500 mt-1">Post global notifications for students and teachers.</p>
    </div>

    <!-- Notice Form -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm max-w-2xl">
      <h3 class="text-sm font-bold text-slate-900 mb-4">Post New Notice</h3>
      <form action="#" method="POST" class="space-y-4">
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Notice Title</label>
          <input type="text" placeholder="e.g. Final Viva Exam Schedule" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Notice Description</label>
          <textarea rows="4" placeholder="Enter detailed announcement message..." class="w-full px-3 py-2 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none"></textarea>
        </div>
        <button type="button" onclick="alert('Notice Posted Successfully!')" class="px-4 py-2 bg-indigo-600 text-white text-xs font-semibold rounded-xl shadow-md">Publish Announcement</button>
      </form>
    </div>
  </div>
</div>

<?php include_once '../includes/footer.php'; ?>