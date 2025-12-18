<?php require_once 'includes/functions.php'; check_auth(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Aurora Task Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="dark-mode">
    <input type="hidden" id="csrf-token" value="<?php echo bin2hex(random_bytes(32)); ?>">
    
    <div class="max-w-6xl mx-auto p-6">
        <header class="flex justify-between items-center mb-10">
            <h1 class="text-3xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-purple-400 to-indigo-400">Aurora Task</h1>
            <div class="flex gap-4">
                <button id="theme-toggle" class="p-2 glass-card rounded-full"><span id="theme-icon">🌙</span></button>
                <a href="auth/logout.php" class="text-red-400 p-2">Logout</a>
            </div>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-4 space-y-6">
                <div class="glass-card p-6 rounded-2xl">
                    <h2 class="text-lg font-bold mb-4">Dashboard</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="text-center">
                            <div id="viz-completed" class="progress-circle mx-auto mb-1"></div>
                            <span class="text-[10px] uppercase text-gray-400">Done</span>
                        </div>
                        <div class="text-center">
                            <div id="viz-pinned" class="progress-circle mx-auto mb-1"></div>
                            <span class="text-[10px] uppercase text-gray-400">Pinned</span>
                        </div>
                    </div>
                </div>

                <div class="glass-card p-6 rounded-2xl">
                    <h2 class="mb-4 font-bold">New Task</h2>
                    <input type="text" id="task-title" placeholder="Task Title" class="w-full mb-3 p-2 rounded bg-gray-800 border-none text-white">
                    <input type="text" id="task-category" placeholder="Category" class="w-full mb-3 p-2 rounded bg-gray-800 border-none text-white">
                    <input type="text" id="task-tags" placeholder="Tags (comma separated)" class="w-full mb-3 p-2 rounded bg-gray-800 border-none text-white">
                    <select id="task-priority" class="w-full mb-3 p-2 rounded bg-gray-800 text-white">
                        <option value="Low">Low</option>
                        <option value="Medium" selected>Medium</option>
                        <option value="High">High</option>
                    </select>
                    <button id="add-task-btn" class="w-full bg-purple-600 p-3 rounded font-bold hover:bg-purple-700 transition">Create Task</button>
                </div>
            </div>

            <div class="lg:col-span-8">
                <div class="glass-card p-4 rounded-xl mb-6 flex flex-wrap gap-4 items-center">
                    <input type="text" id="search-input" placeholder="Search title, category, tags..." class="flex-1 p-2 rounded bg-gray-800 border-none text-sm">
                    <select id="filter-priority" class="p-2 rounded bg-gray-800 text-sm">
                        <option value="All">All Priorities</option>
                        <option value="High">High</option>
                        <option value="Medium">Medium</option>
                        <option value="Low">Low</option>
                    </select>
                </div>
                <ul id="task-list" class="space-y-4"></ul>
            </div>
        </div>
    </div>

    <div id="task-content-editor" class="fixed inset-0 bg-black/70 flex items-center justify-center hidden z-50">
        <div class="glass-card w-full max-w-lg p-6 rounded-2xl">
            <h2 id="editor-title" class="text-xl font-bold mb-4">Edit Content</h2>
            <div id="checklist-display" class="mb-4 space-y-2 max-h-48 overflow-y-auto"></div>
            <textarea id="task-content-textarea" class="w-full p-3 rounded bg-gray-900 text-white" rows="4" placeholder="Add items (one per line)"></textarea>
            <div class="flex justify-end gap-3 mt-4">
                <button id="close-editor-btn">Cancel</button>
                <button id="save-content-btn" class="bg-purple-600 px-4 py-2 rounded font-bold">Save All</button>
            </div>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
</body>
</html>