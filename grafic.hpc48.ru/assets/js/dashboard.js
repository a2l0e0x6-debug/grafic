// js/dashboard.js

// ==================== КОНФИГУРАЦИЯ И ПЕРЕМЕННЫЕ ====================
const newLegendItemTemplate = `
    <div class="legend-edit-item new-item">
        <input type="color" name="colors[new_{{index}}]" 
               value="#f5f5f5" class="color-picker">
        <input type="text" name="names[new_{{index}}]" 
               class="form-control" placeholder="Название места" required>
        <input type="text" name="keys[new_{{index}}]" 
               class="form-control key-input" placeholder="Ключ (латинские буквы)" 
               pattern="[a-z0-9_]+" title="Только латинские буквы, цифры и подчеркивание" required>
        <button type="button" class="btn btn-danger btn-sm" 
                onclick="dashboard.removeLegendItem(this)" title="Удалить">
            <i class="fas fa-trash"></i>
        </button>
    </div>
`;

// Глобальный объект для dashboard функций
const dashboard = {
    newItemIndex: 0,
    isEditing: false,
    systemStatuses: ['vacation', 'sick', 'weekend'],
    dragSourceCell: null,
    isDragMode: false,
    currentDragData: null,
    employees: {},
    workPlaceColors: {},
    workPlaces: {},
    isCompactMode: false,
    
    init: function() {
        console.log('🔵 dashboard.init() вызван');
        this.initSimpleHandlers();
        this.initCompactMode();
        this.initScrollIndicator();
        this.initEventHandlers();
        this.initTableEventHandlers();
        this.initModalHandlers();
        
        // Сохраняем данные из PHP
        this.employees = window.dashboardEmployees || {};
        this.workPlaceColors = window.workPlaceColors || {};
        this.workPlaces = window.workPlaces || {};
    },
    
    initSimpleHandlers: function() {
        // Добавьте здесь простые обработчики событий
        console.log('🟢 initSimpleHandlers вызван');
    },
    
    initModalHandlers: function() {
        // Обработчик чекбокса дополнительного места работы
        const additionalWorkCheckbox = document.getElementById('additionalWorkCheckbox');
        if (additionalWorkCheckbox) {
            additionalWorkCheckbox.addEventListener('change', this.toggleAdditionalWork.bind(this));
        }
        
        // Обработчик изменения типа дня
        const statusRadios = document.querySelectorAll('#editDashboardDayModal input[name="status"]');
        statusRadios.forEach(radio => {
            radio.addEventListener('change', () => {
                this.toggleWorkDetails();
                this.toggleAdditionalWork();
            });
        });
        
        // Обработчик для кнопки удаления
        const deleteBtn = document.getElementById('deleteDashboardDayBtn');
        if (deleteBtn) {
            deleteBtn.addEventListener('click', (e) => {
                e.preventDefault();
                if (confirm('Вы уверены, что хотите удалить эту запись?')) {
                    document.getElementById('deleteDashboardDayForm').submit();
                }
            });
        }
        
        // Обработчики закрытия модального окна
        const closeButtons = document.querySelectorAll('#editDashboardDayModal .close, #editDashboardDayModal .btn-secondary');
        closeButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                this.closeModal();
            });
        });
        
        // Закрытие по клику вне модального окна
        const modal = document.getElementById('editDashboardDayModal');
        if (modal) {
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    this.closeModal();
                }
            });
        }
        
        // Закрытие по ESC
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                this.closeModal();
            }
        });
    },
    
    toggleAdditionalWork: function() {
        const additionalWorkCheckbox = document.getElementById('additionalWorkCheckbox');
        const additionalWorkGroup = document.getElementById('additionalWorkGroup');
        
        if (additionalWorkCheckbox && additionalWorkGroup) {
            additionalWorkGroup.style.display = additionalWorkCheckbox.checked ? 'block' : 'none';
        }
    },
    
    initCompactMode: function() {
        // Проверяем сохраненные настройки
        const savedMode = localStorage.getItem('dashboardCompactMode');
        this.isCompactMode = savedMode === 'true';
        
        // Применяем режим
        this.applyCompactMode();
        
        // Обработчик кнопки
        const compactBtn = document.getElementById('compact-mode-toggle');
        if (compactBtn) {
            compactBtn.addEventListener('click', this.toggleCompactMode.bind(this));
            this.updateCompactButton();
        }
    },
    
    toggleCompactMode: function() {
        this.isCompactMode = !this.isCompactMode;
        localStorage.setItem('dashboardCompactMode', this.isCompactMode);
        this.applyCompactMode();
        this.updateCompactButton();
    },
    
    applyCompactMode: function() {
        const container = document.querySelector('.monthly-table-container');
        if (container) {
            if (this.isCompactMode) {
                container.classList.add('compact-mode');
            } else {
                container.classList.remove('compact-mode');
            }
        }
    },
    
    updateCompactButton: function() {
        const btn = document.getElementById('compact-mode-toggle');
        if (btn) {
            if (this.isCompactMode) {
                btn.innerHTML = '<i class="fas fa-expand"></i> Обычный режим';
                btn.classList.add('btn-secondary');
                btn.classList.remove('btn-outline-secondary');
            } else {
                btn.innerHTML = '<i class="fas fa-compress"></i> Компактный режим';
                btn.classList.remove('btn-secondary');
                btn.classList.add('btn-outline-secondary');
            }
        }
    },

    initScrollIndicator: function() {
        const container = document.querySelector('.monthly-table-container');
        const indicator = document.querySelector('.scroll-indicator');
        
        if (container && indicator) {
            container.addEventListener('scroll', function() {
                // Прячем индикатор при скролле
                indicator.style.opacity = '0';
                
                // Показываем снова через секунду после остановки скролла
                clearTimeout(this.scrollTimeout);
                this.scrollTimeout = setTimeout(() => {
                    indicator.style.opacity = '1';
                }, 1000);
            });
            
            // Скрываем индикатор если скролл не нужен
            setTimeout(() => {
                if (container.scrollWidth <= container.clientWidth) {
                    indicator.style.display = 'none';
                }
            }, 1000);
        }
    },

    refreshTableOnly: async function() {
        try {
            // Сохраняем текущую позицию прокрутки
            const scrollX = window.scrollX;
            const scrollY = window.scrollY;
            
            // Сохраняем состояние чекбокса показа уволенных
            const showDismissed = document.getElementById('showDismissed')?.checked ? 1 : 0;
            
            // Получаем только табличную часть страницы
            const response = await fetch(`dashboard.php?month=${window.currentMonth}&partial=1&show_dismissed=${showDismissed}`);
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const html = await response.text();
            
            // Создаем временный элемент для парсинга HTML
            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = html;
            
            // Находим таблицу в полученном HTML
            const newTable = tempDiv.querySelector('.monthly-table');
            const newContainer = tempDiv.querySelector('.monthly-table-container');
            
            if (newTable && newContainer) {
                // Заменяем только таблицу
                const oldContainer = document.querySelector('.monthly-table-container');
                if (oldContainer) {
                    oldContainer.innerHTML = newContainer.innerHTML;
                    
                    // Переинициализируем обработчики событий
                    this.initTableEventHandlers();
                    
                    // Восстанавливаем позицию прокрутки
                    window.scrollTo(scrollX, scrollY);
                    
                    this.showNotification('Таблица обновлена', 'success');
                }
            } else {
                throw new Error('Не удалось найти таблицу в ответе');
            }
            
        } catch (error) {
            console.error('Ошибка при обновлении таблицы:', error);
            this.showNotification('Ошибка при обновлении таблицы: ' + error.message, 'error');
        }
    },

    updateSingleCell: function(employeeId, date, data) {
        const cell = document.querySelector(`.day-cell[data-employee-id="${employeeId}"][data-date="${date}"]`);
        if (!cell) return;
        
        // Обновляем данные ячейки
        cell.dataset.hours = data.hours || '';
        cell.dataset.status = data.status || '';
        cell.dataset.workPlace = data.workPlace || '';
        
        // Обновляем отображение
        if (data.status) {
            const statusConfig = {
                'vacation': { value: 'О', color: this.workPlaceColors['vacation'] },
                'sick': { value: 'Б', color: this.workPlaceColors['sick'] },
                'weekend': { value: 'В', color: this.workPlaceColors['weekend'] }
            };
            
            const config = statusConfig[data.status] || { value: data.status, color: '#f5f5f5' };
            cell.style.backgroundColor = config.color;
            cell.textContent = config.value;
        } else {
            cell.style.backgroundColor = this.workPlaceColors[data.workPlace] || this.workPlaceColors['other'];
            cell.textContent = data.hours || '8';
        }
        
        // Обновляем подсказку
        this.updateCellTooltip(cell);
    },

