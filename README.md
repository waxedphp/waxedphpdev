# Waxedphpdev

Development tools for [Waxedphp](https://github.com/waxedphp/waxedphp), the PHP framework for rapid web frontend development.

This package adds what you need while building an application, and what you don't want on a production server:

- **Development mode:** plugin JavaScript and CSS are served directly from their packages, with no build step.
- **The `wax` command:** configures Waxedphp and builds production files.
- **Asset builders:** bundle JavaScript and CSS with Webpack, or with esbuild (experimental).
- **Template compiler:** turns `mark2` HTML templates into JavaScript files.
- **Composer hooks:** install the Node.js build tools for you.

> **Do not install this package in production.** It runs shell commands and shows filesystem paths in its output. Always add it with `--dev`.

## Requirements

- PHP 8.0 or newer
- Composer
- Node.js with npm
- Bash
- An application with a `public` directory in its root

## Installation

```bash
composer require waxedphp/waxedphp
composer require --dev waxedphp/waxedphpdev
```

Install the Node.js build tools. Run this in the root directory of your application:

```bash
vendor/bin/wax --install
```

This runs `pkg/install.sh`, which adds Webpack, esbuild, Babel, Sass, PostCSS and other tools to your `package.json`.

> **Note:** the script also sets `jquery` to version 3.8.0 in your `package.json`, and adds jQuery 4 under the name `jquery4`. If your application needs a different jQuery version, check `package.json` afterwards.

### Automatic installation (optional)

To run the install scripts whenever Composer installs a `waxedphp/*` package, add these hooks to the `composer.json` of your application:

```json
"scripts": {
    "post-update-cmd": "Waxedphp\\Waxedphp\\Install::postUpdate",
    "post-package-install": "Waxedphp\\Waxedphp\\Install::postPackageInstall",
    "post-package-update": "Waxedphp\\Waxedphp\\Install::postPackageUpdate",
    "post-package-uninstall": "Waxedphp\\Waxedphp\\Install::postPackageUninstall"
}
```

The hooks are safe to keep in production. Without this package they do nothing.

## Usage

Run every `wax` command in the root directory of your application.

### 1. Configure

```bash
vendor/bin/wax --development \
  --design-path="$PWD/public/html/" \
  --assets-path="$PWD/public/assets/" \
  --nodejs-path="$PWD/node_modules/"
```

Use absolute paths ending with a slash. The directories must already exist.

Settings are saved in `vendor/waxedphp/.data/`. If you delete the `vendor` directory, run this command again.

### 2. Develop

Name the plugins that each page uses. `inMethod()` records the combination, so that `wax` knows what to build later:

```php
$waxed = new \Waxedphp\Waxedphp\Waxed();
$waxed->route('home')->configure();

$waxed->plugin->uses('base')->inMethod(__CLASS__, __FUNCTION__);
$waxed->pick('main')->display(['name' => 'World'], 'hello');

echo $waxed->view('main', 'index');
```

In development mode, your application must also pass plugin and template URLs to Waxedphp. See the [quick start](https://github.com/waxedphp/waxedphp/blob/main/doc/quickstart.md) for example controllers.

### 3. Build for production

Open each page at least once in development mode, so that its plugins are recorded. Then run:

```bash
vendor/bin/wax --list         # show what will be built
vendor/bin/wax --compile      # build it with Webpack
vendor/bin/wax --production   # switch to production mode
```

Each plugin combination gets its own directory, for example `public/assets/base/main.js`.

On the production server, leave out the development packages and copy the built `public/assets` directory there:

```bash
composer install --no-dev
```

## Commands

### Setup

| Command | Description |
|---|---|
| `--help` | Show help |
| `--install` | Install the build tools |
| `--install=PACKAGE` | Run the install script of `waxedphp/PACKAGE` |
| `--install-all` | Run the install scripts of all `waxedphp/*` packages |
| `--development` | Switch to development mode |
| `--production` | Switch to production mode |

### Building

| Command | Description |
|---|---|
| `--list` | List the recorded plugin combinations |
| `--reset` | Clear that list |
| `--compile` | Build everything on the list with Webpack |
| `--compile=N` | Build only item number `N` |
| `--compilees` | Build everything with esbuild (experimental) |
| `--compilees=N` | Build only item number `N` with esbuild (experimental) |
| `--templates=SKIN` | Compile the templates in the `SKIN` directory |
| `--clear` | Remove built files that are no longer on the list |

The compile commands work only in development mode.

### Configuration

| Command | Description |
|---|---|
| `--design-path=PATH` | Directory with HTML templates |
| `--assets-path=PATH` | Directory for built files |
| `--nodejs-path=PATH` | The `node_modules` directory |
| `--vocab-path=PATH` | Directory with language files |
| `--design-route=ROUTE` | URL of templates, for example `/html/` |
| `--action-route=ROUTE` | URL of AJAX actions, for example `/{ROUTE}/action` |
| `--plugin-route=ROUTE` | URL of plugin files in development mode, for example `/{ROUTE}/plugin/` |
| `--engine=NAME` | Template engine, for example `mark2` |
| `--chunked`, `--not-chunked` | Turn chunked responses on or off |

You can combine several options in one command.

## Compiling templates

```bash
vendor/bin/wax --templates=skin
```

This compiles every `.html` file in the `skin` directory inside your design path, and saves the result in `skin/assets/js/`. The directory name may contain only letters and digits, and subdirectories are not included.

To use the compiled templates, switch the engine:

```bash
vendor/bin/wax --engine=mark2js
```

The browser then doesn't have to compile templates itself. This helps with a Content Security Policy that forbids `unsafe-eval`.

## Security

- Use this package only on development computers and build servers.
- Never turn on development mode on a public server.
- `wax --install` and the Composer hooks run the `install.sh` script of `waxedphp/*` packages. Install only packages you trust.

## Troubleshooting

**"For development mode, please "require-dev" package"**
Development mode is on, but this package isn't installed. Install it with `composer require --dev waxedphp/waxedphpdev`, or turn development mode off.

**"Please run in the root directory of framework."**
Run `wax` in the directory that contains `public`.

**`--compile` creates no files**
Check that `--list` shows at least one item and that development mode is on. Then run `vendor/bin/wax --install` again.

## License

MIT
