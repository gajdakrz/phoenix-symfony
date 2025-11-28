/* global flatpickr */
document.addEventListener('DOMContentLoaded', () => {
    AppBase.initModalFeature({
        containerId: 'userModalContainer',
        modalId: 'userModal',
        newBtnId: 'newUserBtn',
        newUrl: '/users/new'
    });
    AppBase.initDeleteModal();
    AppBase.initAutoHideAlerts();

    const flatpickrInputs = document.querySelectorAll('.flatpickr');
    flatpickrInputs.forEach(input => {
        flatpickr(input, {
            dateFormat: "Y-m-d",
            locale: "pl",
            allowInput: true
        });
    });
});
