# Кастомная тема WordPress: Doctors Directory

Тема реализует полный каталог врачей по требованиям тестового задания.

## Основные характеристики

- Версия WordPress: протестировано на 6.x (актуальная на 2026 год)
- Кастомный тип записей: `doctors` (slug: doctors)
- Таксономии:
  - `specialization` — иерархическая (как рубрики)
  - `city` — иерархическая (рекомендовано для вложенности страна → город → район)
- Мета-поля для доктора:
  - `doctor_experience` — стаж (число, лет)
  - `doctor_price_from` — цена от (число)
  - `doctor_rating` — рейтинг (0–5, с шагом 0.1)
- Метабокс в админке (в сайдбаре редактора доктора)
- Шаблоны:
  - `archive-doctors.php` — список карточек (9 на страницу, пагинация, фильтры)
  - `single-doctors.php` — страница одного доктора
- Фильтры на архиве (через GET-параметры):
  - ?specialization=slug
  - ?city=slug
  - ?sort=rating_desc | price_asc | experience_desc
- Полностью на чистом коде (без ACF, Elementor, конструкторов)
- Безопасность: nonce, санитизация, экранирование вывода

## Установка и запуск

1. Скопируй папку темы в `/wp-content/themes/`
2. Активируй тему в админке → Внешний вид → Темы
3. Обязательно обнови постоянные ссылки:  
   Настройки → Постоянные ссылки → Сохранить изменения  
   (иначе архивы и одиночные страницы не заработают)
4. (Опционально) Установи чистую тему-родительницу `_s` или Twenty Twenty-Five, если тестируешь на минимальной базе

## URL для проверки

- Архив всех докторов:  
  `/doctors/`

- Архив по специализации:  
  `/specialization/terapevt/`  
  `/specialization/hirurg/`

- Архив по городу:  
  `/city/dusseldorf/`  
  `/city/moskva/`

- Одиночная страница доктора:  
  `/doctors/ivanov-ivan-ivanovich/`

- Примеры с фильтрами и сортировкой:  
  `/doctors/?specialization=terapevt&city=moskva`  
  `/doctors/?sort=rating_desc`  
  `/doctors/?specialization=hirurg&sort=price_asc`  
  `/doctors/page/2/?specialization=terapevt&city=moskva&sort=experience_desc`

## Как наполнить демо-данными

1. Перейди в админку → Доктора → Добавить нового
2. Заполни поля:
   - Заголовок → ФИО врача
   - Изображение записи (featured image) — фото врача
   - Отрывок (excerpt) — краткое описание
   - Основной редактор — полная биография / достижения
   - Таксономии:
     - Специализации → создай несколько (можно вложенные: Терапия → Кардиология)
     - Города → создай иерархию (Германия → Дюссельдорф, Россия → Москва)
   - Метабокс «Дополнительные данные врача» (в сайдбаре):
     - Стаж: число (например 15)
     - Цена от: число (например 3500)
     - Рейтинг: 0–5 (например 4.8)
3. Создай хотя бы 15–20 записей, чтобы увидеть пагинацию и фильтры в работе

## Технические заметки

- Все модификации основного запроса архива сделаны через `pre_get_posts` с проверкой `is_main_query()` и `is_post_type_archive('doctors')` — не ломает другие страницы и лупы
- Входные параметры из GET санитизированы (`sanitize_text_field`)
- Вывод экранирован (`esc_html`, `esc_attr`, `esc_url`)
- Метабоксы защищены nonce + проверкой прав
- Пагинация стандартная (`the_posts_pagination`) — автоматически сохраняет фильтры в ссылках страниц
- Количество записей на странице: 9 (задано через `pre_get_posts`)
- Код структурирован по функциям, но пока находится в `functions.php` темы (для простоты проверки). В продакшене рекомендуется вынести CPT, таксономии и мета в отдельный плагин.


