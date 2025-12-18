/* ==========================================================
   AURORA TASK MANAGER - CORE LOGIC
   ========================================================== */

const State = (() => {
    let tasks = [];
    let editingId = null;

    const loadTasks = async () => {
        const res = await fetch('api/get_tasks.php');
        const data = await res.json();
        tasks = Array.isArray(data) ? data : [];
        UI.renderTasks();
    };

    const saveTasks = async () => {
        await fetch('api/save_task.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(tasks)
        });
        UI.updateDashboard();
    };

    return { loadTasks, saveTasks, getTasks: () => tasks, getTaskById: (id) => tasks.find(t => t.id === id), setEditingId: (id) => editingId = id, getEditingId: () => editingId };
})();

const UI = (() => {
    const RADIUS = 30;
    const CIRCUMFERENCE = 2 * Math.PI * RADIUS;

    const createSVG = (percent, label) => {
        const offset = CIRCUMFERENCE - (percent / 100) * CIRCUMFERENCE;
        return `
            <svg viewBox="0 0 70 70">
                <circle class="circle-bg" cx="35" cy="35" r="${RADIUS}"></circle>
                <circle class="circle-progress" cx="35" cy="35" r="${RADIUS}" 
                        style="stroke-dasharray: ${CIRCUMFERENCE}; stroke-dashoffset: ${offset}"></circle>
            </svg>
            <div class="progress-circle-text">${label}</div>`;
    };

    const updateDashboard = () => {
        const tasks = State.getTasks();
        const total = tasks.length || 1;
        const donePercent = Math.round((tasks.filter(t => t.isComplete).length / total) * 100);
        const pinPercent = Math.round((tasks.filter(t => t.isPinned).length / total) * 100);

        document.getElementById('viz-completed').innerHTML = createSVG(donePercent, donePercent + '%');
        document.getElementById('viz-pinned').innerHTML = createSVG(pinPercent, tasks.filter(t => t.isPinned).length);
    };

    const renderTasks = () => {
        const listEl = document.getElementById('task-list');
        const search = document.getElementById('search-input').value.toLowerCase();
        const prio = document.getElementById('filter-priority').value;

        listEl.innerHTML = '';

        const filtered = State.getTasks()
            .filter(t => (t.title.toLowerCase().includes(search) || t.category.toLowerCase().includes(search)) && (prio === 'All' || t.priority === prio))
            .sort((a, b) => b.isPinned - a.isPinned);

        filtered.forEach(task => {
            const li = document.createElement('li');
            li.className = `task-item glass-card p-4 rounded-xl flex justify-between items-center ${task.isComplete ? 'complete' : ''} ${task.isPinned ? 'pinned' : ''}`;
            li.innerHTML = `
                <div>
                    <h3 class="font-bold">${task.title} ${task.isPinned ? '📌' : ''}</h3>
                    <p class="text-xs text-gray-400">${task.category} | ${task.priority}</p>
                </div>
                <div class="flex gap-2">
                    <button onclick="handlePin('${task.id}')" title="Pin Task">📍</button>
                    <button onclick="handleEditModal('${task.id}')" title="Edit Content">📝</button>
                    <button onclick="handleDelete('${task.id}')" title="Delete">✕</button>
                </div>`;
            listEl.appendChild(li);
        });
        updateDashboard();
    };

    return { renderTasks, updateDashboard };
})();

// --- ACTIONS ---
window.handlePin = (id) => {
    const task = State.getTaskById(id);
    task.isPinned = !task.isPinned;
    State.saveTasks();
    UI.renderTasks();
};

window.handleEditModal = (id) => {
    const task = State.getTaskById(id);
    State.setEditingId(id);
    document.getElementById('checklist-display').innerHTML = task.content.map((item, i) => `
        <div class="checklist-item ${item.isCompleted ? 'checked' : ''}">
            <input type="checkbox" ${item.isCompleted ? 'checked' : ''} onchange="toggleSub(${i})">
            <span class="checklist-text">${item.text}</span>
        </div>`).join('');
    document.getElementById('task-content-textarea').value = task.content.map(c => c.text).join('\n');
    document.getElementById('task-content-editor').style.display = 'flex';
};

window.toggleSub = (index) => {
    const task = State.getTaskById(State.getEditingId());
    task.content[index].isCompleted = !task.content[index].isCompleted;
    task.isComplete = task.content.length > 0 && task.content.every(s => s.isCompleted);
    State.saveTasks();
    window.handleEditModal(task.id);
    UI.renderTasks();
};

window.handleDelete = (id) => {
    if (confirm("Delete?")) {
        const index = State.getTasks().findIndex(t => t.id === id);
        State.getTasks().splice(index, 1);
        State.saveTasks();
        UI.renderTasks();
    }
};

document.getElementById('save-content-btn').addEventListener('click', () => {
    const task = State.getTaskById(State.getEditingId());
    const lines = document.getElementById('task-content-textarea').value.split('\n').filter(l => l.trim());
    task.content = lines.map(l => ({ text: l, isCompleted: false }));
    task.isComplete = false;
    State.saveTasks();
    UI.renderTasks();
    document.getElementById('task-content-editor').style.display = 'none';
});

document.getElementById('add-task-btn').addEventListener('click', () => {
    const title = document.getElementById('task-title').value;
    if (!title) return;
    State.getTasks().push({
        id: crypto.randomUUID(),
        title: title,
        category: document.getElementById('task-category').value || 'General',
        tags: document.getElementById('task-tags').value.split(','),
        priority: document.getElementById('task-priority').value,
        isComplete: false, isPinned: false, content: []
    });
    State.saveTasks();
    UI.renderTasks();
    document.getElementById('task-title').value = '';
});

// Init
document.addEventListener('DOMContentLoaded', () => {
    State.loadTasks();
    document.getElementById('search-input').addEventListener('input', UI.renderTasks);
    document.getElementById('filter-priority').addEventListener('change', UI.renderTasks);
    document.getElementById('theme-toggle').addEventListener('click', () => {
        document.body.classList.toggle('dark-mode');
        document.body.classList.toggle('light-mode');
    });
});