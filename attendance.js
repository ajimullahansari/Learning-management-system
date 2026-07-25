<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

check_role(['admin']);

// Fetch All Users
$users = $pdo->query("SELECT * FROM users ORDER BY user_id DESC")->fetchAll();

include_once '../includes/header.php';
?>

<div class="flex min-h-screen bg-slate-50">
  <?php include_once '../includes/sidebar.php'; ?>

  <div class="flex-1 lg:pl-64 p-4 sm:p-6 lg:p-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
      <div>
        <h1 class="text-2xl font-bold text-slate-900">User Management</h1>
        <p class="text-xs text-slate-500 mt-1">Manage Teachers, Students, and System Administrators.</p>
      </div>
      <button type="button" onclick="openModal('addUserModal')" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-xl shadow-md shadow-indigo-600/20 transition-all flex items-center gap-2">
        <i class="fa-solid fa-plus"></i> Add User
      </button>
    </div>

    <?php show_alert(); ?>

    <!-- User List Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
          <thead class="bg-slate-50 text-slate-500 uppercase tracking-wider border-b border-slate-100">
            <tr>
              <th class="p-4">User ID</th>
              <th class="p-4">Full Name</th>
              <th class="p-4">Email Address</th>
              <th class="p-4">Role</th>
              <th class="p-4 text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            <?php foreach ($users as $u): ?>
              <tr class="hover:bg-slate-50/50">
                <td class="p-4 font-bold text-slate-500">#<?= $u['user_id']; ?></td>
                <td class="p-4 font-bold text-slate-900"><?= htmlspecialchars($u['name']); ?></td>
                <td class="p-4 text-slate-600"><?= htmlspecialchars($u['email']); ?></td>
                <td class="p-4">
                  <span class="px-2.5 py-1 rounded-full font-bold text-[10px] uppercase tracking-wider <?= $u['role'] === 'admin' ? 'bg-purple-100 text-purple-700' : ($u['role'] === 'teacher' ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-blue-700'); ?>">
                    <?= $u['role']; ?>
                  </span>
                </td>
                <td class="p-4 text-right">
                  <?php if ($u['user_id'] != $_SESSION['user_id']): ?>
                  <a href="../actions/user-action.php?delete_user=<?= $u['user_id']; ?>" onclick="return confirm('Are you sure you want to delete this user?')" class="p-2 text-rose-600 hover:bg-rose-50 rounded-lg transition-all inline-block">
                    <i class="fa-solid fa-trash-can"></i>
                  </a>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Modal: Add New User -->
<div id="addUserModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
  <div class="bg-white rounded-2xl border border-slate-200 max-w-md w-full p-6 shadow-2xl">
    <div class="flex items-center justify-between pb-4 border-b border-slate-100">
      <h3 class="text-base font-bold text-slate-900">Add New System User</h3>
      <button type="button" onclick="closeModal('addUserModal')" class="text-slate-400 hover:text-slate-600 text-lg leading-none">&times;</button>
    </div>
    <form action="../actions/user-action.php" method="POST" class="mt-4 space-y-4">
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Full Name</label>
        <input type="text" name="name" required class="w-full px-3 py-2 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none">
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Email Address</label>
        <input type="email" name="email" required class="w-full px-3 py-2 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none">
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Password</label>
        <input type="password" name="password" required class="w-full px-3 py-2 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none">
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">User Role</label>
        <select name="role" required class="w-full px-3 py-2 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none bg-white">
          <option value="student">Student</option>
          <option value="teacher">Teacher / Faculty</option>
          <option value="admin">Administrator</option>
        </select>
      </div>
      <div class="pt-2 flex items-center justify-end gap-2">
        <button type="button" onclick="closeModal('addUserModal')" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl">Cancel</button>
        <button type="submit" name="add_user_btn" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-xl shadow-md shadow-indigo-600/20">Save User</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Toggle JavaScript -->
<script>
  function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
      modal.classList.remove('hidden');
      modal.classList.add('flex');
    }
  }

  function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    }
  }
</script>

<?php include_once '../includes/footer.php'; ?>