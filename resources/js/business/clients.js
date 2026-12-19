
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('clientSearch');
    const searchForm = document.getElementById('clientSearchForm');
    const clearButton = document.getElementById('clearClientSearch');

    let timeout = null;

    searchInput.addEventListener('input', function () {
        clearTimeout(timeout);

        timeout = setTimeout(function () {
            searchForm.requestSubmit();
        }, 350);
    });

    clearButton.addEventListener('click', function () {
        searchInput.value = '';
        searchForm.requestSubmit();
    });
});
