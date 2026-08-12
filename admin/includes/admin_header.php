<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($adminPageTitle ?? 'Admin') ?> – Adonia Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
    tailwind.config = {
        theme: {
            extend: {
                fontFamily: {
                    playfair: ['"Playfair Display"', 'serif'],
                    poppins:  ['Poppins', 'sans-serif'],
                }
            }
        }
    }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #FFF0F5 0%, #FCE4EC 100%); min-height: 100vh; }
        .admin-sidebar { background: linear-gradient(180deg, #880E4F 0%, #4a0e29 100%); height: 100vh; width: 260px; position: fixed; top: 0; left: 0; overflow-y: auto; overflow-x: hidden; z-index: 100; transition: all 0.3s ease; }
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
        .admin-sidebar.collapsed { width: 80px; }
        .admin-content { margin-left: 260px; min-height: 100vh; transition: all 0.3s ease; }
        .admin-content.expanded { margin-left: 80px; }
        
        /* Collapsed Sidebar Adjustments */
        .admin-sidebar.collapsed .sidebar-text,
        .admin-sidebar.collapsed .sidebar-badge,
        .admin-sidebar.collapsed .sidebar-logo-text,
        .admin-sidebar.collapsed .sidebar-admin-info { display: none; }
        .admin-sidebar.collapsed .sidebar-logo-container { justify-content: center; padding: 24px 0; border-bottom: none; }
        .admin-sidebar.collapsed .sidebar-admin-container { justify-content: center; }
        
        .sidebar-link { display: flex; align-items: center; gap: 12px; padding: 12px 20px; color: rgba(255,255,255,0.75); border-radius: 12px; margin: 2px 12px; font-size: 0.875rem; font-weight: 500; transition: all 0.3s ease; text-decoration: none; white-space: nowrap; }
        .admin-sidebar.collapsed .sidebar-link { justify-content: center; padding: 12px; margin: 4px 12px; }
        .admin-sidebar.collapsed .sidebar-link i { margin: 0; font-size: 1.1rem; }
        .sidebar-link:hover, .sidebar-link.active { background: rgba(255,255,255,0.15); color: white; transform: translateX(4px); }
        .sidebar-link.active { background: linear-gradient(135deg, rgba(233,30,140,0.4), rgba(233,30,140,0.2)); border-left: 3px solid #E91E8C; }
        .sidebar-link i { width: 20px; text-align: center; }
        .glass-admin { background: rgba(255,255,255,0.7); backdrop-filter: blur(16px); border: 1px solid rgba(255,255,255,0.5); border-radius: 1rem; box-shadow: 0 4px 20px rgba(233,30,140,0.08); }
        .stat-card { background: white; border-radius: 1rem; padding: 1.5rem; box-shadow: 0 4px 20px rgba(233,30,140,0.08); border: 1px solid rgba(233,30,140,0.1); transition: all 0.3s ease; }
        .stat-card:hover { transform: translateY(-4px); box-shadow: 0 12px 40px rgba(233,30,140,0.15); }
        .btn-pink { background: linear-gradient(135deg, #E91E8C, #C2185B); color: white; padding: 8px 20px; border-radius: 8px; font-weight: 600; font-size: 0.875rem; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.3s ease; text-decoration: none; }
        .btn-pink:hover { opacity: 0.9; transform: translateY(-1px); box-shadow: 0 6px 20px rgba(233,30,140,0.4); }
        .btn-outline-pink { background: transparent; color: #E91E8C; border: 1.5px solid #E91E8C; padding: 7px 20px; border-radius: 8px; font-weight: 500; font-size: 0.875rem; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.3s ease; text-decoration: none; }
        .btn-outline-pink:hover { background: #E91E8C; color: white; }
        .admin-table th { background: linear-gradient(135deg, #FCE4EC, #F8BBD0); color: #880E4F; font-weight: 600; padding: 12px 16px; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; }
        .admin-table td { padding: 12px 16px; border-bottom: 1px solid #FCE4EC; font-size: 0.875rem; vertical-align: middle; }
        .admin-table tr:hover td { background: rgba(252,228,236,0.3); }
        .badge { display: inline-flex; align-items: center; padding: 3px 12px; border-radius: 50px; font-size: 0.75rem; font-weight: 600; }
        .badge-pending   { background: #FFF9C4; color: #F59E0B; }
        .badge-confirmed { background: #DCFCE7; color: #16A34A; }
        .badge-completed { background: #DBEAFE; color: #2563EB; }
        .badge-cancelled { background: #FEE2E2; color: #DC2626; }
        .form-admin { width: 100%; padding: 10px 14px; background: white; border: 1.5px solid #F8BBD0; border-radius: 8px; font-family: 'Poppins', sans-serif; font-size: 0.875rem; color: #4a0e29; transition: all 0.3s ease; outline: none; }
        .form-admin:focus { border-color: #E91E8C; box-shadow: 0 0 0 3px rgba(233,30,140,0.1); }
        @media (max-width: 768px) { .admin-sidebar { transform: translateX(-100%); } .admin-sidebar.open { transform: translateX(0); } .admin-content { margin-left: 0; } }
    </style>
</head>
<body>
