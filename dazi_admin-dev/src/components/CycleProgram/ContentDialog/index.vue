<template src="./template.html"></template>

<script>
export default {
  name: "ContentDialog",
  data() {
    return {
      dialog: false,
      content: "",
      phone: "",
    };
  },
  methods: {
    // 打開視窗，設定資料
    Open(item) {
      this.dialog = true;
      this.content = item.Content;
      this.phone = item.Phone;
    },
    // 關閉視窗，資料初始化
    Close() {
      this.dialog = false;
      this.content = "";
      this.phone = "";
    },
  },
};
</script>