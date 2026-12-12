# Практическая работа №8 — модели и Repository

Запуск: `php -S 127.0.0.1:8000 -t public public/index.php`, затем откройте `http://127.0.0.1:8000`.

`products.json` и `categories.json` → `ProductRepository` → объекты `Product` и `Category` → `CatalogController` → представление. `CatalogController` получает Repository через конструктор, а view не читает файлы и не фильтрует данные. Есть фильтр категории, сортировка по имени/цене, страница товара по id и пустое состояние неизвестной категории.

В `src/` включены пространства имён `App\Model`, `App\Repository`, `App\Controller`, `App\Core`; учебный `spl_autoload_register` сопоставляет класс с путём файла. `catalog_cases.csv` содержит сценарии: все (24), книги (6) и неизвестная категория (0). Проверьте `/catalog`, `?category=1&sort=price`, `?category=99` и `/product/99999`.

PHP CLI 8.0+. README и исходный dataset включены. Для сдачи создайте удалённый Git-репозиторий.
