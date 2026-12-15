import { initPaymentForm, paymentDraft, formatRiel } from "./cashier_payment";
import {
    alertPaymentCancelled,
    alertPaymentError,
    alertPaymentExpired,
    alertPaymentSuccess,
} from "./pos_alert";

(function () {
    const root = document.documentElement;
    const overlay = document.querySelector("[data-cashier-overlay]");
    const menu = document.querySelector("[data-cashier-menu]");
    let cart = document.querySelector("[data-cashier-cart]");
    const openMenuButton = document.querySelector("[data-cashier-open-menu]");
    const openCartButton = document.querySelector("[data-cashier-open-cart]");
    const mobileCartBadge = document.querySelector("[data-mobile-cart-badge]");
    const mobileCartTotal = document.querySelector("[data-mobile-cart-total]");
    const productCartForms = document.querySelectorAll(".js-product-cart-form");
    const searchForm = document.querySelector("[data-cashier-search-form]");
    const searchSuggestionsRaw = searchForm
        ? searchForm.getAttribute("data-cashier-search-suggestions") || "[]"
        : "[]";
    let searchSuggestions = [];
    try {
        searchSuggestions = JSON.parse(searchSuggestionsRaw);
    } catch (error) {
        searchSuggestions = [];
    }
    const searchInput = searchForm
        ? searchForm.querySelector("[data-cashier-search-input]")
        : null;
    const searchClearButton = searchForm
        ? searchForm.querySelector("[data-cashier-search-clear]")
        : null;
    const searchDropdown = searchForm
        ? searchForm.querySelector("[data-cashier-search-dropdown]")
        : null;
    const searchResults = searchForm
        ? searchForm.querySelector("[data-cashier-search-results]")
        : null;
    const searchEmpty = searchForm
        ? searchForm.querySelector("[data-cashier-search-empty]")
        : null;
    const productCards = document.querySelectorAll(
        "[data-cashier-product-card]",
    );
    const visibleCountBadge = document.querySelector(
        "[data-visible-product-count]",
    );
    const searchNoResults = document.querySelector(
        "[data-cashier-search-no-results]",
    );
    let applyProductSearchFilter = function () {};

    const historyFilterOpenButton = document.querySelector(
        "[data-history-filter-open]",
    );
    const historyFilterCloseButtons = document.querySelectorAll(
        "[data-history-filter-close]",
    );
    const historyFilterPanel = document.querySelector(
        "[data-history-filter-panel]",
    );
    const historyFilterBackdrop = document.querySelector(
        "[data-history-filter-backdrop]",
    );
    let historyFilterCloseTimer = null;

    if (historyFilterPanel && historyFilterPanel.parentElement !== document.body) {
        if (historyFilterBackdrop) {
            document.body.appendChild(historyFilterBackdrop);
        }

        document.body.appendChild(historyFilterPanel);
    }

    const loadingOverlay = document.getElementById("coffee-add-loading");
    const loadingText = loadingOverlay
        ? loadingOverlay.querySelector("p")
        : null;
    const desktopMediaQuery = window.matchMedia("(min-width: 1024px)");

    const showLoading = function (text) {
        if (!loadingOverlay) return;
        if (loadingText && text) {
            loadingText.textContent = text;
        }

        loadingOverlay.classList.remove("hidden");
        loadingOverlay.classList.add("flex");
    };

    const hideLoading = function () {
        if (!loadingOverlay) return;
        loadingOverlay.classList.add("hidden");
        loadingOverlay.classList.remove("flex");
    };

    const syncMobileCartSummary = function (cartEl) {
        if (!cartEl) return;
        const count = Number(cartEl.dataset.cartItemCount || 0);
        const total = Number(cartEl.dataset.cartTotal || 0);

        if (mobileCartBadge) {
            mobileCartBadge.textContent = String(count);
            mobileCartBadge.classList.toggle("hidden", count <= 0);
        }
        if (mobileCartTotal) {
            mobileCartTotal.textContent = `· $${total.toFixed(2)}`;
            mobileCartTotal.classList.toggle("hidden", count <= 0);
        }
    };

    const closeHistoryFilter = function () {
        if (!historyFilterPanel) return;

        if (historyFilterCloseTimer) {
            window.clearTimeout(historyFilterCloseTimer);
        }

        historyFilterPanel.classList.add("translate-x-full");
        historyFilterOpenButton?.setAttribute("aria-expanded", "false");

        historyFilterCloseTimer = window.setTimeout(function () {
            historyFilterPanel.classList.add("hidden");
            historyFilterBackdrop?.classList.add("hidden");
        }, 300);
    };

    const openHistoryFilter = function () {
        if (!historyFilterPanel) return;

        if (historyFilterCloseTimer) {
            window.clearTimeout(historyFilterCloseTimer);
            historyFilterCloseTimer = null;
        }

        historyFilterBackdrop?.classList.remove("hidden");
        historyFilterPanel.classList.remove("hidden");
        historyFilterOpenButton?.setAttribute("aria-expanded", "true");

        window.requestAnimationFrame(function () {
            historyFilterPanel.classList.remove("translate-x-full");
            historyFilterPanel.querySelector("input, select, button")?.focus();
        });
    };

    if (historyFilterOpenButton) {
        historyFilterOpenButton.addEventListener("click", openHistoryFilter);
    }

    historyFilterCloseButtons.forEach((button) => {
        button.addEventListener("click", closeHistoryFilter);
    });

    if (historyFilterBackdrop) {
        historyFilterBackdrop.addEventListener("click", closeHistoryFilter);
    }

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape") {
            closeHistoryFilter();
        }
    });

    const setPlaceOrderFeedback = function (form, message, isError) {
        if (!form) return;

        const feedback = form.querySelector("[data-place-order-feedback]");
        if (!feedback) return;

        if (!message) {
            feedback.classList.add("hidden");
            feedback.textContent = "";
            feedback.classList.remove(
                "text-emerald-700",
                "text-rose-700",
                "bg-emerald-50",
                "bg-rose-50",
                "border",
                "border-emerald-200",
                "border-rose-200",
            );
            return;
        }

        feedback.textContent = message;
        feedback.classList.remove("hidden");
        feedback.classList.add("border");
        feedback.classList.toggle("text-emerald-700", !isError);
        feedback.classList.toggle("text-rose-700", !!isError);
        feedback.classList.toggle("bg-emerald-50", !isError);
        feedback.classList.toggle("bg-rose-50", !!isError);
        feedback.classList.toggle("border-emerald-200", !isError);
        feedback.classList.toggle("border-rose-200", !!isError);
    };

    const initPlaceOrderForm = initPaymentForm;

    const replaceCartHtml = function (html) {
        if (!cart || !html) return;

        const wasOpen = !cart.classList.contains("translate-x-full");
        const draft = paymentDraft(cart);
        const previousScroll = cart.scrollTop;
        const wrapper = document.createElement("div");
        wrapper.innerHTML = html.trim();

        const nextCart = wrapper.firstElementChild;
        if (!nextCart) return;

        if (wasOpen || desktopMediaQuery.matches) {
            nextCart.classList.remove("translate-x-full");
        }

        cart.replaceWith(nextCart);
        cart = nextCart;
        initPlaceOrderForm(nextCart, draft);
        syncMobileCartSummary(nextCart);
        nextCart.scrollTop = previousScroll;
        window.refreshLucideIcons?.();
    };

    const submitCartFormAjax = async function (form, submitButton) {
        if (!form || form.dataset.submitting === "1") return;
        const activeQr = cart?.querySelector('[data-bakong][data-active="1"]');
        if (activeQr) {
            activeQr.dispatchEvent(new CustomEvent("bakong:show"));
            return;
        }

        form.dataset.submitting = "1";
        if (submitButton) {
            submitButton.disabled = true;
        }

        try {
            const response = await fetch(form.action, {
                method: "POST",
                headers: {
                    Accept: "application/json",
                    "X-Requested-With": "XMLHttpRequest",
                },
                body: new FormData(form),
            });

            const payload = await response.json();

            if (!response.ok) {
                const failure = new Error(
                    payload && payload.message
                        ? payload.message
                        : "Request failed",
                );
                failure.payload = payload;
                failure.status = response.status;
                throw failure;
            }

            if (payload && payload.ok && payload.cart_html) {
                replaceCartHtml(payload.cart_html);
            }

            return payload;
        } catch (error) {
            if (error && error.status === 422 && error.payload) {
                return error.payload;
            }

            if (form.matches(".js-place-order-form")) {
                return {
                    ok: false,
                    message:
                        "The order could not be confirmed. Check order history before trying again.",
                };
            }
            form.submit();
            return null;
        } finally {
            form.dataset.submitting = "0";
            if (submitButton) {
                submitButton.disabled = false;
            }
            form.dispatchEvent(new Event("payment:refresh"));
        }
    };

    document.addEventListener("bakong:finished", (event) => {
        const result = event.detail;
        replaceCartHtml(result.cart_html);
        const paid = result.status === "paid";
        const message = paid
            ? "បានទទួលប្រាក់ · Bakong verified · " + result.order_number
            : result.status === "expired"
                ? "KHQR expired. Check the bank history before requesting another payment."
                : "KHQR closed. Do not scan the previous code.";
        const form = cart?.querySelector(".js-place-order-form");
        setPlaceOrderFeedback(form, message, !paid);
        form?.querySelector("[data-place-order-feedback]")?.scrollIntoView({
            block: "nearest",
        });

        if (paid) {
            alertPaymentSuccess({
                orderNumber: result.order_number || "",
                methodLabel: "Bakong KHQR",
                amountLabel: result.paid_amount_label || "",
            });
        } else if (result.status === "expired") {
            alertPaymentExpired();
        } else {
            alertPaymentCancelled();
        }
    });

    initPlaceOrderForm(document);
    syncMobileCartSummary(cart);

    if (
        searchForm &&
        searchInput &&
        searchDropdown &&
        searchResults &&
        searchEmpty &&
        Array.isArray(searchSuggestions)
    ) {
        const suggestionPool = searchSuggestions
            .map(function (value) {
                return String(value || "").trim();
            })
            .filter(function (value) {
                return value !== "";
            });

        let filteredSuggestions = [];
        let activeSuggestionIndex = -1;

        const closeSearchDropdown = function () {
            searchDropdown.classList.add("hidden");
            searchResults.innerHTML = "";
            searchEmpty.classList.add("hidden");
            filteredSuggestions = [];
            activeSuggestionIndex = -1;
        };

        const openSearchDropdown = function () {
            searchDropdown.classList.remove("hidden");
        };

        const setActiveSuggestion = function (nextIndex) {
            const optionButtons = searchResults.querySelectorAll(
                "[data-suggestion-index]",
            );
            optionButtons.forEach(function (button, index) {
                const isActive = index === nextIndex;
                button.classList.toggle("is-active", isActive);
                button.setAttribute(
                    "aria-selected",
                    isActive ? "true" : "false",
                );

                if (isActive) {
                    button.scrollIntoView({
                        block: "nearest",
                    });
                }
            });
        };

        const selectSuggestion = function (value) {
            searchInput.value = value;
            closeSearchDropdown();
            applyProductSearchFilter();
            searchInput.focus();
        };

        const renderSearchSuggestions = function (queryValue) {
            const query = String(queryValue || "")
                .trim()
                .toLowerCase();
            const maxItems = 8;

            if (query === "") {
                closeSearchDropdown();
                return;
            }

            filteredSuggestions = suggestionPool
                .filter(function (suggestion) {
                    return suggestion.toLowerCase().includes(query);
                })
                .slice(0, maxItems);

            searchResults.innerHTML = "";
            activeSuggestionIndex = -1;

            if (!filteredSuggestions.length) {
                searchEmpty.classList.remove("hidden");
                openSearchDropdown();
                return;
            }

            searchEmpty.classList.add("hidden");
            const fragment = document.createDocumentFragment();

            filteredSuggestions.forEach(function (suggestion, index) {
                const item = document.createElement("li");
                const button = document.createElement("button");
                button.type = "button";
                button.className = "coffee-search-option";
                button.textContent = suggestion;
                button.dataset.suggestionIndex = String(index);
                button.dataset.suggestionValue = suggestion;
                button.setAttribute("role", "option");
                button.setAttribute("aria-selected", "false");
                item.appendChild(button);
                fragment.appendChild(item);
            });

            searchResults.appendChild(fragment);
            openSearchDropdown();
        };

        searchInput.addEventListener("focus", function () {
            renderSearchSuggestions(searchInput.value);
        });

        searchInput.addEventListener("input", function () {
            renderSearchSuggestions(searchInput.value);
        });

        searchInput.addEventListener("keydown", function (event) {
            if (event.key === "Escape") {
                closeSearchDropdown();
                if (searchInput.value !== "") {
                    searchInput.value = "";
                    applyProductSearchFilter();
                }
                return;
            }

            if (!filteredSuggestions.length) {
                return;
            }

            if (event.key === "ArrowDown") {
                event.preventDefault();
                activeSuggestionIndex =
                    (activeSuggestionIndex + 1) % filteredSuggestions.length;
                setActiveSuggestion(activeSuggestionIndex);
                return;
            }

            if (event.key === "ArrowUp") {
                event.preventDefault();
                activeSuggestionIndex =
                    activeSuggestionIndex <= 0
                        ? filteredSuggestions.length - 1
                        : activeSuggestionIndex - 1;
                setActiveSuggestion(activeSuggestionIndex);
                return;
            }

            if (event.key === "Enter" && activeSuggestionIndex >= 0) {
                event.preventDefault();
                selectSuggestion(filteredSuggestions[activeSuggestionIndex]);
            }
        });

        if (searchClearButton) {
            searchClearButton.addEventListener("click", function () {
                searchInput.value = "";
                closeSearchDropdown();
                applyProductSearchFilter();
                searchInput.focus();
            });
        }

        searchResults.addEventListener("mousedown", function (event) {
            const targetButton = event.target.closest(
                "[data-suggestion-value]",
            );
            if (!targetButton) return;
            event.preventDefault();
        });

        searchResults.addEventListener("click", function (event) {
            const targetButton = event.target.closest(
                "[data-suggestion-value]",
            );
            if (!targetButton) return;
            selectSuggestion(targetButton.dataset.suggestionValue || "");
        });

        searchForm.addEventListener("submit", function () {
            closeSearchDropdown();
        });

        document.addEventListener("click", function (event) {
            if (searchForm.contains(event.target)) {
                return;
            }

            closeSearchDropdown();
        });

        // Quick "/" keyboard shortcut to jump straight to POS search
        document.addEventListener("keydown", function (event) {
            if (event.key !== "/" || event.ctrlKey || event.metaKey || event.altKey) {
                return;
            }
            const tag = document.activeElement?.tagName;
            if (tag === "INPUT" || tag === "TEXTAREA" || tag === "SELECT") {
                return;
            }
            event.preventDefault();
            searchInput.focus();
            searchInput.select();
        });
    }

    if (searchInput && productCards.length) {
        const filterProductCards = function () {
            const query = String(searchInput.value || "")
                .trim()
                .toLowerCase();
            let visibleCount = 0;

            if (searchClearButton) {
                searchClearButton.classList.toggle("hidden", query === "");
            }

            productCards.forEach(function (card) {
                const searchText = String(card.dataset.searchText || "");
                const isVisible = query === "" || searchText.includes(query);

                card.classList.toggle("hidden", !isVisible);
                if (isVisible) {
                    visibleCount += 1;
                }
            });

            if (visibleCountBadge) {
                visibleCountBadge.textContent =
                    visibleCount + (visibleCount === 1 ? " item" : " items");
            }

            if (searchNoResults) {
                searchNoResults.classList.toggle(
                    "hidden",
                    query === "" || visibleCount > 0,
                );
            }
        };

        applyProductSearchFilter = filterProductCards;
        searchInput.addEventListener("input", filterProductCards);
        filterProductCards();
    }

    productCartForms.forEach(function (form) {
        const card = form.closest("[data-cashier-product-card]");
        const qtyInput = form.querySelector(".js-product-qty-input");
        const qtyLabel = form.querySelector(".js-product-qty-label");
        const decreaseButton = form.querySelector(".js-product-qty-decrease");
        const increaseButton = form.querySelector(".js-product-qty-increase");
        const priceLabel = card?.querySelector(".js-size-price-label");
        const basePriceLabel = card?.querySelector(".js-size-base-price-label");
        const khrLabel = card?.querySelector(".js-size-khr-label");
        const sizeInput = form.querySelector(".js-size-input");
        const sizeLabel = form.querySelector(".js-size-label");
        const sizeButtons = form.querySelectorAll(".js-size-option");
        const sugarInput = form.querySelector(".js-sugar-input");
        const sugarRange = form.querySelector(".js-sugar-range");
        const sugarButtons = form.querySelectorAll(".js-sugar-option");
        const sugarLabel = form.querySelector(".js-sugar-label");
        const addButton = form.querySelector(".js-add-to-cart-btn");
        const addButtonLabel = addButton?.querySelector("[data-add-btn-label]");
        const exchangeRate = Number(form.dataset.exchangeRate || 4000);
        const hasActiveSizesAttr = form.hasAttribute("data-active-sizes");
        const activeSizesRaw = form.dataset.activeSizes || "[]";
        let activeSizes = [];

        try {
            const parsedActiveSizes = JSON.parse(activeSizesRaw);
            if (Array.isArray(parsedActiveSizes)) {
                const sanitizedActiveSizes = parsedActiveSizes
                    .map(function (value) {
                        return String(value || "").toLowerCase();
                    })
                    .filter(function (value) {
                        return ["small", "medium", "large"].includes(value);
                    });

                if (sanitizedActiveSizes.length) {
                    activeSizes = sanitizedActiveSizes;
                }
            }
        } catch (error) {
            activeSizes = [];
        }

        if (!hasActiveSizesAttr && !activeSizes.length) {
            activeSizes = ["small", "medium", "large"];
        }

        const baseSizePrices = {
            small: Number(form.dataset.basePriceSmall || 0),
            medium: Number(form.dataset.basePriceMedium || 0),
            large: Number(form.dataset.basePriceLarge || 0),
        };
        const sizePrices = {
            small: Number(form.dataset.priceSmall || 0),
            medium: Number(form.dataset.priceMedium || 0),
            large: Number(form.dataset.priceLarge || 0),
        };

        if (!qtyInput || !qtyLabel || !decreaseButton || !increaseButton)
            return;

        const formatPrice = function (value) {
            return (
                "$" +
                Number(value || 0).toLocaleString("en-US", {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2,
                })
            );
        };

        const syncAddButtonLabel = function () {
            if (!addButtonLabel) return;
            if (!activeSizes.length) {
                addButtonLabel.textContent = "Unavailable";
                return;
            }
            const currentSize = sizeInput?.value || activeSizes[0];
            const unitPrice = sizePrices[currentSize] || 0;
            const qty = Math.max(1, Number(qtyInput.value) || 1);
            addButtonLabel.textContent = "Add · " + formatPrice(unitPrice * qty);
        };

        const syncQty = function (value) {
            const nextQty = Math.min(99, Math.max(1, Number(value) || 1));
            qtyInput.value = String(nextQty);
            qtyLabel.textContent = String(nextQty);
            syncAddButtonLabel();
        };

        const syncSize = function (value) {
            if (!sizeInput || !sizeLabel || !sizeButtons.length) return;
            if (!activeSizes.length) {
                sizeInput.value = "";
                sizeLabel.textContent = "Unavailable";

                sizeButtons.forEach(function (button) {
                    button.classList.remove("is-active");
                    button.classList.add("is-disabled");
                    button.disabled = true;
                    button.setAttribute("aria-disabled", "true");
                    button.setAttribute("aria-pressed", "false");
                });

                syncAddButtonLabel();
                return;
            }

            const requestedSize = String(value || "").toLowerCase();
            const normalized = activeSizes.includes(requestedSize)
                ? requestedSize
                : activeSizes[0];

            sizeInput.value = normalized;
            sizeLabel.textContent =
                normalized.charAt(0).toUpperCase() + normalized.slice(1);

            sizeButtons.forEach(function (button) {
                const buttonSize = String(button.dataset.size || "").toLowerCase();
                const isEnabled = activeSizes.includes(buttonSize);
                const isActive = isEnabled && buttonSize === normalized;

                button.classList.toggle("is-disabled", !isEnabled);
                button.disabled = !isEnabled;
                button.setAttribute(
                    "aria-disabled",
                    isEnabled ? "false" : "true",
                );
                button.classList.toggle("is-active", isActive);
                button.setAttribute(
                    "aria-pressed",
                    isActive ? "true" : "false",
                );
            });

            const unitPrice = sizePrices[normalized];
            if (priceLabel) {
                priceLabel.textContent = formatPrice(unitPrice);
            }

            if (khrLabel) {
                const khr = Math.ceil((Math.round(unitPrice * 100) * exchangeRate) / 100);
                khrLabel.textContent = formatRiel(khr);
            }

            if (basePriceLabel) {
                const basePrice = baseSizePrices[normalized];
                const hasDiscount = basePrice > unitPrice;

                basePriceLabel.textContent = formatPrice(basePrice);
                basePriceLabel.classList.toggle("hidden", !hasDiscount);
            }

            syncAddButtonLabel();
        };

        const syncSugar = function (value) {
            const normalized = Math.min(100, Math.max(0, Number(value) || 0));
            if (sugarInput) {
                sugarInput.value = String(normalized);
            }
            if (sugarRange) {
                sugarRange.value = String(normalized);
                sugarRange.style.background =
                    "linear-gradient(90deg, #f4a06b 0%, #f4a06b " +
                    normalized +
                    "%, #f6e2d4 " +
                    normalized +
                    "%, #f6e2d4 100%)";
            }
            if (sugarLabel) {
                sugarLabel.textContent = String(normalized);
            }
            sugarButtons.forEach(function (button) {
                const isActive = Number(button.dataset.sugarPreset) === normalized;
                button.classList.toggle("is-active", isActive);
                button.setAttribute("aria-pressed", isActive ? "true" : "false");
            });
        };

        decreaseButton.addEventListener("click", function () {
            syncQty((Number(qtyInput.value) || 1) - 1);
        });

        increaseButton.addEventListener("click", function () {
            syncQty((Number(qtyInput.value) || 1) + 1);
        });

        sizeButtons.forEach(function (button) {
            button.addEventListener("click", function () {
                if (button.disabled) return;
                syncSize(button.dataset.size);
            });
        });

        sugarButtons.forEach(function (button) {
            button.addEventListener("click", function () {
                syncSugar(button.dataset.sugarPreset);
            });
        });

        if (sugarRange) {
            sugarRange.addEventListener("input", function () {
                syncSugar(sugarRange.value);
            });
        }

        if (sizeInput) {
            syncSize(sizeInput.value);
        }

        syncSugar(sugarInput ? sugarInput.value : sugarRange ? sugarRange.value : 50);

        form.addEventListener("submit", function (event) {
            event.preventDefault();

            if (addButtonLabel) {
                addButtonLabel.textContent = "Adding…";
            }

            submitCartFormAjax(form, addButton)
                .then(function (payload) {
                    if (payload && payload.ok) {
                        syncQty(1);
                        if (addButtonLabel) {
                            addButtonLabel.textContent = "Added ✓";
                            window.setTimeout(syncAddButtonLabel, 650);
                        }
                        return;
                    }
                    syncAddButtonLabel();
                })
                .catch(function () {
                    syncAddButtonLabel();
                });
        });
    });

    if (!overlay || !menu || !cart) return;

    const closeAll = function () {
        menu.classList.add("-translate-x-full");
        cart.classList.add("translate-x-full");
        overlay.classList.add("hidden");
        root.classList.remove("overflow-hidden");
    };

    const openMenu = function () {
        menu.classList.remove("-translate-x-full");
        cart.classList.add("translate-x-full");
        overlay.classList.remove("hidden");
        root.classList.add("overflow-hidden");
    };

    const openCart = function () {
        cart.classList.remove("translate-x-full");
        menu.classList.add("-translate-x-full");
        overlay.classList.remove("hidden");
        root.classList.add("overflow-hidden");
    };

    if (openMenuButton) {
        openMenuButton.addEventListener("click", openMenu);
    }

    if (openCartButton) {
        openCartButton.addEventListener("click", openCart);
    }

    document.addEventListener("submit", function (event) {
        const targetForm = event.target.closest(".js-cart-item-form");
        if (targetForm) {
            event.preventDefault();
            const submitButton = targetForm.querySelector(
                'button[type="submit"]',
            );
            submitCartFormAjax(targetForm, submitButton);
            return;
        }

        const placeOrderForm = event.target.closest(".js-place-order-form");
        if (!placeOrderForm) return;
        event.preventDefault();
        if (placeOrderForm.querySelector("[data-bakong]:not([hidden])")) return;

        const placeOrderButton =
            placeOrderForm.querySelector("[data-place-order]");
        const buttonLabel = placeOrderForm.querySelector(
            "[data-place-order-label]",
        );
        const originalLabel = buttonLabel ? buttonLabel.textContent : "";

        setPlaceOrderFeedback(placeOrderForm, "", false);

        if (buttonLabel) {
            buttonLabel.textContent = "Saving sale…";
        }

        showLoading("Saving your order…");

        submitCartFormAjax(placeOrderForm, placeOrderButton)
            .then(function (payload) {
                if (!payload || !payload.ok) {
                    hideLoading();
                    const errMsg =
                        payload && payload.message
                            ? payload.message
                            : "Unable to place order.";
                    setPlaceOrderFeedback(placeOrderForm, errMsg, true);
                    alertPaymentError(errMsg);
                    return;
                }

                const orderNumber = payload.order_number
                    ? String(payload.order_number)
                    : "";
                const details = payload.payment_details || {};
                const selectedMethod =
                    placeOrderForm.querySelector('[name="payment_method"]:checked')
                        ?.value || "cash";
                const methodLabel =
                    selectedMethod === "qr"
                        ? "KHQR"
                        : selectedMethod === "card"
                            ? "Card Terminal"
                            : "Cash · សាច់ប្រាក់";
                const amountLabel =
                    payload.order_total !== undefined
                        ? "$" + Number(payload.order_total).toFixed(2)
                        : "";
                const changeLabel =
                    Number(details.change_given) > 0
                        ? details.change_currency === "KHR"
                            ? formatRiel(details.change_given)
                            : "$" + Number(details.change_given).toFixed(2)
                        : "";

                const successMessage =
                    orderNumber !== ""
                        ? "Order " + orderNumber + " placed successfully."
                        : "Order placed successfully.";
                let message = successMessage;
                if (changeLabel) {
                    message += " Return change: " + changeLabel + ".";
                }
                hideLoading();
                setPlaceOrderFeedback(
                    cart.querySelector(".js-place-order-form"),
                    message,
                    false,
                );
                alertPaymentSuccess({
                    orderNumber,
                    methodLabel,
                    amountLabel,
                    changeLabel,
                });
            })
            .finally(function () {
                if (buttonLabel) {
                    buttonLabel.textContent =
                        originalLabel || "Complete cash sale";
                }
                placeOrderForm.dispatchEvent(new Event("payment:refresh"));
            });
    });

    document.addEventListener("click", function (event) {
        const closeTrigger = event.target.closest("[data-cashier-close]");
        if (closeTrigger) {
            closeAll();
        }
    });

    overlay.addEventListener("click", closeAll);

    menu.querySelectorAll("a").forEach(function (link) {
        link.addEventListener("click", closeAll);
    });

    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape") {
            if (
                document.querySelector(
                    "[data-bakong-modal]:not([hidden]), [data-manual-khqr-modal]:not([hidden])",
                )
            ) {
                return;
            }
            closeAll();
        }
    });

    const handleDesktopChange = function (event) {
        if (event.matches) {
            overlay.classList.add("hidden");
            root.classList.remove("overflow-hidden");
        } else {
            closeAll();
        }
    };

    handleDesktopChange(desktopMediaQuery);

    if (desktopMediaQuery.addEventListener) {
        desktopMediaQuery.addEventListener("change", handleDesktopChange);
    } else if (desktopMediaQuery.addListener) {
        desktopMediaQuery.addListener(handleDesktopChange);
    }
})();
