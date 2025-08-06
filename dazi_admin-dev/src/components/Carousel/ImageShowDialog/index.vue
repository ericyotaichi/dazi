<template src="./template.html"></template>

<script>
export default {
  name: "ImageShowDialog",
  props: {
    images: {
      require: true,
    },
  },
  data() {
    return {
      active: 0,
      dialog: false,
    };
  },
  methods: {
    // 下一張圖片
    NextImage() {
      this.active == this.images.length - 1
        ? (this.active = 0)
        : (this.active += 1);
    },
    // 上一張圖片
    PrevImage() {
      this.active == 0
        ? (this.active = this.images.length - 1)
        : (this.active -= 1);
    },
    // 開啟視窗
    Open(index) {
      this.dialog = true;
      this.active = index;
    },
    // 關閉視窗
    Close() {
      this.dialog = false;
      this.active = 0;
    },
  },
};
</script>

<style lang="scss">
.active_image {
  width: 800px;
  max-width: 800px;
  @media (max-width: 768px) {
    width: auto;
    max-width: 95%;
  }
}
</style>