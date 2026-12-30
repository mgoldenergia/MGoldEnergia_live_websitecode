const SHOP_CONFIG = {
	contact: {
		phone: "+919819616699",
		whatsappNumber: "917700098191",
		email: "admin@mgoldenergia.com"
	},
	maxQuantity: 1000000,
	products: {
		"furnace-oil": { name: "Furnace Oil", price: 50, priceUnit: "kg", density: 0.95 },
		ldo: { name: "LDO", price: 75, priceUnit: "litre", density: 0.85 },
		"cbfs-oil": { name: "Carbon Black Feed Stock Oil", price: 55, priceUnit: "kg", density: 1.08 },
		"bunker-fuel": { name: "Bunker Fuel", price: 60, priceUnit: "kg", density: 0.98 },
		hsd: { name: "HSD", price: 98, priceUnit: "litre", density: 0.83 },
		d2: { name: "D2", price: 95, priceUnit: "litre", density: 0.85 },
		ulsd: { name: "ULSD", price: 105, priceUnit: "litre", density: 0.83 }
	}
};

(function () {
	"use strict";

	const currencyFormatter = new Intl.NumberFormat("en-IN", {
		style: "currency",
		currency: "INR",
		maximumFractionDigits: 2
	});

	function formatQuantity(value) {
		return value.toLocaleString("en-IN", { maximumFractionDigits: 3 });
	}

	function disableLink(link) {
		link.removeAttribute("href");
		link.setAttribute("aria-disabled", "true");
		link.setAttribute("tabindex", "-1");
		link.classList.add("is-disabled");
	}

	function enableLink(link, href) {
		link.href = href;
		link.setAttribute("aria-disabled", "false");
		link.removeAttribute("tabindex");
		link.classList.remove("is-disabled");
	}

	function calculateBaseQuantity(quantity, unit, density) {
		let kilograms;
		let litres;

		if (unit === "litre") {
			litres = quantity;
			kilograms = litres * density;
		} else if (unit === "kg") {
			kilograms = quantity;
			litres = kilograms / density;
		} else {
			kilograms = quantity / 1000;
			litres = kilograms / density;
		}

		return { kilograms: kilograms, litres: litres };
	}

	function calculatePrice(quantity, unit, product) {
		const converted = calculateBaseQuantity(quantity, unit, product.density);
		const baseQuantity = product.priceUnit === "kg" ? converted.kilograms : converted.litres;

		return baseQuantity * product.price;
	}

	function updateCalculator(card) {
		const productId = card.dataset.productCalculator;
		const product = SHOP_CONFIG.products[productId];
		const input = card.querySelector("[data-quantity]");
		const unitSelect = card.querySelector("[data-unit]");
		const error = card.querySelector("[data-error]");
		const estimate = card.querySelector("[data-estimate]");
		const whatsappLink = card.querySelector("[data-whatsapp]");
		const submitLink = card.querySelector("[data-submit-whatsapp]");
		const emailLink = card.querySelector("[data-email]");
		const rawValue = input.value.trim();
		const quantity = Number(rawValue);
		const unit = unitSelect.value;
		let errorMessage = "";

		if (rawValue === "") {
			errorMessage = "Quantity is required.";
		} else if (input.validity.badInput || !Number.isFinite(quantity)) {
			errorMessage = "Enter a valid numeric quantity.";
		} else if (quantity <= 0) {
			errorMessage = "Quantity must be greater than zero.";
		} else if (quantity > SHOP_CONFIG.maxQuantity) {
			errorMessage = "Quantity must not exceed 1,000,000 in the selected unit.";
		}

		if (errorMessage) {
			error.textContent = errorMessage;
			estimate.textContent = "Enter a valid quantity to see an indicative estimate.";
			disableLink(whatsappLink);
			disableLink(submitLink);
			disableLink(emailLink);
			return;
		}

		const total = calculatePrice(quantity, unit, product);

		if (!Number.isFinite(total)) {
			error.textContent = "This quantity is too large to estimate. Enter a smaller quantity.";
			estimate.textContent = "Enter a valid quantity to see an indicative estimate.";
			disableLink(whatsappLink);
			disableLink(submitLink);
			disableLink(emailLink);
			return;
		}

		const displayTotal = currencyFormatter.format(total);
		const messageTotal = displayTotal.replace(/^₹\s*/, "");
		const quantityLabel = formatQuantity(quantity) + " " + unit;
		const message = [
			"Hello, I would like a quote for " + product.name + ".",
			"Quantity: " + quantityLabel + ".",
			"Estimated total: " + displayTotal + " (indicative, excluding taxes and transport).",
			"Please confirm availability, specifications and final delivered price."
		].join("\n");
		const enquiryMessage = [
			"Hello MGold Energia, I would like to enquire about:",
			"Product: " + product.name,
			"Quantity: " + quantityLabel,
			"Indicative price: Rs " + product.price + " per " + product.priceUnit,
			"Estimated total: Rs " + messageTotal,
			"(Excluding taxes and transport.) Please confirm availability and the final quote."
		].join("\n");
		const subject = "Fuel oil enquiry: " + product.name;
		const emailBody = encodeURIComponent(message);
		const whatsappUrl = "https://wa.me/" + SHOP_CONFIG.contact.whatsappNumber;

		error.textContent = "";
		estimate.textContent = "Estimated total: " + displayTotal + " for " + quantityLabel + ".";
		enableLink(whatsappLink, whatsappUrl + "?text=" + encodeURIComponent(message));
		enableLink(submitLink, whatsappUrl + "?text=" + encodeURIComponent(enquiryMessage));
		enableLink(emailLink, "mailto:" + SHOP_CONFIG.contact.email + "?subject=" + encodeURIComponent(subject) + "&body=" + emailBody);
	}

	document.addEventListener("DOMContentLoaded", function () {
		const header = document.querySelector(".shop-header");
		const menuToggle = document.querySelector(".menu-toggle");
		const navigation = document.querySelector(".primary-navigation");
		const calculators = document.querySelectorAll("[data-product-calculator]");
		let lastScrollY = window.scrollY;

		document.body.classList.add("js-ready");

		function showHeader() {
			header.classList.remove("is-hidden");
		}

		function isHeaderPinned() {
			return header.contains(document.activeElement)
				|| Boolean(navigation && navigation.classList.contains("is-open"))
				|| Boolean(header.querySelector(".nav-has-submenu.is-open"))
				|| Boolean(header.querySelector(".nav-has-submenu:hover"));
		}

		header.addEventListener("focusin", function () {
			showHeader();
			lastScrollY = window.scrollY;
		});

		window.addEventListener("scroll", function () {
			const currentScrollY = Math.max(0, window.scrollY);
			const scrollDelta = currentScrollY - lastScrollY;

			if (currentScrollY <= header.offsetHeight) {
				showHeader();
				lastScrollY = currentScrollY;
				return;
			}

			if (isHeaderPinned()) {
				showHeader();
				lastScrollY = currentScrollY;
				return;
			}

			if (Math.abs(scrollDelta) < 8) {
				return;
			}

			lastScrollY = currentScrollY;
			header.classList.toggle("is-hidden", scrollDelta > 0);
		}, { passive: true });

		if (menuToggle && navigation) {
			menuToggle.addEventListener("click", function () {
				const isOpen = menuToggle.getAttribute("aria-expanded") === "true";
				menuToggle.setAttribute("aria-expanded", String(!isOpen));
				menuToggle.querySelector(".sr-only").textContent = isOpen ? "Open navigation menu" : "Close navigation menu";
				navigation.classList.toggle("is-open", !isOpen);
				if (isOpen) {
					navigation.querySelectorAll(".nav-has-submenu.is-open").forEach(function (item) {
						item.classList.remove("is-open");
						item.querySelector(".nav-submenu-toggle").setAttribute("aria-expanded", "false");
					});
				}
			});
		}

		document.querySelectorAll(".nav-submenu-toggle").forEach(function (toggle) {
			toggle.addEventListener("click", function () {
				const item = toggle.closest(".nav-has-submenu");
				const isOpen = toggle.getAttribute("aria-expanded") === "true";
				toggle.setAttribute("aria-expanded", String(!isOpen));
				item.classList.toggle("is-open", !isOpen);
			});
		});

		if (navigation) {
			navigation.querySelectorAll("a").forEach(function (link) {
				link.addEventListener("click", function () {
					if (menuToggle && window.matchMedia("(max-width: 1345px)").matches) {
						navigation.classList.remove("is-open");
						menuToggle.setAttribute("aria-expanded", "false");
						menuToggle.querySelector(".sr-only").textContent = "Open navigation menu";
					}
				});
			});
		}

		document.addEventListener("keydown", function (event) {
			if (event.key === "Escape" && navigation && menuToggle) {
				navigation.classList.remove("is-open");
				menuToggle.setAttribute("aria-expanded", "false");
				menuToggle.querySelector(".sr-only").textContent = "Open navigation menu";
				navigation.querySelectorAll(".nav-has-submenu.is-open").forEach(function (item) {
					item.classList.remove("is-open");
					item.querySelector(".nav-submenu-toggle").setAttribute("aria-expanded", "false");
				});
				menuToggle.focus();
			}
		});

		calculators.forEach(function (card) {
			const input = card.querySelector("[data-quantity]");
			const unitSelect = card.querySelector("[data-unit]");

			input.addEventListener("input", function () {
				updateCalculator(card);
			});
			unitSelect.addEventListener("change", function () {
				updateCalculator(card);
			});
			card.querySelectorAll("[data-quick-quantity]").forEach(function (button) {
				button.addEventListener("click", function () {
					input.value = button.dataset.quickQuantity;
					updateCalculator(card);
					input.focus();
				});
			});
		});

		const revealCards = document.querySelectorAll(".reveal");
		if ("IntersectionObserver" in window) {
			const observer = new IntersectionObserver(function (entries, currentObserver) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						entry.target.classList.add("is-visible");
						currentObserver.unobserve(entry.target);
					}
				});
			}, { threshold: 0.08 });

			revealCards.forEach(function (card) {
				observer.observe(card);
			});
		} else {
			revealCards.forEach(function (card) {
				card.classList.add("is-visible");
			});
		}
	});
}());
