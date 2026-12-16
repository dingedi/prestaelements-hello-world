# Presta Elements Hello World

An example PrestaShop module that adds a widget, **Hello World**, to Presta Elements. Copy it to write your own widgets.

Requires Presta Elements 6.0.23 or later.

## Install

```bash
zip -r prestaelementshelloworld.zip prestaelementshelloworld
```

Upload the ZIP in **Modules > Module Manager**, then open a page in Presta Elements: the widget is in the **Basic** category.

## How it works

- `prestaelementshelloworld.php` registers on the `actionPrestaElementsInit` hook, then adds the widget with `elementor/widgets/register`.
- `widgets/HelloWorld.php` is the widget. It uses Elementor's widget API (`\Elementor\Widget_Base`), as on WordPress: see the [Elementor developers documentation](https://developers.elementor.com/docs/widgets/).

## License

GPL-3.0-or-later, see [LICENSE](LICENSE).
