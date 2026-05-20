document.addEventListener("DOMContentLoaded", function () {
    const TAX_RATE = 0.12; // 12% tax — keep in sync with checkout.php

    const items = document.querySelectorAll(".cart-item");

    items.forEach(item => {
        const minusBtn    = item.querySelector(".minus-btn");
        const plusBtn     = item.querySelector(".plus-btn");
        const qtyInput    = item.querySelector(".qty-input");
        const priceVal    = parseFloat(item.querySelector(".unit-price").getAttribute("data-price"));
        const subtotalEl  = item.querySelector(".subtotal");
        const productId   = item.getAttribute("data-id");

        function recalculateItemTotal() {
            const currentQty  = parseInt(qtyInput.value) || 1;
            subtotalEl.textContent = `$${(currentQty * priceVal).toFixed(2)}`;
            updateGlobalGrandTotal();
            syncCartToBackend(productId, currentQty);
        }

        minusBtn.addEventListener("click", () => {
            if (parseInt(qtyInput.value) > 1) {
                qtyInput.value = parseInt(qtyInput.value) - 1;
                recalculateItemTotal();
            }
        });

        plusBtn.addEventListener("click", () => {
            const maxLimit = parseInt(qtyInput.getAttribute("max")) || 99;
            if (parseInt(qtyInput.value) < maxLimit) {
                qtyInput.value = parseInt(qtyInput.value) + 1;
                recalculateItemTotal();
            }
        });

        qtyInput.addEventListener("change", () => {
            const maxLimit = parseInt(qtyInput.getAttribute("max")) || 99;
            let val = parseInt(qtyInput.value) || 1;
            if (val < 1)        val = 1;
            if (val > maxLimit) val = maxLimit;
            qtyInput.value = val;
            recalculateItemTotal();
        });
    });

    // Sync quantity change to backend via update_cart action
    function syncCartToBackend(productId, quantity) {
        const formData = new FormData();
        formData.append("product_id", productId);
        formData.append("quantity",   quantity);

        fetch("actions/update_cart.php", { method: "POST", body: formData })
            .catch(err => console.warn("Cart sync warning:", err));
    }

    function updateGlobalGrandTotal() {
        let subtotal = 0;
        document.querySelectorAll(".subtotal").forEach(el => {
            subtotal += parseFloat(el.textContent.replace("$", "")) || 0;
        });
        const tax   = subtotal * TAX_RATE;
        const total = subtotal + tax;

        const subtotalEl = document.getElementById("summary-subtotal");
        const taxEl      = document.getElementById("summary-tax");
        const totalEl    = document.getElementById("summary-total");

        if (subtotalEl) subtotalEl.textContent = `$${subtotal.toFixed(2)}`;
        if (taxEl)      taxEl.textContent      = `$${tax.toFixed(2)}`;
        if (totalEl)    totalEl.textContent    = `$${total.toFixed(2)}`;
    }

    // Run once on load to populate the summary with server-rendered values
    updateGlobalGrandTotal();
});
