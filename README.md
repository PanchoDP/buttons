  <picture>
    <img alt="Logo for Buttons" src="art/buttons.png">
  </picture>

# Buttons

Simple and Elegant buttons.

## Installation

You can install the package via composer:

```bash
composer require panchodp/buttons
```
Then publish the assets:

```bash
php artisan vendor:publish --tag=buttons
```
This will copy the CSS and JS files to the `public/vendor/buttons` directory.



## Usage

Put the following code in your blade file:

```blade
<link rel="stylesheet" href="vendor/buttons/css/buttons.css">
<script src="vendor/buttons/js/buttons.js"></script>
```

## Contributing

Pull requests are welcome. For major changes, please open an issue first
to discuss what you would like to change.

Please make sure to update tests as appropriate.

## License

[MIT](https://github.com/PanchoDP/buttons/blob/master/LICENSE.md)