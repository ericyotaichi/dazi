<template src="./template.html"></template>

<script>
export default {
  name: "DownloadCenter",
  data() {
    return {
      file_data: [
        {
          title: "會員註冊",
          link: process.env.VUE_APP_BASEURL + "doc/註冊教學.pdf",
        },
        {
          title: "自訂罐頭簡訊",
          link: process.env.VUE_APP_BASEURL + "doc/罐頭訊息教學.pdf",
        },
        {
          title: "點數購買",
          link: process.env.VUE_APP_BASEURL + "doc/點數購買.pdf",
        },
        {
          title: "進階參數發送",
          link: process.env.VUE_APP_BASEURL + "doc/進階參數發送.pdf",
        },
      ],
    };
  },
  created() {
    this.$PageInit(this, "教學文件 | 大力簡訊 | 商務簡訊平台");
  },
};
</script>
