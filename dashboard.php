<?php
require_once 'includes/session.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Dashboard - Task Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        * {
            font-family: 'Inter', sans-serif;
            transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }
        
        body.dark-mode {
            background: linear-gradient(135deg, #0F172A 0%, #1E293B 50%, #334155 100%);
        }
        
        .card {
            background: white;
            border: 1px solid #e5e7eb;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        
        .card:hover {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        body.dark-mode .card {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
        }
        
        body.dark-mode .card:hover {
            background: rgba(255, 255, 255, 0.12);
            box-shadow: 0 8px 12px rgba(0, 0, 0, 0.4);
        }
        
        .text-primary {
            color: #1f2937;
        }
        
        body.dark-mode .text-primary {
            color: #f9fafb;
        }
        
        .text-secondary {
            color: #6b7280;
        }
        
        body.dark-mode .text-secondary {
            color: #9ca3af;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
        
        .theme-toggle {
            background: white;
            border: 2px solid #e5e7eb;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        body.dark-mode .theme-toggle {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.2);
        }
        
        .theme-toggle:hover {
            transform: rotate(180deg);
            border-color: #667eea;
        }
        
        .input-field {
            background: white;
            border: 2px solid #e5e7eb;
            color: #1f2937;
        }
        
        .input-field:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        body.dark-mode .input-field {
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(255, 255, 255, 0.1);
            color: white;
        }
        
        body.dark-mode .input-field::placeholder {
            color: #9ca3af;
        }
        
        .custom-checkbox {
            appearance: none;
            width: 22px;
            height: 22px;
            border: 2px solid #d1d5db;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
        }
        
        .custom-checkbox:checked {
            background: #667eea;
            border-color: #667eea;
        }
        
        .custom-checkbox:checked::after {
            content: '✓';
            position: absolute;
            color: white;
            font-size: 14px;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }
        
        body.dark-mode .custom-checkbox {
            border-color: rgba(255, 255, 255, 0.3);
        }
        
        .filter-btn {
            background: white;
            border: 2px solid #e5e7eb;
            color: #6b7280;
            transition: all 0.2s ease;
        }
        
        .filter-btn:hover {
            border-color: #667eea;
            color: #667eea;
        }
        
        .filter-active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
            border-color: transparent !important;
            color: white !important;
        }
        
        body.dark-mode .filter-btn {
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.7);
        }
        
        .task-card {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            transition: all 0.3s ease;
        }
        
        .task-card:hover {
            background: white;
            border-color: #667eea;
            transform: translateX(4px);
        }
        
        body.dark-mode .task-card {
            background: rgba(255, 255, 255, 0.03);
            border-color: rgba(255, 255, 255, 0.1);
        }
        
        body.dark-mode .task-card:hover {
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(102, 126, 234, 0.5);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .animate-slide-down {
            animation: slideDown 0.5s ease-out;
        }
        
        .animate-fade-in {
            animation: fadeIn 0.3s ease-out;
        }
        
        ::-webkit-scrollbar {
            width: 10px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        body.dark-mode ::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
        }
        
        ::-webkit-scrollbar-thumb {
            background: #667eea;
            border-radius: 5px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #764ba2;
        }
    </style>
</head>
<body class="min-h-screen">
    <header class="card sticky top-0 z-50 animate-slide-down">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-tasks text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-xl sm:text-2xl font-bold text-primary">Task Manager</h1>
                        <p class="text-xs text-secondary hidden sm:block">Professional Task Organization</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-3">
                    <button id="themeToggle" class="theme-toggle rounded-xl shadow-md">
                        <i class="fas fa-sun text-xl text-yellow-500" id="themeIcon"></i>
                    </button>
                    
                    <div class="hidden sm:flex items-center space-x-3 card px-4 py-2 rounded-xl">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center">
                            <span class="text-white text-sm font-bold"><?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?></span>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-primary"><?php echo htmlspecialchars($_SESSION['username']); ?></p>
                            <p class="text-xs text-secondary">User</p>
                        </div>
                    </div>
                    
                    <a href="auth/logout.php" 
                       class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-xl transition-all shadow-md text-sm font-medium">
                        <i class="fas fa-sign-out-alt"></i>
                        <span class="hidden sm:inline ml-2">Logout</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 max-w-7xl">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6 animate-slide-down">
            <div class="stat-card rounded-xl p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm opacity-90 mb-1">Total Tasks</p>
                        <h3 class="text-3xl font-bold" id="totalTasksCount">0</h3>
                    </div>
                    <div class="w-14 h-14 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-tasks text-2xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="stat-card rounded-xl p-6 text-white" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm opacity-90 mb-1">Pending</p>
                        <h3 class="text-3xl font-bold" id="pendingTasksCount">0</h3>
                    </div>
                    <div class="w-14 h-14 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-clock text-2xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="stat-card rounded-xl p-6 text-white" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm opacity-90 mb-1">Completed</p>
                        <h3 class="text-3xl font-bold" id="completedTasksCount">0</h3>
                    </div>
                    <div class="w-14 h-14 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-check-circle text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="card rounded-xl p-6 mb-6 animate-fade-in">
            <div class="flex items-center mb-4">
                <i class="fas fa-plus-circle text-indigo-600 text-2xl mr-3"></i>
                <h2 class="text-xl font-bold text-primary">Add New Task</h2>
            </div>
            
            <div id="taskMessage" class="hidden mb-4"></div>
            
            <form id="addTaskForm" class="space-y-3 sm:space-y-0 sm:flex sm:gap-3">
                <input type="text" 
                       id="taskTitle" 
                       name="title" 
                       placeholder="Task title" 
                       required
                       class="flex-1 px-4 py-3 input-field rounded-xl text-sm sm:text-base">
                
                <input type="text" 
                       id="taskDescription" 
                       name="description" 
                       placeholder="Description (optional)" 
                       class="flex-1 px-4 py-3 input-field rounded-xl text-sm sm:text-base">
                
                <button type="submit" 
                        class="w-full sm:w-auto btn-primary text-white px-6 py-3 rounded-xl font-semibold whitespace-nowrap text-sm sm:text-base shadow-md">
                    <i class="fas fa-plus mr-2"></i>Add Task
                </button>
            </form>
        </div>

        <div class="card rounded-xl p-6 animate-fade-in">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
                <div class="flex items-center">
                    <i class="fas fa-list text-indigo-600 text-2xl mr-3"></i>
                    <h2 class="text-xl font-bold text-primary">My Tasks</h2>
                    <span id="taskCount" class="ml-3 bg-indigo-100 text-indigo-600 px-3 py-1 rounded-full text-sm font-medium">0</span>
                </div>
                
                <div class="flex flex-wrap gap-2 w-full sm:w-auto">
                    <button onclick="filterTasks('all')" data-filter="all"
                            class="filter-btn filter-active flex-1 sm:flex-none px-4 py-2 rounded-lg font-medium text-sm">
                        <i class="fas fa-list mr-2"></i>All
                    </button>
                    <button onclick="filterTasks('pending')" data-filter="pending"
                            class="filter-btn flex-1 sm:flex-none px-4 py-2 rounded-lg font-medium text-sm">
                        <i class="fas fa-clock mr-2"></i>Pending
                    </button>
                    <button onclick="filterTasks('completed')" data-filter="completed"
                            class="filter-btn flex-1 sm:flex-none px-4 py-2 rounded-lg font-medium text-sm">
                        <i class="fas fa-check mr-2"></i>Completed
                    </button>
                </div>
            </div>
            
            <div id="tasksList" class="space-y-3">
                <div class="text-center py-12">
                    <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600"></div>
                    <p class="text-secondary mt-4">Loading tasks...</p>
                </div>
            </div>
        </div>
    </div>

    <div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4 animate-fade-in">
        <div class="card rounded-2xl w-full max-w-md mx-4 overflow-hidden shadow-2xl">
            <div class="bg-gradient-to-r from-indigo-600 to-purple-600 p-6">
                <h3 class="text-2xl font-bold text-white flex items-center">
                    <i class="fas fa-edit mr-3"></i>Edit Task
                </h3>
            </div>
            
            <div class="p-6">
                <form id="editTaskForm" class="space-y-4">
                    <input type="hidden" id="editTaskId">
                    
                    <div>
                        <label class="block text-sm font-semibold mb-2 text-primary">Task Title</label>
                        <input type="text" 
                               id="editTaskTitle" 
                               required
                               class="w-full px-4 py-3 input-field rounded-xl">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold mb-2 text-primary">Description</label>
                        <textarea id="editTaskDescription" 
                                  rows="3"
                                  class="w-full px-4 py-3 input-field rounded-xl resize-none"></textarea>
                    </div>
                    
                    <div class="flex gap-3 pt-4">
                        <button type="submit" 
                                class="flex-1 btn-primary text-white py-3 px-4 rounded-xl font-semibold shadow-md">
                            <i class="fas fa-save mr-2"></i>Save Changes
                        </button>
                        <button type="button" 
                                onclick="closeEditModal()" 
                                class="flex-1 bg-gray-500 hover:bg-gray-600 text-white py-3 px-4 rounded-xl font-semibold transition-colors">
                            <i class="fas fa-times mr-2"></i>Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
    <script>
        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = document.getElementById('themeIcon');
        const body = document.body;

        const currentTheme = localStorage.getItem('theme') || 'light';
        if (currentTheme === 'dark') {
            body.classList.add('dark-mode');
            themeIcon.classList.remove('fa-sun');
            themeIcon.classList.add('fa-moon');
            themeIcon.classList.remove('text-yellow-500');
            themeIcon.classList.add('text-indigo-400');
        }

        themeToggle.addEventListener('click', () => {
            body.classList.toggle('dark-mode');
            
            if (body.classList.contains('dark-mode')) {
                themeIcon.classList.remove('fa-sun');
                themeIcon.classList.add('fa-moon');
                themeIcon.classList.remove('text-yellow-500');
                themeIcon.classList.add('text-indigo-400');
                localStorage.setItem('theme', 'dark');
            } else {
                themeIcon.classList.remove('fa-moon');
                themeIcon.classList.add('fa-sun');
                themeIcon.classList.remove('text-indigo-400');
                themeIcon.classList.add('text-yellow-500');
                localStorage.setItem('theme', 'light');
            }
        });
    </script>
</body>
</html>
