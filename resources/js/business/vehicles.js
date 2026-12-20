document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('vehicleSearch');
    const searchForm = document.getElementById('vehicleSearchForm');
    const clearButton = document.getElementById('clearVehicleSearch');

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