[![Build Status](https://travis-ci.org/Automattic/_s.svg?branch=master)](https://travis-ci.org/Automattic/_s)

_s
===

Hi. I'm a starter theme called `_s`, or `underscores`, if you like. I'm a theme meant for hacking so don't use me as a Parent Theme. Instead try turning me into the next, most awesome, WordPress theme out there. That's what I'm here for.

My ultra-minimal CSS might make me look like theme tartare but that means less stuff to get in your way when you're designing your awesome theme. Here are some of the other more interesting things you'll find here:

* A modern workflow with a pre-made command-line interface to turn your project into a more pleasant experience.
* A just right amount of lean, well-commented, modern, HTML5 templates.
* A custom header implementation in `inc/custom-header.php`. Just add the code snippet found in the comments of `inc/custom-header.php` to your `header.php` template.
* Custom template tags in `inc/template-tags.php` that keep your templates clean and neat and prevent code duplication.
* Some small tweaks in `inc/template-functions.php` that can improve your theming experience.
* A script at `js/navigation.js` that makes your menu a toggled dropdown on small screens (like your phone), ready for CSS artistry. It's enqueued in `functions.php`.
* 2 sample layouts in `sass/layouts/` made using CSS Grid for a sidebar on either side of your content. Just uncomment the layout of your choice in `sass/style.scss`.
Note: `.no-sidebar` styles are automatically loaded.
* Smartly organized starter CSS in `style.css` that will help you to quickly get your design off the ground.
* Full support for `WooCommerce plugin` integration with hooks in `inc/woocommerce.php`, styling override woocommerce.css with product gallery features (zoom, swipe, lightbox) enabled.
* Licensed under GPLv2 or later. :) Use it to make something cool.

Installation
---------------

### Requirements

`_s` requires the following dependencies:

- [Node.js](https://nodejs.org/)
- [Composer](https://getcomposer.org/)

### Quick Start

Clone or download this repository, change its name to something else (like, say, `megatherium-is-awesome`), and then you'll need to do a six-step find and replace on the name in all the templates.

1. Search for `'_s'` (inside single quotations) to capture the text domain and replace with: `'megatherium-is-awesome'`.
2. Search for `_s_` to capture all the functions names and replace with: `megatherium_is_awesome_`.
3. Search for `Text Domain: _s` in `style.css` and replace with: `Text Domain: megatherium-is-awesome`.
4. Search for <code>&nbsp;_s</code> (with a space before it) to capture DocBlocks and replace with: <code>&nbsp;Megatherium_is_Awesome</code>.
5. Search for `_s-` to capture prefixed handles and replace with: `megatherium-is-awesome-`.
6. Search for `_S_` (in uppercase) to capture constants and replace with: `MEGATHERIUM_IS_AWESOME_`.

Then, update the stylesheet header in `style.css`, the links in `footer.php` with your own information and rename `_s.pot` from `languages` folder to use the theme's slug. Next, update or delete this readme.

### Setup

To start using all the tools that come with `_s`  you need to install the necessary Node.js and Composer dependencies :

```sh
$ composer install
$ npm install
```

### Available CLI commands

`_s` comes packed with CLI commands tailored for WordPress theme development :

- `composer lint:wpcs` : checks all PHP files against [PHP Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/php/).
- `composer lint:php` : checks all PHP files for syntax errors.
- `composer make-pot` : generates a .pot file in the `languages/` directory.
- `npm run compile:css` : compiles SASS files to css.
- `npm run compile:rtl` : generates an RTL stylesheet.
- `npm run watch` : watches all SASS files and recompiles them to css when they change.
- `npm run lint:scss` : checks all SASS files against [CSS Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/css/).
- `npm run lint:js` : checks all JavaScript files against [JavaScript Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/javascript/).
- `npm run bundle` : generates a .zip archive for distribution, excluding development and system files.

Now you're ready to go! The next step is easy to say, but harder to do: make an awesome WordPress theme. :)

Good luck!