initTableEventHandlers: function() {
    // Обработчики для редактирования ячеек
    const editButtons = document.querySelectorAll('.editable-day');
    editButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            // Используем call с правильным контекстом
            dashboard.handleCellClick.call(this, e);
        });
    });
    
    // Обработчик для чекбокса показа уволенных
    const showDismissedCheckbox = document.getElementById('showDismissed');
    if (showDismissedCheckbox) {
        showDismissedCheckbox.addEventListener('change', function() {
            dashboard.refreshTableOnly();
        });
    }
    
    // Инициализация drag and drop для ячеек
    if (this.isDragMode) {
        this.initCellDragAndDrop();
    }
},

    handleCellClick: function(e) {
    // Сохраняем контекст dashboard
    const self = dashboard;
    
    // Получаем данные из атрибутов ячейки
    const recordId = this.dataset.id || '0';
    const employeeId = this.dataset.employeeId || '0';
    const cellDate = this.dataset.date || '';
    const hours = this.dataset.hours || '';
    const status = this.dataset.status || '';
    const workPlace = this.dataset.workPlace || 'lenina_wb';
    
    console.log('Данные ячейки:', {recordId, employeeId, cellDate, hours, status, workPlace});
    
    // Заполняем скрытые поля формы
    document.getElementById('editDashboardDayId').value = recordId;
    document.getElementById('editDashboardEmployeeId').value = employeeId;
    document.getElementById('editDashboardDayDateField').value = cellDate;
    
    // Отображаем дату в читаемом формате
    const dateDisplay = document.getElementById('editDashboardDayDate');
    if (dateDisplay) {
        try {
            const dateObj = new Date(cellDate);
            dateDisplay.textContent = dateObj.toLocaleDateString('ru-RU', {
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });
        } catch (e) {
            console.error('Ошибка форматирования даты:', e);
            dateDisplay.textContent = cellDate;
        }
    }
    
    // Устанавливаем место работы
    const workPlaceSelect = document.getElementById('editDashboardWorkPlace');
    if (workPlaceSelect) {
        workPlaceSelect.value = workPlace;
    }
    
    // Устанавливаем поле для удаления
    const deleteField = document.getElementById('deleteDashboardDayId');
    if (deleteField) {
        deleteField.value = recordId;
    }
    
    // Устанавливаем тип дня
    if (status) {
        const statusRadio = document.querySelector(`#editDashboardDayModal input[name="status"][value="${status}"]`);
        if (statusRadio) {
            statusRadio.checked = true;
        }
        const hoursInput = document.getElementById('editDashboardDayHours');
        if (hoursInput) {
            hoursInput.value = '';
        }
    } else {
        const workRadio = document.querySelector('#editDashboardDayModal input[name="status"][value="work"]');
        if (workRadio) {
            workRadio.checked = true;
        }
        const hoursInput = document.getElementById('editDashboardDayHours');
        if (hoursInput) {
            hoursInput.value = hours;
        }
    }
    
    // Сбрасываем дополнительные поля
    const additionalWorkCheckbox = document.getElementById('additionalWorkCheckbox');
    const additionalWorkPlace = document.getElementById('additionalWorkPlace');
    const additionalHours = document.getElementById('additionalHours');
    
    if (additionalWorkCheckbox && additionalWorkPlace && additionalHours) {
        additionalWorkCheckbox.checked = false;
        additionalWorkPlace.value = 'lenina_wb';
        additionalHours.value = '';
        self.toggleAdditionalWork(); // Используем self вместо this
    }
    
    // Показываем/скрываем кнопку удаления
    const deleteBtn = document.getElementById('deleteDashboardDayBtn');
    if (deleteBtn) {
        deleteBtn.style.display = recordId !== '0' ? 'block' : 'none';
    }
    
    // Обновляем видимость деталей работы
    self.toggleWorkDetails(); // Используем self вместо this
    
    // Показываем модальное окно
    const modal = document.getElementById('editDashboardDayModal');
    if (modal) {
        modal.style.display = 'block';
        console.log('Модальное окно успешно открыто');
    } else {
        console.error('Модальное окно не найдено');
    }
},

    toggleWorkDetails: function() {
        const statusRadios = document.querySelectorAll('#editDashboardDayModal input[name="status"]');
        let isWorkDay = false;
        
        // Находим выбранный radio
        statusRadios.forEach(radio => {
            if (radio.checked) {
                isWorkDay = radio.value === 'work';
            }
        });
        
        const workDetailsGroup = document.getElementById('dashboardWorkDetailsGroup');
        if (workDetailsGroup) {
            workDetailsGroup.style.display = isWorkDay ? 'block' : 'none';
        }
    },

    formatDate: function(dateString) {
        try {
            const date = new Date(dateString);
            const options = { day: 'numeric', month: 'long', year: 'numeric' };
            return date.toLocaleDateString('ru-RU', options);
        } catch (e) {
            return dateString;
        }
    },

    closeModal: function() {
        const modal = document.getElementById('editDashboardDayModal');
        if (modal) {
            modal.style.display = 'none';
            console.log('Модальное окно закрыто');
        }
    },

    // ==================== ОСНОВНЫЕ ФУНКЦИИ ЛЕГЕНДЫ ====================
    toggleLegendEdit: function() {
        const view = document.getElementById('legend-view');
        const edit = document.getElementById('legend-edit');
        
        if (this.isEditing) {
            view.style.display = 'block';
            edit.style.display = 'none';
            this.isEditing = false;
        } else {
            view.style.display = 'none';
            edit.style.display = 'block';
            this.isEditing = true;
            this.newItemIndex = 0;
            
            document.querySelectorAll('.legend-edit-item.hidden').forEach(item => {
                item.style.display = 'grid';
                const deleteInput = item.querySelector('input[type="hidden"]');
                if (deleteInput) deleteInput.remove();
            });
        }
    },

    addNewLegendItem: function(containerId) {
        const container = document.getElementById(containerId);
        const template = newLegendItemTemplate.replace(/{{index}}/g, this.newItemIndex++);
        
        const tempDiv = document.createElement('div');
        tempDiv.innerHTML = template;
        const newItem = tempDiv.firstElementChild;
        
        container.appendChild(newItem);
        
        setTimeout(() => {
            newItem.querySelector('input[placeholder="Название места"]').focus();
        }, 100);
    },

    removeLegendItem: function(button) {
        const item = button.closest('.legend-edit-item');
        
        if (item.classList.contains('new-item')) {
            item.remove();
        } else {
            const key = item.dataset.key;
            
            // Не позволяем удалять системные статусы
            if (this.systemStatuses.includes(key)) {
                alert('Системные статусы нельзя удалять! Можно только изменить их цвет и название.');
                return;
            }
            
            const existingDeleteInput = item.querySelector('input[type="hidden"][name^="delete"]');
            if (!existingDeleteInput) {
                const deleteInput = document.createElement('input');
                deleteInput.type = 'hidden';
                deleteInput.name = `delete[${key}]`;
                deleteInput.value = '1';
                item.appendChild(deleteInput);
            }
            
            item.style.display = 'none';
            item.classList.add('hidden');
        }
    },

    validateKeys: function() {
        const keys = new Set();
        const keyInputs = document.querySelectorAll('.key-input:not([disabled])');
        let isValid = true;
        
        keyInputs.forEach(input => {
            input.style.borderColor = '';
            input.title = '';
        });
        
        keyInputs.forEach(input => {
            if (input.closest('.legend-edit-item').style.display !== 'none') {
                const key = input.value.trim();
                
                if (!key) {
                    input.style.borderColor = '#dc3545';
                    input.title = 'Ключ не может быть пустым';
                    isValid = false;
                    return;
                }
                
                if (!input.checkValidity()) {
                    input.style.borderColor = '#dc3545';
                    input.title = 'Только латинские буквы, цифры и подчеркивание';
                    isValid = false;
                    return;
                }
                
                // Проверяем конфликты с системными статусами
                if (this.systemStatuses.includes(key) && !this.systemStatuses.includes(input.dataset.originalKey)) {
                    input.style.borderColor = '#dc3545';
                    input.title = 'Этот ключ зарезервирован для системного статуса';
                    isValid = false;
                    return;
                }
                
                if (keys.has(key)) {
                    input.style.borderColor = '#dc3545';
                    input.title = 'Ключ должен быть уникальным';
                    isValid = false;
                } else {
                    keys.add(key);
                    input.style.borderColor = input.disabled ? '#6c757d' : '#28a745';
                }
            }
        });
        
        return isValid;
    },

    collectFormData: function() {
        const formData = new FormData(document.getElementById('legend-edit-form'));
        const data = {
            colors: {},
            names: {},
            delete: {},
            new_keys: {}
        };
        
        for (let [key, value] of formData.entries()) {
            if (key.startsWith('colors[')) {
                const k = key.match(/\[(.*?)\]/)[1];
                data.colors[k] = value;
            } else if (key.startsWith('names[')) {
                const k = key.match(/\[(.*?)\]/)[1];
                data.names[k] = value;
            } else if (key.startsWith('keys[')) {
                const k = key.match(/\[(.*?)\]/)[1];
                const newKey = value.trim();
                
                if (k.startsWith('new_')) {
                    data.new_keys[k] = newKey;
                } else if (k !== newKey) {
                    data.new_keys[k] = newKey;
                }
            } else if (key.startsWith('delete[')) {
                const k = key.match(/\[(.*?)\]/)[1];
                data.delete[k] = value;
            }
        }
        
        return data;
    },

    saveLegendData: async function() {
        if (!this.validateKeys()) {
            alert('Пожалуйста, исправьте ошибки в форме:\n- Ключи должны быть уникальными\n- Ключи должны содержать только латинские буквы, цифры и подчеркивание\n- Нельзя использовать зарезервированные системные ключи');
            return;
        }
        
        const data = this.collectFormData();
        
        const submitBtn = document.querySelector('#legend-edit-form button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Сохранение...';
        submitBtn.disabled = true;
        
        try {
            const response = await fetch('../includes/save-legend.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(data)
            });
            
            const result = await response.json();
            
            if (result.success) {
                this.showNotification('Легенда успешно сохранена!', 'success');
                setTimeout(() => {
                    location.reload();
                }, 1000);
            } else {
                this.showNotification('Ошибка: ' + result.message, 'error');
            }
        } catch (error) {
            this.showNotification('Ошибка сети: ' + error.message, 'error');
        } finally {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }
    },

    showNotification: function(message, type = 'success') {
        const notification = document.createElement('div');
        notification.className = `alert alert-${type} fixed-notification`;
        notification.innerHTML = `
            <div class="notification-content">
                <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i>
                ${message}
            </div>
        `;
        
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            max-width: 500px;
            animation: slideIn 0.3s ease;
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    },

    cancelEdit: function() {
        if (confirm('Все несохраненные изменения будут потеряны. Продолжить?')) {
            this.toggleLegendEdit();
        }
    },

    // ==================== DRAG & DROP РЕАЛИЗАЦИЯ ====================
    toggleDragMode: function() {
        this.isDragMode = !this.isDragMode;
        const toggleBtn = document.getElementById('drag-mode-toggle');
        const dragContainer = document.getElementById('drag-container');
        const dragHelp = document.getElementById('drag-help');
        const table = document.querySelector('.monthly-table');
        
        if (this.isDragMode) {
            toggleBtn.innerHTML = '<i class="fas fa-times"></i> Закрыть режим';
            toggleBtn.classList.add('btn-danger');
            toggleBtn.classList.remove('btn-info');
            dragContainer.style.display = 'block';
            dragHelp.style.display = 'block';
            table.classList.add('drag-mode-active');
            this.initDragItems();
            this.initDropZones();
            this.initCellDragAndDrop();
        } else {
            toggleBtn.innerHTML = '<i class="fas fa-hand-paper"></i> Режим перетаскивания';
            toggleBtn.classList.remove('btn-danger');
            toggleBtn.classList.add('btn-info');
            dragContainer.style.display = 'none';
            dragHelp.style.display = 'none';
            table.classList.remove('drag-mode-active');
        }
    },

    initDragItems: function() {
        const dragItems = document.querySelectorAll('.drag-item');
        
        dragItems.forEach(item => {
            item.setAttribute('draggable', 'true');
            
            item.addEventListener('dragstart', function(e) {
                dashboard.currentDragData = {
                    type: this.dataset.type,
                    hours: this.dataset.hours || '',
                    place: this.dataset.place || ''
                };
                
                e.dataTransfer.setData('text/plain', JSON.stringify(dashboard.currentDragData));
                this.classList.add('drag-ghost');
            });
            
            item.addEventListener('dragend', function() {
                this.classList.remove('drag-ghost');
                dashboard.currentDragData = null;
            });
        });
    },

    initDropZones: function() {
        const cells = document.querySelectorAll('.day-cell');
        
        cells.forEach(cell => {
            cell.addEventListener('dragover', function(e) {
                e.preventDefault();
                if (dashboard.isDragMode && dashboard.currentDragData) {
                    this.classList.add('drag-over');
                }
            });
            
            cell.addEventListener('dragleave', function() {
                this.classList.remove('drag-over');
            });
            
            cell.addEventListener('drop', async function(e) {
                e.preventDefault();
                this.classList.remove('drag-over');
                
                if (!dashboard.isDragMode || !dashboard.currentDragData) return;
                
                try {
                    const date = this.dataset.date;
                    const employeeId = this.dataset.employeeId;
                    
                    if (!date || !employeeId) return;
                    
                    // Подготовка данных для сохранения
                    const formData = new FormData();
                    formData.append('employee_id', employeeId);
                    formData.append('date', date);
                    formData.append('update_dashboard_day', '1');
                    
                    if (dashboard.currentDragData.type === 'work') {
                        formData.append('status', 'work');
                        formData.append('hours', dashboard.currentDragData.hours || '8');
                        formData.append('work_place', dashboard.currentDragData.place || 'other');
                    } else {
                        formData.append('status', dashboard.currentDragData.type);
                        formData.append('hours', '');
                        formData.append('work_place', '');
                    }
                    
                    // Отправка на сервер
                    const response = await fetch(`dashboard.php?month=${window.currentMonth}`, {
                        method: 'POST',
                        body: formData
                    });
                    
                    if (response.ok) {
                        dashboard.showNotification('Данные успешно сохранены!', 'success');
                        
                        // Обновляем только одну ячейку вместо полной перезагрузки
                        dashboard.updateSingleCell(employeeId, date, {
                            hours: dashboard.currentDragData.hours || '8',
                            status: dashboard.currentDragData.type === 'work' ? '' : dashboard.currentDragData.type,
                            workPlace: dashboard.currentDragData.place || 'other'
                        });
                    } else {
                        dashboard.showNotification('Ошибка при сохранении', 'error');
                    }
                    
                } catch (error) {
                    dashboard.showNotification('Ошибка сети: ' + error.message, 'error');
                }
            });
        });
    },

    // ==================== ПЕРЕТАСКИВАНИЕ МЕЖДУ ЯЧЕЙКАМИ ====================
    initCellDragAndDrop: function() {
        const cells = document.querySelectorAll('.day-cell');
        
        cells.forEach(cell => {
            // Делаем ячейки перетаскиваемыми
            cell.setAttribute('draggable', 'true');
            
            // Событие начала перетаскивания
            cell.addEventListener('dragstart', function(e) {
                if (!this.dataset.date || !this.dataset.employeeId) return;
                
                dashboard.dragSourceCell = this;
                
                // Данные для переноса
                const dragData = {
                    hours: this.dataset.hours || '',
                    status: this.dataset.status || '',
                    workPlace: this.dataset.workPlace || '',
                    employeeId: this.dataset.employeeId,
                    date: this.dataset.date
                };
                
                e.dataTransfer.setData('text/plain', JSON.stringify(dragData));
                
                // Визуальный эффект
                this.style.opacity = '0.5';
                this.style.border = '2px dashed #6632a8';
                
                // Создаем preview для перетаскивания
                const preview = document.createElement('div');
                preview.textContent = this.textContent;
                preview.style.padding = '8px 12px';
                preview.style.background = this.style.backgroundColor;
                preview.style.color = '#333';
                preview.style.borderRadius = '4px';
                preview.style.boxShadow = '0 2px 8px rgba(0,0,0,0.2)';
                document.body.appendChild(preview);
                e.dataTransfer.setDragImage(preview, 15, 15);
                
                setTimeout(() => document.body.removeChild(preview), 0);
            });
            
            // Событие окончания перетаскивания
            cell.addEventListener('dragend', function() {
                this.style.opacity = '1';
                this.style.border = '';
                dashboard.dragSourceCell = null;
            });
            
            // Событие наведения при перетаскивании
            cell.addEventListener('dragover', function(e) {
                if (dashboard.dragSourceCell && this !== dashboard.dragSourceCell) {
                    e.preventDefault();
                    this.classList.add('drag-over-cell');
                }
            });
            
            // Событие ухода с ячейки
            cell.addEventListener('dragleave', function() {
                this.classList.remove('drag-over-cell');
            });
            
            // Событие бросания на ячейку
            cell.addEventListener('drop', async function(e) {
                e.preventDefault();
                this.classList.remove('drag-over-cell');
                
                if (!dashboard.dragSourceCell || this === dashboard.dragSourceCell) return;
                
                try {
                    // Получаем данные из source ячейки
                    const dragData = JSON.parse(e.dataTransfer.getData('text/plain'));
                    
                    // Проверяем, что сотрудник тот же (или разрешаем копировать между сотрудниками)
                    if (dragData.employeeId !== this.dataset.employeeId) {
                        if (!confirm(`Перенести данные от ${dashboard.getEmployeeName(dragData.employeeId)} к ${dashboard.getEmployeeName(this.dataset.employeeId)}?`)) {
                            return;
                        }
                    }
                    
                    // Подготовка данных для сохранения
                    const formData = new FormData();
                    formData.append('employee_id', this.dataset.employeeId);
                    formData.append('date', this.dataset.date);
                    formData.append('update_dashboard_day', '1');
                    
                    if (dragData.status === 'work' || !dragData.status) {
                        formData.append('status', 'work');
                        formData.append('hours', dragData.hours || '8');
                        formData.append('work_place', dragData.workPlace || 'other');
                    } else {
                        formData.append('status', dragData.status);
                        formData.append('hours', '');
                        formData.append('work_place', '');
                    }
                    
                    // Отправка на сервер
                    const response = await fetch(`dashboard.php?month=${window.currentMonth}`, {
                        method: 'POST',
                        body: formData
                    });
                    
                    if (response.ok) {
                        dashboard.showNotification('Данные перенесены успешно!', 'success');
                        
                        // Обновляем целевую ячейку без перезагрузки
                        dashboard.updateSingleCell(this.dataset.employeeId, this.dataset.date, {
                            hours: dragData.hours || '8',
                            status: dragData.status === 'work' ? '' : dragData.status,
                            workPlace: dragData.workPlace || 'other'
                        });
                        
                        // Опционально: очищаем source ячейку
                        if (e.ctrlKey) { // Если зажат Ctrl - копируем, а не перемещаем
                            dashboard.showNotification('Данные скопированы', 'info');
                        } else {
                            // Очищаем исходную ячейку без перезагрузки
                            dashboard.clearCellUI(dashboard.dragSourceCell);
                            
                            // Отправляем запрос на очистку на сервере
                            const clearFormData = new FormData();
                            clearFormData.append('employee_id', dashboard.dragSourceCell.dataset.employeeId);
                            clearFormData.append('date', dashboard.dragSourceCell.dataset.date);
                            clearFormData.append('delete_dashboard_day', '1');
                            
                            fetch(`dashboard.php?month=${window.currentMonth}`, {
                                method: 'POST',
                                body: clearFormData
                            });
                        }
                        
                    } else {
                        dashboard.showNotification('Ошибка при переносе данных', 'error');
                    }
                    
                } catch (error) {
                    dashboard.showNotification('Ошибка: ' + error.message, 'error');
                }
            });
        });
    },

    clearCellUI: function(cell) {
        cell.style.backgroundColor = '';
        cell.textContent = '-';
        cell.dataset.status = '';
        cell.dataset.hours = '';
        cell.dataset.workPlace = '';
        
        // Обновляем подсказку
        this.updateCellTooltip(cell);
    },

    updateCellTooltip: function(cell) {
        // Удаляем старую подсказку
        const oldTooltip = cell.querySelector('.cell-tooltip');
        if (oldTooltip) oldTooltip.remove();
        
        // Создаем новую подсказку
        const tooltip = document.createElement('div');
        tooltip.className = 'cell-tooltip';
        
        if (cell.dataset.status) {
            const statusNames = {
                'vacation': 'Отпуск',
                'sick': 'Больничный',
                'weekend': 'Выходной'
            };
            tooltip.textContent = statusNames[cell.dataset.status] || cell.dataset.status;
        } else {
            tooltip.textContent = `${this.workPlaces[cell.dataset.workPlace] || 'Работа'} - ${cell.dataset.hours || '0'}ч`;
        }
        
        cell.appendChild(tooltip);
    },

    getEmployeeName: function(employeeId) {
        return this.employees[employeeId] || 'Неизвестный';
    },

    // ==================== ОБРАБОТЧИКИ СОБЫТИЙ ====================
    initEventHandlers: function() {
        // Форма легенды
        const form = document.getElementById('legend-edit-form');
        if (form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                dashboard.saveLegendData();
            });
        }
        
        // Кнопка переключения режима drag & drop
        const dragToggleBtn = document.getElementById('drag-mode-toggle');
        if (dragToggleBtn) {
            dragToggleBtn.addEventListener('click', this.toggleDragMode.bind(this));
        }
        
        // Быстрый выбор месяца
        const monthSelect = document.getElementById('monthSelect');
        if (monthSelect) {
            monthSelect.addEventListener('change', function() {
                const showDismissed = document.getElementById('showDismissed')?.checked ? 1 : 0;
                window.location.href = `?month=${this.value}&show_dismissed=${showDismissed}`;
            });
        }
        
        // Глобальные обработчики клавиш
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                if (dashboard.isEditing) {
                    dashboard.cancelEdit();
                }
                if (dashboard.isDragMode) {
                    dashboard.toggleDragMode();
                }
                
                // Закрываем модальное окно
                const modal = document.getElementById('editDashboardDayModal');
                if (modal && modal.style.display === 'block') {
                    dashboard.closeModal();
                }
            }
            
            if (dashboard.dragSourceCell) {
                if (e.ctrlKey) {
                    document.body.classList.add('drag-copy-mode');
                    document.body.classList.remove('drag-move-mode');
                } else {
                    document.body.classList.add('drag-move-mode');
                    document.body.classList.remove('drag-copy-mode');
                }
            }
        });
        
        document.addEventListener('keyup', function() {
            document.body.classList.remove('drag-copy-mode', 'drag-move-mode');
        });
        
        // Сохраняем оригинальные ключи для валидации
        document.querySelectorAll('.key-input').forEach(input => {
            input.dataset.originalKey = input.value;
        });
        
        document.addEventListener('input', function(e) {
            if (e.target.classList.contains('key-input')) {
                dashboard.validateKeys();
            }
        });
    }
};

// Инициализация при загрузке документа
document.addEventListener('DOMContentLoaded', function() {
    dashboard.init();
});