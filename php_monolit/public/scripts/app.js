"use strict";

const searchInput = document.querySelector("[data-product-search]");
const productRows = Array.from(document.querySelectorAll("[data-product-row]"));
const emptySearchMessage = document.querySelector("[data-search-empty]");

if (searchInput && productRows.length > 0) {
    searchInput.addEventListener("input", () => {
        const query = searchInput.value.trim().toLocaleLowerCase();
        let visibleRows = 0;

        productRows.forEach((row) => {
            const matches = row.textContent.toLocaleLowerCase().includes(query);
            row.hidden = !matches;
            visibleRows += Number(matches);
        });

        if (emptySearchMessage) {
            emptySearchMessage.hidden = visibleRows !== 0;
        }
    });
}

document.querySelectorAll("form[data-confirm]").forEach((form) => {
    form.addEventListener("submit", (event) => {
        if (!window.confirm(form.dataset.confirm)) {
            event.preventDefault();
        }
    });
});
