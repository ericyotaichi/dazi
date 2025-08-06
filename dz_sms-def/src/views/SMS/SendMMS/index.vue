<template src="./template.html"></template>

<script>
import { SendMMSServiceApply } from "@/api/application";
export default {
  name: "SendMMS",
  methods: {
    // 發送MMS申請服務信件
    SendMMS() {
      SendMMSServiceApply().then((res) => {
        if (res.code == 200) {
          this.$store.commit("SetDialog", {
            title: "已提出申請",
            content: "已成功提出申請，我們將會盡快請專人與您聯絡",
            status: true,
          });
        } else {
          this.$store.commit("SetDialog", {
            title: "發生錯誤",
            content: res.Msg,
            status: true,
          });
        }
      });
    },
  },
  created() {
    this.$PageInit(this, "MMS簡訊發送 | 大力簡訊 | 商務簡訊平台");
  },
};
</script>
