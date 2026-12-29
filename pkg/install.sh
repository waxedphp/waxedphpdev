#!/bin/bash
set -e
# "npm pkg set" fails when the project has no package.json yet
[ -f package.json ] || echo '{ "private": true }' > package.json
npm pkg set dependencies.jquery='npm:jquery@3.8.0'
npm pkg set dependencies.jquery4='npm:jquery@^4.1.0'
npm install lodash
npm install --save-dev webpack
npm install --save-dev webpack-cli
npm install --save-dev css-loader
npm install --save-dev sass
npm install --save-dev sass-loader
npm install --save-dev postcss
npm install --save-dev postcss-cli
npm install --save-dev postcss-loader
npm install --save-dev autoprefixer
npm install --save-dev mini-css-extract-plugin
npm install --save-dev babel-loader
npm install --save-dev @babel/core
npm install --save-dev @babel/preset-env
npm install --save-dev terser
npm install --save-dev terser-webpack-plugin
npm install --save-dev string-replace-loader
npm install --save-exact --save-dev esbuild
