import Swal from "sweetalert2";

const escapeHtml = (value) =>
    String(value ?? "")
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#39;");

const baseOptions = {
    buttonsStyling: false,
    reverseButtons: true,
    showClass: { popup: "" },
    hideClass: { popup: "" },
    backdrop: "rgba(28, 20, 16, 0.62)",
    customClass: {
        popup: "brewlab-swal-popup",
        title: "brewlab-swal-title",
        htmlContainer: "brewlab-swal-body",
        actions: "brewlab-swal-actions",
        confirmButton: "brewlab-swal-btn brewlab-swal-btn--primary",
        cancelButton: "brewlab-swal-btn brewlab-swal-btn--secondary",
    },
};

export async function confirmCancelPayment() {
    const result = await Swal.fire({
        ...baseOptions,
        icon: "warning",
        iconColor: "#d97706",
        title: "បោះបង់ការទូទាត់ KHQR?",
        html: `
            <p class="text-[13px] font-medium text-[#5c4438]">
                សូមបោះបង់តែនៅពេលអតិថិជនមិនទាន់ស្កេនបង់ប្រាក់ប៉ុណ្ណោះ។
            </p>
            <p class="mt-1 text-xs text-[#8a7265]">
                Only cancel if the customer has not paid. A saved QR may still work until it expires.
            </p>
        `,
        showCancelButton: true,
        confirmButtonText: "បោះបង់ការទូទាត់ · Cancel",
        cancelButtonText: "បន្តរង់ចាំ · Keep Waiting",
        customClass: {
            ...baseOptions.customClass,
            confirmButton: "brewlab-swal-btn brewlab-swal-btn--danger",
        },
    });

    return result.isConfirmed;
}

export function alertPaymentSuccess({
    orderNumber = "",
    methodLabel = "Payment",
    amountLabel = "",
    changeLabel = "",
} = {}) {
    const rows = [];
    if (orderNumber) {
        rows.push(`
            <div class="flex items-center justify-between gap-3 py-1">
                <span class="text-[#7c6457]">Order #</span>
                <span class="font-extrabold tabular-nums text-[#231b17]">${escapeHtml(orderNumber)}</span>
            </div>
        `);
    }
    if (methodLabel) {
        rows.push(`
            <div class="flex items-center justify-between gap-3 py-1">
                <span class="text-[#7c6457]">Payment</span>
                <span class="font-bold text-[#231b17]">${escapeHtml(methodLabel)}</span>
            </div>
        `);
    }
    if (amountLabel) {
        rows.push(`
            <div class="flex items-center justify-between gap-3 py-1">
                <span class="text-[#7c6457]">Total Paid</span>
                <span class="font-extrabold tabular-nums text-[#231b17]">${escapeHtml(amountLabel)}</span>
            </div>
        `);
    }
    if (changeLabel) {
        rows.push(`
            <div class="mt-1.5 flex items-center justify-between gap-3 rounded-xl border border-amber-200 bg-amber-50 px-3 py-2">
                <span class="font-bold text-amber-900">ប្រាក់អាប់ · Change</span>
                <span class="text-base font-black tabular-nums text-amber-900">${escapeHtml(changeLabel)}</span>
            </div>
        `);
    }

    return Swal.fire({
        ...baseOptions,
        icon: "success",
        iconColor: "#059669",
        title: "ទូទាត់ប្រាក់ជោគជ័យ!",
        html: `
            <p class="text-[13px] font-semibold text-emerald-700">
                សូមអរគុណសម្រាប់ការគាំទ្រ BrewLab Café
            </p>
            <p class="mt-0.5 text-xs text-[#8a7265]">Thank you for your order!</p>
            ${
                rows.length
                    ? `<div class="mt-4 rounded-2xl border border-[#ece0d7] bg-[#fcfaf8] p-3.5 text-left text-xs">${rows.join("")}</div>`
                    : ""
            }
        `,
        confirmButtonText: "ការកុម្ម៉ង់ថ្មី · New Order",
        customClass: {
            ...baseOptions.customClass,
            confirmButton: "brewlab-swal-btn brewlab-swal-btn--success",
        },
    });
}

export function alertPaymentCancelled() {
    return Swal.fire({
        ...baseOptions,
        icon: "info",
        iconColor: "#7c6457",
        title: "បានបោះបង់ការទូទាត់",
        html: `
            <p class="text-[13px] font-medium text-[#5c4438]">
                ការទូទាត់ KHQR ត្រូវបានបិទ។ សូមកុំស្កេន QR ចាស់ទៀត។
            </p>
            <p class="mt-1 text-xs text-[#8a7265]">
                KHQR closed. Do not scan the previous code.
            </p>
        `,
        confirmButtonText: "យល់ព្រម · OK",
    });
}

export function alertPaymentExpired() {
    return Swal.fire({
        ...baseOptions,
        icon: "warning",
        iconColor: "#d97706",
        title: "KHQR ផុតកំណត់ហើយ",
        html: `
            <p class="text-[13px] font-medium text-[#5c4438]">
                សូមពិនិត្យប្រវត្តិធនាគារមុនពេលបង្កើត KHQR ថ្មី។
            </p>
            <p class="mt-1 text-xs text-[#8a7265]">
                KHQR expired. Check bank history before requesting another payment.
            </p>
        `,
        confirmButtonText: "យល់ព្រម · OK",
    });
}

export function alertPaymentError(message) {
    return Swal.fire({
        ...baseOptions,
        icon: "error",
        iconColor: "#dc2626",
        title: "មិនអាចបញ្ចប់ការទូទាត់បានទេ",
        html: `<p class="text-[13px] font-medium text-[#5c4438]">${escapeHtml(message || "Unable to complete payment.")}</p>`,
        confirmButtonText: "ពិនិត្យម្ដងទៀត · OK",
        customClass: {
            ...baseOptions.customClass,
            confirmButton: "brewlab-swal-btn brewlab-swal-btn--danger",
        },
    });
}
