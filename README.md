# LDK Пакет DashboardUI <!-- omit in toc -->

- [Вимоги](#вимоги)
  - [Маршрути (Routes)](#маршрути-routes)
- [Структура теми дашборду](#структура-теми-дашборду)
  - [Шаблони (Layouts)](#шаблони-layouts)
    - [Глобальні властивості](#глобальні-властивості)
  - [Компоненти](#компоненти)
    - [Віджети](#віджети)
- [Ресурси](#ресурси)

## Вимоги

### Маршрути (Routes)

- **/logout**: `POST`

## Структура теми дашборду

Ваша тема повинна включати наступну структуру

### Шаблони (Layouts)

- full (повний)
- horizontal (горизонтальний)
- blank (порожній)

#### Глобальні властивості

`header`: `= false`, щоб приховати заголовок
`menu`: `= false`, щоб приховати меню

---

### Компоненти

- badge (значок)
  - `color`: primary, secondary, success, danger, warning, info, light, dark. За замовчуванням **light**
  - `pill`: отримати округлу форму
- form (форма)
  - `action`: url для відправки
  - `method`: за замовчуванням `POST`
- form-input (поле введення форми)
  - **де `$slot` — це мітка (label) та плейсхолдер**
  - `name`
  - `required`
  - `<x-slot name="before"></x-slot>`
  - `icon-before`
  - `<x-slot name="after"></x-slot>`
  - `icon-after`
  - `mask`: додати текст під полем введення
  - `dir`: rtl або ltr
- form-label (мітка форми)
  - `required`: за замовчуванням false
- form-submit (кнопка відправки форми)
- card (картка)
  - `title`
  - `subtitle`
  - `image`
  - `align`: center, left, right
- button (кнопка)
  - `color`: за замовчуванням **info**
  - `size`: за замовчуванням **normal**
  - `expand`: за замовчуванням **normal**
  - `href`: перетворює на тег **<a> anchor**
- login (вхід)
  - **$slot** буде додано в додатковий розділ
  - `action`: дія форми для відправки
  - `title`
  - `subtitle`
  - `email-input-name`
  - `password-input-name`
  - `remember-checkbox-name`
- row (рядок)
- col (колонка)
  - `size`
  - `md`
  - `lg`
- flex
  - `x`: у напрямку flex: start, end, center, between, around
  - `y`: у протилежному напрямку flex: start, end, center, baseline, stretch

#### Віджети

- progress bar (індикатор прогресу)
  - `value`: значення індикатора прогресу
  - `color`
