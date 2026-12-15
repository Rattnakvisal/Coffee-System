import QRCode from "qrcode";

export function initBakong(form) {
    const panel = form.querySelector("[data-bakong]");
    if (!panel) return null;

    const start = panel.querySelector("[data-bakong-start]");
    const cancel = panel.querySelector("[data-bakong-cancel]");
    const clock = panel.querySelector("[data-bakong-clock]");
    const message = panel.querySelector("[data-bakong-message]");
    const canvas = panel.querySelector("canvas");
    const currency = form.querySelector("[data-payment-currency]");
    const amount = panel.querySelector("[data-digital-amount]");
    const methods = form.querySelectorAll('[name="payment_method"]');
    let checkUrl = panel.dataset.resume;
    let nextCheck, timer, deadline, lastCode;
    let busy = false;

    function lock(active) {
        panel.dataset.active = active ? "1" : "0";
        methods.forEach((radio) => { radio.disabled = active; });
        currency.disabled = active;
        form.closest("[data-cashier-cart]")?.querySelectorAll(".js-cart-item-form button")
            .forEach((button) => { button.disabled = active; });
    }

    function tick() {
        const seconds = Math.max(0, Math.ceil((deadline - Date.now()) / 1000));
        clock.textContent = seconds
            ? "Expires in " + Math.floor(seconds / 60) + ":" + String(seconds % 60).padStart(2, "0")
            : "QR expired · Checking payment";
        if (!seconds || !form.isConnected) {
            canvas.hidden = true;
            clearInterval(timer);
        }
    }

    async function update(cancelRequested = false) {
        if (busy || !form.isConnected) return;
        busy = true;
        clearTimeout(nextCheck);
        lock(true);
        start.disabled = cancel.disabled = true;
        if (!checkUrl) message.textContent = "Generating KHQR…";
        if (cancelRequested) canvas.hidden = true;

        try {
            const response = await fetch(checkUrl || panel.dataset.create, {
                method: "POST",
                headers: {
                    Accept: "application/json",
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": form.elements.namedItem("_token").value,
                },
                body: JSON.stringify(checkUrl ? { cancel: cancelRequested } : {
                    currency: currency.value,
                    exchange_rate: Number(form.dataset.exchangeRate),
                    total_cents: Math.round(Number(form.dataset.orderTotal) * 100),
                }),
                signal: AbortSignal.timeout(12000),
            });
            const result = await response.json();
            if (!form.isConnected) return;
            if (!response.ok || !result.ok) {
                let reason = "Unable to verify. Check the connection and bank history before retrying.";
                if (response.status === 422) reason = result.message;
                if ([404, 409, 419].includes(response.status)) reason = "Refresh the POS and check order history before retrying.";
                const failure = new Error(reason);
                failure.status = response.status;
                throw failure;
            }

            if (result.status !== "pending") {
                clearInterval(timer);
                form.dispatchEvent(new CustomEvent("bakong:finished", { bubbles: true, detail: result }));
                return;
            }

            checkUrl = result.check_url;
            currency.value = result.currency;
            amount.textContent = new Intl.NumberFormat("en-US", {
                style: "currency", currency: result.currency,
                maximumFractionDigits: result.currency === "KHR" ? 0 : 2,
            }).format(result.amount);
            start.hidden = true;
            cancel.hidden = false;
            if (result.qr && result.qr !== lastCode) {
                await QRCode.toCanvas(canvas, result.qr, { width: 512, margin: 4, errorCorrectionLevel: "M" });
                // The renderer sets both dimensions in pixels. Keep the displayed code square on narrow screens.
                canvas.style.width = "100%";
                canvas.style.height = "auto";
                canvas.hidden = false;
                lastCode = result.qr;
                panel.scrollIntoView({ block: "nearest" });
            }
            canvas.hidden = !result.qr;
            deadline = Math.min(deadline ?? Infinity, Date.now() + result.seconds_left * 1000);
            clearInterval(timer);
            timer = setInterval(tick, 1000);
            tick();
            message.textContent = "កំពុងរង់ចាំការទូទាត់ · Waiting for payment";
            nextCheck = setTimeout(update, result.seconds_left > 0 ? 3000 : 0);
        } catch (error) {
            canvas.hidden = true;
            message.textContent = error.status ? error.message : "Connection interrupted. Retry to check this order.";
            start.hidden = false;
            start.textContent = checkUrl ? "Retry verification" : "Retry KHQR";
            if (!checkUrl) lock(false);
            if (checkUrl && (!error.status || error.status >= 500 || error.status === 429)) {
                nextCheck = setTimeout(update, error.status === 429 ? 30000 : 8000);
            }
        } finally {
            busy = false;
            start.disabled = cancel.disabled = false;
        }
    }

    start.addEventListener("click", () => update());
    cancel.addEventListener("click", () => {
        if (window.confirm("Stop this checkout? Only cancel if the customer has not paid. A saved QR may still work until it expires.")) {
            update(true);
        }
    });
    if (checkUrl) {
        form.querySelector('[name="payment_method"][value="qr"]').checked = true;
        message.textContent = "Checking previous payment…";
        update();
    }
    return panel;
}
