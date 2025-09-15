// Обработчик для мобильного меню
document.addEventListener('DOMContentLoaded', function() {
    // Закрытие боковой панели при клике на overlay
    document.addEventListener('click', function(e) {
        if (window.innerWidth < 768 && 
            e.target.classList.contains('sidebar') &&
            !e.target.closest('.sidebar-content')) {
            document.body.classList.add('sidebar-collapsed');
        }
    });

    // Предотвращаем закрытие при клике внутри панели
    document.querySelector('.sidebar').addEventListener('click', function(e) {
        e.stopPropagation();
    });
});// Обработка модального окна
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('addEmployeeModal');
    const openModalBtn = document.querySelector('[data-target="#addEmployeeModal"]');
    const closeModalBtn = document.querySelector('.modal .close');
    
    function toggleModal() {
        modal.style.display = modal.style.display === 'block' ? 'none' : 'block';
    }
    
    if (openModalBtn) {
        openModalBtn.addEventListener('click', toggleModal);
    }
    
    if (closeModalBtn) {
        closeModalBtn.addEventListener('click', toggleModal);
    }
    
    window.addEventListener('click', function(e) {
        if (e.target === modal) {
            toggleModal();
        }
    });
});