/* Sidebar Active Tab Styling */
.sidebar-link {
  display: flex;
  items-center: center;
  gap: 0.75rem;
  padding: 0.75rem 1rem;
  border-radius: 0.75rem;
  font-size: 0.875rem;
  font-weight: 600;
  color: #94a3b8;
  transition: all 0.2s ease;
}

.sidebar-link:hover {
  background-color: #1e293b;
  color: #f8fafc;
}

.sidebar-link.active {
  background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
  color: #ffffff !important;
  box-shadow: 0 4px 14px rgba(79, 70, 229, 0.35);
}

/* Stat Cards Glow Effects */
.stat-card {
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.stat-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
}

/* Dynamic Badge Colors */
.badge-admin { background-color: #f3e8ff; color: #6b21a8; }
.badge-teacher { background-color: #dcfce7; color: #15803d; }
.badge-student { background-color: #e0f2fe; color: #0369a1; }