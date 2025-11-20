// Wait for the DOM to be fully loaded before running scripts
document.addEventListener("DOMContentLoaded", function () {
    // --- Mock Data ---
    // In a real Laravel app, this data would be passed from your Controller
    // to the Blade view and then localized for JavaScript.
    let serviceCategories = [
        {
            id: 1,
            name: "Lawn Care",
            description: "Mowing, edging, and fertilizing lawns.",
            duration: 1.5,
        },
        {
            id: 2,
            name: "Balcony Garden",
            description:
                "Potting, pruning, and maintenance for balcony plants.",
            duration: 1.0,
        },
        {
            id: 3,
            name: "Pest Control",
            description: "Eco-friendly pest solutions.",
            duration: 1.0,
        },
    ];

    let addons = [
        {
            id: 1,
            name: "Premium Fertilizer",
            description: "High-quality, organic plant food.",
            price: 15.0,
        },
        {
            id: 2,
            name: "Pest Control Spray",
            description: "Eco-friendly solution applied during service.",
            price: 25.0,
        },
        {
            id: 3,
            name: "Weed Removal",
            description: "Manual removal of weeds from garden beds.",
            price: 20.0,
        },
    ];

    // --- DOM Elements ---
    const serviceCategoryModal = document.getElementById(
        "serviceCategoryModal"
    );
    const addonModal = document.getElementById("addonModal");
    const serviceCategoryForm = document.getElementById("serviceCategoryForm");
    const addonForm = document.getElementById("addonForm");
    const serviceCategoriesTable = document.getElementById(
        "serviceCategoriesTable"
    );
    const addonsTable = document.getElementById("addonsTable");

    // --- Tab Functionality ---
    document.querySelectorAll(".tab").forEach((tab) => {
        tab.addEventListener("click", function () {
            const tabId = this.getAttribute("data-tab");

            // Update active tab
            document.querySelectorAll(".tab").forEach((t) => {
                t.classList.remove("active");
            });
            this.classList.add("active");

            // Show corresponding content
            document.querySelectorAll(".tab-content").forEach((content) => {
                content.classList.remove("active");
            });
            document.getElementById(`${tabId}-tab`).classList.add("active");
        });
    });

    // --- Service Category Modal Functions ---
    document
        .getElementById("addServiceCategoryBtn")
        .addEventListener("click", function () {
            document.getElementById("serviceCategoryModalTitle").textContent =
                "Add Service Category";
            serviceCategoryForm.reset(); // Reset form
            document.getElementById("serviceCategoryId").value = "";
            serviceCategoryModal.classList.add("active");
        });

    document
        .getElementById("closeServiceCategoryModal")
        .addEventListener("click", function () {
            serviceCategoryModal.classList.remove("active");
        });

    document
        .getElementById("cancelServiceCategory")
        .addEventListener("click", function () {
            serviceCategoryModal.classList.remove("active");
        });

    document
        .getElementById("saveServiceCategory")
        .addEventListener("click", function () {
            const id = document.getElementById("serviceCategoryId").value;
            const name = document.getElementById("serviceCategoryName").value;
            const description = document.getElementById(
                "serviceCategoryDescription"
            ).value;
            const duration = parseFloat(
                document.getElementById("serviceCategoryDuration").value
            );

            if (!name || !description || !duration) {
                Swal.fire("Error", "Please fill out all fields.", "error");
                return;
            }

            if (id) {
                // Update
                const index = serviceCategories.findIndex(
                    (item) => item.id == id
                );
                if (index !== -1) {
                    serviceCategories[index] = {
                        id: parseInt(id),
                        name,
                        description,
                        duration,
                    };
                }
            } else {
                // Add new
                const newId =
                    serviceCategories.length > 0
                        ? Math.max(
                              ...serviceCategories.map((item) => item.id)
                          ) + 1
                        : 1;
                serviceCategories.push({
                    id: newId,
                    name,
                    description,
                    duration,
                });
            }

            renderServiceCategories();
            serviceCategoryModal.classList.remove("active");
        });

    // --- Add-on Modal Functions ---
    document
        .getElementById("addAddonBtn")
        .addEventListener("click", function () {
            document.getElementById("addonModalTitle").textContent =
                "Add Add-on";
            addonForm.reset(); // Reset form
            document.getElementById("addonId").value = "";
            addonModal.classList.add("active");
        });

    document
        .getElementById("closeAddonModal")
        .addEventListener("click", function () {
            addonModal.classList.remove("active");
        });

    document
        .getElementById("cancelAddon")
        .addEventListener("click", function () {
            addonModal.classList.remove("active");
        });

    document.getElementById("saveAddon").addEventListener("click", function () {
        const id = document.getElementById("addonId").value;
        const name = document.getElementById("addonName").value;
        const description = document.getElementById("addonDescription").value;
        const price = parseFloat(document.getElementById("addonPrice").value);

        if (!name || !description || !price) {
            Swal.fire("Error", "Please fill out all fields.", "error");
            return;
        }

        if (id) {
            // Update
            const index = addons.findIndex((item) => item.id == id);
            if (index !== -1) {
                addons[index] = { id: parseInt(id), name, description, price };
            }
        } else {
            // Add new
            const newId =
                addons.length > 0
                    ? Math.max(...addons.map((item) => item.id)) + 1
                    : 1;
            addons.push({ id: newId, name, description, price });
        }

        renderAddons();
        addonModal.classList.remove("active");
    });

    // --- Event Delegation for Edit/Delete ---
    document.addEventListener("click", function (e) {
        // --- Edit Service Category ---
        if (e.target.closest(".edit-service-category-btn")) {
            e.preventDefault();
            const id = e.target.closest(".edit-service-category-btn").dataset
                .id;
            const serviceCategory = serviceCategories.find(
                (item) => item.id == id
            );

            if (serviceCategory) {
                document.getElementById(
                    "serviceCategoryModalTitle"
                ).textContent = "Edit Service Category";
                document.getElementById("serviceCategoryId").value =
                    serviceCategory.id;
                document.getElementById("serviceCategoryName").value =
                    serviceCategory.name;
                document.getElementById("serviceCategoryDescription").value =
                    serviceCategory.description;
                document.getElementById("serviceCategoryDuration").value =
                    serviceCategory.duration;
                serviceCategoryModal.classList.add("active");
            }
        }

        // --- Edit Add-on ---
        if (e.target.closest(".edit-addon-btn")) {
            e.preventDefault();
            const id = e.target.closest(".edit-addon-btn").dataset.id;
            const addon = addons.find((item) => item.id == id);

            if (addon) {
                document.getElementById("addonModalTitle").textContent =
                    "Edit Add-on";
                document.getElementById("addonId").value = addon.id;
                document.getElementById("addonName").value = addon.name;
                document.getElementById("addonDescription").value =
                    addon.description;
                document.getElementById("addonPrice").value = addon.price;
                addonModal.classList.add("active");
            }
        }

        // --- Delete Service Category ---
        if (e.target.closest(".delete-service-category-btn")) {
            e.preventDefault();
            const id = e.target.closest(".delete-service-category-btn").dataset
                .id;

            // ** IMPROVEMENT: Using SweetAlert instead of confirm() **
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#2e7d32", // Your --primary color
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!",
            }).then((result) => {
                if (result.isConfirmed) {
                    serviceCategories = serviceCategories.filter(
                        (item) => item.id != id
                    );
                    renderServiceCategories();
                    Swal.fire(
                        "Deleted!",
                        "Service category has been deleted.",
                        "success"
                    );
                }
            });
        }

        // --- Delete Add-on ---
        if (e.target.closest(".delete-addon-btn")) {
            e.preventDefault();
            const id = e.target.closest(".delete-addon-btn").dataset.id;

            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#2e7d32",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!",
            }).then((result) => {
                if (result.isConfirmed) {
                    addons = addons.filter((item) => item.id != id);
                    renderAddons();
                    Swal.fire(
                        "Deleted!",
                        "Add-on has been deleted.",
                        "success"
                    );
                }
            });
        }
    });

    // --- Render Service Categories ---
    function renderServiceCategories() {
        if (!serviceCategoriesTable) return;
        serviceCategoriesTable.innerHTML = "";

        serviceCategories.forEach((item) => {
            const row = document.createElement("tr");
            row.className = "data-row";
            row.innerHTML = `
                <td><strong>${item.name}</strong></td>
                <td>
                    <span class="description-text">${item.description}</span>
                </td>
                <td>${item.duration}</td>
                <td>
                    <div class="action-buttons">
                        <button class="icon-btn edit edit-service-category-btn" title="Edit" data-id="${item.id}">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="icon-btn delete delete-service-category-btn" title="Delete" data-id="${item.id}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            `;
            serviceCategoriesTable.appendChild(row);
        });
    }

    // --- Render Add-ons ---
    function renderAddons() {
        if (!addonsTable) return;
        addonsTable.innerHTML = "";

        addons.forEach((item) => {
            const row = document.createElement("tr");
            row.className = "data-row";
            row.innerHTML = `
                <td><strong>${item.name}</strong></td>
                <td>
                    <span class="description-text">${item.description}</span>
                </td>
                <td>${item.price.toFixed(2)}</td>
                <td>
                    <div class="action-buttons">
                        <button class="icon-btn edit edit-addon-btn" title="Edit" data-id="${
                            item.id
                        }">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="icon-btn delete delete-addon-btn" title="Delete" data-id="${
                            item.id
                        }">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            `;
            addonsTable.appendChild(row);
        });
    }

    // --- Initial Render ---
    renderServiceCategories();
    renderAddons();
});
