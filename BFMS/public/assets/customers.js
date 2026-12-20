document.addEventListener("DOMContentLoaded", function () {
    const addModal = document.getElementById("add-customer-modal");
    const editModal = document.getElementById("edit-customer-modal");
    const deleteModal = document.getElementById("delete-customer-modal");

    const openAddCustomerModal = document.getElementById(
        "open-add-customer-modal",
    );
    const closeAddCustomerModal = document.getElementById(
        "close-add-customer-modal",
    );
    const cancelAddCustomer = document.getElementById("cancel-add-customer");
    const addOverlay = document.getElementById("add-customer-overlay");

    const closeEditCustomerModal = document.getElementById(
        "close-edit-customer-modal",
    );
    const cancelEditCustomer = document.getElementById("cancel-edit-customer");
    const editOverlay = document.getElementById("edit-customer-overlay");
    const editForm = document.getElementById("edit-customer-form");

    const closeDeleteCustomerModal = document.getElementById(
        "cancel-delete-customer",
    );
    const deleteOverlay = document.getElementById("delete-customer-overlay");
    const deleteForm = document.getElementById("delete-customer-form");
    const deleteCustomerName = document.getElementById("delete-customer-name");

    const searchInput = document.getElementById("customer-search");
    const statusFilter = document.getElementById("customer-status-filter");
    const clearFiltersBtn = document.getElementById("clear-customer-filters");
    const visibleCount = document.getElementById("visible-customer-count");
    const noResults = document.getElementById("no-customer-results");

    const rows = [...document.querySelectorAll(".customer-row")];
    const cards = [...document.querySelectorAll(".customer-card")];

    function openModal(modal) {
        if (!modal) return;
        modal.classList.remove("hidden");
        modal.classList.add("flex");
        document.body.style.overflow = "hidden";
    }

    function closeModal(modal) {
        if (!modal) return;
        modal.classList.add("hidden");
        modal.classList.remove("flex");
        document.body.style.overflow = "";
    }

    function closeAllModals() {
        closeModal(addModal);
        closeModal(editModal);
        closeModal(deleteModal);
    }

    if (openAddCustomerModal) {
        openAddCustomerModal.addEventListener("click", () =>
            openModal(addModal),
        );
    }

    if (closeAddCustomerModal) {
        closeAddCustomerModal.addEventListener("click", () =>
            closeModal(addModal),
        );
    }

    if (cancelAddCustomer) {
        cancelAddCustomer.addEventListener("click", () => closeModal(addModal));
    }

    if (addOverlay) {
        addOverlay.addEventListener("click", () => closeModal(addModal));
    }

    if (closeEditCustomerModal) {
        closeEditCustomerModal.addEventListener("click", () =>
            closeModal(editModal),
        );
    }

    if (cancelEditCustomer) {
        cancelEditCustomer.addEventListener("click", () =>
            closeModal(editModal),
        );
    }

    if (editOverlay) {
        editOverlay.addEventListener("click", () => closeModal(editModal));
    }

    if (closeDeleteCustomerModal) {
        closeDeleteCustomerModal.addEventListener("click", () =>
            closeModal(deleteModal),
        );
    }

    if (deleteOverlay) {
        deleteOverlay.addEventListener("click", () => closeModal(deleteModal));
    }

    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape") {
            closeAllModals();
        }
    });

    function applyCustomerFilters() {
        const query = (searchInput?.value || "").trim().toLowerCase();
        const selectedStatus = statusFilter?.value || "";
        let visible = 0;

        [...rows, ...cards].forEach((element) => {
            const name = (element.dataset.name || "").toLowerCase();
            const email = (element.dataset.email || "").toLowerCase();
            const phone = (element.dataset.phone || "").toLowerCase();
            const status = element.dataset.status || "";

            const matchesQuery =
                !query ||
                name.includes(query) ||
                email.includes(query) ||
                phone.includes(query);
            const matchesStatus = !selectedStatus || status === selectedStatus;
            const shouldShow = matchesQuery && matchesStatus;

            element.style.display = shouldShow ? "" : "none";
            if (shouldShow) visible++;
        });

        if (visibleCount) {
            visibleCount.textContent = visible;
        }

        if (noResults) {
            noResults.classList.toggle("hidden", visible !== 0);
        }
    }

    if (searchInput) {
        searchInput.addEventListener("input", applyCustomerFilters);
    }

    if (statusFilter) {
        statusFilter.addEventListener("change", applyCustomerFilters);
    }

    if (clearFiltersBtn) {
        clearFiltersBtn.addEventListener("click", function () {
            if (searchInput) searchInput.value = "";
            if (statusFilter) statusFilter.value = "";
            clearFiltersBtn.classList.add("hidden");
            applyCustomerFilters();
        });
    }

    function toggleClearButton() {
        const hasValue =
            (searchInput && searchInput.value.trim() !== "") ||
            (statusFilter && statusFilter.value !== "");
        if (clearFiltersBtn) {
            clearFiltersBtn.classList.toggle("hidden", !hasValue);
        }
    }

    if (searchInput) {
        searchInput.addEventListener("input", function () {
            toggleClearButton();
            applyCustomerFilters();
        });
    }

    if (statusFilter) {
        statusFilter.addEventListener("change", function () {
            toggleClearButton();
            applyCustomerFilters();
        });
    }

    document.querySelectorAll(".open-edit-customer").forEach((button) => {
        button.addEventListener("click", function () {
            const id = this.dataset.id;
            const firstName = this.dataset.firstName || "";
            const lastName = this.dataset.lastName || "";
            const email = this.dataset.email || "";
            const phone = this.dataset.phone || "";
            const address = this.dataset.address || "";
            const birthDate = this.dataset.birthDate || "";
            const isActive = this.dataset.isActive || "1";

            const firstNameInput = document.getElementById("edit_First_name");
            const lastNameInput = document.getElementById("edit_Last_name");
            const emailInput = document.getElementById("edit_email");
            const phoneInput = document.getElementById("edit_phone");
            const addressInput = document.getElementById("edit_address");
            const birthDateInput = document.getElementById("edit_birth_date");
            const isActiveInput = document.getElementById("edit_is_active");

            if (firstNameInput) firstNameInput.value = firstName;
            if (lastNameInput) lastNameInput.value = lastName;
            if (emailInput) emailInput.value = email;
            if (phoneInput) phoneInput.value = phone;
            if (addressInput) addressInput.value = address;
            if (birthDateInput) birthDateInput.value = birthDate;
            if (isActiveInput) isActiveInput.value = isActive;

            if (editForm) {
                editForm.action = "/customers/" + id;
            }

            openModal(editModal);
        });
    });

    document.querySelectorAll(".open-delete-customer").forEach((button) => {
        button.addEventListener("click", function () {
            const id = this.dataset.id;
            const name = this.dataset.name || "this customer";

            if (deleteCustomerName) {
                deleteCustomerName.textContent = name;
            }

            if (deleteForm) {
                deleteForm.action = "/customers/" + id;
            }

            openModal(deleteModal);
        });
    });

    applyCustomerFilters();
    toggleClearButton();
});
