            </div> <!-- Закрываем content-wrapper -->
        </main>
    </div> <!-- Закрываем app-container -->

    <!-- Основные скрипты -->
    <script src="../assets/js/main.js"></script>
    
    <!-- Скрипт для переключения темы -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const themeToggle = document.querySelector('.theme-toggle');
            const prefersDarkScheme = window.matchMedia('(prefers-color-scheme: dark)');
            
            // Проверяем сохраненную тему
            const currentTheme = localStorage.getItem('theme');
            if (currentTheme === 'dark' || (!currentTheme && prefersDarkScheme.matches)) {
                document.body.classList.add('dark-theme');
                themeToggle.querySelector('.light-icon').style.display = 'none';
                themeToggle.querySelector('.dark-icon').style.display = 'inline-block';
            }
            
            // Обработчик переключения темы
            themeToggle.addEventListener('click', function() {
                const isDark = document.body.classList.toggle('dark-theme');
                themeToggle.querySelector('.light-icon').style.display = isDark ? 'none' : 'inline-block';
                themeToggle.querySelector('.dark-icon').style.display = isDark ? 'inline-block' : 'none';
                localStorage.setItem('theme', isDark ? 'dark' : 'light');
            });

            // Обработчик для боковой панели
            const sidebarToggles = document.querySelectorAll('.sidebar-toggle, .sidebar-toggle-mobile');
            sidebarToggles.forEach(toggle => {
                toggle.addEventListener('click', function() {
                    const isCollapsed = document.body.classList.toggle('sidebar-collapsed');
                    
                    // Сохраняем состояние в cookie на 30 дней
                    const date = new Date();
                    date.setTime(date.getTime() + (30 * 24 * 60 * 60 * 1000));
                    document.cookie = `sidebar_collapsed=${isCollapsed}; expires=${date.toUTCString()}; path=/`;
                    
                    // Обновляем иконку
                    const icon = document.querySelector('.sidebar-toggle i');
                    if (icon) {
                        icon.className = isCollapsed ? 'fas fa-chevron-right' : 'fas fa-chevron-left';
                    }
                });
            });

            // Закрытие боковой панели при клике вне ее на мобильных
            document.addEventListener('click', function(e) {
                if (window.innerWidth < 768 && 
                    !e.target.closest('.sidebar') && 
                    !e.target.closest('.sidebar-toggle-mobile') &&
                    !document.body.classList.contains('sidebar-collapsed')) {
                    document.body.classList.add('sidebar-collapsed');
                }
            });
        });
    </script>
    
    <!-- Дополнительные скрипты для текущей страницы -->
    <?php if (isset($pageScripts)): ?>
        <?php foreach ($pageScripts as $script): ?>
            <script src="../assets/js/<?= htmlspecialchars($script) ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
    

    <?php include $_SERVER['DOCUMENT_ROOT'] . "/includes/chat_html.php"; ?>

    
</body>
</html>