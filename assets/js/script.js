
const API_URL = "api/tasks.php";

const taskForm = document.getElementById("taskForm");
const taskList = document.getElementById("taskList");

// Mengambil dan menampilkan daftar tugas
async function loadTasks() {
    try {
        const response = await fetch(API_URL);
        const tasks = await response.json();

        taskList.replaceChildren();

        if (!response.ok) {
            throw new Error("Gagal mengambil data tugas");
        }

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

            card.append(
                title,
                description,
                category,
                priority,
                deadline,
                status
            );

            taskList.appendChild(card);
        });

    } catch (error) {
        taskList.textContent = "Gagal memuat tugas: " + error.message;
    }
}

// Menambahkan tugas baru
taskForm.addEventListener("submit", async function(event) {
    event.preventDefault();

    const taskData = {
        title: document.getElementById("title").value.trim(),
        description: document.getElementById("description").value,
        category: document.getElementById("category").value,
        priority: document.getElementById("priority").value,
        deadline: document.getElementById("deadline").value,
        status: "Belum Dikerjakan"
    };

    if (!taskData.title) {
        alert("Judul tugas wajib diisi!");
        return;
    }

    try {
        const response = await fetch(API_URL, {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(taskData)
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || "Gagal menambahkan tugas");
        }

        alert(result.message);

        taskForm.reset();
        loadTasks();

    } catch (error) {
        alert("Terjadi kesalahan: " + error.message);
    }
});

// Memuat tugas saat halaman dibuka
loadTasks();
