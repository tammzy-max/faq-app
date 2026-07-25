let allFaqs = [];
let faqModal;

document.addEventListener("DOMContentLoaded", () => {
  faqModal = new bootstrap.Modal(document.getElementById("faqModal"));
  loadFaqs();

  document.getElementById("searchInput").addEventListener("input", filterFaqs);
  document
    .getElementById("categoryFilter")
    .addEventListener("change", filterFaqs);
  document
    .getElementById("faqForm")
    .addEventListener("submit", handleFormSubmit);
});

async function loadFaqs() {
  try {
    const response = await fetch("api.php");
    allFaqs = await response.json();
    renderTable(allFaqs);
  } catch (error) {
    console.error("Gagal memuat data:", error);
  }
}

function renderTable(data) {
  const tableBody = document.getElementById("faqTableBody");
  tableBody.innerHTML = "";

  if (data.length === 0) {
    tableBody.innerHTML = `
      <tr>
        <td colspan="4" class="text-center py-4 text-muted">
          <i class="bi bi-inbox fs-3 d-block mb-2"></i> Tidak ada data FAQ.
        </td>
      </tr>
    `;
    return;
  }

  data.forEach((item, index) => {
    const row = document.createElement("tr");
    row.innerHTML = `
      <td>${index + 1}</td>
      <td class="fw-semibold text-light">
        ${item.question}
        <i class="bi bi-chevron-down ms-2 toggle-icon fs-6" onclick="toggleAnswer(${item.id}, this)"></i>
      </td>
      <td><span class="badge bg-secondary opacity-75">${item.category}</span></td>
      <td class="text-center">
        <button class="btn btn-sm btn-outline-info me-1" onclick="openEditModal(${item.id})">
          <i class="bi bi-pencil-square"></i>
        </button>
        <button class="btn btn-sm btn-outline-danger" onclick="deleteFaq(${item.id})">
          <i class="bi bi-trash"></i>
        </button>
      </td>
    `;

    const answerRow = document.createElement("tr");
    answerRow.id = `answer-${item.id}`;
    answerRow.className = "faq-answer-row";
    answerRow.innerHTML = `
      <td colspan="4">
        <div class="faq-answer-content">
          <i class="bi bi-chat-left-text me-2 text-info"></i> ${item.answer}
        </div>
      </td>
    `;

    tableBody.appendChild(row);
    tableBody.appendChild(answerRow);
  });
}

function toggleAnswer(id, iconElement) {
  const answerRow = document.getElementById(`answer-${id}`);
  const isVisible = answerRow.style.display === "table-row";

  if (isVisible) {
    answerRow.style.display = "none";
    iconElement.classList.remove("rotate");
  } else {
    answerRow.style.display = "table-row";
    iconElement.classList.add("rotate");
  }
}

function filterFaqs() {
  const searchVal = document.getElementById("searchInput").value.toLowerCase();
  const categoryVal = document.getElementById("categoryFilter").value;

  const filtered = allFaqs.filter((item) => {
    const matchesSearch =
      item.question.toLowerCase().includes(searchVal) ||
      item.answer.toLowerCase().includes(searchVal);
    const matchesCategory =
      categoryVal === "ALL" || item.category === categoryVal;
    return matchesSearch && matchesCategory;
  });

  renderTable(filtered);
}

function openAddModal() {
  document.getElementById("modalTitle").innerText = "Tambah FAQ";
  document.getElementById("faqId").value = "";
  document.getElementById("faqForm").reset();
  faqModal.show();
}

function openEditModal(id) {
  const item = allFaqs.find((f) => f.id == id);
  if (!item) return;

  document.getElementById("modalTitle").innerText = "Edit FAQ";
  document.getElementById("faqId").value = item.id;
  document.getElementById("faqQuestion").value = item.question;
  document.getElementById("faqAnswer").value = item.answer;
  document.getElementById("faqCategory").value = item.category;

  faqModal.show();
}

async function handleFormSubmit(e) {
  e.preventDefault();

  const id = document.getElementById("faqId").value;
  const payload = {
    id: id || null,
    question: document.getElementById("faqQuestion").value,
    answer: document.getElementById("faqAnswer").value,
    category: document.getElementById("faqCategory").value,
  };

  try {
    const response = await fetch("api.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(payload),
    });

    const result = await response.json();
    if (result.status === "success") {
      faqModal.hide();
      loadFaqs();
    } else {
      alert(result.message);
    }
  } catch (err) {
    console.error("Gagal menyimpan data:", err);
  }
}

async function deleteFaq(id) {
  if (!confirm("Apakah Anda yakin ingin menghapus FAQ ini?")) return;

  try {
    const response = await fetch("api.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ action: "delete", id: id }),
    });

    const result = await response.json();
    if (result.status === "success") {
      loadFaqs();
    } else {
      alert(result.message);
    }
  } catch (err) {
    console.error("Gagal menghapus data:", err);
  }
}
