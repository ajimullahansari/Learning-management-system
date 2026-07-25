function toggleAllAttendance(sourceCheckbox) {
  const checkboxes = document.querySelectorAll('.attendance-checkbox');
  checkboxes.forEach(cb => {
    cb.checked = sourceCheckbox.checked;
  });
}