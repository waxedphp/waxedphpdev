<?php
namespace Waxedphp\Waxedphpdev\Php\Builders;

use Waxedphp\Waxedphp\Php\Config;
use Waxedphp\Waxedphp\Waxed;

class Webpack {

/*
npm install sass-loader sass webpack --save-dev
npm install postcss postcss-cli autoprefixer
npm install --save-dev mini-css-extract-plugin
npm install --save-dev postcss-loader postcss
npm install --save-dev babel-loader @babel/core
npm install @babel/preset-env --save-dev
*/

  private ?Config $config = null;

  private bool $minimize = true;

  public function __construct() {
    $this->config = new Config();
  }

  public function dontMinimize() {
    $this->minimize = false;
  }

  public function allowBuild(string $usage) {
    $cfg = $this->config->getConfig();
    $assets = $cfg['writable_path'];
    if (!is_dir($assets)) mkdir($assets);
    if (!is_dir($assets . '/' . $usage)) mkdir($assets . '/' . $usage);
    chmod($assets . '/' . $usage, 0755);
  }

  public function build(string $usage) {
    $waxed = new Waxed();
    $waxed->route('/')->configure()->setDevelopment(true);
    $waxed->plugin->uses(explode('-', $usage))->prepare_build();

    $cfg = $this->config->getConfig();
    $assets = $cfg['writable_path'];
    if (!is_dir($assets)) mkdir($assets);
    if (!is_dir($assets . '/' . $usage)) mkdir($assets . '/' . $usage);

    $s = "\n";
    $s.= "import jQuery from 'jquery';\n";
    //$s.= "console.log(jQuery);\n";
    $s.= "\n";
    //$s.= "window.jQuery = jQuery;\n";
    //$s.= "window.$ = $ = jQuery;\n";

    $s.= "globalThis.$ = jQuery;\n";
    $s.= "globalThis.jQuery = jQuery;\n";

    $s.= "\n";
    $s.= "globalThis._ = require('lodash');\n";
    $s.= file_get_contents($assets . '/' . $usage . '/loader.js');
    file_put_contents($assets . '/' . $usage . '/loader.js', $s);


    $cmd = 'npx webpack ';
    $cmd.= '--progress ';
    $cmd.= '--config ' . escapeshellarg($this->makeConfig()) . ' ';
    $cmd.= '--entry-reset ';
    $cmd.= '--entry ' . escapeshellarg($assets . '/' . $usage . '/loader.js') . ' ';
    $cmd.= '--output-path=' . escapeshellarg($assets . '/' . $usage . '/') . ' ';
    $re = [];
    exec($cmd, $re);
    $ldr = $assets . '/' . $usage . '/loader.js';
    if (is_file($ldr)) unlink($ldr);
    print_r($re);
  }

