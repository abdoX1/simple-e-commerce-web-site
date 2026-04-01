// UI interactions: mobile menu, add-to-cart via fetch, qty controls, toasts, cart recalculation
function showToast(msg) {
	let t = document.querySelector(".toast");
	if (!t) {
		t = document.createElement("div");
		t.className = "toast";
		document.body.appendChild(t);
	}
	t.textContent = msg;
	t.classList.add("show");
	clearTimeout(t._hid);
	t._hid = setTimeout(() => t.classList.remove("show"), 3000);
}

document.addEventListener("DOMContentLoaded", function () {
	// Mobile menu toggle
	const mobileToggle = document.getElementById("mobileToggle");
	const mobileMenu = document.getElementById("mobileMenu");
	if (mobileToggle && mobileMenu) {
		mobileToggle.addEventListener("click", () => {
			const open = mobileMenu.style.display !== "block";
			mobileMenu.style.display = open ? "block" : "none";
		});
	}

	// Add-to-cart forms (ajaxify to show toast and update cart count)
	document.querySelectorAll("form.add-to-cart").forEach((form) => {
		form.addEventListener("submit", function (e) {
			e.preventDefault();
			const fd = new FormData(form);
			// include add_to_cart to mimic button
			if (!fd.has("add_to_cart")) fd.append("add_to_cart", "1");
			fetch(form.action, {
				method: "POST",
				body: fd,
				credentials: "same-origin",
			})
				.then((resp) => {
					if (resp.ok) {
						const qty = parseInt(fd.get("quantity") || 1, 10) || 1;
						const counter = document.getElementById("cart-count");
						if (counter) {
							counter.textContent =
								parseInt(counter.textContent || "0", 10) + qty;
						}
						showToast("Added to cart");
					} else {
						showToast("Could not add to cart");
					}
				})
				.catch(() => showToast("Network error"));
		});
	});

	// Product detail qty +/- buttons
	document.querySelectorAll(".product-add .qty-btn").forEach((b) => {
		b.addEventListener("click", () => {
			const form = b.closest("form");
			const input = form.querySelector(".qty-input");
			let v = parseInt(input.value || "1", 10);
			if (b.dataset.action === "increase") v++;
			else v = Math.max(1, v - 1);
			input.value = v;
		});
	});

	// Cart qty controls and dynamic totals
	function recalcCart() {
		let total = 0;
		document.querySelectorAll(".cart-table tbody tr").forEach((row) => {
			const idInput = row.querySelector(".qty-input");
			if (!idInput) return;
			const id = idInput.dataset.id;
			const qty = parseInt(idInput.value || "0", 10);
			const priceCell = row.querySelector("td:nth-child(2)");
			if (!priceCell) return;
			const price =
				parseFloat(priceCell.textContent.replace(/[^0-9.]/g, "")) || 0;
			const subtotal = qty * price;
			const subtotalCell = row.querySelector(".item-subtotal");
			if (subtotalCell) subtotalCell.textContent = "$" + subtotal.toFixed(2);
			total += subtotal;
		});
		const totalEl = document.querySelector(".total");
		if (totalEl) totalEl.textContent = "Total: $" + total.toFixed(2);
	}

	document.querySelectorAll(".qty-btn[data-action]").forEach((btn) => {
		btn.addEventListener("click", () => {
			const id = btn.dataset.id;
			const rowInput = document.querySelector(
				'.qty-input[data-id="' + id + '"]',
			);
			if (!rowInput) return;
			let v = parseInt(rowInput.value || "0", 10);
			if (btn.dataset.action === "increase") v++;
			else v = Math.max(0, v - 1);
			rowInput.value = v;
			recalcCart();
		});
	});

	document.querySelectorAll(".cart-table .qty-input").forEach((inp) => {
		inp.addEventListener("change", () => recalcCart());
	});
});
