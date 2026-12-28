#!/bin/bash
npm pkg set dependencies.jquery='npm:jquery@^3.8.0'
npm pkg set dependencies.jquery4='npm:jquery@^4.1.0'
npm install
#npm install jquery@3.8.0
npm install lodash
npm install --save-dev css-loader
npm install --save-dev sass-loader sass webpack
npm install --save-dev postcss postcss-cli autoprefixer
npm install --save-dev mini-css-extract-plugin
npm install --save-dev postcss-loader postcss
npm install --save-dev babel-loader @babel/core
npm install --save-dev @babel/preset-env
npm install --save-dev webpack
npm install --save-dev terser-webpack-plugin
npm install --save-dev terser
npm install --save-dev string-replace-loader

npm install --save-exact --save-dev esbuild
