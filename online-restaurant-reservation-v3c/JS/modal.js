// ==================================
// FOODRESERVE MODAL MODULE
// ==================================


// Open the modal
export function openModal(modal) {

    modal.hidden = false;

    modal.querySelector("input, select, button")?.focus();

}


// Close the modal
export function closeModal(modal) {

    modal.hidden = true;

}


// Connect modal events
export function wireModal(modal, trigger) {

    trigger?.addEventListener("click", () => openModal(modal));

    // Close when a close button is clicked
    modal.querySelectorAll("[data-close]").forEach(button => {

        button.addEventListener("click", () => {

            closeModal(modal);
            trigger?.focus();

        });

    });


    // Close when clicking outside the dialog
    modal.addEventListener("click", event => {

        if (event.target === modal) {

            closeModal(modal);
            trigger?.focus();

        }

    });


    // Close when pressing Escape
    modal.addEventListener("keydown", event => {

        if (event.key === "Escape") {

            closeModal(modal);
            trigger?.focus();

        }

    });

}

// Wire the login and registration forms on the home page.
const registrationModal = document.querySelector("#registration-modal");
const createAccountButton = document.querySelector("#create-account-button");

if (registrationModal && createAccountButton) {
    wireModal(registrationModal, createAccountButton);
}

// Database-backed reservation dialog on the restaurants page.
const reservationDialog = document.querySelector("#reservation-dialog");
if (reservationDialog) {
    const reservationDate = reservationDialog.querySelector("#reservation-date");
    if (reservationDate) {
        const today = new Date();
        today.setMinutes(today.getMinutes() - today.getTimezoneOffset());
        reservationDate.min = today.toISOString().slice(0, 10);
    }
    document.addEventListener("click", event => {
        const button = event.target.closest("[data-reserve-table]");
        if (!button) return;
        reservationDialog.querySelector("#reservation-restaurant-id").value = button.dataset.restaurantId;
        reservationDialog.querySelector("#reservation-table-id").value = button.dataset.tableId;
        reservationDialog.querySelector("#selected-table").textContent = `${button.dataset.restaurantName} · Table ${button.dataset.tableNumber}`;
        reservationDialog.showModal();
        reservationDialog.querySelector("#customer-name")?.focus();
    });
    reservationDialog.querySelector("[data-close-reservation]")?.addEventListener("click", () => {
        reservationDialog.close();
    });
    reservationDialog.addEventListener("click", event => {
        if (event.target !== reservationDialog) return;
        const bounds = reservationDialog.getBoundingClientRect();
        const clickedOutside = event.clientX < bounds.left || event.clientX > bounds.right ||
            event.clientY < bounds.top || event.clientY > bounds.bottom;
        if (clickedOutside) reservationDialog.close();
    });
}
