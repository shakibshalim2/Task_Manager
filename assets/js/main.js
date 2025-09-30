let currentFilter = 'all';
let allTasks = [];

document.addEventListener('DOMContentLoaded', () => {
    console.log('Page loaded, fetching tasks...');
    loadTasks();
});

document.getElementById('addTaskForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData(e.target);
    const submitBtn = e.target.querySelector('button[type="submit"]');
    const originalHTML = submitBtn.innerHTML;
    
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Adding...';
    
    try {
        const response = await fetch('tasks/create.php', {
            method: 'POST',
            body: formData
        });
        const data = await response.json();
        
        showMessage(data.success, data.message);
        
        if (data.success) {
            e.target.reset();
            loadTasks(); 
        }
    } catch (error) {
        console.error('Error:', error);
        showMessage(false, 'An error occurred');
    } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalHTML;
    }
});

async function loadTasks() {
    try {
        const response = await fetch('tasks/fetch.php');
        const data = await response.json();
        
        console.log('Fetch response:', data);
        
        if (data.success) {
            allTasks = data.data;
            console.log('All tasks loaded:', allTasks);
            
            updateStats(allTasks);
            
            displayTasks(allTasks);
        } else {
            console.error('Failed to load tasks:', data.message);
            document.getElementById('tasksList').innerHTML = 
                '<div class="text-center py-12"><i class="fas fa-exclamation-triangle text-red-500 text-4xl mb-4"></i><p class="text-red-500">Failed to load tasks</p></div>';
            updateStats([]);
        }
    } catch (error) {
        console.error('Error loading tasks:', error);
        document.getElementById('tasksList').innerHTML = 
            '<div class="text-center py-12"><i class="fas fa-exclamation-triangle text-red-500 text-4xl mb-4"></i><p class="text-red-500">Error loading tasks</p></div>';
        updateStats([]);
    }
}

function updateStats(tasks) {
    console.log('Updating stats with tasks:', tasks);
    
    const total = tasks.length || 0;
    const pending = tasks.filter(t => t.status === 'pending').length || 0;
    const completed = tasks.filter(t => t.status === 'completed').length || 0;
    
    console.log('Stats calculated - Total:', total, 'Pending:', pending, 'Completed:', completed);
    
    const totalEl = document.getElementById('totalTasksCount');
    const pendingEl = document.getElementById('pendingTasksCount');
    const completedEl = document.getElementById('completedTasksCount');
    
    if (totalEl) {
        totalEl.textContent = total;
        console.log('Total tasks count updated to:', total);
    } else {
        console.error('totalTasksCount element not found!');
    }
    
    if (pendingEl) {
        pendingEl.textContent = pending;
        console.log('Pending tasks count updated to:', pending);
    } else {
        console.error('pendingTasksCount element not found!');
    }
    
    if (completedEl) {
        completedEl.textContent = completed;
        console.log('Completed tasks count updated to:', completed);
    } else {
        console.error('completedTasksCount element not found!');
    }
}

function displayTasks(tasks) {
    const tasksList = document.getElementById('tasksList');
    const isDarkMode = document.body.classList.contains('dark-mode');
    
    if (tasks.length === 0) {
        tasksList.innerHTML = `
            <div class="text-center py-12">
                <i class="fas fa-clipboard-list ${isDarkMode ? 'text-gray-600' : 'text-gray-300'} text-6xl mb-4"></i>
                <p class="${isDarkMode ? 'text-gray-400' : 'text-gray-500'} text-lg">No tasks yet</p>
                <p class="${isDarkMode ? 'text-gray-500' : 'text-gray-400'} text-sm mt-2">Create your first task above!</p>
            </div>
        `;
        updateTaskCount(0);
        return;
    }
    
    let filteredTasks = tasks;
    if (currentFilter !== 'all') {
        filteredTasks = tasks.filter(task => task.status === currentFilter);
    }
    
    updateTaskCount(filteredTasks.length);
    
    if (filteredTasks.length === 0) {
        tasksList.innerHTML = `
            <div class="text-center py-12">
                <i class="fas fa-filter ${isDarkMode ? 'text-gray-600' : 'text-gray-300'} text-6xl mb-4"></i>
                <p class="${isDarkMode ? 'text-gray-400' : 'text-gray-500'} text-lg">No ${currentFilter} tasks</p>
            </div>
        `;
        return;
    }
    
    tasksList.innerHTML = filteredTasks.map(task => `
        <div class="task-card rounded-xl p-4 animate-fade-in">
            <div class="flex items-start gap-4">
                <input type="checkbox" 
                       ${task.status === 'completed' ? 'checked' : ''} 
                       onchange="toggleTask(${task.id})"
                       class="custom-checkbox mt-1 flex-shrink-0">
                
                <div class="flex-1 min-w-0">
                    <h3 class="font-semibold text-primary text-sm sm:text-base break-words ${task.status === 'completed' ? 'line-through opacity-50' : ''}">
                        ${escapeHtml(task.title)}
                    </h3>
                    ${task.description ? `<p class="text-secondary text-xs sm:text-sm mt-1 break-words ${task.status === 'completed' ? 'line-through opacity-50' : ''}">${escapeHtml(task.description)}</p>` : ''}
                    <div class="flex items-center gap-4 mt-3">
                        <span class="text-xs text-secondary flex items-center">
                            <i class="far fa-clock mr-1"></i>${formatDate(task.created_at)}
                        </span>
                        <span class="px-3 py-1 rounded-full text-xs font-medium ${task.status === 'completed' ? 'bg-green-100 text-green-600' : 'bg-yellow-100 text-yellow-600'}">
                            <i class="fas ${task.status === 'completed' ? 'fa-check' : 'fa-clock'} mr-1"></i>
                            ${task.status}
                        </span>
                    </div>
                </div>
                
                <div class="flex gap-2 flex-shrink-0">
                    <button onclick='openEditModal(${task.id}, ${JSON.stringify(escapeHtml(task.title))}, ${JSON.stringify(escapeHtml(task.description || ''))}, "${task.status}")' 
                            class="text-blue-600 hover:bg-blue-50 w-10 h-10 rounded-lg transition-all flex items-center justify-center" 
                            title="Edit">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button onclick="deleteTask(${task.id})" 
                            class="text-red-600 hover:bg-red-50 w-10 h-10 rounded-lg transition-all flex items-center justify-center" 
                            title="Delete">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        </div>
    `).join('');
}

