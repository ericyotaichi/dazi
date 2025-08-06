<template src="./template.html"></template>

<script>
import { DeleteCarousel } from "@/api/page";
export default {
  name: "DeleteCarouselDialog",
  data() {
    return {
      id: -1,
      dialog: false,
    };
  },
  methods: {
    // 開啟視窗
    Open(id) {
      this.id = id;
      this.dialog = true;
    },
    // 關閉視窗，重置資料
    Cancel() {
      this.id = -1;
      this.dialog = false;
    },
    // 刪除資料
    async DeleteProduct() {
      DeleteCarousel(this.id).then((res) => {
        if (res.code == 200) {
          this.$store.commit("SetSnackBar", {
            status: true,
            content: "已成功刪除圖片",
          });
          this.$emit("load-data");
          this.Cancel();
        } else {
          this.$store.commit("SetDialog", {
            status: true,
            content: res.Msg,
          });
        }
      });
    },
  },
};
</script>