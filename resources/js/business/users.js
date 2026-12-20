document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('userSearch');
    const searchForm = document.getElementById('userSearchForm');
    const clearButton = document.getElementById('clearUserSearch');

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