  public function makeConfig():string {
    $f = $this->config->getDataDir() . '/webpack.config.cjs';
    $b = $this->config->getDataDir() . '/myBabelPreset';
    //if (is_file($f)) return $f;
    $cfg = $this->config->getConfig();
    $s = '' . "\n";
    $s.= "const path = require('path');\n";
    $s.= "const webpack = require('webpack');\n";
    $s.= "const TerserPlugin = require('terser-webpack-plugin');\n";
    $s.= "const MiniCssExtractPlugin = require('mini-css-extract-plugin');\n";
    $s.= "\n";
    $s.= "module.exports = {\n";
    $s.= "  mode: 'production',\n";
    $s.= "  resolve: {\n";
    //$s.= "    modules: [path.resolve(__dirname, '../node_modules'), 'node_modules']\n";
    $s.= "    modules: " . json_encode([$cfg['nodejs_path'], 'node_modules']) . "\n";
    $s.= "  },\n";

    $s.= "  output: {\n";
    $s.= "    publicPath: 'auto',\n";
    $s.= "  },\n";

    $s.= "  module: {\n";
    $s.= "    rules: [\n";
    $s.= "      {\n";
    $s.= '      test: /\.css$/i,'."\n";
    $s.= "      use: [{\n";
    $s.= "        loader: MiniCssExtractPlugin.loader,\n";
    //$s.= "        options: { publicPath: './' }\n";
    $s.= "      }, {\n";
    $s.= "        loader: 'css-loader'\n";
    $s.= "      }, {\n";
    $s.= "        loader: 'string-replace-loader',\n";
    $s.= "        options: {\n";
    $s.= "          search: /,\\s*url\\([\"']?https:\\/\\/cdn\\.jsdelivr\\.net[^)]*\\)\\s*format\\([\"']woff2[\"']\\)/g,\n";
    $s.= "          replace: '',\n";
    $s.= "        },\n";
    $s.= "      }]\n";
    $s.= "      }, {\n";
    $s.= '      test: /\.(scss)$/,'."\n";
    $s.= "      use: [{\n";
    $s.= "          loader: MiniCssExtractPlugin.loader,\n";
    //$s.= "          options: { publicPath: './' }\n";
    $s.= "        }, {\n";
    $s.= "          loader: 'css-loader'\n";
    $s.= "        }, {\n";
    $s.= "          loader: 'postcss-loader',\n";
    $s.= "          options: {\n";
    $s.= "          }\n";
    $s.= "        }, {\n";
    $s.= "          loader: 'sass-loader'\n";
    $s.= "        }]\n";
    $s.= "      },\n";

    // beercss asks for its own address (import.meta.url), and webpack would write
    // the full path from your computer into the public file
    $s.= "      {\n";
    $s.= '        test: /[\\\\\/]beercss[\\\\\/]dist[\\\\\/].*\.js$/,'."\n";
    $s.= "        loader: 'string-replace-loader',\n";
    $s.= "        options: {\n";
    $s.= "          search: /import\\.meta\\.url/g,\n";
    $s.= "          replace: '\"https://beercss.invalid/beer.min.js\"',\n";
    $s.= "        },\n";
    $s.= "      },\n";

    $s.= "      {\n";
    $s.= "        test: /\.woff2$/,\n";
    $s.= "        type: 'asset/resource',\n";
    $s.= "        generator: { filename: '[name][ext]' },\n";
    $s.= "      },\n";

    $s.= "      {\n";
    //$s.= '          test: /\.m?js$/,'."\n";
    $s.= '          test: /\.(?:js|mjs|cjs)$/,'."\n";
    $s.= "          exclude: /node_modules/,\n";
    $s.= "          use: {\n";
    $s.= "            loader: 'babel-loader',\n";
    $s.= "            options: {\n";
    $s.= "              targets: 'defaults',\n";//added !!!
    //$s.= "              presets: ['".$b."' ,'@babel/preset-env']\n";
    $s.= "              presets: ['@babel/preset-env']\n";
    $s.= "            }\n";
    $s.= "          }\n";
    $s.= "      }\n";

    $s.= "    ]},\n";

    if ($this->minimize) {
      $s.= "  optimization: {\n";
      $s.= "    minimizer: [new TerserPlugin({\n";
      $s.= "      extractComments: false,\n";
      $s.= "    })],\n";
      $s.= "  },\n";
    } else {
      $s.= "  optimization: {\n";
      $s.= "    minimize: false\n";
      $s.= "  },\n";
    }

    $s.= "  plugins: [\n";
    $s.= "    new webpack.BannerPlugin(new Date().toString()),\n";
    $s.= "    new MiniCssExtractPlugin(),\n";
    $s.= "    new webpack.ProvidePlugin({\n";
    $s.= '      $: "jquery",'."\n";
    $s.= '      jQuery: "jquery",'."\n";
    $s.= '      _: "lodash"'."\n";
    //$s.= '      "window.jQuery": "jquery"'."\n";
    $s.= "    })\n";
    $s.= "  ]\n";
    $s.= "  };\n";
    $s.= "\n";
    file_put_contents($f, $s);
    return $f;
  }

}
