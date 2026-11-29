
const API_URL = "api/tasks.php";

const taskForm = document.getElementById("taskForm");
const taskList = document.getElementById("taskList");

const submitButton = taskForm.querySelector('button[type="submit"]');

let editingTaskId = null;

// Menambahkan pilihan status secara otomatis
const statusSelect = document.createElement("select");
statusSelect.id = "status";

const statusOptions = [
    "Belum Dikerjakan",
    "Sedang Dikerjakan",
    "Selesai"
];

statusOptions.forEach(status => {
    const option = document.createElement("option");
    option.value = status;
    option.textContent = status;
    statusSelect.appendChild(option);
});

const deadlineInput = document.getElementById("deadline");
taskForm.insertBefore(statusSelect, deadlineInput);

// Tombol batal edit
const cancelButton = document.createElement("button");
cancelButton.type = "button";
cancelButton.textContent = "Batal Edit";
cancelButton.style.display = "none";
cancelButton.style.marginTop = "10px";

taskForm.appendChild(cancelButton);


// Mengambil dan menampilkan daftar tugas
async function loadTasks() {
    try {
        const response = await fetch(API_URL);
        const tasks = await response.json();

        if (!response.ok) {
            throw new Error("Gagal mengambil data tugas");
        }

        taskList.replaceChildren();

        if (tasks.length === 0) {
            taskList.textContent = "Belum ada tugas.";
            return;
        }

        tasks.forEach(task => {
            const card = document.createElement("div");
            const title = document.createElement("h3");
            const description = document.createElement("p");
            const category = document.createElement("p");
            const priority = document.createElement("p");
            const deadline = document.createElement("p");
            const status = document.createElement("p");

            title.textContent = task.title;
            description.textContent = task.description || "-";
            category.textContent = "Kategori: " + (task.category || "-");
            priority.textContent = "Prioritas: " + task.priority;
            deadline.textContent = "Deadline: " + (task.deadline || "-");
            status.textContent = "Status: " + task.status;

            card.style.padding = "15px";
            card.style.marginBottom = "15px";
            card.style.border = "1px solid #ddd";
            card.style.borderRadius = "8px";

            // Tombol edit
            const editButton = document.createElement("button");
            editButton.textContent = "Edit";
            editButton.type = "button";
            editButton.style.marginRight = "10px";

            editButton.addEventListener("click", () => {
                editTask(task);
            });

            // Tombol hapus
            const deleteButton = document.createElement("button");
            deleteButton.textContent = "Hapus";
            deleteButton.type = "button";

            deleteButton.addEventListener("click", () => {
                deleteTask(task.id);
            });

            card.append(
                title,
                description,
                category,
                priority,
                deadline,
                status,
                editButton,
                deleteButton
            );

            taskList.appendChild(card);
        });

    } catch (error) {
        taskList.textContent = "Gagal memuat tugas: " + error.message;
    }
}


// Menambahkan atau memperbarui tugas
taskForm.addEventListener("submit", async function(event) {
    event.preventDefault();

    const taskData = {
        title: document.getElementById("title").value.trim(),
        description: document.getElementById("description").value,
        category: document.getElementById("category").value,
        priority: document.getElementById("priority").value,
        deadline: document.getElementById("deadline").value,
        status: statusSelect.value
    };

    if (!taskData.title) {
        alert("Judul tugas wajib diisi!");
        return;
    }

    const isEditing = editingTaskId !== null;

    const requestURL = isEditing
        ? `${API_URL}?id=${editingTaskId}`
        : API_URL;

    try {
        const response = await fetch(requestURL, {
            method: isEditing ? "PUT" : "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(taskData)
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || "Gagal menyimpan tugas");
        }

        alert(result.message);

        resetForm();
        loadTasks();

    } catch (error) {
        alert("Terjadi kesalahan: " + error.message);
    }
});


// Mengisi formulir untuk mengedit tugas
function editTask(task) {
    editingTaskId = task.id;

    document.getElementById("title").value = task.title;
    document.getElementById("description").value = task.description || "";
    document.getElementById("category").value = task.category || "";
    document.getElementById("priority").value = task.priority;
    document.getElementById("deadline").value = task.deadline || "";
    statusSelect.value = task.status;

    submitButton.textContent = "Simpan Perubahan";
    cancelButton.style.display = "block";

    document.querySelector(".task-form").scrollIntoView({
        behavior: "smooth"
    });
}


// Membatalkan mode edit
function resetForm() {
    editingTaskId = null;

    taskForm.reset();

    submitButton.textContent = "Tambah Tugas";
    cancelButton.style.display = "none";

    statusSelect.value = "Belum Dikerjakan";
}

cancelButton.addEventListener("click", resetForm);


// Menghapus tugas
async function deleteTask(id) {
    const confirmation = confirm("Yakin ingin menghapus tugas ini?");

    if (!confirmation) {
        return;
    }

    try {
        const response = await fetch(`${API_URL}?id=${id}`, {
            method: "DELETE"
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || "Gagal menghapus tugas");
        }

        alert(result.message);

        loadTasks();

    } catch (error) {
        alert("Terjadi kesalahan: " + error.message);
    }
}


// Memuat tugas saat halaman dibuka
loadTasks();
