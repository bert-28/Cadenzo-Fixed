document.addEventListener("DOMContentLoaded", function () {
    const modal          = document.getElementById("productModal");
    const closeModal     = document.querySelector(".close-modal");
    const openModalBtns  = document.querySelectorAll(".open-modal-btn");

    // Modal target elements
    const modalName      = document.getElementById("modalName");
    const modalPrice     = document.getElementById("modalPrice");
    const modalDesc      = document.getElementById("modalDesc");
    const modalStockBadge = document.getElementById("modalStockBadge");
    const modalImg       = document.getElementById("modalImg");
    const modalCartBtn   = document.getElementById("modalCartBtn");
    const modalProductId = document.getElementById("modalProductId"); // hidden input

    if (!modal) return; // guard: shop page only

    openModalBtns.forEach(button => {
        button.addEventListener("click", function () {
            const stockStatus = this.getAttribute("data-stock");

            modalName.textContent  = this.getAttribute("data-name");
            modalPrice.textContent = this.getAttribute("data-price");
            modalDesc.textContent  = this.getAttribute("data-desc");
            modalImg.src           = this.getAttribute("data-img");
            modalStockBadge.textContent = stockStatus;

            // BUG FIX: populate the hidden product_id so Add to Cart submits the correct product
            modalProductId.value = this.getAttribute("data-id");

            // Toggle cart button based on stock availability
            if (stockStatus.includes("0 available")) {
                modalStockBadge.style.color = "var(--accent-color)";
                modalCartBtn.disabled       = true;
                modalCartBtn.textContent    = "Out of Stock";
                modalCartBtn.style.opacity  = "0.5";
            } else {
                modalStockBadge.style.color = "var(--success-color)";
                modalCartBtn.disabled       = false;
                modalCartBtn.textContent    = "Add to Cart";
                modalCartBtn.style.opacity  = "1";
            }

            modal.style.display = "flex";
        });
    });

    // Close handlers
    closeModal.addEventListener("click", () => modal.style.display = "none");
    window.addEventListener("click", (e) => {
        if (e.target === modal) modal.style.display = "none";
    });
    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape") modal.style.display = "none";
    });

    // --- MAGNIFIED HOVER ZOOM ---
    const zoomFrame = document.getElementById("zoomFrame");

    zoomFrame.addEventListener("mousemove", function (e) {
        const rect = this.getBoundingClientRect(); // use container rect, not e.target (which may be the img)
        const x = ((e.clientX - rect.left)  / rect.width)  * 100;
        const y = ((e.clientY - rect.top)   / rect.height) * 100;
        modalImg.style.transformOrigin = `${x}% ${y}%`;
    });

    zoomFrame.addEventListener("mouseleave", function () {
        modalImg.style.transformOrigin = "center center";
    });
});
