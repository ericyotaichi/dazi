<template src="./template.html"></template>

<script>
import { SendApiServiceApply } from "@/api/application.js";
export default {
  name: "APIService",
  methods: {
    SendAPI() {
      SendApiServiceApply().then((res) => {
        if (res.code == 200) {
          this.$store.commit("SetDialog", {
            title: "已提出申請",
            content: "已成功提出申請，我們將會盡快請專人與您聯絡",
            status: true,
          });
        } else if (res.code == 401) {
          this.$store.commit("SetDialog", {
            title: "發生錯誤",
            content: "請先註冊成為會員，並於登入後再進行申請謝謝！",
            status: true,
          });
        }
      });
    },
  },
  created() {
    this.$PageInit(this, "API介接 | 大力簡訊 | 商務簡訊平台");
  },
};
</script>
