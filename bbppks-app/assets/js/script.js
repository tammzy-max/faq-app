document.addEventListener("DOMContentLoaded", function () {
  // 1. NAVIGASI MENU ACTIVE
  const navItems = document.querySelectorAll(".nav-item");
  navItems.forEach((item) => {
    item.addEventListener("click", function (e) {
      e.preventDefault();
      navItems.forEach((nav) => nav.classList.remove("active"));
      this.classList.add("active");
    });
  });

  // 2. KELOLA & REGISTRASI AKUN
  const userWidget = document.getElementById("userWidget");
  const accountModal = document.getElementById("accountModal");
  const closeModal = document.getElementById("closeModal");
  const accountList = document.getElementById("accountList");

  const userNameElem = document.getElementById("userName");
  const userRoleElem = document.getElementById("userRole");
  const userAvatarElem = document.getElementById("userAvatar");

  const toggleAddBtn = document.getElementById("toggleAddBtn");
  const addAccountForm = document.getElementById("addAccountForm");
  const cancelAddBtn = document.getElementById("cancelAddBtn");
  const saveAccBtn = document.getElementById("saveAccBtn");

  const newAccName = document.getElementById("newAccName");
  const newAccEmail = document.getElementById("newAccEmail");
  const newAccUsername = document.getElementById("newAccUsername");
  const newAccRole = document.getElementById("newAccRole");

  // Buka / Tutup Modal
  if (userWidget && accountModal) {
    userWidget.addEventListener("click", () =>
      accountModal.classList.add("show"),
    );
  }

  function resetFormAndHideModal() {
    accountModal.classList.remove("show");
    addAccountForm.classList.remove("active");
    toggleAddBtn.style.display = "block";
    newAccName.value = "";
    newAccEmail.value = "";
    newAccUsername.value = "";
  }

  if (closeModal) closeModal.addEventListener("click", resetFormAndHideModal);
  window.addEventListener("click", (e) => {
    if (e.target === accountModal) resetFormAndHideModal();
  });

  // Switch/Pilih Akun
  function attachAccountClickEvent(item) {
    item.addEventListener("click", function () {
      const name = this.getAttribute("data-name");
      const role = this.getAttribute("data-role");
      const avatar = this.getAttribute("data-avatar");

      userNameElem.textContent = name;
      userRoleElem.textContent = role;
      userAvatarElem.textContent = avatar;

      document.querySelectorAll(".account-item").forEach((acc) => {
        acc.classList.remove("active");
        const badge = acc.querySelector(".active-badge");
        if (badge) badge.remove();
      });

      this.classList.add("active");
      this.insertAdjacentHTML(
        "beforeend",
        '<span class="active-badge">Aktif</span>',
      );

      resetFormAndHideModal();
    });
  }

  document.querySelectorAll(".account-item").forEach(attachAccountClickEvent);

  if (toggleAddBtn) {
    toggleAddBtn.addEventListener("click", () => {
      addAccountForm.classList.add("active");
      toggleAddBtn.style.display = "none";
    });
  }

  if (cancelAddBtn)
    cancelAddBtn.addEventListener("click", resetFormAndHideModal);

  function createAccountDOM(name, email, username, role) {
    const avatarLetter = name.charAt(0).toUpperCase();

    const newAccItem = document.createElement("div");
    newAccItem.className = "account-item";
    newAccItem.setAttribute("data-name", name);
    newAccItem.setAttribute("data-email", email);
    newAccItem.setAttribute("data-username", username);
    newAccItem.setAttribute("data-role", role);
    newAccItem.setAttribute("data-avatar", avatarLetter);

    newAccItem.innerHTML = `
            <div class="avatar bg-emerald">${avatarLetter}</div>
            <div class="user-info">
                <span class="user-name">${name}</span>
                <span class="user-email">${email} (@${username})</span>
            </div>
        `;

    attachAccountClickEvent(newAccItem);
    accountList.appendChild(newAccItem);
  }

  // Simpan Akun Baru (Disimpan di LocalStorage)
  if (saveAccBtn) {
    saveAccBtn.addEventListener("click", function () {
      const nameVal = newAccName.value.trim();
      const emailVal = newAccEmail.value.trim();
      const usernameVal = newAccUsername.value.trim();
      const roleVal = newAccRole.value;

      if (!nameVal || !emailVal || !usernameVal) {
        alert("Mohon isi Nama, Email, dan Username!");
        return;
      }

      createAccountDOM(nameVal, emailVal, usernameVal, roleVal);
      saveAccountToLocalStorage({
        name: nameVal,
        email: emailVal,
        username: usernameVal,
        role: roleVal,
      });

      resetFormAndHideModal();
      alert(`Akun @${usernameVal} berhasil didaftarkan!`);
    });
  }

  function saveAccountToLocalStorage(accountData) {
    let savedAccounts =
      JSON.parse(localStorage.getItem("bbppks_accounts")) || [];
    savedAccounts.push(accountData);
    localStorage.setItem("bbppks_accounts", JSON.stringify(savedAccounts));
  }

  function loadAccountsFromLocalStorage() {
    let savedAccounts =
      JSON.parse(localStorage.getItem("bbppks_accounts")) || [];
    savedAccounts.forEach((acc) => {
      createAccountDOM(acc.name, acc.email, acc.username, acc.role);
    });
  }

  loadAccountsFromLocalStorage();

  // 3. FITUR HAPUS ITEM (Jadwal/Peserta)
  const deleteButtons = document.querySelectorAll(".delete-btn");
  deleteButtons.forEach((button) => {
    button.addEventListener("click", function () {
      const itemToDelete =
        this.closest(".schedule-item") || this.closest(".user-item");
      if (itemToDelete && confirm("Yakin ingin menghapus item ini?")) {
        itemToDelete.style.transition = "all 0.3s ease";
        itemToDelete.style.opacity = "0";
        itemToDelete.style.transform = "scale(0.9)";
        setTimeout(() => itemToDelete.remove(), 300);
      }
    });
  });
});
