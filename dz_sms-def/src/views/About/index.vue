<template src="./template.html"></template>

<script>
import { GetAboutData } from "@/api/page.js";
export default {
  name: "About",
  data() {
    return {
      page_data: null,
    };
  },
  methods: {
    GetInfoData() {
      GetAboutData().then((res) => {
        if (res.code == 200) {
          this.page_data = res.Data;
          this.$PageInit(this, "公司簡介 | 大力簡訊 | 商務簡訊平台");
        }
      });
    },
  },
  created() {
    this.GetInfoData();
  },
};
</script>
