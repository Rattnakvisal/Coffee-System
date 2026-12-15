import QRCode from "qrcode";
import { confirmCancelPayment } from "../pos_alert";

export function initBakong(form) {
    const panel = form.querySelector("[data-bakong]");
    if (!panel) return null;

    const modal = panel.querySelector("[data-bakong-modal]");

    // Clean up any stale idle/active modal from a previous cart render; keep a visible success modal until cashier dismisses it.
    document
        .querySelectorAll('[data-bakong-modal]:not([data-bakong-modal-state="success"])')
        .forEach((staleModal) => {
            if (staleModal !== modal) staleModal.remove();
        });

    const start = panel.querySelector("[data-bakong-start]");
    const sidebarHint = panel.querySelector("[data-bakong-sidebar-hint]");
    const sidebarActive = panel.querySelector("[data-bakong-sidebar-active]");
    const sidebarClock = panel.querySelector("[data-bakong-sidebar-clock]");
    const reopen = panel.querySelector("[data-bakong-reopen]");
    const amount = panel.querySelector("[data-digital-amount]");

    if (modal && modal.parentElement !== document.body) {
        document.body.appendChild(modal);
    }

    const modalAmount = modal?.querySelector("[data-bakong-modal-amount]");
    const stagePending = modal?.querySelector("[data-bakong-stage-pending]");
    const stageSuccess = modal?.querySelector("[data-bakong-stage-success]");
    const spinner = modal?.querySelector("[data-bakong-spinner]");
    const canvas = modal?.querySelector("[data-bakong-qr]");
    const timerWrap = modal?.querySelector("[data-bakong-timer-wrap]");
    const clock = modal?.querySelector("[data-bakong-clock]");
    const progress = modal?.querySelector("[data-bakong-progress]");
    const statusBox = modal?.querySelector("[data-bakong-status-box]");
    const pulse = modal?.querySelector("[data-bakong-pulse]");
    const message = modal?.querySelector("[data-bakong-message]");
    const retryBtn = modal?.querySelector("[data-bakong-retry]");
    const retryLabel = modal?.querySelector("[data-bakong-retry-label]");
    const cancel = modal?.querySelector("[data-bakong-cancel]");
    const closeErrorBtn = modal?.querySelector("[data-bakong-close-error]");
    const minimizeBtn = modal?.querySelector("[data-bakong-minimize]");
    const doneBtn = modal?.querySelector("[data-bakong-done]");
    const successOrder = modal?.querySelector("[data-bakong-success-order]");
    const successAmount = modal?.querySelector("[data-bakong-success-amount]");

    const currency = form.querySelector("[data-payment-currency]");
    const methods = form.querySelectorAll('[name="payment_method"]');

    let checkUrl = panel.dataset.resume || "";
    let nextCheck, timer, deadline, lastCode, initialSeconds;
    let busy = false;
    let formattedAmountText = "";

    function openModal() {
        if (!modal) return;
        modal.hidden = false;
        modal.classList.remove("hidden");
        modal.classList.add("flex");
        document.documentElement.classList.add("overflow-hidden");
    }

    function closeModal({ remove = false } = {}) {
        if (!modal) return;
        modal.hidden = true;
        modal.classList.add("hidden");
        modal.classList.remove("flex");
        document.documentElement.classList.remove("overflow-hidden");
        if (remove) {
            modal.remove();
        }
    }

    function setStatusTone(tone) {
        if (!statusBox || !pulse || !message) return;
        const isError = tone === "error";
        statusBox.classList.toggle("border-rose-200", isError);
        statusBox.classList.toggle("bg-rose-50", isError);
        statusBox.classList.toggle("border-[#efe2d8]", !isError);
        statusBox.classList.toggle("bg-[#faf6f2]", !isError);

        message.classList.toggle("text-rose-700", isError);
        message.classList.toggle("text-[#5c4438]", !isError);

        pulse.classList.toggle("bg-rose-500", isError);
        pulse.classList.toggle("bg-amber-500", !isError);
        pulse.classList.toggle("animate-pulse", !isError);
    }

    function lock(active) {
        panel.dataset.active = active ? "1" : "0";
        methods.forEach((radio) => {
            radio.disabled = active;
        });
        if (currency) currency.disabled = active;
        form.closest("[data-cashier-cart]")
            ?.querySelectorAll(".js-cart-item-form button")
            .forEach((button) => {
                button.disabled = active;
            });

        if (start) start.hidden = active;
        if (sidebarHint) sidebarHint.hidden = active;
        if (sidebarActive) sidebarActive.hidden = !active;
    }

    function tick() {
        const seconds = Math.max(0, Math.ceil((deadline - Date.now()) / 1000));
        const timeStr =
            Math.floor(seconds / 60) + ":" + String(seconds % 60).padStart(2, "0");

        if (clock) {
            clock.textContent = seconds ? timeStr : "Expired · Checking…";
        }
        if (sidebarClock) {
            sidebarClock.textContent = seconds ? `· ${timeStr}` : "· Checking…";
        }
        if (progress && initialSeconds > 0) {
            const pct = Math.max(0, Math.min(100, (seconds / initialSeconds) * 100));
            progress.style.width = `${pct}%`;
        }
        if (!seconds || !form.isConnected) {
            if (canvas) canvas.hidden = true;
            clearInterval(timer);
        }
    }

    function showSuccess(result) {
        if (!modal) return;
        modal.dataset.bakongModalState = "success";
        if (stagePending) stagePending.hidden = true;
        if (stageSuccess) stageSuccess.hidden = false;
        if (minimizeBtn) minimizeBtn.hidden = true;
        if (successOrder) successOrder.textContent = result.order_number || "—";
        if (successAmount) {
            successAmount.textContent =
                formattedAmountText || modalAmount?.textContent || amount?.textContent || "";
        }
        openModal();
        doneBtn?.focus();
    }

    async function update(cancelRequested = false) {
        if (busy || !form.isConnected) return;
        busy = true;
        clearTimeout(nextCheck);
        lock(true);

        if (start) start.disabled = true;
        if (cancel) cancel.disabled = true;
        if (retryBtn) retryBtn.disabled = true;

        if (!cancelRequested) {
            if (modalAmount && !modalAmount.textContent.trim() && amount) {
                modalAmount.textContent = amount.textContent;
            }
            if (!lastCode && spinner) {
                spinner.hidden = false;
            }
            if (retryBtn) retryBtn.hidden = true;
            if (closeErrorBtn) closeErrorBtn.hidden = true;
            setStatusTone("loading");
            if (!checkUrl && message) {
                message.textContent = "កំពុងបង្កើត KHQR… · Generating KHQR…";
            }
        } else {
            if (canvas) canvas.hidden = true;
            if (spinner) spinner.hidden = false;
            setStatusTone("loading");
            if (message) message.textContent = "Cancelling and verifying final status…";
        }

        try {
            const response = await fetch(checkUrl || panel.dataset.create, {
                method: "POST",
                headers: {
                    Accept: "application/json",
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": form.elements.namedItem("_token").value,
                },
                body: JSON.stringify(
                    checkUrl
                        ? { cancel: cancelRequested }
                        : {
                              currency: currency.value,
                              exchange_rate: Number(form.dataset.exchangeRate),
                              total_cents: Math.round(Number(form.dataset.orderTotal) * 100),
                          },
                ),
                signal: AbortSignal.timeout(12000),
            });
            const result = await response.json();
            if (!form.isConnected) return;
            if (!response.ok || !result.ok) {
                let reason =
                    "Unable to verify. Check the connection and bank history before retrying.";
                if (response.status === 422) reason = result.message;
                if ([404, 409, 419].includes(response.status)) {
                    reason = "Refresh the POS and check order history before retrying.";
                }
                const failure = new Error(reason);
                failure.status = response.status;
                throw failure;
            }

            if (result.status !== "pending") {
                clearInterval(timer);
                const paidAmountLabel =
                    formattedAmountText || modalAmount?.textContent || amount?.textContent || "";
                closeModal({ remove: true });
                form.dispatchEvent(
                    new CustomEvent("bakong:finished", {
                        bubbles: true,
                        detail: { ...result, paid_amount_label: paidAmountLabel },
                    }),
                );
                return;
            }

            checkUrl = result.check_url;
            if (currency) currency.value = result.currency;
            formattedAmountText =
                result.currency === "KHR"
                    ? `៛${Math.max(0, Math.round(Number(result.amount) || 0)).toLocaleString("en-US")}`
                    : new Intl.NumberFormat("en-US", {
                          style: "currency",
                          currency: result.currency,
                          maximumFractionDigits: 2,
                      }).format(result.amount);

            if (amount) amount.textContent = formattedAmountText;
            if (modalAmount) modalAmount.textContent = formattedAmountText;

            if (cancel) cancel.hidden = false;
            if (retryBtn) retryBtn.hidden = true;
            if (closeErrorBtn) closeErrorBtn.hidden = true;

            if (result.qr && result.qr !== lastCode && canvas) {
                await QRCode.toCanvas(canvas, result.qr, {
                    width: 512,
                    margin: 2,
                    errorCorrectionLevel: "M",
                });
                canvas.style.width = "100%";
                canvas.style.height = "100%";
                canvas.hidden = false;
                if (spinner) spinner.hidden = true;
                lastCode = result.qr;
            } else if (canvas) {
                canvas.hidden = !result.qr;
                if (spinner) spinner.hidden = !!result.qr;
            }

            if (!initialSeconds && result.seconds_left > 0) {
                initialSeconds = result.seconds_left;
            }
            deadline = Math.min(deadline ?? Infinity, Date.now() + result.seconds_left * 1000);
            if (timerWrap) timerWrap.hidden = false;
            clearInterval(timer);
            timer = setInterval(tick, 1000);
            tick();

            setStatusTone("waiting");
            if (message) {
                message.textContent = "កំពុងរង់ចាំការទូទាត់ · Waiting for payment";
            }
            nextCheck = setTimeout(update, result.seconds_left > 0 ? 3000 : 0);
        } catch (error) {
            if (canvas) canvas.hidden = true;
            if (spinner) spinner.hidden = true;
            setStatusTone("error");
            if (message) {
                message.textContent = error.status
                    ? error.message
                    : "Connection interrupted. Retry to check this order.";
            }
            if (retryBtn) retryBtn.hidden = false;
            if (retryLabel) {
                retryLabel.textContent = checkUrl ? "Retry verification" : "Retry KHQR";
            }
            if (!checkUrl) {
                lock(false);
                if (cancel) cancel.hidden = true;
                if (closeErrorBtn) closeErrorBtn.hidden = false;
            }
            if (checkUrl && (!error.status || error.status >= 500 || error.status === 429)) {
                nextCheck = setTimeout(update, error.status === 429 ? 30000 : 8000);
            }
        } finally {
            busy = false;
            if (start) start.disabled = false;
            if (cancel) cancel.disabled = false;
            if (retryBtn) retryBtn.disabled = false;
        }
    }

    start?.addEventListener("click", () => {
        if (modalAmount && amount) {
            modalAmount.textContent = amount.textContent;
        }
        openModal();
        update();
    });

    retryBtn?.addEventListener("click", () => {
        openModal();
        update();
    });

    reopen?.addEventListener("click", openModal);

    panel.addEventListener("bakong:show", openModal);

    minimizeBtn?.addEventListener("click", () => {
        closeModal({ remove: false });
    });

    closeErrorBtn?.addEventListener("click", () => {
        closeModal({ remove: false });
    });

    doneBtn?.addEventListener("click", () => {
        closeModal({ remove: true });
    });

    cancel?.addEventListener("click", async () => {
        const confirmed = await confirmCancelPayment();
        if (confirmed) {
            update(true);
        }
    });

    modal?.addEventListener("click", (event) => {
        if (event.target !== modal) return;
        const isSuccess = modal.dataset.bakongModalState === "success";
        if (isSuccess) {
            closeModal({ remove: true });
        } else if (!checkUrl && !busy) {
            closeModal({ remove: false });
        }
    });

    const handleEscape = (event) => {
        if (!modal || !modal.isConnected) {
            document.removeEventListener("keydown", handleEscape);
            return;
        }
        if (event.key !== "Escape" || modal.hidden) return;
        const isSuccess = modal.dataset.bakongModalState === "success";
        if (isSuccess) {
            closeModal({ remove: true });
            document.removeEventListener("keydown", handleEscape);
        } else if (!checkUrl && !busy) {
            closeModal({ remove: false });
        }
    };
    document.addEventListener("keydown", handleEscape);

    if (checkUrl) {
        const qrRadio = form.querySelector('[name="payment_method"][value="qr"]');
        if (qrRadio) qrRadio.checked = true;
        if (message) message.textContent = "Checking previous payment…";
        openModal();
        update();
    }

    return panel;
}
