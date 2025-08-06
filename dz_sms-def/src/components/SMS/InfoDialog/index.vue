<template src="./template.html"></template>

<script>
export default {
  name: "InfoDialog",
  data() {
    return {
      dialog: false,
      title: "",
      content: "",
    };
  },
  methods: {
    // 打開資訊視窗
    Open(item) {
      this.title = item.title;
      this.content = item.content;
      this.dialog = true;
    },
  },
};
</script>