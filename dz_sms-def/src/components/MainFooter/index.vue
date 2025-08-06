<template src="./template.html"></template>

<script>
import { GetAboutData } from "@/api/page";
export default {
  name: "MainFooter",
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
        }
      });
    },
  },
  created() {
    this.GetInfoData();
  },
};
</script>