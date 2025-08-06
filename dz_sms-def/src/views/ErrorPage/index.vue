<template src="./template.html"></template>

<script>
export default {
  name: "ErrorPage",
  created() {
    let meta_list = document.getElementsByTagName("meta");
    let meta_exist = false;
    for (let i = 0; i < meta_list.length; i++) {
      meta_list[i].name == "prerender-status-code" &&
      meta_list[i].content == "404"
        ? (meta_exist = true)
        : "";
    }
    if (!meta_exist) {
      var meta = document.createElement("meta");
      meta.setAttribute("name", "prerender-status-code");
      meta.content = "404";
      document.getElementsByTagName("head")[0].appendChild(meta);
    }

    this.$PageInit(
      this,
      "頁面不存在 | 大力簡訊 | 商務簡訊平台",
      "您所查詢的頁面不存在或目前無法存取，您可以回到首頁或前往其他頁面。"
    );
  },
};
</script>
