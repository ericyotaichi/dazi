const CompressionPlugin = require("compression-webpack-plugin");

module.exports = {
  filenameHashing: true,
  publicPath: "/",
  devServer: {
    proxy: {
      "/api": {
        target: "https://gcp.sms-dz1952888.com/",
        secure: false,
        pathRewrite: {
          "^/api": "/",
        },
      },
    },
  },
  configureWebpack: () => {
    if (process.env.NODE_ENV === "production") {
      return {
        plugins: [
          new CompressionPlugin({
            test: /\.js$|\.html$|\.css$/,
            threshold: 10240,
            deleteOriginalAssets: false,
          }),
        ],
        optimization: {
          runtimeChunk: "single",
          splitChunks: {
            chunks: "all",
            maxInitialRequests: Infinity,
            minSize: 20000,
            cacheGroups: {
              vendor: {
                test: /[\\/]node_modules[\\/]/,
                name(module) {
                  const packageName = module.context.match(
                    /[\\/]node_modules[\\/](.*?)([\\/]|$)/
                  )[1];
                  return `npm.${packageName.replace("@", "")}`;
                },
              },
            },
          },
        },
      };
    }
  },
};
