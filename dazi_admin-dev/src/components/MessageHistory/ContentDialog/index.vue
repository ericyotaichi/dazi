<template src="./template.html"></template>

<script>
export default {
  name: "ContentDialog",
  data() {
    return {
      dialog: false,
      content: "",
    };
  },
  methods: {
    // 打開視窗，設定資料
    Open(item) {
      this.dialog = true;
      this.content = item.Content;
    },
    // 關閉視窗，初始化資料
    Close() {
      this.dialog = false;
      this.content = "";
    },
  },
};
</script>