function updateTaskCount(count) {
    const taskCountEl = document.getElementById('taskCount');
    if (taskCountEl) {
        taskCountEl.textContent = count;
    }
}

async function toggleTask(taskId) {
    const formData = new FormData();
    formData.append('id', taskId);
    
    try {
        const response = await fetch('tasks/toggle.php', {
            method: 'POST',
            body: formData
        });
        const data = await response.json();
        
        if (data.success) {
            loadTasks(); 
        } else {
            showMessage(false, data.message);
        }
    } catch (error) {
        console.error('Error:', error);
        showMessage(false, 'An error occurred');
    }
}

async function deleteTask(taskId) {
    if (!confirm('Are you sure you want to delete this task?')) {
        return;
    }
    
    const formData = new FormData();
    formData.append('id', taskId);
    
    try {
        const response = await fetch('tasks/delete.php', {
            method: 'POST',
            body: formData
        });
        const data = await response.json();
        
        showMessage(data.success, data.message);
        
        if (data.success) {
            loadTasks();
        }
    } catch (error) {
        console.error('Error:', error);
        showMessage(false, 'An error occurred');
    }
}

function openEditModal(id, title, description, status) {
    document.getElementById('editTaskId').value = id;
    document.getElementById('editTaskTitle').value = title;
    document.getElementById('editTaskDescription').value = description;
    document.getElementById('editModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
}

document.getElementById('editTaskForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const formData = new FormData();
    formData.append('id', document.getElementById('editTaskId').value);
    formData.append('title', document.getElementById('editTaskTitle').value);
    formData.append('description', document.getElementById('editTaskDescription').value);
    
    const submitBtn = e.target.querySelector('button[type="submit"]');
    const originalHTML = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Saving...';
    
    try {
        const response = await fetch('tasks/update.php', {
            method: 'POST',
            body: formData
        });
        const data = await response.json();
        
        showMessage(data.success, data.message);
        
        if (data.success) {
            closeEditModal();
            loadTasks(); 
        }
    } catch (error) {
        console.error('Error:', error);
        showMessage(false, 'An error occurred');
    } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalHTML;
    }
});

function filterTasks(filter) {
    currentFilter = filter;
    
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.classList.remove('filter-active');
    });
    
    const activeBtn = document.querySelector(`[data-filter="${filter}"]`);
    if (activeBtn) {
        activeBtn.classList.add('filter-active');
    }
    
    displayTasks(allTasks);
}

function showMessage(success, message) {
    const messageDiv = document.getElementById('taskMessage');
    messageDiv.className = `px-4 py-3 rounded-xl mb-4 border-l-4 animate-fade-in ${success ? 'bg-green-50 border-green-500 text-green-700' : 'bg-red-50 border-red-500 text-red-700'}`;
    messageDiv.innerHTML = `
        <div class="flex items-center">
            <i class="fas ${success ? 'fa-check-circle' : 'fa-exclamation-circle'} mr-2"></i>
            <span>${message}</span>
        </div>
    `;
    messageDiv.classList.remove('hidden');
    
    setTimeout(() => {
        messageDiv.classList.add('hidden');
    }, 3000);
}

function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function formatDate(dateString) {
    const date = new Date(dateString);
    const now = new Date();
    const diffTime = Math.abs(now - date);
    const diffDays = Math.floor(diffTime / (1000 * 60 * 60 * 24));
    
    if (diffDays === 0) return 'Today';
    if (diffDays === 1) return 'Yesterday';
    if (diffDays < 7) return `${diffDays}d ago`;
    
    return date.toLocaleDateString('en-US', { 
        month: 'short', 
        day: 'numeric'
    });
}

document.getElementById('editModal').addEventListener('click', (e) => {
    if (e.target.id === 'editModal') {
        closeEditModal();
    }
});

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeEditModal();
});
