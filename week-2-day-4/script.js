
// Get HTML elements using querySelector
const taskInput = document.querySelector("#taskInput");
const addButton = document.querySelector("#addTask");
const taskList = document.querySelector("#taskList");
const taskCount = document.querySelector("#taskCount");

// Store tasks in an array
let tasks = JSON.parse(localStorage.getItem("tasks")) || [];

// Save tasks to localStorage
const saveTasks = () => {
    localStorage.setItem("tasks", JSON.stringify(tasks));
};

// Update task count
const updateTaskCount = () => {
    const completed = tasks.filter(task => task.completed).length;

    taskCount.textContent =
        `${tasks.length} tasks | ${completed} completed`;
};

// Display tasks on the page
const displayTasks = () => {
    taskList.innerHTML = "";

    tasks.forEach(task => {
        const li = document.createElement("li");
        li.dataset.id = task.id;

        if (task.completed) {
            li.classList.add("completed");
        }

        const taskText = document.createElement("span");
        taskText.classList.add("task-text");
        taskText.textContent = task.text;

        const actions = document.createElement("div");
        actions.classList.add("task-actions");

        const completeButton = document.createElement("button");
        completeButton.textContent =
            task.completed ? "Undo" : "Complete";
        completeButton.classList.add("complete-btn");
        completeButton.dataset.action = "complete";

        const deleteButton = document.createElement("button");
        deleteButton.textContent = "Delete";
        deleteButton.classList.add("delete-btn");
        deleteButton.dataset.action = "delete";

        actions.appendChild(completeButton);
        actions.appendChild(deleteButton);

        li.appendChild(taskText);
        li.appendChild(actions);

        taskList.appendChild(li);
    });

    updateTaskCount();
};

// Add a new task
const addTask = () => {
    const text = taskInput.value.trim();

    if (text === "") {
        alert("Please enter a task!");
        return;
    }

    const newTask = {
        id: Date.now(),
        text: text,
        completed: false
    };

    tasks.push(newTask);

    saveTasks();
    displayTasks();

    taskInput.value = "";
    taskInput.focus();
};

// Event listener for Add button
addButton.addEventListener("click", addTask);

// Allow Enter key to add tasks
taskInput.addEventListener("keydown", event => {
    if (event.key === "Enter") {
        addTask();
    }
});

// Event delegation for Complete and Delete buttons
taskList.addEventListener("click", event => {
    const button = event.target.closest("button");

    if (!button) return;

    const li = button.closest("li");
    if (!li) return;

    const taskId = Number(li.dataset.id);
    const action = button.dataset.action;

    if (action === "complete") {
        const task = tasks.find(item => item.id === taskId);

        if (task) {
            task.completed = !task.completed;
        }
    }

    if (action === "delete") {
        tasks = tasks.filter(item => item.id !== taskId);
    }

    saveTasks();
    displayTasks();
});

// Restore saved tasks when page loads
displayTasks();
